@extends('layouts.app')

@section('title', $producto->nombre_producto . ' | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/detalle_producto_style.css') }}?v={{ file_exists(public_path('assets/css/detalle_producto_style.css')) ? filemtime(public_path('assets/css/detalle_producto_style.css')) : time() }}">
@endpush

@section('content')
<div class="detalle-wrapper">
    <div class="detalle-card">
        <!-- Imagen del Producto -->
        <div class="detalle-media">
            <img src="{{ asset('assets/img/' . ($producto->imagen ?? 'Tenebrios_img.png')) }}"
                 alt="{{ $producto->nombre_producto }}"
                 class="detalle-media__img"
                 loading="eager"
                 fetchpriority="high"
                 decoding="async"
                 onerror="this.src='{{ asset('assets/img/Tenebrios_img.png') }}';">
        </div>

        <!-- Información y Compra -->
        <div class="detalle-info">
            <span class="detalle-categoria">{{ optional($producto->categoria)->nombre_categoria }}</span>
            <h1 class="detalle-titulo">{{ $producto->nombre_producto }}</h1>

            <div class="detalle-precio">
                <span>${{ number_format($producto->precio, 0, ',', '.') }}</span>
                <span class="detalle-precio__iva">COP (IVA incluido)</span>
            </div>

            <p class="detalle-descripcion">
                {{ $producto->descripcion }}
            </p>

            @if($producto->beneficios)
                <div class="detalle-callout detalle-callout--beneficios">
                    <strong><i class="fas fa-star" aria-hidden="true"></i> Beneficios:</strong> {{ $producto->beneficios }}
                </div>
            @endif

            @if($producto->instrucciones_conservacion)
                <div class="detalle-callout detalle-callout--conservacion">
                    <strong><i class="fas fa-snowflake" aria-hidden="true"></i> Conservación:</strong> {{ $producto->instrucciones_conservacion }}
                </div>
            @endif

            <!-- Formulario con Doble Acción de Compra -->
            <form action="{{ route('carrito.agregar') }}" method="POST" id="formComprarDetalle" class="detalle-form">
                @csrf
                <input type="hidden" name="id_producto" id="detalleIdProducto" value="{{ $producto->id_producto }}">

                <div class="detalle-cantidad-row">
                    <label for="cantidad" class="detalle-cantidad-label">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="{{ $producto->stock }}" class="detalle-cantidad-input" {{ $producto->stock <= 0 ? 'disabled' : '' }}>
                    <span class="detalle-stock-label">({{ $producto->stock }} disponibles)</span>
                </div>

                <div class="detalle-acciones">
                    <!-- Botón 1: Comprar (agrega al carrito y redirige inmediatamente a /carrito) -->
                    <button type="submit" class="btn-comprar-detalle" {{ $producto->stock <= 0 ? 'disabled' : '' }} title="Comprar y ver el carrito inmediatamente">
                        <i class="fas fa-bolt" aria-hidden="true"></i> Comprar
                    </button>

                    <!-- Botón 2: Agregar al carrito (fetch POST en segundo plano) -->
                    <button type="button" class="btn-agregar-detalle" onclick="agregarDetalleAjax()" {{ $producto->stock <= 0 ? 'disabled' : '' }} title="Agregar al carrito sin salir de la página">
                        <i class="fas fa-cart-plus" aria-hidden="true"></i> Agregar al Carrito
                    </button>

                    <a href="{{ route('catalogo.index') }}" class="btn-volver-detalle" title="Volver al catálogo" aria-label="Volver al catálogo">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function agregarDetalleAjax() {
        const idProducto = document.getElementById('detalleIdProducto')?.value;
        const inputCantidad = document.getElementById('cantidad');
        const cantidad = inputCantidad ? parseInt(inputCantidad.value, 10) || 1 : 1;
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (!idProducto) return;

        fetch('{{ route('carrito.agregar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                id_producto: parseInt(idProducto, 10),
                cantidad: cantidad
            })
        })
        .then(async response => {
            const data = await response.json();
            if (response.ok && data.success) {
                const countBadge = document.getElementById('cart-count');
                if (countBadge && typeof data.cart_count !== 'undefined') {
                    countBadge.textContent = data.cart_count;
                }
                if (typeof window.showToast === 'function') {
                    window.showToast(data.message || 'Producto agregado al carrito con éxito.', 'success');
                }
            } else {
                if (typeof window.showToast === 'function') {
                    window.showToast(data.message || 'No se pudo agregar el producto.', 'error');
                }
            }
        })
        .catch(err => {
            console.error('Error al agregar al carrito:', err);
            if (typeof window.showToast === 'function') {
                window.showToast('Error de conexión con el servidor.', 'error');
            }
        });
    }
</script>
@endpush
