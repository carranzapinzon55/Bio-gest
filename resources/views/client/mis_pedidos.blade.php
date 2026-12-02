@extends('layouts.app')

@section('title', 'Mis Pedidos | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/mis_pedidos_style.css') }}?v={{ file_exists(public_path('assets/css/mis_pedidos_style.css')) ? filemtime(public_path('assets/css/mis_pedidos_style.css')) : time() }}">
@endpush

@section('content')
<div class="pedidos-shell">
    <h1 class="pedidos-title">
        <i class="fas fa-boxes-packing" aria-hidden="true"></i> Historial de Mis Pedidos
    </h1>

    <div class="pedidos-card">
        @if($pedidos->isEmpty())
            <div class="pedidos-empty">
                <i class="fas fa-box-open pedidos-empty__icon" aria-hidden="true"></i>
                <p class="pedidos-empty__text">Aún no has realizado pedidos en BIO-GEST.</p>
                <a href="{{ route('catalogo.index') }}" class="pedidos-empty__btn">Ir a la tienda</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="pedidos-table">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th class="is-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedidos as $pedido)
                            @php
                                $badgeClasses = [
                                    'Pendiente'  => 'pedido-badge--pendiente',
                                    'Procesando' => 'pedido-badge--procesando',
                                    'Completado' => 'pedido-badge--completado',
                                    'Entregado'  => 'pedido-badge--completado',
                                    'Cancelado'  => 'pedido-badge--cancelado',
                                ];
                                $badgeClass = $badgeClasses[$pedido->estado_pedido] ?? 'pedido-badge--default';
                            @endphp
                            <tr>
                                <td class="pedido-cell-num" data-label="Número">
                                    {{ $pedido->numero_pedido ?? 'PED-' . $pedido->id_pedido }}
                                </td>
                                <td class="pedido-cell-date" data-label="Fecha">
                                    {{ optional($pedido->fecha_pedido)->format('d/m/Y H:i') }}
                                </td>
                                <td class="pedido-cell-total" data-label="Total">
                                    ${{ number_format($pedido->total, 0, ',', '.') }}
                                </td>
                                <td data-label="Estado">
                                    <span class="pedido-badge {{ $badgeClass }}">
                                        {{ $pedido->estado_pedido }}
                                    </span>
                                </td>
                                <td class="pedido-cell-action" data-label="Acción">
                                    <a href="{{ route('cliente.pedidos.show', $pedido->id_pedido) }}" class="pedido-btn-detalle">
                                        Ver Detalle
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@if(session('pedido_creado'))
    @push('scripts')
    <script>
        try {
            localStorage.setItem('biogest_admin_sync', JSON.stringify({
                order: @json(session('pedido_creado')),
                timestamp: Date.now()
            }));
        } catch (error) {
            console.warn('No fue posible emitir la señal local de actualización del panel.', error);
        }
    </script>
    @endpush
@endif
