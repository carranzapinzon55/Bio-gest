@extends('layouts.app')

@section('title', 'Chat en Vivo con Soporte | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/mi_cuenta_style.css') }}?v={{ file_exists(public_path('assets/css/mi_cuenta_style.css')) ? filemtime(public_path('assets/css/mi_cuenta_style.css')) : time() }}">
@endpush

@section('content')
@php
    $whatsappRaw = \App\Models\Configuracion::get('whatsapp_soporte', '+57 310 000 0000');
    $whatsappDigits = preg_replace('/\D+/', '', $whatsappRaw);
    if (!str_starts_with($whatsappDigits, '57') && strlen($whatsappDigits) === 10) {
        $whatsappDigits = '57' . $whatsappDigits;
    }
    $whatsappUrl = 'https://wa.me/' . ($whatsappDigits ?: '573100000000');
@endphp

<div class="client-page-shell client-page-shell--chat">
    <div class="client-page-header client-page-header--plain">
        <div>
            <h1 class="client-page-title">
                <i class="fas fa-comments" aria-hidden="true"></i> Chat en Vivo con Soporte BIO-GEST
            </h1>
            <p class="client-page-subtitle">
                Conversa directamente con el administrador de Tenebrios Gold sobre tus pedidos, envíos o pie de cría.
            </p>
        </div>
        <div class="chat-top-actions">
            <!-- Botón WhatsApp Soporte -->
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="chat-top-btn chat-top-btn--whatsapp">
                <i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp Soporte
            </a>
            <a href="{{ route('cliente.cuenta') }}" class="chat-top-btn chat-top-btn--account">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Mi Cuenta
            </a>
        </div>
    </div>

    <!-- Indicador visual de mensaje nuevo -->
    <div id="newMsgBanner" class="chat-new-banner" role="status">
        <span><i class="fas fa-bell fa-shake" aria-hidden="true"></i> ¡Nuevo mensaje recibido del Administrador!</span>
        <button type="button" class="chat-new-banner__close" onclick="document.getElementById('newMsgBanner').classList.remove('is-visible')" aria-label="Cerrar notificación">×</button>
    </div>

    <div class="chat-window">
        <!-- Cabecera del Chat -->
        <div class="chat-window__header">
            <div class="chat-window__identity">
                <div class="chat-window__avatar" aria-hidden="true">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="chat-window__title-wrap">
                    <div class="chat-window__title">Soporte Oficial Tenebrios Gold</div>
                    <div class="chat-window__sub">Atención directa al cliente · {{ $usuario->nombre_completo }}</div>
                </div>
            </div>
            @if(!empty($adminEnLinea))
                <span id="adminOnlineBadge" class="chat-online-badge is-online">
                    <i class="fas fa-circle" aria-hidden="true"></i> En línea
                </span>
            @else
                <span id="adminOnlineBadge" class="chat-online-badge is-offline">
                    <i class="fas fa-circle" aria-hidden="true"></i> Fuera de línea
                </span>
            @endif
        </div>

        <!-- Historial de Mensajes -->
        <div id="clientChatBox" class="chat-messages-box">
            @forelse($mensajes as $msg)
                @if($msg->es_admin)
                    <!-- Respuesta del Administrador -->
                    <div class="chat-msg-item chat-msg-item--admin" data-id="{{ $msg->id_mensaje }}">
                        <div class="chat-msg-item__author">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i> {{ optional($msg->admin)->nombre ?? 'Administrador BIO-GEST' }}
                        </div>
                        <div class="chat-msg-item__body">{{ $msg->mensaje }}</div>
                        <div class="chat-msg-item__time">
                            {{ $msg->fecha_envio ? $msg->fecha_envio->format('d/m/Y h:i a') : '' }}
                        </div>
                    </div>
                @else
                    <!-- Mensaje del Cliente -->
                    <div class="chat-msg-item chat-msg-item--client" data-id="{{ $msg->id_mensaje }}">
                        <div class="chat-msg-item__author">
                            Tú ({{ $usuario->nombre }})
                        </div>
                        <div class="chat-msg-item__body">{{ $msg->mensaje }}</div>
                        <div class="chat-msg-item__time">
                            {{ $msg->fecha_envio ? $msg->fecha_envio->format('d/m/Y h:i a') : '' }}
                        </div>
                    </div>
                @endif
            @empty
                <div id="emptyChatNotice" class="chat-empty-notice">
                    <i class="far fa-comments" aria-hidden="true"></i>
                    <strong>¡Hola, {{ $usuario->nombre }}!</strong>
                    <span>Escribe tu mensaje abajo para iniciar una conversación en vivo con el administrador.</span>
                </div>
            @endforelse
        </div>

        <!-- Formulario para Enviar Mensaje -->
        <form id="clientChatForm" action="{{ route('cliente.chat.enviar') }}" method="POST" class="chat-input-form">
            @csrf
            <input type="text" name="mensaje" id="clientChatInput" required maxlength="2000" placeholder="Escribe tu mensaje para el administrador..." autocomplete="off" class="chat-input" aria-label="Mensaje para el administrador">
            <button type="submit" id="btnEnviarMensaje" class="chat-send-btn" aria-label="Enviar mensaje">
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                <span class="chat-send-btn__label">Enviar</span>
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
/**
 * Sintetizador Web Audio API para notificaciones suaves sin dependencias de archivos de audio externos.
 */
function playNotificationSound() {
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = 'sine';
        osc.frequency.setValueAtTime(587.33, ctx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.12);

        gain.gain.setValueAtTime(0.15, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);

        osc.connect(gain);
        gain.connect(ctx.destination);

        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.35);
    } catch (e) {
        console.warn('Web Audio API no inicializada o bloqueada por interacción del usuario', e);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const chatBox = document.getElementById('clientChatBox');
    const form = document.getElementById('clientChatForm');
    const input = document.getElementById('clientChatInput');
    const badgeOnline = document.getElementById('adminOnlineBadge');
    const banner = document.getElementById('newMsgBanner');

    let knownMessageIds = new Set();
    document.querySelectorAll('.chat-msg-item').forEach(el => {
        const id = parseInt(el.getAttribute('data-id'), 10);
        if (id) knownMessageIds.add(id);
    });

    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const text = input.value.trim();
            if (!text) return;

            const submitBtn = document.getElementById('btnEnviarMensaje');
            submitBtn.disabled = true;

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ mensaje: text })
            })
            .then(res => res.json())
            .then(data => {
                input.value = '';
                submitBtn.disabled = false;
                if (data.ok && data.mensaje) {
                    knownMessageIds.add(data.mensaje.id_mensaje);
                    appendMessage(data.mensaje, false);
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                form.submit();
            });
        });
    }

    function appendMessage(msg, isNewIncoming = false) {
        const emptyNotice = document.getElementById('emptyChatNotice');
        if (emptyNotice) emptyNotice.remove();

        const msgDiv = document.createElement('div');
        msgDiv.setAttribute('data-id', msg.id_mensaje);

        if (msg.es_admin) {
            msgDiv.className = 'chat-msg-item chat-msg-item--admin' + (isNewIncoming ? ' chat-msg-item--highlight' : '');
            msgDiv.innerHTML = `
                <div class="chat-msg-item__author">
                    <i class="fas fa-shield-alt" aria-hidden="true"></i> ${escapeHtml(msg.autor || 'Administrador BIO-GEST')}
                </div>
                <div class="chat-msg-item__body">${escapeHtml(msg.mensaje)}</div>
                <div class="chat-msg-item__time">
                    ${escapeHtml(msg.fecha_envio || '')}
                </div>
            `;
            if (isNewIncoming) {
                playNotificationSound();
                if (banner) banner.classList.add('is-visible');
            }
        } else {
            msgDiv.className = 'chat-msg-item chat-msg-item--client';
            msgDiv.innerHTML = `
                <div class="chat-msg-item__author">
                    Tú (${escapeHtml(msg.autor || 'Tú')})
                </div>
                <div class="chat-msg-item__body">${escapeHtml(msg.mensaje)}</div>
                <div class="chat-msg-item__time">
                    ${escapeHtml(msg.fecha_envio || '')}
                </div>
            `;
        }

        chatBox.appendChild(msgDiv);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // POLLING CADA 5 SEGUNDOS
    setInterval(function () {
        fetch("{{ route('cliente.chat.index') }}", {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.ok) return;

            if (badgeOnline) {
                if (data.admin_online) {
                    badgeOnline.classList.remove('is-offline');
                    badgeOnline.classList.add('is-online');
                    badgeOnline.innerHTML = '<i class="fas fa-circle" aria-hidden="true"></i> En línea';
                } else {
                    badgeOnline.classList.remove('is-online');
                    badgeOnline.classList.add('is-offline');
                    badgeOnline.innerHTML = '<i class="fas fa-circle" aria-hidden="true"></i> Fuera de línea';
                }
            }

            if (Array.isArray(data.mensajes)) {
                data.mensajes.forEach(msg => {
                    if (!knownMessageIds.has(msg.id_mensaje)) {
                        knownMessageIds.add(msg.id_mensaje);
                        appendMessage(msg, Boolean(msg.es_admin));
                    }
                });
            }
        })
        .catch(err => console.debug('Error en polling de chat cliente:', err));
    }, 5000);
});
</script>
@endpush
