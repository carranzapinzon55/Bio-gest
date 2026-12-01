<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Recuperar Contraseña | BIO-GEST - Tenebrios Gold</title>
    <link rel="stylesheet" href="{{ asset('assets/css/login_style.css') }}" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .contenedor-login {
            max-width: 560px;
            padding: 38px 44px 42px;
            border-top: 4px solid #e6a100;
        }
        @media (max-width: 600px) {
            .contenedor-login {
                padding: 28px 22px 32px;
            }
            .fila-doble {
                flex-direction: column !important;
                gap: 0 !important;
            }
        }
        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #111111;
            color: #e6a100;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
        }
        .security-banner {
            background: #fdf8f0;
            border: 1px solid #f6dfae;
            border-left: 4px solid #e6a100;
            border-radius: 8px;
            padding: 11px 14px;
            margin-bottom: 20px;
            font-size: 0.83rem;
            color: #374151;
            line-height: 1.45;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .security-banner i {
            color: #b45309;
            margin-top: 2px;
            font-size: 1rem;
        }
        .campo-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .input-contenedor {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            margin-bottom: 15px !important;
        }
        .input-contenedor input,
        .input-contenedor select {
            width: 100% !important;
            padding: 11px 14px 11px 40px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            font-size: 0.92rem !important;
            background: #ffffff;
            color: #111111;
            box-sizing: border-box !important;
            outline: none;
            transition: border-color 0.2s;
        }
        .input-contenedor input:focus,
        .input-contenedor select:focus {
            border-color: #e6a100 !important;
        }
        .input-contenedor > i:first-child {
            position: absolute !important;
            left: 14px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            color: #6b7280;
            pointer-events: none;
            z-index: 2;
        }
        .btn-gold-submit {
            width: 100%;
            padding: 12px 16px;
            background-color: #111111;
            color: #e6a100;
            border: 1px solid #111111;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            margin-top: 6px;
        }
        .btn-gold-submit:hover {
            background-color: #e6a100;
            color: #111111;
            border-color: #e6a100;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <a href="{{ route('home') }}" style="display:flex;align-items:center;text-decoration:none;">
                <img src="{{ asset('assets/img/LOGO PNG.png') }}" alt="Logo Tenebrios Gold" />
            </a>
        </div>
    </header>

    <main style="width:100%; display:flex; justify-content:center;">
        <div class="contenedor-login">
            <div class="contenedor-header" style="margin-bottom:16px;">
                <span class="step-badge"><i class="fas fa-shield-halved"></i> Paso 1 de 2 · Verificación de Identidad</span>
                <h2 style="margin:0 0 6px 0; font-size:1.55rem; color:#111111;">Recuperar contraseña</h2>
                <h4 style="color:#64748b; font-weight:400; font-size:0.9rem;">Confirma los datos de tu cuenta para habilitar el cambio seguro</h4>
            </div>

            <div class="security-banner">
                <i class="fas fa-user-shield"></i>
                <div>
                    <strong>Protección Multifactor Activa:</strong> Deben coincidir todos tus datos de registro. Por seguridad, el sistema bloquea temporalmente los intentos repetidos y registra cada evento.
                </div>
            </div>

            @if($errors->any())
                <div style="background:#fee2e2; color:#991b1b; border:1px solid #fecaca; padding:11px 14px; margin-bottom:16px; border-radius:8px; font-size:0.86rem;">
                    @foreach($errors->all() as $error)
                        <div style="display:flex; align-items:center; gap:8px; margin:2px 0;">
                            <i class="fas fa-circle-exclamation"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.verify') }}" method="POST" autocomplete="off">
                @csrf

                <label class="campo-label" for="correo">Correo electrónico registrado *</label>
                <div class="input-contenedor">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" required autofocus />
                </div>

                <div class="fila-doble" style="display:flex; gap:12px;">
                    <div style="flex:1;">
                        <label class="campo-label" for="nombre">Nombre registrado *</label>
                        <div class="input-contenedor">
                            <i class="fas fa-user"></i>
                            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" minlength="2" maxlength="100" required />
                        </div>
                    </div>

                    <div style="flex:1;">
                        <label class="campo-label" for="apellido">Apellido registrado *</label>
                        <div class="input-contenedor">
                            <i class="fas fa-user"></i>
                            <input type="text" id="apellido" name="apellido" placeholder="Tu apellido" minlength="2" maxlength="100" required />
                        </div>
                    </div>
                </div>

                <label class="campo-label" for="telefono">Teléfono / Celular registrado *</label>
                <div class="input-contenedor">
                    <i class="fas fa-phone"></i>
                    <input type="tel" id="telefono" name="telefono" placeholder="Ej: 3001234567" inputmode="numeric" minlength="7" maxlength="10" pattern="[0-9]{7,10}" required />
                </div>

                <label class="campo-label" for="perfil_uso">Perfil de uso seleccionado al registrarte *</label>
                <div class="input-contenedor">
                    <i class="fas fa-tag"></i>
                    <select id="perfil_uso" name="perfil_uso" required>
                        <option value="" disabled selected>Selecciona tu perfil de uso...</option>
                        <option value="Alimentación continua">Alimentación continua</option>
                        <option value="Inicio de criadero">Inicio de criadero</option>
                        <option value="Proyecto comercial / Gran escala">Proyecto comercial / Gran escala</option>
                        <option value="Mascota única">Mascota única</option>
                    </select>
                </div>

                <button type="submit" class="btn-gold-submit">
                    <i class="fas fa-fingerprint"></i> Verificar identidad y continuar
                </button>
            </form>

            <hr class="divisor" />

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; font-size:0.86rem;">
                <a href="{{ route('login') }}" style="color:#111111; font-weight:700; text-decoration:none;">
                    <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
                </a>
                <a href="{{ route('contacto.index') }}" style="color:#64748b; text-decoration:none;">
                    <i class="far fa-circle-question"></i> ¿Necesitas ayuda con soporte?
                </a>
            </div>
        </div>
    </main>

    <script>
        ['nombre', 'apellido'].forEach(function (id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', function () {
                this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'-]/g, '').replace(/\s{2,}/g, ' ');
            });
        });

        const tel = document.getElementById('telefono');
        if (tel) {
            tel.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });
        }
    </script>
</body>
</html>
