<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nueva Contraseña | BIO-GEST - Tenebrios Gold</title>
    <link rel="stylesheet" href="{{ asset('assets/css/login_style.css') }}" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .contenedor-login {
            max-width: 520px;
            padding: 38px 42px 42px;
            border-top: 4px solid #e6a100;
        }
        @media (max-width: 600px) {
            .contenedor-login {
                padding: 28px 22px 32px;
            }
        }
        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #065f46;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
        }
        .timer-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #111111;
            color: #ffffff;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 18px;
        }
        .timer-bar strong {
            color: #e6a100;
            font-variant-numeric: tabular-nums;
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
            margin-bottom: 14px !important;
        }
        .input-contenedor input {
            width: 100% !important;
            padding: 12px 42px 12px 40px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            font-size: 0.92rem !important;
            box-sizing: border-box !important;
            margin: 0 !important;
        }
        .input-contenedor input:focus {
            border-color: #e6a100 !important;
        }
        .input-contenedor > i:first-child {
            position: absolute !important;
            left: 14px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            pointer-events: none;
            color: #6b7280;
            z-index: 2;
        }
        .toggle-eye {
            position: absolute !important;
            right: 14px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            cursor: pointer;
            color: #6b7280;
            z-index: 3;
            padding: 4px;
        }
        .toggle-eye:hover {
            color: #e6a100;
        }
        .rules-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 0.8rem;
        }
        .rule-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            margin: 4px 0;
            transition: color 0.15s ease;
        }
        .rule-item.valid {
            color: #15803d;
            font-weight: 600;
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
            <div class="contenedor-header" style="margin-bottom:14px;">
                <span class="step-badge"><i class="fas fa-circle-check"></i> Paso 2 de 2 · Identidad Verificada</span>
                <h2 style="margin:0 0 6px 0; font-size:1.5rem; color:#111111;">Crear nueva contraseña</h2>
                <h4 style="color:#64748b; font-weight:400; font-size:0.88rem;">Define una clave segura y diferente a la anterior</h4>
            </div>

            <div class="timer-bar">
                <span><i class="fas fa-clock" style="color:#e6a100; margin-right:6px;"></i> Ventana de seguridad de un solo uso:</span>
                <strong id="countdownTimer">--:--</strong>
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

            <form action="{{ route('password.update') }}" method="POST" id="resetPasswordForm" autocomplete="off">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}" />

                <label class="campo-label" for="nuevaContrasena">Nueva contraseña *</label>
                <div class="input-contenedor">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="nuevaContrasena" name="contrasena" placeholder="Ingresa tu nueva contraseña" minlength="8" maxlength="100" required autofocus />
                    <i class="fas fa-eye toggle-eye" onclick="togglePasswordVisibility('nuevaContrasena', this)" title="Mostrar / ocultar"></i>
                </div>

                <label class="campo-label" for="confirmarContrasena">Confirmar nueva contraseña *</label>
                <div class="input-contenedor">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="confirmarContrasena" name="contrasena_confirmation" placeholder="Repite tu nueva contraseña" minlength="8" maxlength="100" required />
                    <i class="fas fa-eye toggle-eye" onclick="togglePasswordVisibility('confirmarContrasena', this)" title="Mostrar / ocultar"></i>
                </div>

                <div class="rules-box">
                    <strong style="display:block; color:#111111; margin-bottom:6px;">Requisitos de seguridad:</strong>
                    <div class="rule-item" id="ruleLen"><i class="far fa-circle"></i> Mínimo 8 caracteres</div>
                    <div class="rule-item" id="ruleUpper"><i class="far fa-circle"></i> Al menos una letra mayúscula (A-Z)</div>
                    <div class="rule-item" id="ruleLower"><i class="far fa-circle"></i> Al menos una letra minúscula (a-z)</div>
                    <div class="rule-item" id="ruleNum"><i class="far fa-circle"></i> Al menos un número (0-9)</div>
                    <div class="rule-item" id="ruleMatch"><i class="far fa-circle"></i> Ambas contraseñas coinciden</div>
                </div>

                <button type="submit" class="btn-gold-submit">
                    <i class="fas fa-key"></i> Guardar nueva contraseña segura
                </button>
            </form>

            <hr class="divisor" />

            <div style="text-align:center;">
                <a href="{{ route('login') }}" style="color:#64748b; font-size:0.85rem; text-decoration:none;">
                    <i class="fas fa-xmark"></i> Cancelar y volver al inicio de sesión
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

        // Indicador de requisitos en tiempo real
        const pwd = document.getElementById('nuevaContrasena');
        const confirmPwd = document.getElementById('confirmarContrasena');

        function setRuleState(id, ok) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('valid', ok);
            const icon = el.querySelector('i');
            if (icon) {
                icon.className = ok ? 'fas fa-circle-check' : 'far fa-circle';
            }
        }

        function evaluatePassword() {
            const v = pwd.value || '';
            const c = confirmPwd.value || '';
            setRuleState('ruleLen', v.length >= 8);
            setRuleState('ruleUpper', /[A-ZÁÉÍÓÚÜÑ]/.test(v));
            setRuleState('ruleLower', /[a-záéíóúüñ]/.test(v));
            setRuleState('ruleNum', /\d/.test(v));
            setRuleState('ruleMatch', v.length >= 8 && v === c);
        }

        pwd.addEventListener('input', evaluatePassword);
        confirmPwd.addEventListener('input', evaluatePassword);

        // Temporizador de expiración de 5 minutos
        let remaining = {{ (int) ($segundosRestantes ?? 300) }};
        const timerEl = document.getElementById('countdownTimer');

        function renderTimer() {
            if (!timerEl) return;
            if (remaining <= 0) {
                timerEl.textContent = '00:00 (Expirado)';
                window.location.href = "{{ route('password.request') }}";
                return;
            }
            const m = String(Math.floor(remaining / 60)).padStart(2, '0');
            const s = String(remaining % 60).padStart(2, '0');
            timerEl.textContent = `${m}:${s}`;
            remaining--;
        }
        renderTimer();
        setInterval(renderTimer, 1000);
    </script>
</body>
</html>
