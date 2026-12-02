@extends('layouts.app')

@section('title', 'Envíos y Garantías | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/envios_style.css') }}?v={{ file_exists(public_path('assets/css/envios_style.css')) ? filemtime(public_path('assets/css/envios_style.css')) : time() }}">
@endpush

@section('content')
<div class="tg-page-shell">
    <h1 class="tg-page-heading">
        <i class="fas fa-truck-fast" aria-hidden="true"></i> Políticas de Envío y Garantías
    </h1>

    <div class="envios-cards">
        <section class="envios-card">
            <h3 class="envios-card__title">Garantía 100% de Llegada Viva</h3>
            <p class="envios-card__text">Todos nuestros paquetes viajan en contenedores térmicos ventilados con sustrato alimenticio de salvado. Garantizamos la llegada de larvas vivas a todo el territorio nacional.</p>
        </section>

        <section class="envios-card">
            <h3 class="envios-card__title">Envío Gratuito</h3>
            <p class="envios-card__text">A partir del <strong>Paquete Recomendado (2.000 larvas en adelante)</strong> o compras iguales o superiores a <strong>$122.900 COP</strong>, el costo de flete es completamente asumido por Tenebrios Gold.</p>
        </section>

        <section class="envios-card">
            <h3 class="envios-card__title">Reembolsos y Reposiciones</h3>
            <p class="envios-card__text">En caso de incidencias en el transporte, solicita la reposición dentro de las 24 horas posteriores a la recepción enviando un video del desempaque a nuestras líneas de atención.</p>
        </section>
    </div>
</div>
@endsection
