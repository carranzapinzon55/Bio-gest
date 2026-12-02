@extends('layouts.app')

@section('title', 'Catálogo de Productos | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/catologo_style.css') }}?v={{ file_exists(public_path('assets/css/catologo_style.css')) ? filemtime(public_path('assets/css/catologo_style.css')) : time() }}">
@endpush

@section('content')
@php
    $filtrosActivosCount = collect([
        request()->filled('categoria'),
        request()->filled('precio_min') || request()->filled('precio_max'),
        request()->filled('disponibilidad'),
        request()->filled('orden') && request('orden') !== 'recientes',
        request()->filled('q'),
    ])->filter()->count();
@endphp

<div class="catalogo-container">
    @if(isset($promocionesActivas) && $promocionesActivas->isNotEmpty())
        <div class="catalogo-promo-banner">
            <div class="catalogo-promo-banner__lead">
                <i class="fas fa-tags catalogo-promo-banner__icon" aria-hidden="true"></i>
                <div class="catalogo-promo-banner__copy">
                    <strong>Cupones de Descuento Disponibles:</strong>
                    <span class="catalogo-promo-banner__sub">Aplícalos al finalizar tu compra</span>
                </div>
            </div>
            <div class="catalogo-promo-coupons">
                @foreach($promocionesActivas as $promo)
                    <span class="catalogo-promo-chip">
                        {{ $promo->codigo_cupon }}:
                        <strong class="catalogo-promo-chip__discount">-{{ number_format($promo->descuento_porcentaje, 0) }}%</strong>
                        <small class="catalogo-promo-chip__date">(hasta {{ optional($promo->fecha_fin)->format('d/m/Y') }})</small>
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <div class="catalogo-header-bar">
        <div class="catalogo-header-bar__copy">
            <h2 class="catalogo-header-bar__title"><i class="fas fa-boxes" aria-hidden="true"></i> Catálogo de Alimento Vivo y Pie de Cría</h2>
            <p class="catalogo-header-bar__subtitle">Explora nuestra selección zootécnica de alta calidad nutricional</p>
        </div>
        <div class="catalogo-header-bar__count">
            Mostrando <strong>{{ $productos->count() }}</strong> {{ $productos->count() === 1 ? 'producto' : 'productos' }}
        </div>
    </div>

    <!-- Barra de Filtros y Ordenamiento Funcional (Acordeón en móvil <=768px, 2x2 en tablet) -->
    <div class="filter-bar" id="filterBar">
        <button type="button"
                class="filter-accordion-toggle"
                id="filterAccordionToggle"
                aria-expanded="false"
                aria-controls="filtroFormPanel">
            <span class="filter-accordion-toggle__label">
                <i class="fas fa-sliders-h" aria-hidden="true"></i>
                <span>Filtrar y ordenar</span>
                @if($filtrosActivosCount > 0)
                    <span class="filter-active-badge" aria-label="{{ $filtrosActivosCount }} filtros activos">{{ $filtrosActivosCount }}</span>
                @endif
            </span>
            <i class="fas fa-chevron-down filter-accordion-toggle__chevron" aria-hidden="true"></i>
        </button>

        <div class="filter-bar__panel" id="filtroFormPanel">
            <form action="{{ route('catalogo.index') }}" method="GET" id="filtroForm" class="filter-form-grid">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <!-- Filtro por Categoría -->
                <div class="filter-field">
                    <label for="filtroCategoria" class="filter-label">
                        <i class="fas fa-layer-group" aria-hidden="true"></i> Categoría
                    </label>
                    <select name="categoria" id="filtroCategoria" class="form-control">
                        <option value="">Todas las categorías</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id_categoria }}" {{ request('categoria') == $cat->id_categoria ? 'selected' : '' }}>
                                {{ $cat->nombre_categoria }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro por Rango de Precio -->
                <div class="filter-field">
                    <label class="filter-label" for="filtroPrecioMin">
                        <i class="fas fa-dollar-sign" aria-hidden="true"></i> Rango de Precio (COP)
                    </label>
                    <div class="filter-price-row">
                        <input type="number" id="filtroPrecioMin" name="precio_min" value="{{ request('precio_min') }}" placeholder="Mínimo" class="form-control" min="0" step="500">
                        <span class="filter-price-sep">-</span>
                        <input type="number" id="filtroPrecioMax" name="precio_max" value="{{ request('precio_max') }}" placeholder="Máximo" class="form-control" min="0" step="500" aria-label="Precio máximo">
                    </div>
                </div>

                <!-- Filtro por Disponibilidad -->
                <div class="filter-field">
                    <label for="filtroDisponibilidad" class="filter-label">
                        <i class="fas fa-warehouse" aria-hidden="true"></i> Disponibilidad
                    </label>
                    <select name="disponibilidad" id="filtroDisponibilidad" class="form-control">
                        <option value="">Cualquier estado</option>
                        <option value="en_stock" {{ request('disponibilidad') === 'en_stock' ? 'selected' : '' }}>En Stock</option>
                    </select>
                </div>

                <!-- Ordenamiento -->
                <div class="filter-field">
                    <label for="filtroOrden" class="filter-label">
                        <i class="fas fa-arrow-down-wide-short" aria-hidden="true"></i> Ordenar por
                    </label>
                    <select name="orden" id="filtroOrden" class="form-control">
                        <option value="recientes" {{ request('orden') === 'recientes' || !request('orden') ? 'selected' : '' }}>Más recientes</option>
                        <option value="precio_asc" {{ request('orden') === 'precio_asc' ? 'selected' : '' }}>Menor precio</option>
                        <option value="precio_desc" {{ request('orden') === 'precio_desc' ? 'selected' : '' }}>Mayor precio</option>
                        <option value="nombre_asc" {{ request('orden') === 'nombre_asc' ? 'selected' : '' }}>Nombre (A - Z)</option>
                    </select>
                </div>

                <!-- Botones de Acción de Filtros -->
                <div class="filter-actions">
                    <button type="submit" class="btn-action-comprar filter-actions__btn">
                        <i class="fas fa-filter" aria-hidden="true"></i> Filtrar
                    </button>
                    @if(request()->hasAny(['categoria', 'precio_min', 'precio_max', 'disponibilidad', 'orden', 'q']))
                        <a href="{{ route('catalogo.index') }}" class="btn-action-agregar filter-actions__btn" title="Limpiar todos los filtros">
                            <i class="fas fa-rotate-left" aria-hidden="true"></i> Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Rejilla de Productos con Tarjetas Interactivas y Doble Acción -->
    <div class="catalogo-products-grid">
        @forelse($productos as $producto)
            <div class="product-card" onclick="window.location.href='{{ url('/productos/' . $producto->id_producto) }}'">
                <div class="product-card__media">
                    <img src="{{ asset('assets/img/' . ($producto->imagen ?? 'Tenebrios_img.png')) }}"
                         alt="{{ $producto->nombre_producto }}"
                         loading="lazy"
                         decoding="async"
                         onerror="this.src='{{ asset('assets/img/Tenebrios_img.png') }}';">
                    @if($producto->stock <= 0)
                        <span class="product-card__badge-out">Agotado</span>
                    @endif
                </div>
                <div class="product-card__body">
                    <span class="product-card__category">
                        {{ optional($producto->categoria)->nombre_categoria ?? 'General' }}
                    </span>
                    <h3 class="product-card__title">
                        <a href="{{ url('/productos/' . $producto->id_producto) }}" onclick="event.stopPropagation();">
                            {{ $producto->nombre_producto }}
                        </a>
                    </h3>
                    <p class="product-card__desc">
                        {{ \Illuminate\Support\Str::limit($producto->descripcion, 85) }}
                    </p>
                    <div class="product-card__price-row">
                        <span class="product-card__price">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                        @if($producto->stock > 0)
                            <span class="product-card__stock">Stock: {{ $producto->stock }}</span>
                        @endif
                    </div>

                    <!-- Doble Acción de Compra (deteniendo propagación para no abrir detalle) -->
                    <div class="product-actions" onclick="event.stopPropagation();">
                        <!-- Botón 1: Comprar (agrega y redirige inmediatamente a /carrito) -->
                        <form action="{{ route('carrito.agregar') }}" method="POST" class="product-actions__form" onclick="event.stopPropagation();">
                            @csrf
                            <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn-action-comprar" {{ $producto->stock <= 0 ? 'disabled' : '' }} title="Comprar y ver carrito inmediatamente">
                                <i class="fas fa-bolt" aria-hidden="true"></i> Comprar
                            </button>
                        </form>

                        <!-- Botón 2: Agregar al carrito (fetch POST en segundo plano sin recargar ni redirigir) -->
                        <button type="button" class="btn-action-agregar" onclick="agregarAlCarritoAjax({{ $producto->id_producto }}, 1, event)" {{ $producto->stock <= 0 ? 'disabled' : '' }} title="Agregar al carrito en segundo plano">
                            <i class="fas fa-cart-plus" aria-hidden="true"></i> Agregar
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="catalogo-empty">
                <i class="fas fa-box-open catalogo-empty__icon" aria-hidden="true"></i>
                <p class="catalogo-empty__text">No se encontraron productos disponibles con los filtros seleccionados.</p>
                <a href="{{ route('catalogo.index') }}" class="btn-action-comprar catalogo-empty__btn">
                    Ver todos los productos
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBar = document.getElementById('filterBar');
        const filterToggle = document.getElementById('filterAccordionToggle');
        if (filterBar && filterToggle) {
            filterToggle.addEventListener('click', function () {
                const isOpen = filterBar.classList.toggle('is-open');
                filterToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }
    });

    function agregarAlCarritoAjax(idProducto, cantidad, event) {
        if (event) {
            event.stopPropagation();
        }

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('{{ route('carrito.agregar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                id_producto: idProducto,
                cantidad: cantidad || 1
            })
        })
        .then(async response => {
            const data = await response.json();
            if (response.ok && data.success) {
                // Actualizar contador del carrito en el header
                const countBadge = document.getElementById('cart-count');
                if (countBadge && typeof data.cart_count !== 'undefined') {
                    countBadge.textContent = data.cart_count;
                }
                // Mostrar notificación Toast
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
                window.showToast('Error de comunicación con el servidor.', 'error');
            }
        });
    }
</script>
@endpush
