@extends('layouts.app')

@section('title', 'Editar Perfil | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/mi_cuenta_style.css') }}?v={{ file_exists(public_path('assets/css/mi_cuenta_style.css')) ? filemtime(public_path('assets/css/mi_cuenta_style.css')) : time() }}">
@endpush

@section('content')
<div class="client-page-shell client-page-shell--narrow">
    <div class="perfil-card">
        <h2 class="perfil-card__title"><i class="fas fa-user-edit" aria-hidden="true"></i> Editar Perfil</h2>

        @if($errors->any())
            <div class="client-alert-error" role="alert">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cliente.perfil.actualizar') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="perfil-grid-2">
                <div class="perfil-field">
                    <label for="perfilNombre" class="perfil-label">Nombre *</label>
                    <input type="text" id="perfilNombre" name="nombre" data-only-letters="true" minlength="2" maxlength="100" pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'-]+$" title="Solo se permiten letras y espacios (sin números)" value="{{ old('nombre', $usuario->nombre) }}" required class="perfil-input">
                </div>
                <div class="perfil-field">
                    <label for="perfilApellido" class="perfil-label">Apellido *</label>
                    <input type="text" id="perfilApellido" name="apellido" data-only-letters="true" minlength="2" maxlength="100" pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'-]+$" title="Solo se permiten letras y espacios (sin números)" value="{{ old('apellido', $usuario->apellido) }}" required class="perfil-input">
                </div>
            </div>

            <div class="perfil-field">
                <label for="perfilCorreo" class="perfil-label">Correo Electrónico *</label>
                <input type="email" id="perfilCorreo" name="correo" value="{{ old('correo', $usuario->correo) }}" required maxlength="150" placeholder="tucorreo@ejemplo.com" class="perfil-input">
            </div>

            <div class="perfil-field">
                <label for="perfilTelefono" class="perfil-label">Teléfono</label>
                <input type="tel" id="perfilTelefono" name="telefono" data-only-digits="10" inputmode="numeric" maxlength="10" pattern="^[0-9]{7,10}$" title="Solo números (7 a 10 dígitos)" value="{{ old('telefono', $usuario->telefono) }}" class="perfil-input">
            </div>

            <div class="perfil-field">
                <label for="perfilUso" class="perfil-label">Perfil de Uso *</label>
                <select id="perfilUso" name="perfil_uso" class="perfil-select">
                    <option value="Alimentación continua" {{ $usuario->perfil_uso === 'Alimentación continua' ? 'selected' : '' }}>Alimentación continua</option>
                    <option value="Inicio de criadero" {{ $usuario->perfil_uso === 'Inicio de criadero' ? 'selected' : '' }}>Inicio de criadero</option>
                    <option value="Proyecto comercial / Gran escala" {{ $usuario->perfil_uso === 'Proyecto comercial / Gran escala' ? 'selected' : '' }}>Proyecto comercial / Gran escala</option>
                    <option value="Mascota única" {{ $usuario->perfil_uso === 'Mascota única' ? 'selected' : '' }}>Mascota única</option>
                </select>
            </div>

            <div class="perfil-pw-section">
                <h4 class="perfil-pw-section__title">
                    <i class="fas fa-lock" aria-hidden="true"></i> Cambiar Contraseña (Opcional)
                </h4>
                <p class="perfil-pw-section__hint">
                    Déjalo en blanco si no deseas cambiarla. Si decides actualizarla, debe tener mínimo 8 caracteres, al menos una letra y un número.
                </p>
                <div class="perfil-grid-2">
                    <div class="perfil-field">
                        <label for="perfilNuevaContrasena" class="perfil-label perfil-label--sm">Nueva Contraseña</label>
                        <div class="perfil-pw-wrap">
                            <input type="password" id="perfilNuevaContrasena" name="contrasena" minlength="8" pattern="^(?=.*[A-Za-zÁÉÍÓÚÜÑáéíóúüñ])(?=.*\d).{8,}$" title="Mínimo 8 caracteres, al menos una letra y un número" placeholder="Mín. 8 caracteres (letras y números)" autocomplete="new-password" class="perfil-input">
                            <button type="button" class="perfil-pw-toggle" onclick="togglePasswordVisibility('perfilNuevaContrasena', this.querySelector('i'))" aria-label="Mostrar u ocultar nueva contraseña" title="Mostrar / ocultar contraseña">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="perfil-field">
                        <label for="perfilConfirmarContrasena" class="perfil-label perfil-label--sm">Confirmar Nueva Contraseña</label>
                        <div class="perfil-pw-wrap">
                            <input type="password" id="perfilConfirmarContrasena" name="contrasena_confirmation" minlength="8" placeholder="Repite la nueva contraseña" autocomplete="new-password" class="perfil-input">
                            <button type="button" class="perfil-pw-toggle" onclick="togglePasswordVisibility('perfilConfirmarContrasena', this.querySelector('i'))" aria-label="Mostrar u ocultar confirmación de contraseña" title="Mostrar / ocultar contraseña">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="perfil-actions">
                <button type="submit" class="perfil-btn-save">
                    Guardar Cambios
                </button>
                <a href="{{ route('cliente.cuenta') }}" class="perfil-btn-cancel">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
