@extends('layouts.app')

@section('title', 'Calculadora de Alimento Vivo | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/calculadora_style.css') }}?v={{ file_exists(public_path('assets/css/calculadora_style.css')) ? filemtime(public_path('assets/css/calculadora_style.css')) : time() }}">
@endpush

@section('content')
<div class="tg-page-shell tg-page-shell--narrow">
    <div class="tg-surface-card tg-surface-card--gold-top calc-card">
        <h1 class="calc-title"><i class="fas fa-calculator" aria-hidden="true"></i> Calculadora de Alimento Vivo</h1>
        <p class="calc-subtitle">Calcula el requerimiento mensual de larvas de Tenebrio Molitor para tus animales y recibe el paquete recomendado.</p>

        <form id="calcForm" onsubmit="event.preventDefault(); calcularAlimento();">
            @csrf
            <div class="calc-field">
                <label for="especie" class="calc-label">Tipo de Animal / Proyecto:</label>
                <select id="especie" name="especie" class="calc-control" required>
                    <option value="reptil">Reptiles (Geckos, Pogonas, Tortugas acuáticas)</option>
                    <option value="ave">Aves (Canarios, Diamantes, Pollos de engorde / Finca)</option>
                    <option value="pez">Peces de estanque / Acuarios carnívoros</option>
                    <option value="erizo">Erizos africanos / Petauros</option>
                    <option value="criadero">Pie de cría intensivo / Granja de reproducción</option>
                </select>
            </div>

            <div class="calc-field">
                <label for="cantidad_animales" class="calc-label">Cantidad de Animales:</label>
                <input type="number" id="cantidad_animales" name="cantidad_animales" class="calc-control" value="2" min="1" max="5000" required>
            </div>

            <div class="calc-field calc-field--last">
                <label for="frecuencia_semanal" class="calc-label">Frecuencia de alimentación semanal (días por semana):</label>
                <input type="number" id="frecuencia_semanal" name="frecuencia_semanal" class="calc-control" value="3" min="1" max="7" required>
            </div>

            <button type="submit" class="calc-submit-btn">
                <i class="fas fa-chart-line" aria-hidden="true"></i> Calcular Consumo y Paquete
            </button>
        </form>

        <div id="resultadoCalc" class="calc-result" aria-live="polite">
            <h3 class="calc-result__title">Resultado del Cálculo</h3>
            <p id="consumoText" class="calc-result__consumo"></p>
            <div id="paqueteRecomendado" class="calc-package-card"></div>
            <p id="consejoText" class="calc-result__advice"><i class="fas fa-info-circle" aria-hidden="true"></i> </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
function calcularAlimento() {
    const data = {
        _token: '{{ csrf_token() }}',
        especie: document.getElementById('especie').value,
        cantidad_animales: parseInt(document.getElementById('cantidad_animales').value, 10),
        frecuencia_semanal: parseInt(document.getElementById('frecuencia_semanal').value, 10),
    };

    fetch('{{ route("calculadora.calcular") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            document.getElementById('resultadoCalc').style.display = 'block';
            document.getElementById('consumoText').innerText = `Tu consumo mensual estimado es de ${res.consumo_mensual.toLocaleString()} larvas al mes.`;
            if (res.producto_recomendado) {
                document.getElementById('paqueteRecomendado').innerHTML = `
                    <h4 class="calc-package-card__title">Paquete Sugerido: ${res.producto_recomendado.nombre_producto}</h4>
                    <p class="calc-package-card__desc">${res.producto_recomendado.descripcion}</p>
                    <div class="calc-package-card__price">$${parseFloat(res.producto_recomendado.precio).toLocaleString()} COP</div>
                    <a href="{{ url('catalogo/producto') }}/${res.producto_recomendado.id_producto}" class="calc-package-card__btn">Ver Detalle del Paquete</a>
                `;
            }
            document.getElementById('consejoText').innerHTML = `<i class="fas fa-snowflake" aria-hidden="true"></i> ${res.consejo_conservacion}`;
        }
    });
}
</script>
@endpush
@endsection
