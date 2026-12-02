@extends('layouts.app')

@section('title', 'Finalizar Compra | Tenebrios Gold')
@section('ocultar_alertas_globales', true)

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/checkout_style.css') }}?v={{ file_exists(public_path('assets/css/checkout_style.css')) ? filemtime(public_path('assets/css/checkout_style.css')) : time() }}">
@endpush

@section('content')
<div class="checkout-container">
    <h1 class="checkout-title">
        <i class="fas fa-cash-register" aria-hidden="true"></i> Finalizar Compra
    </h1>

    @if(session('success'))
        <div class="checkout-alert checkout-alert--success" role="status">
            <i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="checkout-alert checkout-alert--info" role="status">
            <i class="fas fa-info-circle" aria-hidden="true"></i> {{ session('info') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="checkout-alert checkout-alert--warning" role="status">
            <i class="fas fa-exclamation-triangle" aria-hidden="true"></i> {{ session('warning') }}
        </div>
    @endif

    @if(session('error'))
        <div class="checkout-alert checkout-alert--error" role="alert">
            <i class="fas fa-exclamation-circle" aria-hidden="true"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="checkout-alert checkout-alert--error checkout-alert--list" role="alert">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-layout">
        <!-- Formulario de Entrega y Pago -->
        <div class="checkout-card">
            <h3 class="checkout-card__title">Datos de Entrega y Pago</h3>

            <form action="{{ route('checkout.procesar') }}" method="POST" id="checkoutForm">
                @csrf

                <!-- Selector de Direcciones Guardadas -->
                @if($direcciones->isNotEmpty())
                    <div class="checkout-saved-box">
                        <label for="select_direccion_guardada" class="checkout-saved-label">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i> Mis Direcciones Guardadas:
                        </label>
                        <select id="select_direccion_guardada" class="checkout-select">
                            <option value="">-- Ingresar nueva dirección o seleccionar guardada --</option>
                            @foreach($direcciones as $dir)
                                <option value="{{ $dir->id_direccion }}"
                                        data-direccion="{{ $dir->direccion }}"
                                        data-ciudad="{{ $dir->ciudad }}"
                                        {{ $dir->es_principal ? 'selected' : '' }}>
                                    {{ $dir->nombre_ubicacion ? $dir->nombre_ubicacion . ': ' : '' }}{{ $dir->direccion }} ({{ $dir->ciudad }}) {{ $dir->es_principal ? '★ Principal' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="id_direccion" id="input_id_direccion" value="{{ optional($direcciones->firstWhere('es_principal', true) ?? $direcciones->first())->id_direccion }}">
                    </div>
                @endif

                <div class="checkout-field">
                    <label for="direccion_entrega" class="checkout-label">Dirección Completa de Entrega *</label>
                    <input type="text" name="direccion_entrega" id="direccion_entrega" minlength="8" maxlength="255" required
                           value="{{ old('direccion_entrega', optional($direcciones->firstWhere('es_principal', true) ?? $direcciones->first())->direccion) }}"
                           placeholder="Ej. Calle 123 # 45 - 67, Apto 301"
                           class="checkout-input">
                    <small class="checkout-hint">Incluye vía colombiana (Calle/Cll, Carrera/Cra, Avenida/Av, Transversal/Tv, Diagonal/Dg, Manzana/Mz, Vereda o Finca) y numeración.</small>
                </div>

                <div class="checkout-row-doble">
                    <div class="checkout-field">
                        <label for="ciudad_entrega" class="checkout-label">Ciudad *</label>
                        <input type="text" name="ciudad_entrega" id="ciudad_entrega" required
                               value="{{ old('ciudad_entrega', optional($direcciones->firstWhere('es_principal', true) ?? $direcciones->first())->ciudad ?? 'Bogotá') }}"
                               placeholder="Ej. Bogotá, Medellín, Cali..."
                               class="checkout-input">
                    </div>
                    <div class="checkout-field">
                        <label for="telefono_contacto" class="checkout-label">Teléfono de Contacto *</label>
                        <input type="text" name="telefono_contacto" id="telefono_contacto" required
                               value="{{ old('telefono_contacto', auth()->user()->telefono) }}"
                               placeholder="Ej. 3101234567"
                               class="checkout-input">
                    </div>
                </div>

                <div class="checkout-payment-group">
                    <label class="checkout-label">Método de Pago *</label>
                    <div class="checkout-payment-list">
                        <label class="checkout-payment-option">
                            <input type="radio" name="metodo_pago" value="Contraentrega" checked>
                            <span><strong>Pago Contraentrega</strong> (Pagas en efectivo al recibir tu pedido)</span>
                        </label>
                        <label class="checkout-payment-option">
                            <input type="radio" name="metodo_pago" value="Transferencia Bancaria" {{ old('metodo_pago') === 'Transferencia Bancaria' ? 'checked' : '' }}>
                            <span><strong>Transferencia Bancaria / Nequi / Daviplata</strong> (Confirmación vía WhatsApp)</span>
                        </label>
                        <label class="checkout-payment-option">
                            <input type="radio" name="metodo_pago" value="PSE" {{ old('metodo_pago') === 'PSE' ? 'checked' : '' }}>
                            <span><strong>PSE / Débito en Línea</strong></span>
                        </label>
                    </div>
                </div>

                <input type="hidden" name="codigo_cupon" value="{{ $cuponAplicado['codigo'] ?? '' }}">

                <button type="submit" class="checkout-submit-btn">
                    <i class="fas fa-lock" aria-hidden="true"></i> Confirmar y Realizar Pedido
                </button>
            </form>
        </div>

        <!-- Resumen del Pedido y Cupón Promocional -->
        <aside class="checkout-card checkout-card--summary" id="checkoutSummaryCard">
            <h3 class="checkout-card__title checkout-card__title--desktop">Resumen del Pedido</h3>

            <button type="button"
                    class="checkout-summary-toggle"
                    id="checkoutSummaryToggle"
                    aria-expanded="true"
                    aria-controls="checkoutSummaryBody">
                <span><i class="fas fa-receipt" aria-hidden="true"></i> Resumen del Pedido</span>
                <span class="checkout-summary-toggle__meta">
                    <span>${{ number_format($total, 0, ',', '.') }} COP</span>
                    <i class="fas fa-chevron-down checkout-summary-toggle__chevron" aria-hidden="true"></i>
                </span>
            </button>

            <div class="checkout-summary-body" id="checkoutSummaryBody">
                <div class="checkout-items-list">
                    @foreach($carrito as $item)
                        <div class="checkout-item-row">
                            <span>{{ $item['nombre_producto'] }} (x{{ $item['cantidad'] }})</span>
                            <span class="checkout-item-row__price">${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Bloque de Cupones de Promoción -->
                <div class="checkout-coupon-box">
                    <form action="{{ route('checkout.index') }}" method="GET" class="checkout-coupon-form">
                        <input type="text" name="cupon" value="{{ $cuponAplicado['codigo'] ?? '' }}" placeholder="Código de cupón" class="checkout-coupon-input" aria-label="Código de cupón">
                        <button type="submit" class="checkout-coupon-btn">
                            Aplicar
                        </button>
                    </form>

                    @if(!empty($cuponAplicado))
                        <div class="checkout-coupon-applied">
                            <div>
                                <i class="fas fa-tag" aria-hidden="true"></i> <strong>{{ $cuponAplicado['nombre'] ?? $cuponAplicado['codigo'] }}</strong>
                                <span class="checkout-coupon-applied__pct">(-{{ number_format($cuponAplicado['porcentaje'], 0) }}%)</span>
                            </div>
                            <a href="{{ route('checkout.index', ['quitar_cupon' => 1]) }}" class="checkout-coupon-remove">Quitar</a>
                        </div>
                    @elseif(isset($promocionesActivas) && $promocionesActivas->isNotEmpty())
                        <div class="checkout-promos-list">
                            <strong>Promociones activas disponibles:</strong>
                            <div class="checkout-promos-chips">
                                @foreach($promocionesActivas as $pa)
                                    <a href="{{ route('checkout.index', ['cupon' => $pa->codigo_cupon]) }}" class="checkout-promo-chip" title="Aplicar {{ $pa->nombre_comercial }}">
                                        {{ $pa->nombre_comercial }} ({{ number_format($pa->descuento_porcentaje, 0) }}% OFF)
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="checkout-totals">
                    <div class="checkout-totals-row">
                        <span>Subtotal:</span>
                        <span>${{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if(!empty($descuentoMonto) && $descuentoMonto > 0)
                        <div class="checkout-totals-row checkout-totals-row--discount">
                            <span>Descuento ({{ $cuponAplicado['nombre'] ?? $cuponAplicado['codigo'] }}):</span>
                            <span>-${{ number_format($descuentoMonto, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="checkout-totals-row">
                        <span>Costo de Envío:</span>
                        <span>
                            @if($costoEnvio == 0)
                                <strong class="checkout-shipping-free">GRATIS</strong>
                            @else
                                ${{ number_format($costoEnvio, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>

                    <div class="checkout-total-final">
                        <span>Total:</span>
                        <span>${{ number_format($total, 0, ',', '.') }} COP</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const summaryCard = document.getElementById('checkoutSummaryCard');
    const summaryToggle = document.getElementById('checkoutSummaryToggle');
    if (summaryCard && summaryToggle) {
        summaryToggle.addEventListener('click', function () {
            const collapsed = summaryCard.classList.toggle('is-collapsed');
            summaryToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        });
    }

    const selectDir = document.getElementById('select_direccion_guardada');
    const inputDir = document.getElementById('direccion_entrega');
    const inputCiudad = document.getElementById('ciudad_entrega');
    const inputIdDir = document.getElementById('input_id_direccion');

    const checkoutForm = document.getElementById('checkoutForm');
    const regexDireccion = /^(?=.*\b(?:calle|cll|cl|carrera|cra|cr|kr|avenida|av|ac|ak|transversal|tv|trv|diagonal|dg|diag|manzana|mz|vereda|vda|finca|kil[oó]metro|km|autopista|circular)\b)(?=.*\d)(?!.*([a-zA-ZáéíóúüñÁÉÍÓÚÜÑ])\1{3,})[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9\s#°º.,\-\/]+$/i;

    function validarDireccionEntrega() {
        if (!inputDir) return true;
        const val = inputDir.value.trim();
        let msg = '';
        if (val.length < 8) {
            msg = 'La dirección de entrega debe tener al menos 8 caracteres.';
        } else if (!regexDireccion.test(val)) {
            msg = 'Ingresa una nomenclatura vial válida en Colombia (ej. Calle, Carrera, Avenida, Transversal, Diagonal, Manzana, Vereda o Finca con su numeración).';
        }
        inputDir.setCustomValidity(msg);
        return msg === '';
    }

    if (inputDir) {
        inputDir.addEventListener('input', validarDireccionEntrega);
    }
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (e) {
            if (!validarDireccionEntrega()) {
                e.preventDefault();
                inputDir.reportValidity();
            }
        });
    }

    if (selectDir) {
        selectDir.addEventListener('change', function () {
            const opt = selectDir.options[selectDir.selectedIndex];
            if (opt && opt.value) {
                if (inputDir) {
                    inputDir.value = opt.getAttribute('data-direccion') || '';
                    validarDireccionEntrega();
                }
                if (inputCiudad) inputCiudad.value = opt.getAttribute('data-ciudad') || '';
                if (inputIdDir) inputIdDir.value = opt.value;
            } else {
                if (inputIdDir) inputIdDir.value = '';
            }
        });
    }
});
</script>
@endpush
