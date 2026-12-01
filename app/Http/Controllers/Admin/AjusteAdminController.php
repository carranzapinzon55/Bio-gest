<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BitacoraSeguridad;
use App\Models\Configuracion;
use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AjusteAdminController extends Controller
{
    /** Cache de imágenes embebidas en el PDF para no repetir base64 de archivos idénticos. */
    private static array $imagenesCache = [];

    /**
     * Pantalla de Mi Perfil del Administrador Autenticado.
     */
    public function perfil(): View
    {
        $admin = auth()->user();
        return view('admin.perfil.index', compact('admin'));
    }

    /**
     * Actualiza los datos personales, correo y contraseña del Administrador Autenticado.
     */
    public function updatePerfil(Request $request): RedirectResponse
    {
        $admin = auth()->user();

        $datos = $request->validate([
            'nombre'     => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'-]+$/u'],
            'apellido'   => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\'-]+$/u'],
            'correo'     => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuario', 'correo')->ignore($admin->id_usuario, 'id_usuario'),
            ],
            'telefono'   => ['nullable', 'string', 'regex:/^[0-9]{7,10}$/'],
            'contrasena' => ['nullable', 'string', 'min:8', 'regex:/^(?=.*[A-Za-zÁÉÍÓÚÜÑáéíóúüñ])(?=.*\d).+$/', 'confirmed'],
        ], [
            'nombre.required'      => 'El nombre es obligatorio.',
            'nombre.min'           => 'El nombre debe tener al menos 2 letras.',
            'nombre.regex'         => 'El nombre solo puede contener letras y espacios (sin números).',
            'apellido.required'    => 'El apellido es obligatorio.',
            'apellido.min'         => 'El apellido debe tener al menos 2 letras.',
            'apellido.regex'       => 'El apellido solo puede contener letras y espacios (sin números).',
            'correo.required'      => 'El correo electrónico es obligatorio.',
            'correo.email'         => 'Ingresa un correo electrónico válido.',
            'correo.unique'        => 'Ya existe otra cuenta registrada con este correo electrónico.',
            'telefono.regex'       => 'El teléfono debe contener únicamente números (entre 7 y 10 dígitos).',
            'contrasena.min'       => 'La nueva contraseña debe tener mínimo 8 caracteres.',
            'contrasena.regex'     => 'La nueva contraseña debe incluir al menos una letra y al menos un número.',
            'contrasena.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $admin->nombre   = trim($datos['nombre']);
        $admin->apellido = trim($datos['apellido']);
        $admin->correo   = strtolower(trim($datos['correo']));
        $admin->telefono = !empty($datos['telefono']) ? trim($datos['telefono']) : null;

        if (!empty($datos['contrasena'])) {
            $admin->contrasena = $datos['contrasena'];
        }

        $admin->save();

        BitacoraSeguridad::registrar(
            $admin->id_usuario,
            'Actualización de Perfil Administrador',
            "El administrador {$admin->nombre_completo} ({$admin->correo}) actualizó sus datos de perfil."
        );

        return redirect()->route('admin.perfil.index')
            ->with('success', 'Tus datos de perfil de administrador fueron actualizados correctamente.');
    }

    /**
     * Pantalla de Ajustes del Sistema y Parámetros Comerciales BIO-GEST.
     */
    public function index(): View
    {
        $ajustes = [
            'costo_envio_bogota'   => (float) Configuracion::get('costo_envio_bogota', 10000),
            'costo_envio_nacional' => (float) Configuracion::get('costo_envio_nacional', 18000),
            'monto_envio_gratis'   => (float) Configuracion::get('monto_envio_gratis', 122900),
            'porcentaje_iva'       => (float) Configuracion::get('porcentaje_iva', 19),
            'whatsapp_soporte'     => Configuracion::get('whatsapp_soporte', '+57 310 000 0000'),
            'alerta_stock_bajo'    => (int) Configuracion::get('alerta_stock_bajo', 1),
            'alerta_nuevo_pedido'  => (int) Configuracion::get('alerta_nuevo_pedido', 1),
        ];

        $admin = auth()->user();

        return view('admin.ajustes.index', compact('ajustes', 'admin'));
    }

    /**
     * Guarda los parámetros comerciales y opcionalmente actualiza el perfil del administrador.
     */
    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'costo_envio_bogota'   => ['required', 'numeric', 'gte:0'],
            'costo_envio_nacional' => ['required', 'numeric', 'gte:0'],
            'monto_envio_gratis'   => ['required', 'numeric', 'gte:0'],
            'porcentaje_iva'       => ['required', 'numeric', 'gte:0', 'lte:100'],
            'whatsapp_soporte'     => ['required', 'string', 'max:30'],
            'alerta_stock_bajo'    => ['nullable', 'boolean'],
            'alerta_nuevo_pedido'  => ['nullable', 'boolean'],

            // Datos de perfil de admin (opcional)
            'telefono_admin'       => ['nullable', 'string', 'max:20'],
            'contrasena_nueva'     => ['nullable', 'string', 'min:6'],
        ], [
            'costo_envio_bogota.required'   => 'El costo de envío a Bogotá es obligatorio.',
            'costo_envio_nacional.required' => 'El costo de envío nacional es obligatorio.',
            'monto_envio_gratis.required'   => 'El monto de envío gratis es obligatorio.',
            'porcentaje_iva.required'       => 'El porcentaje de IVA es obligatorio.',
            'whatsapp_soporte.required'     => 'El número de WhatsApp de soporte es obligatorio.',
        ]);

        Configuracion::set('costo_envio_bogota', $datos['costo_envio_bogota'], 'comercial', 'Costo de envío urbano para Bogotá');
        Configuracion::set('costo_envio_nacional', $datos['costo_envio_nacional'], 'comercial', 'Costo de envío nacional');
        Configuracion::set('monto_envio_gratis', $datos['monto_envio_gratis'], 'comercial', 'Monto de compra para envío gratis');
        Configuracion::set('porcentaje_iva', $datos['porcentaje_iva'], 'comercial', 'Porcentaje de IVA');
        Configuracion::set('whatsapp_soporte', $datos['whatsapp_soporte'], 'soporte', 'Línea de atención WhatsApp');
        Configuracion::set('alerta_stock_bajo', $request->has('alerta_stock_bajo') ? '1' : '0', 'notificaciones', 'Alerta stock bajo');
        Configuracion::set('alerta_nuevo_pedido', $request->has('alerta_nuevo_pedido') ? '1' : '0', 'notificaciones', 'Alerta nuevo pedido');

        // Actualizar datos del admin si aplica
        if (auth()->check()) {
            $user = auth()->user();
            if ($request->filled('telefono_admin')) {
                $user->telefono = $request->input('telefono_admin');
            }
            if ($request->filled('contrasena_nueva')) {
                $user->contrasena = $request->input('contrasena_nueva');
            }
            $user->save();
        }

        BitacoraSeguridad::registrar(
            auth()->id(),
            'Actualización de Parámetros Comerciales',
            'Se modificaron las tarifas de envío, IVA y parámetros de soporte en BIO-GEST.'
        );

        return redirect()->route('admin.ajustes.index')
            ->with('success', 'Ajustes comerciales y parámetros del sistema guardados exitosamente.');
    }

    /**
     * Herramienta no técnica: Verificar estado de la tienda y optimizar/limpiar caché del sistema.
     */
    public function limpiarCacheTienda(): RedirectResponse
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            BitacoraSeguridad::registrar(
                auth()->id(),
                'Mantenimiento de Tienda',
                'El administrador ejecutó la verificación de estado y limpieza de caché del sistema.'
            );
            return redirect()->route('admin.ajustes.index')
                ->with('success', '¡Estado de la tienda verificado con éxito! Caché de rutas, vistas y configuración optimizada correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.ajustes.index')
                ->with('error', 'Error al optimizar la tienda: ' . $e->getMessage());
        }
    }

    /**
     * Herramienta comercial: descargar un catálogo PDF atractivo para entregar directamente al cliente.
     */
    public function descargarCatalogoComercial(): Response
    {
        $productosActivos = Producto::activos()
            ->with('categoria')
            ->orderBy('nombre_producto')
            ->get();

        // Logotipo oficial cargado desde public_path, tal como se solicita para el catálogo.
        $logo = $this->imagenComoDataUri(public_path('assets/img/Logo.jpeg'), 260);
        $imagenFallback = $this->imagenComoDataUri(public_path('assets/img/Tenebrios_img.png'), 420);

        $productos = $productosActivos->map(function (Producto $producto) use ($imagenFallback) {
            return [
                'referencia'  => 'PROD-' . str_pad((string) $producto->id_producto, 3, '0', STR_PAD_LEFT),
                'nombre'      => $producto->nombre_producto,
                'categoria'   => $producto->categoria?->nombre_categoria ?: 'Alimento vivo y pie de cría',
                'descripcion' => $producto->descripcion ?: 'Producto seleccionado de nuestro catálogo comercial.',
                'beneficios'  => $this->beneficiosComoLista($producto->beneficios),
                'precio'      => number_format((float) $producto->precio, 0, ',', '.'),
                'imagen'      => $this->imagenComoDataUri($this->rutaImagenSegura($producto->imagen), 420) ?: $imagenFallback,
            ];
        })->all();

        $comercial = [
            'whatsapp'             => (string) Configuracion::get('whatsapp_soporte', '+57 310 000 0000'),
            'monto_envio_gratis'   => (float) Configuracion::get('monto_envio_gratis', 122900),
            'costo_envio_bogota'   => (float) Configuracion::get('costo_envio_bogota', 10000),
            'costo_envio_nacional' => (float) Configuracion::get('costo_envio_nacional', 18000),
        ];

        BitacoraSeguridad::registrar(
            auth()->id(),
            'Descarga de Catálogo Comercial PDF',
            "Generación del catálogo comercial PDF con {$productosActivos->count()} productos activos."
        );

        $pdf = Pdf::loadView('admin.ajustes.catalogo_pdf', [
            'logo'       => $logo,
            'productos'  => $productos,
            'comercial'  => $comercial,
            'generadoEl' => now()->format('d/m/Y'),
        ])->setPaper('a4', 'portrait')
          ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        return $pdf->download('catalogo_comercial_tenebrios_gold.pdf');
    }

    /**
     * Convierte una ruta local en una imagen embebida (data URI) redimensionada para el PDF.
     * Devuelve null si el archivo no existe o no es una imagen válida.
     */
    private function imagenComoDataUri(?string $ruta, int $anchoMaximo = 420): ?string
    {
        if (!$ruta || !is_file($ruta)) {
            return null;
        }

        $clave = $ruta . '|' . $anchoMaximo;
        if (array_key_exists($clave, self::$imagenesCache)) {
            return self::$imagenesCache[$clave];
        }

        try {
            $mime = mime_content_type($ruta) ?: null;
            $info = @getimagesize($ruta);
            if (!$mime || !str_starts_with($mime, 'image/') || !$info || empty($info[0]) || empty($info[1])) {
                return self::$imagenesCache[$clave] = null;
            }

            $tieneGd = extension_loaded('gd');
            if (!$tieneGd && $mime !== 'image/jpeg') {
                return self::$imagenesCache[$clave] = null;
            }

            $bytes = null;
            $mimeSalida = $mime;
            if ($tieneGd && $info[0] > $anchoMaximo) {
                $nuevoAncho = $anchoMaximo;
                $nuevoAlto  = max(1, (int) round($info[1] * ($anchoMaximo / $info[0])));

                $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                imagealphablending($destino, false);
                imagesavealpha($destino, true);

                $origen = match ($mime) {
                    'image/jpeg' => @imagecreatefromjpeg($ruta),
                    'image/png'  => @imagecreatefrompng($ruta),
                    'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($ruta) : false,
                    'image/gif'  => @imagecreatefromgif($ruta),
                    default      => false,
                };

                if ($origen !== false) {
                    imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $info[0], $info[1]);

                    ob_start();
                    match ($mime) {
                        'image/jpeg' => imagejpeg($destino, null, 85),
                        'image/png'  => imagepng($destino, null, 6),
                        'image/webp' => function_exists('imagewebp')
                            ? imagewebp($destino, null, 82)
                            : (($mimeSalida = 'image/png') && imagepng($destino, null, 6)),
                        'image/gif'  => imagegif($destino),
                        default      => imagejpeg($destino, null, 85),
                    };
                    $bytes = ob_get_clean();
                }
            }

            if (!$bytes) {
                $bytes = file_get_contents($ruta);
            }
            if ($bytes === false) {
                return self::$imagenesCache[$clave] = null;
            }

            return self::$imagenesCache[$clave] = 'data:' . $mimeSalida . ';base64,' . base64_encode($bytes);
        } catch (\Throwable $e) {
            return self::$imagenesCache[$clave] = null;
        }
    }

    /**
     * Resuelve la ruta de la imagen de un producto de forma segura (sin path traversal).
     */
    private function rutaImagenSegura(?string $imagen): ?string
    {
        if (!$imagen) {
            return null;
        }

        $relativa = ltrim(str_replace('\\', '/', trim($imagen)), '/');
        if ($relativa === '' || preg_match('#(^|/)\.\.($|/)#', $relativa)) {
            return null;
        }

        $candidatas = [
            public_path('assets/img/' . $relativa),
            public_path('assets/img/productos/' . basename($relativa)),
        ];

        foreach ($candidatas as $ruta) {
            if (is_file($ruta)) {
                return $ruta;
            }
        }

        return null;
    }

    /**
     * Normaliza el campo beneficios (texto libre) en una lista limpia para el catálogo.
     */
    private function beneficiosComoLista(?string $beneficios): array
    {
        if (!$beneficios) {
            return [];
        }

        $partes = preg_split('/(?:\r\n|\r|\n|;|\|)/u', $beneficios) ?: [];

        return array_values(array_filter(array_map('trim', $partes), fn ($parte) => $parte !== ''));
    }
}
