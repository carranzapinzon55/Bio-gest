@extends('layouts.app')

@section('title', 'Tenebrios Gold | Venta de Larvas y Pie de Cría Tenebrio Molitor')

@section('content')
    <!-- CARRUSEL 1 - Principal -->
    <section class="carousel-container main-carousel" id="carousel1">
        <div class="carousel-track">
            <div class="carousel-slide active">
                <div class="banner-content logo-banner">
                    <img src="{{ asset('assets/img/LOGO PNG.png') }}"
                         alt="Tenebrios Gold Logo"
                         width="400"
                         height="400"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async">
                </div>
            </div>
            <div class="carousel-slide">
                <div class="placeholder-box banner">
                    <img src="{{ asset('assets/img/Tenebrios_img.png') }}"
                         alt="Larvas de Tenebrio Molitor"
                         width="800"
                         height="450"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
            <div class="carousel-slide">
                <div class="placeholder-box banner">
                    <img src="{{ asset('assets/img/Dubias_img.png') }}"
                         alt="Alimento Vivo para Reptiles y Aves"
                         width="800"
                         height="450"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
        </div>
        <button type="button" class="carousel-btn prev" aria-label="Diapositiva anterior"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button" class="carousel-btn next" aria-label="Diapositiva siguiente"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
        <div class="carousel-dots">
            <span class="dot active" role="button" tabindex="0" aria-label="Ir a diapositiva 1"></span>
            <span class="dot" role="button" tabindex="0" aria-label="Ir a diapositiva 2"></span>
            <span class="dot" role="button" tabindex="0" aria-label="Ir a diapositiva 3"></span>
        </div>
    </section>

    <!-- CARACTERÍSTICAS Y GARANTÍAS -->
    <section class="features">
        <div class="feature-card">
            <i class="fas fa-leaf" aria-hidden="true"></i>
            <p>Pie de cría y larvas<br>100% vivas y frescas</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-truck" aria-hidden="true"></i>
            <p>Envíos acondicionados<br>con garantía de llegada viva</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-snowflake" aria-hidden="true"></i>
            <p>Hibernación en nevera<br>hasta por 2.5 meses</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-shield-alt" aria-hidden="true"></i>
            <p>Política de reembolso<br>ante mortalidad en transporte</p>
        </div>
    </section>

    <!-- CARRUSEL 2 - Secundario -->
    <section class="carousel-container secondary-carousel" id="carousel2">
        <div class="carousel-track">
            <div class="carousel-slide active">
                <div class="placeholder-box banner">
                    <img src="{{ asset('assets/img/oferta_2.jfif') }}"
                         alt="Ofertas Tenebrios Gold"
                         width="1100"
                         height="614"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
            <div class="carousel-slide">
                <div class="placeholder-box banner">
                    <img src="{{ asset('assets/img/oferta_1.jfif') }}"
                         alt="Ofertas Tenebrios Gold"
                         width="1100"
                         height="467"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
            <div class="carousel-slide">
                <div class="placeholder-box banner">
                    <img src="{{ asset('assets/img/oferta_3.jfif') }}"
                         alt="Ofertas Tenebrios Gold"
                         width="1100"
                         height="614"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
        </div>
        <button type="button" class="carousel-btn prev" aria-label="Diapositiva anterior"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button" class="carousel-btn next" aria-label="Diapositiva siguiente"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
        <div class="carousel-dots">
            <span class="dot active" role="button" tabindex="0" aria-label="Ir a oferta 1"></span>
            <span class="dot" role="button" tabindex="0" aria-label="Ir a oferta 2"></span>
            <span class="dot" role="button" tabindex="0" aria-label="Ir a oferta 3"></span>
        </div>
    </section>

    <!-- PRODUCTOS DESTACADOS DESDE BASE DE DATOS -->
    @if(isset($promocionesActivas) && $promocionesActivas->isNotEmpty())
    <section class="promo-banner-section">
        <div class="promo-banner-card">
            <div class="promo-banner-layout">
                <div class="promo-banner-copy">
                    <span class="promo-banner-badge">
                        <i class="fas fa-tags" aria-hidden="true"></i> Promociones y Cupones Activos
                    </span>
                    <h3>¡Aprovecha nuestros descuentos oficiales en tu compra!</h3>
                    <p>Usa cualquiera de estos códigos al finalizar tu pedido en el Checkout:</p>
                </div>
                <div class="promo-coupons-list">
                    @foreach($promocionesActivas as $promo)
                        <div class="promo-coupon-item">
                            <div class="promo-coupon-code">
                                <i class="fas fa-ticket-alt" aria-hidden="true"></i> {{ $promo->codigo_cupon }}
                            </div>
                            <div class="promo-coupon-discount">
                                {{ number_format($promo->descuento_porcentaje, 0) }}% DE DESCUENTO
                            </div>
                            <div class="promo-coupon-expiry">
                                Válido hasta {{ optional($promo->fecha_fin)->format('d/m/Y') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <section class="categories">
        <h2>Nuestros Paquetes Destacados</h2>
        <div class="featured-products-grid">
            @forelse($productosDestacados as $producto)
                <div class="cat-card featured-card">
                    <div class="featured-card__body">
                        <img src="{{ asset('assets/img/' . ($producto->imagen ?? 'Tenebrios_img.png')) }}"
                             alt="{{ $producto->nombre_producto }}"
                             class="cat-img"
                             width="800"
                             height="450"
                             loading="lazy"
                             decoding="async"
                             onerror="this.src='{{ asset('assets/img/Tenebrios_img.png') }}'">
                        <h3>{{ $producto->nombre_producto }}</h3>
                        <p class="featured-card__desc">
                            {{ \Illuminate\Support\Str::limit($producto->descripcion, 85) }}
                        </p>
                    </div>
                    <div class="featured-card__footer">
                        <p class="featured-card__price">
                            ${{ number_format($producto->precio, 0, ',', '.') }}
                        </p>
                        <a href="{{ route('catalogo.show', $producto->id_producto) }}" class="featured-card__btn">
                            Ver detalle
                        </a>
                    </div>
                </div>
            @empty
                <p class="featured-empty">No hay productos activos en este momento.</p>
            @endforelse
        </div>
    </section>

    <!-- CATEGORÍAS POPULARES -->
    <section class="categories">
        <h2>Categorías populares</h2>
        <div class="categories-grid">
            <a href="{{ route('catalogo.index') }}" class="cat-card">
                <img src="{{ asset('assets/img/Tenebrios_img.png') }}" alt="Tenebrios" class="cat-img" width="800" height="450" loading="lazy" decoding="async">
                <h3>Tenebrios (Larvas y Semilla)</h3>
            </a>
            <a href="{{ route('catalogo.index') }}" class="cat-card">
                <img src="{{ asset('assets/img/Zophobas_img.png') }}" alt="Zophobas" class="cat-img" width="800" height="450" loading="lazy" decoding="async">
                <h3>Zophobas</h3>
            </a>
            <a href="{{ route('catalogo.index') }}" class="cat-card">
                <img src="{{ asset('assets/img/Dubias_img.png') }}" alt="Cucarachas Dubia" class="cat-img" width="800" height="450" loading="lazy" decoding="async">
                <h3>Cucarachas Dubia</h3>
            </a>
            <a href="{{ route('catalogo.index') }}" class="cat-card">
                <img src="{{ asset('assets/img/Combos_img.png') }}" alt="Combo alimentos" class="cat-img" width="800" height="450" loading="lazy" decoding="async">
                <h3>Kits y Combos de Cría</h3>
            </a>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter">
        <div class="news-left">
            <div class="placeholder-box small-square">
                <img src="{{ asset('assets/img/pro.jfif') }}" alt="Vuélvete pro" width="600" height="573" loading="lazy" decoding="async">
            </div>
            <div class="news-text">
                <h3>Recibe novedades y promociones</h3>
                <p>Suscríbete para recibir ofertas exclusivas y guías de cuidado</p>
            </div>
        </div>
        <div class="news-form">
            <input type="email" placeholder="Tu correo electrónico" aria-label="Correo electrónico para novedades">
            <button type="button">Suscribirme</button>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/index_script.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            ['carousel1', 'carousel2'].forEach((id) => {
                const carousel = document.getElementById(id);
                if (!carousel) return;
                const track = carousel.querySelector('.carousel-track');
                const prevBtn = carousel.querySelector('.prev');
                const nextBtn = carousel.querySelector('.next');
                if (!track || !prevBtn || !nextBtn) return;

                let touchStartX = 0;
                let touchStartY = 0;
                let touchEndX = 0;
                let touchEndY = 0;
                let tracking = false;

                track.addEventListener('touchstart', (e) => {
                    if (e.touches.length !== 1) return;
                    tracking = true;
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                    touchEndX = touchStartX;
                    touchEndY = touchStartY;
                }, { passive: true });

                track.addEventListener('touchmove', (e) => {
                    if (!tracking || e.touches.length !== 1) return;
                    touchEndX = e.touches[0].clientX;
                    touchEndY = e.touches[0].clientY;
                }, { passive: true });

                const handleSwipeEnd = () => {
                    if (!tracking) return;
                    tracking = false;
                    const dx = touchEndX - touchStartX;
                    const dy = touchEndY - touchStartY;
                    if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy) * 1.15) {
                        if (dx < 0) {
                            nextBtn.click();
                        } else {
                            prevBtn.click();
                        }
                    }
                };

                track.addEventListener('touchend', handleSwipeEnd, { passive: true });
                track.addEventListener('touchcancel', () => { tracking = false; }, { passive: true });

                carousel.querySelectorAll('.dot').forEach((dot) => {
                    dot.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            dot.click();
                        }
                    });
                });
            });
        });
    </script>
@endpush
