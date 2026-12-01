<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\BitacoraSeguridad;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordRecoveryController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 900; // 15 minutos de bloqueo ante múltiples intentos fallidos
    private const TOKEN_TTL_SECONDS = 300; // 5 minutos de validez para el token de cambio

    /**
     * Paso 1: Formulario de verificación multifactor de titularidad de cuenta.
     */
    public function showVerifyForm(): View
    {
        return view('auth.recuperar_contrasena');
    }

    /**
     * Valida de forma simultánea múltiples factores de la cuenta sin filtrar qué dato falló,
     * aplicando límite estricto de intentos por IP/correo y generando un token efímero de un solo uso.
     */
    public function verifyIdentity(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'correo'     => ['required', 'email', 'max:150'],
            'nombre'     => ['required', 'string', 'min:2', 'max:100'],
            'apellido'   => ['required', 'string', 'min:2', 'max:100'],
            'telefono'   => ['required', 'string', 'regex:/^[0-9]{7,10}$/'],
            'perfil_uso' => ['required', 'in:Inicio de criadero,Alimentación continua,Proyecto comercial / Gran escala,Mascota única'],
        ], [
            'correo.required'     => 'Ingresa el correo electrónico registrado.',
            'correo.email'        => 'Ingresa un formato de correo electrónico válido.',
            'nombre.required'     => 'Ingresa tu nombre registrado.',
            'apellido.required'   => 'Ingresa tu apellido registrado.',
            'telefono.required'   => 'Ingresa tu número de teléfono registrado.',
            'telefono.regex'      => 'El teléfono debe contener únicamente números (entre 7 y 10 dígitos).',
            'perfil_uso.required' => 'Selecciona el perfil de uso asociado a tu cuenta.',
            'perfil_uso.in'       => 'Selecciona un perfil de uso válido.',
        ]);

        $correoNormalizado = strtolower(trim($datos['correo']));
        $ipKey = 'pwd-recovery-ip:' . $request->ip();
        $accountKey = 'pwd-recovery-acct:' . sha1($correoNormalizado . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($ipKey, self::MAX_ATTEMPTS) || RateLimiter::tooManyAttempts($accountKey, self::MAX_ATTEMPTS)) {
            $segundos = max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($accountKey));
            $minutos = (int) ceil($segundos / 60);

            BitacoraSeguridad::registrar(
                null,
                'Bloqueo Temporal en Recuperación de Contraseña',
                "Se bloqueó temporalmente la solicitud de recuperación para '{$correoNormalizado}' por exceso de intentos fallidos."
            );

            return back()
                ->withErrors(['seguridad' => "Por seguridad, se bloquearon temporalmente los intentos tras varias validaciones fallidas. Intenta nuevamente en {$minutos} minuto(s)."])
                ->onlyInput('correo');
        }

        $usuario = Usuario::where('correo', $correoNormalizado)
            ->where('estado', 'Activo')
            ->first();

        $nombreInput   = $this->normalizarTexto($datos['nombre']);
        $apellidoInput = $this->normalizarTexto($datos['apellido']);
        $telefonoInput = preg_replace('/\D/', '', $datos['telefono']);
        $perfilInput   = trim($datos['perfil_uso']);

        // Comparaciones resistentes a ataques de tiempo incluso cuando el usuario no existe
        $nombreReal   = $usuario ? $this->normalizarTexto($usuario->nombre) : Str::random(24);
        $apellidoReal = $usuario ? $this->normalizarTexto($usuario->apellido) : Str::random(24);
        $telefonoReal = ($usuario && !empty($usuario->telefono)) ? preg_replace('/\D/', '', (string) $usuario->telefono) : Str::random(24);
        $perfilReal   = $usuario ? trim((string) $usuario->perfil_uso) : Str::random(24);

        $coincideNombre   = hash_equals($nombreReal, $nombreInput);
        $coincideApellido = hash_equals($apellidoReal, $apellidoInput);
        $coincideTelefono = hash_equals($telefonoReal, $telefonoInput);
        $coincidePerfil   = hash_equals($perfilReal, $perfilInput);

        if (!$usuario || !$coincideNombre || !$coincideApellido || !$coincideTelefono || !$coincidePerfil) {
            RateLimiter::hit($ipKey, self::DECAY_SECONDS);
            RateLimiter::hit($accountKey, self::DECAY_SECONDS);

            $intentosRestantes = max(0, self::MAX_ATTEMPTS - max(RateLimiter::attempts($ipKey), RateLimiter::attempts($accountKey)));

            BitacoraSeguridad::registrar(
                $usuario?->id_usuario,
                'Intento Fallido de Recuperación de Contraseña',
                "Validación multifactor fallida para el correo '{$correoNormalizado}'."
            );

            $mensaje = 'No fue posible verificar la titularidad de la cuenta con los datos ingresados.';
            if ($intentosRestantes > 0 && $intentosRestantes <= 2) {
                $mensaje .= " Te quedan {$intentosRestantes} intento(s) antes del bloqueo temporal.";
            }

            return back()
                ->withErrors(['seguridad' => $mensaje])
                ->onlyInput('correo');
        }

        // Éxito: limpiar contadores de intentos fallidos y emitir token efímero de un solo uso (SHA-256)
        RateLimiter::clear($ipKey);
        RateLimiter::clear($accountKey);

        $request->session()->regenerate();

        $plainToken = Str::random(64);
        $expiresAt  = now()->addSeconds(self::TOKEN_TTL_SECONDS)->timestamp;

        $request->session()->put('password_reset_challenge', [
            'id_usuario' => $usuario->id_usuario,
            'token_hash' => hash('sha256', $plainToken),
            'ip'         => (string) $request->ip(),
            'ua_hash'    => hash('sha256', (string) $request->userAgent()),
            'expires_at' => $expiresAt,
        ]);

        BitacoraSeguridad::registrar(
            $usuario->id_usuario,
            'Verificación Multifactor Exitosa (Recuperación)',
            "El usuario {$usuario->nombre_completo} ({$usuario->correo}) superó la validación multifactor para restablecer su contraseña."
        );

        return redirect()->route('password.reset.form', ['token' => $plainToken]);
    }

    /**
     * Paso 2: Formulario de nueva contraseña protegido por token efímero en sesión.
     */
    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        $challenge = $this->validarChallenge($request, $token);
        if (!$challenge) {
            return redirect()->route('password.request')
                ->withErrors(['seguridad' => 'La sesión de recuperación expiró o el enlace ya fue utilizado. Verifica tus datos nuevamente.']);
        }

        $segundosRestantes = max(0, $challenge['expires_at'] - now()->timestamp);

        return view('auth.restablecer_contrasena', [
            'token'             => $token,
            'segundosRestantes' => $segundosRestantes,
        ]);
    }

    /**
     * Aplica la nueva contraseña validando complejidad, prohibiendo reutilizar la anterior,
     * invalidando sesiones/tokens previos y auditando el cambio.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'token'      => ['required', 'string', 'size:64'],
            'contrasena' => [
                'required',
                'string',
                'min:8',
                'max:100',
                'regex:/^(?=.*[a-záéíóúüñ])(?=.*[A-ZÁÉÍÓÚÜÑ])(?=.*\d).+$/u',
                'confirmed',
            ],
        ], [
            'token.required'       => 'Token de seguridad inválido.',
            'token.size'           => 'Token de seguridad inválido.',
            'contrasena.required'  => 'Debes ingresar una nueva contraseña.',
            'contrasena.min'       => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'contrasena.regex'     => 'La contraseña debe incluir al menos una letra mayúscula, una minúscula y un número.',
            'contrasena.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $challenge = $this->validarChallenge($request, $datos['token']);
        if (!$challenge) {
            return redirect()->route('password.request')
                ->withErrors(['seguridad' => 'El tiempo de seguridad (5 minutos) expiró o el token no es válido. Realiza la verificación nuevamente.']);
        }

        $usuario = Usuario::where('id_usuario', $challenge['id_usuario'])
            ->where('estado', 'Activo')
            ->first();

        if (!$usuario) {
            $request->session()->forget('password_reset_challenge');
            return redirect()->route('login')
                ->withErrors(['correo' => 'No se pudo completar la operación sobre esta cuenta.']);
        }

        // Impedir reutilizar exactamente la misma contraseña actual
        if (Hash::check($datos['contrasena'], $usuario->contrasena)) {
            return back()->withErrors([
                'contrasena' => 'Por seguridad, la nueva contraseña debe ser diferente a tu contraseña anterior.',
            ]);
        }

        // Actualizar contraseña (el cast 'hashed' de Usuario aplica Bcrypt automáticamente) y rotar credenciales de sesión/API
        $usuario->contrasena = $datos['contrasena'];
        $usuario->setRememberToken(Str::random(60));
        $usuario->save();

        // Revocar tokens Sanctum activos en dispositivos móviles/externos
        try {
            $usuario->tokens()->delete();
        } catch (\Throwable $e) {
            // Ignorar si la tabla de tokens no aplica
        }

        // Consumir token de un solo uso y regenerar sesión limpia
        $request->session()->forget('password_reset_challenge');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        BitacoraSeguridad::registrar(
            $usuario->id_usuario,
            'Restablecimiento Exitoso de Contraseña',
            "El usuario {$usuario->nombre_completo} ({$usuario->correo}) actualizó su contraseña mediante recuperación multifactor segura."
        );

        return redirect()->route('login')
            ->with('success', '¡Tu contraseña se restableció de forma segura! Ya puedes iniciar sesión con tu nueva clave.');
    }

    /**
     * Verifica integridad criptográfica, vigencia temporal, IP y navegador del challenge.
     */
    private function validarChallenge(Request $request, string $plainToken): ?array
    {
        $challenge = $request->session()->get('password_reset_challenge');
        if (!is_array($challenge) || empty($challenge['token_hash']) || empty($challenge['expires_at']) || empty($challenge['id_usuario'])) {
            return null;
        }

        if (now()->timestamp > (int) $challenge['expires_at']) {
            $request->session()->forget('password_reset_challenge');
            return null;
        }

        $expectedHash = (string) $challenge['token_hash'];
        $actualHash   = hash('sha256', $plainToken);
        if (!hash_equals($expectedHash, $actualHash)) {
            return null;
        }

        if (($challenge['ip'] ?? '') !== (string) $request->ip()) {
            $request->session()->forget('password_reset_challenge');
            return null;
        }

        $expectedUa = (string) ($challenge['ua_hash'] ?? '');
        $actualUa   = hash('sha256', (string) $request->userAgent());
        if ($expectedUa !== '' && !hash_equals($expectedUa, $actualUa)) {
            $request->session()->forget('password_reset_challenge');
            return null;
        }

        return $challenge;
    }

    /**
     * Normaliza nombres/apellidos ignorando mayúsculas, tildes y espacios múltiples.
     */
    private function normalizarTexto(string $valor): string
    {
        $limpio = preg_replace('/\s+/u', ' ', trim($valor)) ?? '';
        return Str::ascii(mb_strtolower($limpio, 'UTF-8'));
    }
}
