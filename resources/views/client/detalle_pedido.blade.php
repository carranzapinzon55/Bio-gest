@extends('layouts.app')

@section('title', 'Detalle de Pedido | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/mis_pedidos_style.css') }}?v={{ file_exists(public_path('assets/css/mis_pedidos_style.css')) ? filemtime(public_path('assets/css/mis_pedidos_style.css')) : time() }}">
@endpush

@section('content')
<div class="pedidos-shell">
    <div class="pedido-detail-header">
        <h1 class="pedido-detail-title">Pedido {{ $pedido->numero_pedido }}</h1>
        <a href="{{ route('cliente.pedidos.index') }}" class="pedido-back-btn">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a mis pedidos
        </a>
    </div>

    <div class="pedidos-card">
        <!-- Datos de Entrega y Estado -->
        <div class="pedido-meta-grid">
            <div class="pedido-meta-col">
                <h4 class="pedido-meta-label">Estado del Pedido</h4>
                <span class="pedido-meta-status">{{ $pedido->estado_pedido }}</span>
                <div class="pedido-meta-sub">Pago: {{ $pedido->estado_pago }} ({{ $pedido->metodo_pago }})</div>
            </div>
            <div class="pedido-meta-col">
                <h4 class="pedido-meta-label">Dirección de Entrega</h4>
                <div class="pedido-meta-address">{{ $pedido->direccion_entrega }}</div>
                <div class="pedido-meta-sub">{{ $pedido->ciudad_entrega }} - Tel: {{ $pedido->telefono_contacto }}</div>
            </div>
        </div>

        <!-- Detalles de Productos Comprados -->
        <h3 class="pedido-items-heading">Productos en el pedido</h3>
        <div class="table-responsive">
            <table class="pedido-items-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="is-center">Cantidad</th>
                        <th class="is-right">Precio Unitario</th>
                        <th class="is-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedido->detalles as $det)
                        <tr>
                            <td class="pedido-item-name" data-label="Producto">{{ optional($det->producto)->nombre_producto }}</td>
                            <td class="pedido-item-qty" data-label="Cantidad">{{ $det->cantidad }}</td>
                            <td class="pedido-item-price" data-label="Precio Unitario">${{ number_format($det->precio_unitario, 0, ',', '.') }}</td>
                            <td class="pedido-item-subtotal" data-label="Subtotal">${{ number_format($det->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pedido-totals-box">
            <div class="pedido-totals-row">
                <span>Subtotal:</span>
                <span>${{ number_format($pedido->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="pedido-totals-row">
                <span>Envío:</span>
                <span>${{ number_format($pedido->costo_envio, 0, ',', '.') }}</span>
            </div>
            <div class="pedido-totals-final">
                <span>Total:</span>
                <span>${{ number_format($pedido->total, 0, ',', '.') }} COP</span>
            </div>
        </div>
    </div>
</div>
@endsection
