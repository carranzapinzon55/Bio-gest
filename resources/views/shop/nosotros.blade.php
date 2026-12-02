@extends('layouts.app')

@section('title', '¿Quiénes Somos? | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/quienes_somos_style.css') }}?v={{ file_exists(public_path('assets/css/quienes_somos_style.css')) ? filemtime(public_path('assets/css/quienes_somos_style.css')) : time() }}">
@endpush

@section('content')
<div class="tg-page-shell">
    <h1 class="tg-page-heading">
        Acerca de Tenebrios Gold
    </h1>
    <p class="nosotros-intro">
        En <strong>Tenebrios Gold</strong> somos productores especializados en la cría zootécnica de <em>Tenebrio Molitor</em> (gusano de la harina), ofreciendo pie de cría selecto y alimento vivo de óptimo valor nutricional para aves, peces ornamentales, reptiles, anfibios y proyectos agropecuarios sustentables.
    </p>
    <div class="nosotros-grid">
        <div class="nosotros-card nosotros-card--gold">
            <h3 class="nosotros-card__title"><i class="fas fa-seedling" aria-hidden="true"></i> Nuestra Misión</h3>
            <p class="nosotros-card__text">Proveer biomasa viva de máxima digestibilidad, garantizando siempre frescura, bioseguridad y trazabilidad en cada envío nacional.</p>
        </div>
        <div class="nosotros-card nosotros-card--dark">
            <h3 class="nosotros-card__title"><i class="fas fa-award" aria-hidden="true"></i> Compromiso BIO-GEST</h3>
            <p class="nosotros-card__text">Acompañamiento zootécnico integral, capacitación en manejo de criaderos y soporte continuo a nuestros clientes.</p>
        </div>
    </div>
</div>
@endsection
