<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventarioAdminController extends Controller
{
    /**
     * Consultar existencias actuales, alertas de stock bajo e historial de movimientos (Kardex).
     */
    public function index(Request $request): View
    {
        $productos = Producto::with('categoria')->orderBy('id_producto')->get();

        // Productos activos con stock bajo o agotado (RQF10 / HU-10: stock <= stock_minimo)
        $productosStockBajo = Producto::alertaStock()
            ->with('categoria')
            ->orderBy('stock')
            ->get();

        // Historial de entradas y salidas de inventario con filtros y ordenamiento opcionales
        $movimientosQuery = MovimientoInventario::with('producto');

        if ($request->filled('id_producto')) {
            $movimientosQuery->where('id_producto', $request->id_producto);
        }

        if ($request->filled('tipo_movimiento')) {
            $movimientosQuery->where('tipo_movimiento', $request->tipo_movimiento);
        }

        $orden = $request->input('orden', 'fecha_desc');
        switch ($orden) {
            case 'fecha_asc':
                $movimientosQuery->orderBy('fecha_movimiento', 'asc')
                                 ->orderBy('id_movimiento', 'asc');
                break;
            case 'cantidad_desc':
                $movimientosQuery->orderBy('cantidad', 'desc')
                                 ->orderByDesc('fecha_movimiento');
                break;
            case 'cantidad_asc':
                $movimientosQuery->orderBy('cantidad', 'asc')
                                 ->orderByDesc('fecha_movimiento');
                break;
            case 'tipo_asc':
                $movimientosQuery->orderBy('tipo_movimiento', 'asc')
                                 ->orderByDesc('fecha_movimiento');
                break;
            case 'fecha_desc':
            default:
                $movimientosQuery->orderByDesc('fecha_movimiento')
                                 ->orderByDesc('id_movimiento');
                break;
        }

        $movimientos = $movimientosQuery->paginate(15)->withQueryString();

        $resumenInventario = [
            'total_productos'    => $productos->count(),
            'unidades_totales'   => $productos->sum('stock'),
            'valor_inventario'   => $productos->sum(fn ($p) => $p->stock * $p->precio),
            'alertas_stock_bajo' => $productosStockBajo->count(),
        ];

        return view('admin.inventario.index', compact(
            'productos',
            'productosStockBajo',
            'movimientos',
            'resumenInventario'
        ));
    }

    /**
     * Registrar una entrada, salida o ajuste de inventario verificando que se refleje en el stock.
     */
    public function registrarMovimiento(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'id_producto'     => ['required', 'integer', 'exists:producto,id_producto'],
            'tipo_movimiento' => ['required', 'in:ENTRADA,SALIDA,AJUSTE'],
            'cantidad'        => ['required', 'integer', 'min:1'],
            'observacion'     => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'id_producto.required'     => 'Debes seleccionar un producto.',
            'tipo_movimiento.required' => 'Selecciona el tipo de movimiento (ENTRADA, SALIDA o AJUSTE).',
            'cantidad.min'             => 'La cantidad debe ser mayor o igual a 1.',
            'observacion.required'     => 'Ingresa el motivo u observación del movimiento.',
        ]);

        $producto = Producto::findOrFail($datos['id_producto']);

        if ($datos['tipo_movimiento'] === 'SALIDA' && $producto->stock < $datos['cantidad']) {
            return back()->with('error', "No es posible registrar la SALIDA de {$datos['cantidad']} unidades para '{$producto->nombre_producto}'. Stock disponible actual: {$producto->stock}.")->withInput();
        }

        DB::transaction(function () use ($producto, $datos) {
            $stockAnterior = (int) $producto->stock;
            $conteoAntes   = MovimientoInventario::where('id_producto', $producto->id_producto)->count();

            if ($datos['tipo_movimiento'] === 'ENTRADA') {
                $producto->increment('stock', $datos['cantidad']);
            } elseif ($datos['tipo_movimiento'] === 'SALIDA') {
                $producto->decrement('stock', $datos['cantidad']);
            } else {
                $producto->update(['stock' => $datos['cantidad']]);
            }

            $producto->refresh();
            $conteoDespues = MovimientoInventario::where('id_producto', $producto->id_producto)->count();

            $observacionCompleta = "{$datos['observacion']} (Stock previo: {$stockAnterior} -> Stock actual: {$producto->stock})";

            if ($conteoDespues === $conteoAntes) {
                MovimientoInventario::create([
                    'id_producto'      => $producto->id_producto,
                    'tipo_movimiento'  => $datos['tipo_movimiento'],
                    'cantidad'         => $datos['cantidad'],
                    'observacion'      => $observacionCompleta,
                    'fecha_movimiento' => now(),
                ]);
            } else {
                $ultimo = MovimientoInventario::where('id_producto', $producto->id_producto)
                    ->orderByDesc('id_movimiento')
                    ->first();
                if ($ultimo) {
                    $ultimo->update(['observacion' => $observacionCompleta]);
                }
            }
        });

        return redirect()->route('admin.inventario.index')
            ->with('success', "Movimiento de {$datos['tipo_movimiento']} ({$datos['cantidad']} uds.) registrado en '{$producto->nombre_producto}'. Stock actualizado a {$producto->fresh()->stock} unidades.");
    }

    /**
     * Módulo específico de Alertas de Stock Bajo y Reabastecimiento Crítico.
     */
    public function alertasStock(Request $request): View
    {
        // RQF10 / HU-10: se evalúan únicamente productos activos en o por debajo del mínimo.
        $productosCriticos = Producto::alertaStock()
            ->with('categoria')
            ->orderBy('stock')
            ->get();

        $todosProductos = Producto::activos()
            ->with('categoria')
            ->orderBy('stock')
            ->get();

        // Monitoreo preventivo: activos por encima del mínimo, pero a 10 unidades de él.
        $monitoreoPreventivo = Producto::monitoreoPreventivo()
            ->with('categoria')
            ->orderByRaw('(stock - COALESCE(stock_minimo, 10)) ASC')
            ->get();

        $alertasQuery = Producto::activos()->with('categoria')->orderBy('stock');

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $alertasQuery->where('nombre_producto', 'like', "%{$q}%");
        }

        // Sin filtro (valor por defecto) se muestran TODAS las alertas; ningún resultado queda oculto.
        $severidad = $request->input('severidad', '');
        if ($severidad === 'critico') {
            $alertasQuery->where('stock', '<=', 0);
        } elseif ($severidad === 'bajo') {
            $alertasQuery->where('stock', '>', 0)
                ->whereRaw('stock <= COALESCE(stock_minimo, 10)');
        } else {
            $alertasQuery->whereRaw('stock <= COALESCE(stock_minimo, 10)');
        }

        $alertas = $alertasQuery->get();

        $conteoCriticos = $productosCriticos->count();
        $conteoTotal = $todosProductos->count();
        $conteoPreventivos = $monitoreoPreventivo->count();

        return view('admin.inventario.alertas', compact(
            'alertas',
            'productosCriticos',
            'todosProductos',
            'monitoreoPreventivo',
            'conteoCriticos',
            'conteoTotal',
            'conteoPreventivos'
        ));
    }
}
