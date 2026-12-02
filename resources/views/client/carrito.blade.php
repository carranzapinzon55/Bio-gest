@extends('layouts.app')

@section('title', 'Carrito de Compras | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/carrito_style.css') }}?v={{ file_exists(public_path('assets/css/carrito_style.css')) ? filemtime(public_path('assets/css/carrito_style.css')) : time() }}">
@endpush

@section('content')
<div class="carrito-container">
    <h1 class="carrito-title">
        <i class="fas fa-shopping-cart" aria-hidden="true"></i> Tu Carrito de Compras
    </h1>

    @if(session('success'))
        <div class="carrito-alert carrito-alert--success" role="status">
            <i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="carrito-alert carrito-alert--error" role="alert">
            <i class="fas fa-exclamation-circle" aria-hidden="true"></i> {{ session('error') }}
        </div>
    @endif

    @if(empty($carrito))
        <div class="carrito-empty">
            <i class="fas fa-shopping-basket carrito-empty__icon" aria-hidden="true"></i>
            <h2 class="carrito-empty__title">Tu carrito está vacío</h2>
            <p class="carrito-empty__text">Aún no has agregado paquetes de larvas o pie de cría.</p>
            <a href="{{ route('catalogo.index') }}" class="carrito-empty__btn">
                <i class="fas fa-store" aria-hidden="true"></i> Explorar Catálogo
            </a>
        </div>
    @else
        <div class="carrito-layout">
            <!-- Lista de Productos en el Carrito -->
            <div class="carrito-items-card">
                <table class="carrito-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="is-center">Precio</th>
                            <th class="is-center">Cantidad</th>
                            <th class="is-right">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carrito as $id => $item)
                            @php
                                $itemSubtotal = $item['precio'] * $item['cantidad'];
                            @endphp
                            <tr>
                                <td class="carrito-cell-product">
                                    {{ $item['nombre_producto'] }}
                                </td>
                                <td class="carrito-cell-price" data-label="Precio unitario">
                                    ${{ number_format($item['precio'], 0, ',', '.') }}
                                </td>
                                <td class="carrito-cell-qty" data-label="Cantidad">
                                    <form action="{{ route('carrito.actualizar', $id) }}" method="POST" class="carrito-qty-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="carrito-qty-input" aria-label="Cantidad de {{ $item['nombre_producto'] }}">
                                        <button type="submit" class="carrito-qty-btn" title="Actualizar" aria-label="Actualizar cantidad">
                                            <i class="fas fa-sync-alt" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="carrito-cell-subtotal" data-label="Subtotal">
                                    ${{ number_format($itemSubtotal, 0, ',', '.') }}
                                </td>
                                <td class="carrito-cell-remove">
                                    <form action="{{ route('carrito.eliminar', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="carrito-remove-btn" title="Eliminar" aria-label="Eliminar {{ $item['nombre_producto'] }}">
                                            <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Resumen de Compra -->
            <aside class="carrito-summary-card" id="carritoResumenCard">
                <h3 class="carrito-summary-title">Resumen</h3>

                <div class="carrito-summary-row">
                    <span>Subtotal:</span>
                    <strong>${{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>

                <!-- Bloque de Cupón Promocional -->
                <div class="carrito-coupon-box">
                    <form action="{{ route('carrito.cupon.aplicar') }}" method="POST" class="carrito-coupon-form">
                        @csrf
                        <input type="text" name="codigo_cupon" value="{{ $cuponAplicado['codigo'] ?? '' }}" placeholder="Código de cupón" class="carrito-coupon-input" aria-label="Código de cupón">
                        <button type="submit" class="carrito-coupon-apply-btn">
                            Aplicar
                        </button>
                    </form>

                    @if(!empty($cuponAplicado))
                        <div class="carrito-coupon-applied">
                            <div>
                                <i class="fas fa-tag" aria-hidden="true"></i> <strong>{{ $cuponAplicado['nombre'] ?? $cuponAplicado['codigo'] }}</strong>
                                <span class="carrito-coupon-applied__pct">(-{{ number_format($cuponAplicado['porcentaje'], 0) }}%)</span>
                            </div>
                            <form action="{{ route('carrito.cupon.quitar') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="carrito-coupon-remove-btn">
                                    Quitar
                                </button>
                            </form>
                        </div>
                    @elseif(isset($promocionesDisponibles) && $promocionesDisponibles->isNotEmpty())
                        <div class="carrito-promos-list">
                            <strong>Promociones disponibles:</strong>
                            <div class="carrito-promos-chips">
                                @foreach($promocionesDisponibles as $promoDisp)
                                    <form action="{{ route('carrito.cupon.aplicar') }}" method="POST" class="carrito-promo-chip-form">
                                        @csrf
                                        <input type="hidden" name="codigo_cupon" value="{{ $promoDisp->codigo_cupon }}">
                                        <button type="submit" class="carrito-promo-chip-btn" title="Click para aplicar: {{ $promoDisp->nombre_comercial }}">
                                            {{ $promoDisp->nombre_comercial }} ({{ number_format($promoDisp->descuento_porcentaje, 0) }}% OFF)
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                @if(!empty($descuentoMonto) && $descuentoMonto > 0)
                    <div class="carrito-summary-row carrito-summary-row--discount">
                        <span>Descuento ({{ $cuponAplicado['nombre'] ?? $cuponAplicado['codigo'] }}):</span>
                        <span>-${{ number_format($descuentoMonto, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="carrito-summary-row">
                    <span>Envío:</span>
                    <span>
                        @if($costoEnvio === 0.0 || $costoEnvio === 0)
                            <strong class="carrito-shipping-free">¡GRATIS!</strong>
                        @else
                            ${{ number_format($costoEnvio, 0, ',', '.') }}
                        @endif
                    </span>
                </div>

                <div class="carrito-summary-total">
                    <span>Total:</span>
                    <span>${{ number_format($total, 0, ',', '.') }} COP</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="carrito-checkout-cta">
                    <i class="fas fa-credit-card" aria-hidden="true"></i> Finalizar Compra
                </a>
            </aside>
        </div>

        <!-- Barra fija inferior en móvil para pago rápido -->
        <div class="carrito-mobile-bar" aria-label="Resumen rápido de compra">
            <div class="carrito-mobile-bar__total">
                <span class="carrito-mobile-bar__label">Total a pagar</span>
                <span class="carrito-mobile-bar__amount">${{ number_format($total, 0, ',', '.') }} COP</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="carrito-mobile-bar__cta">
                <i class="fas fa-credit-card" aria-hidden="true"></i> Finalizar Compra
            </a>
        </div>
    @endif
</div>
@endsection
