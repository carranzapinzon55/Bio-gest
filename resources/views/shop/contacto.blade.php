@extends('layouts.app')

@section('title', 'Contacto y Soporte | Tenebrios Gold')

@section('content')
<div class="tg-page-shell">
    <!-- Encabezado con Enlace Directo a WhatsApp -->
    <section class="tg-surface-card tg-surface-card--gold-top contacto-hero">
        <div class="contacto-hero__layout">
            <div class="contacto-hero__copy">
                <h1 class="contacto-hero__title">
                    <i class="fas fa-headset" aria-hidden="true"></i> Centro de Contacto y Soporte
                </h1>
                <p class="contacto-hero__subtitle">
                    ¿Tienes dudas sobre la cría, compras por volumen o envíos especiales? Escríbenos o habla en tiempo real.
                </p>
            </div>
            <div class="contacto-hero__actions">
                <!-- Botón Oficial WhatsApp Soporte -->
                <a href="{{ $whatsappUrl ?? 'https://wa.me/573100000000' }}" target="_blank" rel="noopener noreferrer" class="contacto-btn contacto-btn--whatsapp">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp Soporte
                </a>
                <a href="{{ route('cliente.chat.index') }}" class="contacto-btn contacto-btn--chat">
                    <i class="fas fa-comments" aria-hidden="true"></i> Chat en Vivo
                </a>
            </div>
        </div>
    </section>

    <!-- Mensajes Flash -->
    @if(session('success'))
        <div class="contacto-alert contacto-alert--success" role="status">
            <i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="contacto-alert contacto-alert--error" role="alert">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulario de Contacto -->
    <section class="tg-surface-card contacto-form-card">
        <h2 class="contacto-section-title">
            <i class="fas fa-paper-plane" aria-hidden="true"></i> Enviar Mensaje al Administrador
        </h2>

        @auth
            <form action="{{ route('contacto.store') }}" method="POST">
                @csrf
                <div class="contacto-row-doble">
                    <div class="contacto-field">
                        <label for="contactoNombre" class="contacto-label">Tu Nombre (Cuenta verificada)</label>
                        <input id="contactoNombre" type="text" value="{{ auth()->user()->nombre_completo }}" readonly class="contacto-input contacto-input--readonly">
                    </div>
                    <div class="contacto-field">
                        <label for="contactoCorreo" class="contacto-label">Tu Correo Electrónico</label>
                        <input id="contactoCorreo" type="email" value="{{ auth()->user()->correo }}" readonly class="contacto-input contacto-input--readonly">
                    </div>
                </div>

                <div class="contacto-field">
                    <label for="contactoAsunto" class="contacto-label">Asunto *</label>
                    <input id="contactoAsunto" type="text" name="asunto" value="{{ old('asunto') }}" required minlength="3" maxlength="150" placeholder="Ej: Cotización para granja, compras mayoristas o asesoría técnica" class="contacto-input">
                </div>

                <div class="contacto-field">
                    <label for="contactoMensaje" class="contacto-label">Mensaje Detallado *</label>
                    <textarea id="contactoMensaje" name="mensaje" rows="4" required minlength="5" maxlength="2000" placeholder="Describe tu consulta para que el administrador pueda darte una respuesta precisa..." class="contacto-textarea">{{ old('mensaje') }}</textarea>
                </div>

                <div class="contacto-submit-row">
                    <button type="submit" class="contacto-submit-btn">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i> Enviar Mensaje
                    </button>
                    <span class="contacto-submit-note">
                        <i class="fas fa-info-circle" aria-hidden="true"></i> Las respuestas del administrador aparecerán automáticamente en tu historial abajo.
                    </span>
                </div>
            </form>
        @else
            <div class="contacto-guest-box">
                <i class="fas fa-user-lock contacto-guest-box__icon" aria-hidden="true"></i>
                <h3 class="contacto-guest-box__title">Inicia sesión para contactar al administrador</h3>
                <p class="contacto-guest-box__text">
                    Para garantizar una atención personalizada y poder hacer seguimiento a las <strong>respuestas del administrador</strong>, debes iniciar sesión con tu cuenta de cliente.
                </p>
                <div class="contacto-guest-actions">
                    <a href="{{ route('login') }}" class="contacto-btn contacto-btn--chat">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Iniciar Sesión
                    </a>
                    <a href="{{ route('registro') }}" class="contacto-btn contacto-btn--gold">
                        <i class="fas fa-user-plus" aria-hidden="true"></i> Crear Cuenta
                    </a>
                </div>
            </div>
        @endauth
    </section>

    <!-- Historial de Consultas y Respuestas del Administrador en Tiempo Real -->
    @auth
        <section class="tg-surface-card tg-surface-card--dark-top">
            <div class="contacto-history-header">
                <h2 class="contacto-history-title">
                    <i class="fas fa-history" aria-hidden="true"></i> Mis Consultas Enviadas y Respuestas del Administrador
                </h2>
                <span class="contacto-history-count">
                    {{ $misMensajes->count() }} consulta(s)
                </span>
            </div>

            @if($misMensajes->isEmpty())
                <div class="contacto-history-empty">
                    <i class="far fa-envelope-open" aria-hidden="true"></i>
                    <p>No tienes consultas enviadas aún.</p>
                    <small>Cuando envíes un mensaje al administrador, verás aquí su estado y respuesta en tiempo real.</small>
                </div>
            @else
                <div class="contacto-messages-list">
                    @foreach($misMensajes as $consulta)
                        <article class="contacto-msg-card">
                            <div class="contacto-msg-header">
                                <div class="contacto-msg-subject">
                                    <i class="fas fa-comment-dots" aria-hidden="true"></i>
                                    {{ $consulta->asunto }}
                                </div>
                                <div class="contacto-msg-meta">
                                    @if($consulta->estado === 'Atendido' || !empty($consulta->respuesta_admin))
                                        <span class="contacto-status-badge contacto-status-badge--done">
                                            <i class="fas fa-check-double" aria-hidden="true"></i> Atendido
                                        </span>
                                    @else
                                        <span class="contacto-status-badge contacto-status-badge--pending">
                                            <i class="fas fa-clock" aria-hidden="true"></i> Pendiente
                                        </span>
                                    @endif
                                    <span class="contacto-msg-date">
                                        {{ $consulta->fecha_envio ? \Carbon\Carbon::parse($consulta->fecha_envio)->format('d/m/Y h:i a') : '' }}
                                    </span>
                                </div>
                            </div>

                            <p class="contacto-msg-body">
                                {{ $consulta->mensaje }}
                            </p>

                            @if(!empty($consulta->respuesta_admin))
                                <div class="contacto-admin-reply">
                                    <div class="contacto-admin-reply__header">
                                        <strong class="contacto-admin-reply__title">
                                            <i class="fas fa-shield-alt" aria-hidden="true"></i> Respuesta del Administrador BIO-GEST:
                                        </strong>
                                        @if($consulta->fecha_atencion)
                                            <small class="contacto-admin-reply__date">
                                                {{ \Carbon\Carbon::parse($consulta->fecha_atencion)->format('d/m/Y h:i a') }}
                                            </small>
                                        @endif
                                    </div>
                                    <p class="contacto-admin-reply__text">
                                        {{ $consulta->respuesta_admin }}
                                    </p>
                                </div>
                            @else
                                <div class="contacto-pending-note">
                                    <i class="fas fa-hourglass-half" aria-hidden="true"></i> El administrador está revisando tu solicitud. Te responderá pronto.
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endauth
</div>
@endsection
