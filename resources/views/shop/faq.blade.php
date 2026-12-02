@extends('layouts.app')

@section('title', 'Preguntas Frecuentes | Tenebrios Gold')

@section('content')
<div class="tg-page-shell">
    <h1 class="tg-page-heading">
        <i class="fas fa-question-circle" aria-hidden="true"></i> Preguntas Frecuentes
    </h1>

    <!-- Buscador / Asistente Rápido conectado a GET /api/chatbot-faq -->
    <section class="faq-assistant" aria-label="Asistente de Consultas Rápidas">
        <h3 class="faq-assistant__title">
            <i class="fas fa-robot" aria-hidden="true"></i> Asistente de Consultas Rápidas BIO-GEST
        </h3>
        <p class="faq-assistant__subtitle">
            Escribe tu duda sobre conservación en nevera, envíos o garantía de llegada viva:
        </p>
        <div class="faq-search-row">
            <input type="text"
                   id="faqSearchInput"
                   class="faq-search-input"
                   placeholder="Ej. nevera, garantía, envío gratis..."
                   aria-label="Buscar en preguntas frecuentes"
                   onkeyup="consultarChatbotFaq(this.value)">
            <button type="button"
                    class="faq-search-btn"
                    onclick="consultarChatbotFaq(document.getElementById('faqSearchInput').value)">
                <i class="fas fa-search" aria-hidden="true"></i> Buscar
            </button>
        </div>
        <div id="faqSearchResults" class="faq-search-results" aria-live="polite"></div>
    </section>

    <!-- Listado interactivo en acordeón accesible -->
    <div class="faq-list" id="faqAccordionList">
        @forelse($faqs as $faq)
            <article class="faq-item {{ $loop->first ? 'is-open' : '' }}">
                <button type="button"
                        class="faq-item__trigger"
                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                        aria-controls="faqPanel{{ $loop->index }}">
                    <span class="faq-item__meta">
                        <span class="faq-badge">{{ $faq->categoria ?? 'General' }}</span>
                        <span class="faq-item__question">{{ $faq->pregunta }}</span>
                    </span>
                    <i class="fas fa-chevron-down faq-item__chevron" aria-hidden="true"></i>
                </button>
                <div id="faqPanel{{ $loop->index }}" class="faq-item__panel">
                    <p class="faq-item__answer">{{ $faq->respuesta }}</p>
                </div>
            </article>
        @empty
            <p class="faq-empty">No hay preguntas frecuentes registradas por el momento.</p>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const triggers = document.querySelectorAll('#faqAccordionList .faq-item__trigger');
    triggers.forEach((btn) => {
        btn.addEventListener('click', function () {
            const item = this.closest('.faq-item');
            if (!item) return;
            const isOpen = item.classList.toggle('is-open');
            this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });
});

function escapeFaqHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function consultarChatbotFaq(query) {
    const resultsBox = document.getElementById('faqSearchResults');
    if (!resultsBox) return;

    if (!query || query.trim().length < 2) {
        resultsBox.classList.remove('is-open');
        resultsBox.innerHTML = '';
        return;
    }

    fetch(`{{ route('faq.chatbot') }}?q=${encodeURIComponent(query.trim())}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        resultsBox.classList.add('is-open');
        if (!data.results || data.results.length === 0) {
            resultsBox.innerHTML = '<div class="faq-search-empty">No encontramos coincidencias exactas. Envíanos tu consulta en la sección de Contacto.</div>';
            return;
        }
        resultsBox.innerHTML = data.results.map(item => `
            <div class="faq-search-result-card">
                <div class="faq-search-result-card__q">${escapeFaqHtml(item.pregunta)}</div>
                <div class="faq-search-result-card__a">${escapeFaqHtml(item.respuesta)}</div>
            </div>
        `).join('');
    });
}
</script>
@endpush
@endsection
