<?php

namespace App\Http\Controllers;

use App\Mail\CuponBienvenidaMail;
use App\Models\Promocion;
use App\Models\Suscriptor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class SuscripcionController extends Controller
{
    /**
     * Registra un correo en la tabla suscriptores y envía el cupón vigente de bienvenida.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'correo' => ['required', 'string', 'email', 'max:150'],
        ], [
            'correo.required' => 'Por favor ingresa tu correo electrónico.',
            'correo.email'    => 'Ingresa un correo electrónico válido (ej. nombre@correo.com).',
            'correo.max'      => 'El correo electrónico no puede superar los 150 caracteres.',
        ]);

        if ($validator->fails()) {
            $errorMsg = $validator->errors()->first('correo');
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok'      => false,
                    'type'    => 'error',
                    'message' => $errorMsg,
                    'errors'  => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput()->with('error', $errorMsg);
        }

        $correo = mb_strtolower(trim($request->input('correo')));

        $suscriptor = Suscriptor::whereRaw('LOWER(correo) = ?', [$correo])->first();

        if ($suscriptor && $suscriptor->estado === 'Activo') {
            $mensaje = 'Este correo ya está suscrito a nuestro boletín de Tenebrios Gold.';
            if (!empty($suscriptor->cupon_enviado)) {
                $mensaje .= " Ya recibiste el cupón {$suscriptor->cupon_enviado}.";
            }

            return $this->responder($request, true, 'info', $mensaje, [
                'already_subscribed' => true,
                'cupon'              => $suscriptor->cupon_enviado,
            ]);
        }

        if ($suscriptor) {
            $suscriptor->update([
                'estado'            => 'Activo',
                'fecha_suscripcion' => now(),
            ]);
        } else {
            $suscriptor = Suscriptor::create([
                'correo'            => $correo,
                'estado'            => 'Activo',
                'cupon_enviado'     => null,
                'fecha_suscripcion' => now(),
            ]);
        }

        $ahora = now();
        $promocion = Promocion::where('estado', 'Activo')
            ->where('fecha_inicio', '<=', $ahora)
            ->where('fecha_fin', '>=', $ahora)
            ->orderByRaw("CASE WHEN UPPER(codigo_cupon) = 'TENEBRIO10' THEN 0 ELSE 1 END")
            ->orderByDesc('descuento_porcentaje')
            ->first();

        try {
            if (
                config('mail.default') === 'smtp'
                && !app()->runningUnitTests()
                && (empty(config('mail.mailers.smtp.username')) || empty(config('mail.mailers.smtp.password')))
            ) {
                throw new \RuntimeException('Credenciales SMTP no configuradas en .env (MAIL_USERNAME / MAIL_PASSWORD).');
            }

            Mail::to($correo)->send(new CuponBienvenidaMail($promocion));

            if ($promocion) {
                $suscriptor->update(['cupon_enviado' => $promocion->codigo_cupon]);
            }

            $pct = $promocion ? rtrim(rtrim(number_format((float) $promocion->descuento_porcentaje, 2, '.', ''), '0'), '.') : null;
            $mensajeOk = $promocion
                ? "¡Suscripción exitosa! Te enviamos el cupón {$promocion->codigo_cupon} ({$pct}% OFF) a {$correo}."
                : "¡Gracias por suscribirte! Te enviamos un correo de bienvenida a {$correo}.";

            return $this->responder($request, true, 'success', $mensajeOk, [
                'correo_enviado' => true,
                'cupon'          => $promocion?->codigo_cupon,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Error al enviar correo de suscripción por SMTP.', [
                'correo' => $correo,
                'error'  => $e->getMessage(),
            ]);

            $mensajeAviso = $promocion
                ? "¡Suscripción registrada! Tu cupón vigente es {$promocion->codigo_cupon}, pero el envío por correo no pudo completarse porque el servidor SMTP aún no está configurado."
                : '¡Suscripción registrada! El envío de confirmación por correo está pendiente de configuración SMTP.';

            return $this->responder($request, true, 'warning', $mensajeAviso, [
                'correo_enviado' => false,
                'cupon'          => $promocion?->codigo_cupon,
            ]);
        }
    }

    /**
     * Respuesta uniforme para peticiones fetch JSON o envío tradicional de formulario.
     */
    private function responder(
        Request $request,
        bool $ok,
        string $type,
        string $message,
        array $extra = [],
        int $status = 200
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(array_merge([
                'ok'      => $ok,
                'type'    => $type,
                'message' => $message,
            ], $extra), $status);
        }

        $flashKey = match ($type) {
            'error'   => 'error',
            'warning' => 'warning',
            default   => 'success',
        };

        return back()->with($flashKey, $message);
    }
}
