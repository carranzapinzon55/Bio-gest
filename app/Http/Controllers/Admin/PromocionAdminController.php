<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CuponBienvenidaMail;
use App\Models\Promocion;
use App\Models\Suscriptor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PromocionAdminController extends Controller
{
    /**
     * Listado de promociones y cupones desde MySQL.
     */
    public function index(): View
    {
        $promociones = Promocion::orderByDesc('id_promocion')->get();
        $suscriptoresActivosCount = Suscriptor::activos()->count();
        return view('admin.promociones.index', compact('promociones', 'suscriptoresActivosCount'));
    }

    /**
     * Crear una nueva promoción o cupón de descuento.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'codigo_cupon'        => ['required', 'string', 'min:3', 'max:50', 'regex:/^(?=.*[A-Za-z])[A-Za-z0-9_-]+$/', 'unique:promocion,codigo_cupon'],
            'descuento_porcentaje'=> ['required', 'numeric', 'min:1', 'max:100'],
            'fecha_inicio'        => ['required', 'date', 'after_or_equal:' . now()->startOfDay()->format('Y-m-d H:i:s')],
            'fecha_fin'           => ['required', 'date', 'after:fecha_inicio', 'after_or_equal:' . now()->addDay()->startOfDay()->format('Y-m-d H:i:s')],
            'estado'              => ['required', 'in:Activo,Inactivo'],
        ], [
            'codigo_cupon.required'         => 'El código del cupón es obligatorio.',
            'codigo_cupon.regex'            => 'El código del cupón debe ser alfanumérico sin espacios y contener al menos una letra (Ej. TENEBRIO10).',
            'codigo_cupon.unique'           => 'Ya existe una promoción con este código de cupón.',
            'descuento_porcentaje.required' => 'El porcentaje de descuento es obligatorio.',
            'descuento_porcentaje.min'      => 'El descuento mínimo es 1%.',
            'descuento_porcentaje.max'      => 'El descuento máximo es 100%.',
            'fecha_inicio.required'         => 'La fecha de inicio es requerida.',
            'fecha_inicio.after_or_equal'   => 'La fecha de inicio de una nueva promoción no puede estar en el pasado.',
            'fecha_fin.required'            => 'La fecha de vencimiento es requerida.',
            'fecha_fin.after'               => 'La fecha de cierre/vencimiento debe ser estrictamente posterior a la fecha de inicio.',
            'fecha_fin.after_or_equal'      => 'La fecha de cierre/vencimiento de la promoción debe ser mínimo a partir de mañana (no puede vencer hoy mismo).',
        ]);

        $datos['codigo_cupon'] = strtoupper(trim($datos['codigo_cupon']));

        $promocion = Promocion::create($datos);

        return redirect()->route('admin.promociones.index')
            ->with('success', "Promoción '{$promocion->codigo_cupon}' creada exitosamente.");
    }

    /**
     * Actualizar una promoción existente en MySQL.
     */
    public function update(Request $request, int $id_promocion): RedirectResponse
    {
        $promocion = Promocion::findOrFail($id_promocion);

        $datos = $request->validate([
            'codigo_cupon'        => ['required', 'string', 'min:3', 'max:50', 'regex:/^(?=.*[A-Za-z])[A-Za-z0-9_-]+$/', 'unique:promocion,codigo_cupon,' . $id_promocion . ',id_promocion'],
            'descuento_porcentaje'=> ['required', 'numeric', 'min:1', 'max:100'],
            'fecha_inicio'        => ['required', 'date'],
            'fecha_fin'           => ['required', 'date', 'after:fecha_inicio', 'after_or_equal:' . now()->addDay()->startOfDay()->format('Y-m-d H:i:s')],
            'estado'              => ['required', 'in:Activo,Inactivo'],
        ], [
            'codigo_cupon.regex'       => 'El código del cupón debe ser alfanumérico sin espacios y contener al menos una letra.',
            'fecha_fin.after'          => 'La fecha de cierre/vencimiento debe ser estrictamente posterior a la fecha de inicio.',
            'fecha_fin.after_or_equal' => 'La fecha de cierre/vencimiento de la promoción debe ser mínimo a partir de mañana (no puede vencer hoy).',
        ]);

        $datos['codigo_cupon'] = strtoupper(trim($datos['codigo_cupon']));

        $promocion->update($datos);

        return redirect()->route('admin.promociones.index')
            ->with('success', "Promoción '{$promocion->codigo_cupon}' actualizada correctamente.");
    }

    /**
     * Alternar estado Activo / Inactivo de un cupón.
     */
    public function toggleEstado(int $id_promocion): RedirectResponse
    {
        $promocion = Promocion::findOrFail($id_promocion);
        $nuevoEstado = $promocion->estado === 'Activo' ? 'Inactivo' : 'Activo';
        $promocion->update(['estado' => $nuevoEstado]);

        return redirect()->route('admin.promociones.index')
            ->with('success', "El cupón '{$promocion->codigo_cupon}' ahora se encuentra {$nuevoEstado}.");
    }

    /**
     * Difundir por Gmail un cupón activo a todos los suscriptores activos.
     */
    public function enviarASuscriptores(int $id_promocion): RedirectResponse
    {
        $promocion = Promocion::findOrFail($id_promocion);

        if ($promocion->estado !== 'Activo') {
            return redirect()->route('admin.promociones.index')
                ->with('error', "El cupón '{$promocion->codigo_cupon}' está Inactivo. Actívalo antes de enviarlo a los suscriptores.");
        }

        if ($promocion->fecha_fin && $promocion->fecha_fin->isPast()) {
            return redirect()->route('admin.promociones.index')
                ->with('error', "El cupón '{$promocion->codigo_cupon}' ya venció el {$promocion->fecha_fin->format('d/m/Y')}. Actualiza su vigencia antes de difundirlo.");
        }

        $suscriptores = Suscriptor::activos()->get();
        if ($suscriptores->isEmpty()) {
            return redirect()->route('admin.promociones.index')
                ->with('warning', 'No hay suscriptores activos registrados para enviar este cupón.');
        }

        if (
            config('mail.default') === 'smtp'
            && !app()->runningUnitTests()
            && (empty(config('mail.mailers.smtp.username')) || empty(config('mail.mailers.smtp.password')))
        ) {
            return redirect()->route('admin.promociones.index')
                ->with('error', 'No se pudo enviar la difusión porque faltan MAIL_USERNAME y MAIL_PASSWORD en el archivo .env.');
        }

        $enviados = 0;
        $fallidos = 0;

        foreach ($suscriptores as $suscriptor) {
            try {
                Mail::to($suscriptor->correo)->send(new CuponBienvenidaMail($promocion, true));
                $suscriptor->update(['cupon_enviado' => $promocion->codigo_cupon]);
                $enviados++;
            } catch (\Throwable $e) {
                $fallidos++;
                Log::warning('Error al difundir promoción a suscriptor.', [
                    'id_promocion' => $promocion->id_promocion,
                    'correo'       => $suscriptor->correo,
                    'error'        => $e->getMessage(),
                ]);
            }
        }

        if ($enviados === 0) {
            return redirect()->route('admin.promociones.index')
                ->with('error', "No fue posible enviar el cupón '{$promocion->codigo_cupon}' por SMTP. Verifica tu configuración de Gmail en .env.");
        }

        $mensaje = "Cupón '{$promocion->codigo_cupon}' enviado exitosamente a {$enviados} suscriptor(es) activo(s).";
        if ($fallidos > 0) {
            $mensaje .= " ({$fallidos} envío(s) fallaron; revisa el log para más detalles).";
        }

        return redirect()->route('admin.promociones.index')
            ->with('success', $mensaje);
    }

    /**
     * Eliminar una promoción.
     */
    public function destroy(int $id_promocion): RedirectResponse
    {
        $promocion = Promocion::findOrFail($id_promocion);
        $codigo = $promocion->codigo_cupon;
        $promocion->delete();

        return redirect()->route('admin.promociones.index')
            ->with('success', "La promoción '{$codigo}' fue eliminada exitosamente.");
    }
}
