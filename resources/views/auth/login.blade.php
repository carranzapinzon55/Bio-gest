<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Iniciar Sesión | BIO-GEST - Tenebrios Gold</title>
    <link rel="stylesheet" href="{{ asset('assets/css/login_style.css') }}?v={{ file_exists(public_path('assets/css/login_style.css')) ? filemtime(public_path('assets/css/login_style.css')) : time() }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Chelsea+Market&family=IBM+Plex+Serif:wght@100;400;700&display=swap" rel="stylesheet"/>
</head>
<body>
    <header>
        <div class="logo-container">
            <a href="{{ route('home') }}" class="logo-link">
                <img src="{{ asset('assets/img/LOGO PNG.png') }}" alt="Logo Tenebrios Gold" />
            </a>
        </div>
    </header>

    <main>
        <div class="contenedor-login">
            @if(session('success'))
                <div class="auth-alert auth-alert--success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="auth-alert auth-alert--info" role="status">
                    <i class="fas fa-info-circle" aria-hidden="true"></i> {{ session('info') }}
                </div>
            @endif

            @if(request()->query('deactivated') == '1' && !$errors->any())
                <div class="auth-alert auth-alert--error" role="alert">
                    <p>Tu cuenta ha sido desactivada por un administrador. Tu sesión fue cerrada de inmediato.</p>
                </div>
            @endif

            @if($errors->any())
                <div class="auth-alert auth-alert--error" role="alert">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="form-login">
                @csrf
                <div class="contenedor-header">
                    <h2>Inicio de sesión</h2>
                    <h4>Accede a tu cuenta en BIO-GEST</h4>
                </div>

                <div class="input-contenedor">
                    <i class="fas fa-envelope input-icon" aria-hidden="true"></i>
                    <input type="email" name="correo" value="{{ old('correo') }}" placeholder="Correo electrónico" required autofocus />
                </div>

                <div class="input-contenedor has-toggle">
                    <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                    <input type="password" name="contrasena" id="contrasena" placeholder="Contraseña" required />
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('contrasena', this.querySelector('i'))" aria-label="Mostrar u ocultar contraseña" title="Mostrar / ocultar contraseña">
                        <i class="fas fa-eye" id="togglePassword" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="contraseña-olvidada">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Recordarme</span>
                    </label>
                    <a href="{{ route('contacto.index') }}">¿Necesitas ayuda?</a>
                </div>

                <button type="submit" class="btn-submit">Iniciar sesión</button>
            </form>

            <hr class="divisor" />

            <div class="registro-link">
                <span>¿No tienes una cuenta?</span>
                <a href="{{ route('registro') }}">Regístrate</a>
            </div>

            <div class="login-back-home">
                <a href="{{ route('home') }}">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a la tienda
                </a>
            </div>
        </div>
    </main>

    <script>
        function togglePasswordVisibility(inputId, iconEl) {
            const input = document.getElementById(inputId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                iconEl.classList.remove('fa-eye');
                iconEl.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                iconEl.classList.remove('fa-eye-slash');
                iconEl.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
