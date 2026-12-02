<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tenebrios Gold | BIO-GEST')</title>

    <!-- Librería de íconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @if(request()->is('admin*'))
        <!-- Estilos Panel Administrativo Unificado Tenebrios Gold (#151515 y #e4b353) -->
        <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <style>
            :root {
                --tg-dark: #111111;
                --tg-gold: #e6a100;
                --tg-gold-hover: #cf9000;
                --tg-bg: #f8f9fa;
                --tg-card: #ffffff;
                --tg-border: #e5e7eb;
                --tg-cream: #fdf8f0;
            }
            body.admin-layout {
                background-color: var(--tg-bg);
                color: #1f2937;
                display: flex;
                min-height: 100vh;
                margin: 0;
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
            }
            /* Sidebar Blanco con Bloque Superior Compacto Oscuro #111111 */
            .admin-sidebar {
                width: 260px;
                background-color: #ffffff;
                color: #1f2937;
                border-right: 1px solid var(--tg-border);
                display: flex;
                flex-direction: column;
                flex-shrink: 0;
                transition: transform 0.3s ease;
                z-index: 1000;
            }
            .admin-sidebar .brand {
                background-color: var(--tg-dark);
                padding: 14px 18px;
                border-bottom: 2px solid var(--tg-gold);
                display: flex;
                align-items: center;
                gap: 12px;
                height: 65px;
                box-sizing: border-box;
            }
            .admin-sidebar .brand img {
                width: 36px;
                height: 36px;
                object-fit: contain;
                border-radius: 6px;
                background: #ffffff;
                padding: 2px;
            }
            .admin-sidebar .brand h2 {
                color: #ffffff;
                font-size: 0.92rem;
                font-weight: 800;
                margin: 0;
                letter-spacing: 0.6px;
                line-height: 1.2;
            }
            .admin-sidebar .brand p {
                color: var(--tg-gold);
                font-size: 0.72rem;
                font-weight: 700;
                margin: 2px 0 0 0;
                text-transform: uppercase;
                letter-spacing: 0.8px;
            }
            .admin-sidebar .menu {
                list-style: none;
                padding: 14px 0;
                margin: 0;
                flex: 1;
                overflow-y: auto;
            }
            .admin-sidebar .menu li a {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 22px;
                color: #4b5563;
                text-decoration: none;
                font-size: 0.88rem;
                font-weight: 500;
                border-left: 3px solid transparent;
                transition: all 0.2s ease;
            }
            .admin-sidebar .menu li a i {
                width: 20px;
                text-align: center;
                color: #9ca3af;
                transition: color 0.2s ease;
            }
            .admin-sidebar .menu li a:hover {
                background-color: #f9fafb;
                color: var(--tg-dark);
            }
            .admin-sidebar .menu li a:hover i {
                color: var(--tg-gold);
            }
            .admin-sidebar .menu li.active a,
            .admin-sidebar .menu li.active a:hover {
                background-color: var(--tg-cream) !important;
                color: var(--tg-gold) !important;
                border-left: 3px solid var(--tg-gold) !important;
                font-weight: 700 !important;
            }
            .admin-sidebar .menu li.active a i,
            .admin-sidebar .menu li.active a:hover i {
                color: var(--tg-gold) !important;
            }
            .admin-sidebar .sidebar-footer {
                padding: 14px 18px;
                border-top: 1px solid var(--tg-border);
                background-color: #ffffff;
            }
            .btn-logout-admin {
                width: 100%;
                background-color: #ffffff;
                color: #dc2626;
                border: 1px solid #fee2e2;
                padding: 9px 14px;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                transition: all 0.2s;
            }
            .btn-logout-admin:hover {
                background-color: #dc2626;
                color: #ffffff;
                border-color: #dc2626;
            }

            /* Contenedor Principal Admin */
            .admin-main {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-width: 0;
                overflow-x: hidden;
            }
            .admin-topbar {
                background-color: var(--tg-dark);
                color: #ffffff;
                padding: 14px 28px;
                border-bottom: 2px solid var(--tg-gold);
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
            }
            .admin-topbar-left {
                display: flex;
                align-items: center;
                gap: 15px;
            }
            .menu-toggle-btn {
                display: none;
                background: var(--tg-gold);
                color: var(--tg-dark);
                border: none;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 1.1rem;
                cursor: pointer;
                font-weight: 700;
            }
            .admin-topbar-title {
                font-size: 1.15rem;
                font-weight: 700;
                color: var(--tg-gold);
            }
            .admin-user-badge {
                display: flex;
                align-items: center;
                gap: 10px;
                background: #242424;
                padding: 6px 14px;
                border-radius: 20px;
                border: 1px solid var(--tg-gold);
                font-size: 0.88rem;
                color: #ffffff;
            }
            .admin-user-badge i {
                color: var(--tg-gold);
            }
            .admin-content-body {
                padding: 25px 30px;
                flex: 1;
            }

            /* Transiciones y Microinteracciones Suaves */
            .tg-card,
            .kpi-card,
            .tg-btn-gold,
            .tg-btn-dark,
            .tg-btn-outline,
            .action-item,
            .main-nav ul li a,
            .alert-flash {
                transition: all 0.22s ease !important;
            }

            .tg-card:hover,
            .kpi-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            }

            @keyframes tgFadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .alert-flash {
                animation: tgFadeInUp 0.22s ease forwards;
            }

            /* Utilidades y Componentes Tenebrios Gold */
            .tg-card {
                background: var(--tg-card);
                border-radius: 10px;
                padding: 22px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.06);
                border-top: 3px solid var(--tg-gold);
                margin-bottom: 22px;
            }
            .tg-btn-gold {
                background-color: var(--tg-gold);
                color: var(--tg-dark);
                border: none;
                padding: 10px 20px;
                border-radius: 6px;
                font-weight: 700;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 0.9rem;
                transition: background 0.2s;
            }
            .tg-btn-gold:hover {
                background-color: var(--tg-gold-hover);
                color: var(--tg-dark);
            }
            .tg-btn-dark {
                background-color: var(--tg-dark);
                color: var(--tg-gold);
                border: 1px solid var(--tg-gold);
                padding: 10px 20px;
                border-radius: 6px;
                font-weight: 700;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 0.9rem;
                transition: all 0.2s;
            }
            .tg-btn-dark:hover {
                background-color: var(--tg-gold);
                color: var(--tg-dark);
            }
            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .custom-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.88rem;
            }
            .custom-table thead tr {
                background-color: var(--tg-dark);
                color: var(--tg-gold);
            }
            .custom-table th {
                padding: 12px 14px;
                text-align: left;
                font-weight: 700;
                color: var(--tg-gold);
                border-bottom: 2px solid var(--tg-gold);
                white-space: nowrap;
            }
            .custom-table td {
                padding: 12px 14px;
                border-bottom: 1px solid #e2e8f0;
                color: #1e293b;
                vertical-align: middle;
            }
            .custom-table tbody tr:hover {
                background-color: #fef9ec;
            }
            .alert-flash {
                padding: 14px 18px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }
            .alert-success {
                background-color: #dcfce7;
                color: #15803d;
                border-left: 5px solid #16a34a;
            }
            .alert-error {
                background-color: #fee2e2;
                color: #b91c1c;
                border-left: 5px solid #dc2626;
            }
            .alert-warning {
                background-color: #fef3c7;
                color: #92400e;
                border-left: 5px solid #d97706;
            }
            .badge {
                padding: 4px 10px;
                border-radius: 12px;
                font-size: 0.76rem;
                font-weight: 700;
                display: inline-block;
            }
            .badge-active { background-color: #dcfce7; color: #15803d; }
            .badge-warning { background-color: #fef3c7; color: #92400e; }
            .badge-danger { background-color: #fee2e2; color: #b91c1c; }
            .badge-info { background-color: #e0f2fe; color: #0369a1; }

            /* Responsividad Total para Móviles y Tablets */
            @media (max-width: 992px) {
                body.admin-layout {
                    flex-direction: column;
                }
                .admin-sidebar {
                    width: 100%;
                    border-right: none;
                    border-bottom: 3px solid var(--tg-gold);
                    display: none;
                }
                .admin-sidebar.open {
                    display: flex;
                }
                .menu-toggle-btn {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                }
                .admin-content-body {
                    padding: 18px 15px;
                }
                .admin-topbar {
                    padding: 12px 15px;
                }
            }

            /* Alertas admin sin estilos inline */
            .alert-flash--column {
                flex-direction: column;
                align-items: flex-start;
            }
            .alert-flash-list {
                margin: 6px 0 0 20px;
                padding: 0;
            }
            .admin-user-badge--link {
                text-decoration: none;
            }
            .admin-user-badge-edit-icon {
                font-size: 0.78rem;
                margin-left: 4px;
            }

            /* Shell compartido (Toast y Modal Logout en modo Admin) */
            .bio-toast-container {
                position: fixed;
                bottom: max(24px, calc(16px + env(safe-area-inset-bottom, 0px)));
                right: max(24px, calc(12px + env(safe-area-inset-right, 0px)));
                z-index: 999999;
                display: flex;
                flex-direction: column;
                gap: 10px;
                pointer-events: none;
                max-width: min(420px, calc(100vw - 24px));
            }
            .bio-toast {
                pointer-events: auto;
                background: #151515;
                color: #ffffff;
                border: 1px solid #e4b353;
                border-radius: 8px;
                padding: 12px 18px;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 0.92rem;
                font-weight: 600;
                opacity: 0;
                transform: translateY(15px);
                transition: opacity 0.25s ease, transform 0.25s ease;
                max-width: min(420px, calc(100vw - 24px));
            }
            .bio-toast.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
            .bio-toast--error {
                border-color: #ef4444;
            }
            .bio-toast__icon {
                font-size: 1.15rem;
                flex-shrink: 0;
                color: #e4b353;
            }
            .bio-toast--error .bio-toast__icon {
                color: #ef4444;
            }
            .bio-logout-modal {
                position: fixed;
                inset: 0;
                background: rgba(17, 17, 17, 0.55);
                backdrop-filter: blur(2px);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 99999;
                padding: 20px;
            }
            .bio-logout-modal.is-open {
                display: flex;
            }
            .bio-logout-modal__dialog {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-top: 4px solid #e6a100;
                border-radius: 12px;
                max-width: min(420px, calc(100vw - 24px));
                width: 100%;
                padding: 26px 24px 22px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
                text-align: center;
            }
            .bio-logout-modal__icon {
                width: 52px;
                height: 52px;
                margin: 0 auto 14px;
                border-radius: 50%;
                background: #fdf8f0;
                border: 1px solid #fde68a;
                color: #e6a100;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.35rem;
            }
            .bio-logout-modal__title {
                margin: 0 0 8px;
                font-size: 1.15rem;
                font-weight: 800;
                color: #111111;
            }
            .bio-logout-modal__text {
                margin: 0 0 22px;
                color: #6b7280;
                font-size: 0.9rem;
                line-height: 1.5;
            }
            .bio-logout-modal__actions {
                display: flex;
                gap: 10px;
                justify-content: center;
            }
            .bio-logout-modal__btn {
                flex: 1;
                min-height: 44px;
                padding: 10px 16px;
                border-radius: 8px;
                font-weight: 700;
                cursor: pointer;
            }
            .bio-logout-modal__btn--cancel {
                border: 1px solid #d1d5db;
                background: #f8f9fa;
                color: #374151;
            }
            .bio-logout-modal__btn--confirm {
                border: none;
                background: #111111;
                color: #e6a100;
            }
        </style>
    @else
        <!-- Estilos Globales Tienda Pública Tenebrios Gold (#111111 y #e4b353) -->
        <link rel="stylesheet" href="{{ asset('assets/css/index_style.css') }}?v={{ file_exists(public_path('assets/css/index_style.css')) ? filemtime(public_path('assets/css/index_style.css')) : time() }}">
    @endif
    @stack('styles')
</head>
<body class="{{ request()->is('admin*') ? 'admin-layout' : '' }}">

    @if(request()->is('admin*'))
        <!-- ========================================================== -->
        <!-- MODO PANEL ADMINISTRATIVO UNIFICADO (BIO-GEST)             -->
        <!-- ========================================================== -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="brand">
                <img src="{{ asset('assets/img/LOGO PNG.png') }}" alt="Logo Tenebrios Gold" onerror="this.style.display='none'">
                <div>
                    <h2>TENEBRIOS GOLD</h2>
                    <p>BIO-GEST Admin</p>
                </div>
            </div>

            <ul class="menu">
                <li class="{{ request()->is('admin/inicio*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/inicio') }}">
                        <i class="fa-solid fa-gauge"></i> Inicio
                    </a>
                </li>
                <li class="{{ (request()->is('admin/estadisticas*') || request()->is('admin/reportes*')) ? 'active' : '' }}">
                    <a href="{{ url('/admin/estadisticas') }}">
                        <i class="fa-solid fa-chart-line"></i> Estadísticas
                    </a>
                </li>
                <li class="{{ request()->is('admin/pedidos*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/pedidos') }}">
                        <i class="fa-solid fa-receipt"></i> Pedidos
                    </a>
                </li>
                <li class="{{ request()->is('admin/productos*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/productos') }}">
                        <i class="fa-solid fa-cubes"></i> Productos
                    </a>
                </li>
                <li class="{{ (request()->is('admin/inventario*') && !request()->is('admin/alertas-stock*')) ? 'active' : '' }}">
                    <a href="{{ url('/admin/inventario') }}">
                        <i class="fa-solid fa-boxes-stacked"></i> Inventario
                    </a>
                </li>
                <li class="{{ request()->is('admin/alertas-stock*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/alertas-stock') }}">
                        <i class="fa-solid fa-triangle-exclamation"></i> Alertas Stock
                        @if(isset($conteoAlertasStock) && $conteoAlertasStock > 0)
                            <span class="badge-stock-danger">{{ $conteoAlertasStock }}</span>
                        @else
                            <span class="badge-stock-zero">0</span>
                        @endif
                    </a>
                </li>
                <li class="{{ request()->is('admin/promociones*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/promociones') }}">
                        <i class="fa-solid fa-tags"></i> Promociones
                    </a>
                </li>
                <li class="{{ request()->is('admin/chats*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/chats') }}">
                        <i class="fa-solid fa-comments"></i> Chats
                    </a>
                </li>
                <li class="{{ request()->is('admin/usuarios*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/usuarios') }}">
                        <i class="fa-solid fa-users"></i> Usuarios
                    </a>
                </li>
                <li class="{{ request()->is('admin/seguridad*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/seguridad') }}">
                        <i class="fa-solid fa-shield-halved"></i> Seguridad
                    </a>
                </li>
                <li class="{{ request()->is('admin/ajustes*') ? 'active' : '' }}">
                    <a href="{{ url('/admin/ajustes') }}">
                        <i class="fa-solid fa-gear"></i> Ajustes
                    </a>
                </li>
                <li class="{{ request()->is('admin/perfil*') ? 'active' : '' }}">
                    <a href="{{ route('admin.perfil.index') }}">
                        <i class="fa-solid fa-user-gear"></i> Mi Perfil
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout-admin">
                        <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button type="button" class="menu-toggle-btn" onclick="document.getElementById('adminSidebar').classList.toggle('open')" aria-label="Menú">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="admin-topbar-title">
                        @yield('header_title', 'Panel de Administración BIO-GEST')
                    </div>
                </div>
                <a href="{{ route('admin.perfil.index') }}" class="admin-user-badge admin-user-badge--link" title="Ir a Mi Perfil de Administrador">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>{{ auth()->user()->nombre_completo ?? 'Administrador' }}</span>
                    <i class="fa-solid fa-pen-to-square admin-user-badge-edit-icon"></i>
                </a>
            </header>

            <main class="admin-content-body">
                @if(session('success'))
                    <div class="alert-flash alert-success">
                        <span><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-flash alert-error">
                        <span><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-flash alert-error alert-flash--column">
                        <div><i class="fa-solid fa-circle-exclamation"></i> <strong>Por favor corrige los siguientes errores:</strong></div>
                        <ul class="alert-flash-list">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        <!-- ========================================================== -->
        <!-- MODO TIENDA PÚBLICA Y CLIENTE (TENEBRIOS GOLD)             -->
        <!-- ========================================================== -->
        <header class="main-header">
            <button type="button"
                    class="mobile-nav-toggle"
                    id="mobileNavToggle"
                    aria-label="Abrir menú de navegación"
                    aria-expanded="false"
                    aria-controls="mainNavDrawer">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>

            <a href="{{ route('home') }}" class="logo-area">
                <div class="placeholder-box logo-img logo-placeholder">
                    <img src="{{ asset('assets/img/LOGO PNG.png') }}" alt="Logo Tenebrios Gold" class="logo-img">
                </div>
                <div class="brand-text">
                    <h1>TENEBRIOS GOLD</h1>
                    <p>Alimentos vivos de calidad</p>
                </div>
            </a>

            <!-- Buscador General con Desplegable de Sugerencias en Tiempo Real -->
            <div class="search-container">
                <form action="{{ route('catalogo.index') }}" method="GET" class="search-bar" id="headerSearchForm" autocomplete="off">
                    <input type="text" name="q" id="headerSearchInput" value="{{ request('q') }}" placeholder="Buscar larvas, pie de cría, kits..." autocomplete="off">
                    <button type="submit" aria-label="Buscar"><i class="fas fa-search" aria-hidden="true"></i></button>
                </form>

                <div id="searchSuggestionsDropdown" class="search-suggestions-dropdown">
                    <!-- Rellenado dinámicamente vía JS -->
                </div>
            </div>

            <div class="user-actions">
                @auth
                    @php
                        $userHeaderRoute = auth()->user()->esAdmin() ? route('admin.inicio') : route('cliente.cuenta');
                    @endphp
                    <a href="{{ $userHeaderRoute }}" class="action-item account-action" title="Mi Cuenta" aria-label="Mi Cuenta">
                        <i class="far fa-user" aria-hidden="true"></i>
                        <span class="action-label">Hola, {{ strtok(auth()->user()->nombre, ' ') }}</span>
                    </a>
                    <form id="publicLogoutForm" action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="button" class="action-item logout-action" title="Cerrar sesión" aria-label="Cerrar sesión" onclick="abrirModalLogoutApp('publicLogoutForm')">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                            <span class="action-label">Salir</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="action-item account-action" title="Iniciar sesión" aria-label="Iniciar sesión">
                        <i class="far fa-user" aria-hidden="true"></i>
                        <span class="action-label">Iniciar sesión</span>
                    </a>
                @endauth

                @if(!(auth()->check() && auth()->user()->esAdmin()))
                    <a href="{{ route('carrito.index') }}" class="action-item cart-btn" title="Ver carrito" aria-label="Ver carrito de compras">
                        <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                        <span class="cart-count" id="cart-count">
                            {{ session('carrito') ? collect(session('carrito'))->sum('cantidad') : 0 }}
                        </span>
                    </a>
                @endif
            </div>
        </header>

        <div class="mobile-nav-backdrop" id="mobileNavBackdrop" aria-hidden="true"></div>

        <nav class="main-nav" id="mainNavDrawer" aria-label="Navegación principal">
            <div class="mobile-drawer-header">
                <span class="mobile-drawer-brand">TENEBRIOS <span>GOLD</span></span>
                <button type="button" class="mobile-nav-close" id="mobileNavClose" aria-label="Cerrar menú de navegación">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'active' : '' }}">Productos</a></li>
                <li><a href="{{ route('calculadora.index') }}" class="{{ request()->routeIs('calculadora.*') ? 'active' : '' }}">Calculadora de Alimento</a></li>
                <li><a href="{{ route('envios') }}" class="{{ request()->routeIs('envios') ? 'active' : '' }}">Envíos y Garantías</a></li>
                <li><a href="{{ route('nosotros') }}" class="{{ request()->routeIs('nosotros') ? 'active' : '' }}">¿Quiénes somos?</a></li>
                <li><a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">Preguntas Frecuentes</a></li>
                <li><a href="{{ route('contacto.index') }}" class="{{ request()->routeIs('contacto.*') ? 'active' : '' }}">Contacto</a></li>
                @auth
                    @if(!auth()->user()->esAdmin())
                        <li><a href="{{ route('cliente.chat.index') }}" class="{{ request()->routeIs('cliente.chat.*') ? 'active' : '' }}"><i class="fas fa-comments" aria-hidden="true"></i> Chat en Vivo</a></li>
                    @endif
                @endauth
            </ul>
            <div class="mobile-drawer-footer">
                @auth
                    <a href="{{ $userHeaderRoute }}" class="drawer-account-btn">
                        <i class="far fa-user" aria-hidden="true"></i> Mi cuenta ({{ strtok(auth()->user()->nombre, ' ') }})
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="drawer-logout-form">
                        @csrf
                        <button type="submit" class="drawer-logout-btn">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="drawer-account-btn">
                        <i class="far fa-user" aria-hidden="true"></i> Iniciar sesión
                    </a>
                    <a href="{{ route('registro') }}" class="drawer-register-btn">
                        <i class="fas fa-user-plus" aria-hidden="true"></i> Crear cuenta
                    </a>
                @endauth
            </div>
        </nav>

        @if(!View::hasSection('ocultar_alertas_globales'))
            @if(session('success'))
                <div class="global-flash-alert global-flash-alert--success" role="status">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('warning'))
                <div class="global-flash-alert global-flash-alert--warning" role="status">
                    <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="global-flash-alert global-flash-alert--error" role="alert">
                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        @endif

        <main>
            @yield('content')
        </main>

        <footer class="main-footer">
            <div class="footer-top">
                <div class="footer-col brand-col">
                    <div class="footer-logo-placeholder">
                        <img src="{{ asset('assets/img/Logo.jpeg') }}" alt="Logo Tenebrios Gold" class="footer-logo">
                    </div>
                    <h4 class="footer-brand">TENEBRIOS <span>GOLD</span></h4>
                    <p>Alimento vivo y pie de cr&iacute;a con garant&iacute;a de llegada viva.</p>
                </div>
                <div class="footer-col info-col">
                    <h4>Informaci&oacute;n</h4>
                    <ul>
                        <li><a href="{{ route('nosotros') }}"><i class="fas fa-chevron-right"></i> &iquest;Qui&eacute;nes somos?</a></li>
                        <li><a href="{{ route('envios') }}"><i class="fas fa-chevron-right"></i> Env&iacute;os y reembolso por mortalidad</a></li>
                        <li><a href="{{ route('faq') }}"><i class="fas fa-chevron-right"></i> Preguntas frecuentes</a></li>
                        <li><a href="{{ route('contacto.index') }}"><i class="fas fa-chevron-right"></i> Contacto</a></li>
                    </ul>
                </div>
                <div class="footer-col social-col">
                    <h4>S&iacute;guenos</h4>
                    <p>Novedades, cuidados y promociones en nuestras redes.</p>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/p/Tenebrios-Gold-61582875604473/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook Tenebrios Gold"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/tenebriosgold/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram Tenebrios Gold"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@tenebriosgold?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok Tenebrios Gold"><i class="fab fa-tiktok"></i></a>
                        <a href="https://api.whatsapp.com/send?phone=573243007206&token=eyJhbGciOiJFUzI1NiIsInR5cCI6IkpXVCIsImtpZCI6IjEyNSJ9.eyJleHAiOjE3OTU3MjEzNzEsInBob25lIjoiNTczMjQzMDA3MjA2IiwidGV4dCI6IiIsImNvbnRleHQiOiJBZmlBUlVBNV9HR21aZk8yRGVvczA0dEphUVB6MUxhMGtsdGdxdnV2TGQzQ2d2X19mYTBUTDMycGIwWDNRUTlXQWJJelEwT3M3SWMwb0lmWm81UlFudFFLenFmSkp4cVdWQWhBYk1TUXZrYUZGeGZCMGUxNWx3NEZyMEJqZ1lUeDBNVzRlUHB2UVlVSlBsa3o0bFVkSmFDTk9RIiwic291cmNlIjoiIiwiYXBwIjoiZmFjZWJvb2sifQ.Yz93kGA0GPrWyPWuHJfcjBA4RxazwiHBpXRtspQhxOd6UyuV5_jFsnLFHy-UWWCvIt3f2HderMNYV9Hpu7pXSQ&fbclid=IwVERDUAV0FnhleHRuA2FlbQIxMABwZG9mBXNydGMGYXBwX2lkDDM1MDY4NTUzMTcyOAABHwYd_5LL7FnP5LFtxCvKcKyIEiVPiHBnpJYJwAdBDjAvuE8oqCg0yWFx_aSc_aem_NnQ69G1mRvEqJxuHiJrRrA" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp Tenebrios Gold"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Tenebrios Gold. Todos los derechos reservados.</p>
            </div>
        </footer>
    @endif

    <!-- Contenedor Global de Notificaciones Toast -->
    <div id="bioToastContainer" class="bio-toast-container" aria-live="polite" aria-atomic="true"></div>

    <script>
        // Función global para alternar visibilidad de contraseñas y clase de ícono (fa-eye / fa-eye-slash)
        window.togglePasswordVisibility = function (inputId, iconEl) {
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
        };

        // Función global de notificaciones Toast (BIO-GEST / Tenebrios Gold)
        window.showToast = function (message, type = 'success') {
            const container = document.getElementById('bioToastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'bio-toast' + (type === 'error' ? ' bio-toast--error' : (type === 'info' ? ' bio-toast--info' : ''));
            toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

            const iconClass = type === 'error' ? 'fa-circle-xmark' : (type === 'info' ? 'fa-circle-info' : 'fa-circle-check');
            const icon = document.createElement('i');
            icon.className = `fa-solid ${iconClass} bio-toast__icon`;
            icon.setAttribute('aria-hidden', 'true');

            const msgSpan = document.createElement('span');
            msgSpan.className = 'bio-toast__message';
            msgSpan.textContent = message;

            toast.appendChild(icon);
            toast.appendChild(msgSpan);
            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.add('is-visible');
            });

            setTimeout(() => {
                toast.classList.remove('is-visible');
                setTimeout(() => toast.remove(), 260);
            }, 3500);
        };

        // Navegación tablet horizontal y Drawer móvil accesible (focus-trap, scroll lock, swipe y Escape)
        (function () {
            const toggleBtn = document.getElementById('mobileNavToggle');
            const closeBtn = document.getElementById('mobileNavClose');
            const drawer = document.getElementById('mainNavDrawer');
            const backdrop = document.getElementById('mobileNavBackdrop');
            const navList = drawer ? drawer.querySelector('ul') : null;

            const updateTabletNavIndicators = () => {
                if (!drawer || !navList) return;
                const isTabletRange = window.innerWidth >= 992 && window.innerWidth <= 1180;
                if (!isTabletRange || navList.scrollWidth <= navList.clientWidth + 2) {
                    drawer.classList.remove('can-scroll-left', 'can-scroll-right');
                    return;
                }
                drawer.classList.toggle('can-scroll-left', navList.scrollLeft > 4);
                drawer.classList.toggle('can-scroll-right', navList.scrollLeft + navList.clientWidth < navList.scrollWidth - 4);
            };

            if (navList) {
                navList.addEventListener('scroll', updateTabletNavIndicators, { passive: true });
                const activeLink = navList.querySelector('a.active');
                if (activeLink && window.innerWidth >= 992 && window.innerWidth <= 1180) {
                    activeLink.scrollIntoView({ inline: 'center', block: 'nearest' });
                }
            }

            if (toggleBtn && drawer && backdrop) {
                let lockedScrollY = 0;
                let lastFocusedElement = null;

                const getFocusableInDrawer = () => {
                    return Array.from(
                        drawer.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')
                    ).filter(el => el.offsetParent !== null || el.getClientRects().length > 0);
                };

                const lockBackgroundScroll = (shouldLock) => {
                    if (shouldLock) {
                        if (!document.body.classList.contains('nav-drawer-open')) {
                            lockedScrollY = window.scrollY || window.pageYOffset || 0;
                            document.documentElement.classList.add('nav-drawer-open');
                            document.body.classList.add('nav-drawer-open');
                            document.body.style.top = `-${lockedScrollY}px`;
                        }
                    } else if (document.body.classList.contains('nav-drawer-open')) {
                        document.documentElement.classList.remove('nav-drawer-open');
                        document.body.classList.remove('nav-drawer-open');
                        document.body.style.top = '';
                        window.scrollTo(0, lockedScrollY);
                    }
                };

                const syncDrawerAria = () => {
                    const isMobileViewport = window.innerWidth <= 991;
                    const isOpen = drawer.classList.contains('is-open');
                    if (isMobileViewport) {
                        drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                        if (isOpen) {
                            drawer.setAttribute('aria-modal', 'true');
                        } else {
                            drawer.removeAttribute('aria-modal');
                        }
                    } else {
                        drawer.removeAttribute('aria-hidden');
                        drawer.removeAttribute('aria-modal');
                    }
                };

                const setDrawerOpen = (isOpen, options = {}) => {
                    const { restoreFocus = false } = options;
                    if (isOpen) {
                        lastFocusedElement = document.activeElement;
                    }

                    drawer.classList.toggle('is-open', isOpen);
                    backdrop.classList.toggle('is-open', isOpen);
                    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    backdrop.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                    lockBackgroundScroll(isOpen);
                    syncDrawerAria();

                    if (isOpen) {
                        const targetFocus = closeBtn || getFocusableInDrawer()[0];
                        if (targetFocus) {
                            targetFocus.focus();
                            requestAnimationFrame(() => {
                                if (drawer.classList.contains('is-open') && !drawer.contains(document.activeElement)) {
                                    targetFocus.focus();
                                }
                            });
                        }
                    } else if (restoreFocus) {
                        const isValidLast = lastFocusedElement
                            && lastFocusedElement !== document.body
                            && lastFocusedElement !== document.documentElement
                            && typeof lastFocusedElement.focus === 'function';
                        const restoreTarget = isValidLast ? lastFocusedElement : toggleBtn;
                        restoreTarget.focus();
                    }
                };

                toggleBtn.addEventListener('click', () => {
                    setDrawerOpen(!drawer.classList.contains('is-open'), { restoreFocus: true });
                });

                if (closeBtn) {
                    closeBtn.addEventListener('click', () => {
                        setDrawerOpen(false, { restoreFocus: true });
                    });
                }

                backdrop.addEventListener('click', () => {
                    setDrawerOpen(false, { restoreFocus: true });
                });

                drawer.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', () => setDrawerOpen(false));
                });

                // Cierre accesible con Escape y Focus-Trap con Tab / Shift+Tab
                document.addEventListener('keydown', (e) => {
                    if (!drawer.classList.contains('is-open') || window.innerWidth > 991) return;

                    if (e.key === 'Escape') {
                        e.preventDefault();
                        setDrawerOpen(false, { restoreFocus: true });
                        return;
                    }

                    if (e.key === 'Tab') {
                        const focusable = getFocusableInDrawer();
                        if (focusable.length === 0) {
                            e.preventDefault();
                            return;
                        }
                        const first = focusable[0];
                        const last = focusable[focusable.length - 1];

                        if (e.shiftKey) {
                            if (document.activeElement === first || !drawer.contains(document.activeElement)) {
                                e.preventDefault();
                                last.focus();
                            }
                        } else if (document.activeElement === last || !drawer.contains(document.activeElement)) {
                            e.preventDefault();
                            first.focus();
                        }
                    }
                });

                // Cierre por gesto Swipe hacia la izquierda en drawer o backdrop
                let touchStartX = 0;
                let touchStartY = 0;
                let touchStartTime = 0;
                let currentDragX = 0;
                let isHorizontalSwipe = false;

                const resetSwipeStyles = () => {
                    drawer.style.transition = '';
                    drawer.style.transform = '';
                };

                drawer.addEventListener('touchstart', (e) => {
                    if (!drawer.classList.contains('is-open') || e.touches.length !== 1) return;
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                    touchStartTime = Date.now();
                    currentDragX = 0;
                    isHorizontalSwipe = false;
                }, { passive: true });

                drawer.addEventListener('touchmove', (e) => {
                    if (!drawer.classList.contains('is-open') || e.touches.length !== 1) return;
                    const dx = e.touches[0].clientX - touchStartX;
                    const dy = e.touches[0].clientY - touchStartY;

                    if (!isHorizontalSwipe && dx < -10 && Math.abs(dx) > Math.abs(dy) * 1.2) {
                        isHorizontalSwipe = true;
                        drawer.style.transition = 'none';
                    }

                    if (isHorizontalSwipe) {
                        currentDragX = Math.max(-drawer.offsetWidth, Math.min(0, dx));
                        drawer.style.transform = `translateX(${currentDragX}px)`;
                    }
                }, { passive: true });

                const finishDrawerSwipe = () => {
                    if (!isHorizontalSwipe) return;
                    const elapsed = Date.now() - touchStartTime;
                    const shouldClose = currentDragX < -56 || (currentDragX < -28 && elapsed < 260);
                    resetSwipeStyles();
                    isHorizontalSwipe = false;
                    if (shouldClose) {
                        setDrawerOpen(false, { restoreFocus: true });
                    }
                };

                drawer.addEventListener('touchend', finishDrawerSwipe, { passive: true });
                drawer.addEventListener('touchcancel', () => {
                    resetSwipeStyles();
                    isHorizontalSwipe = false;
                }, { passive: true });

                let backdropTouchX = 0;
                backdrop.addEventListener('touchstart', (e) => {
                    if (e.touches.length === 1) backdropTouchX = e.touches[0].clientX;
                }, { passive: true });
                backdrop.addEventListener('touchend', (e) => {
                    if (!drawer.classList.contains('is-open') || e.changedTouches.length !== 1) return;
                    if (e.changedTouches[0].clientX - backdropTouchX < -40) {
                        setDrawerOpen(false, { restoreFocus: true });
                    }
                }, { passive: true });

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 992 && drawer.classList.contains('is-open')) {
                        setDrawerOpen(false);
                    } else {
                        syncDrawerAria();
                    }
                    updateTabletNavIndicators();
                });

                syncDrawerAria();
                updateTabletNavIndicators();
            }
        })();
    </script>

    @stack('scripts')

    <script>
        // Buscador General en Tiempo Real con Desplegable (Debounce 250ms y ajuste a visualViewport)
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('headerSearchInput');
            const dropdown = document.getElementById('searchSuggestionsDropdown');
            const searchForm = document.getElementById('headerSearchForm');
            const searchContainer = searchInput ? searchInput.closest('.search-container') : null;

            if (searchInput && dropdown && searchForm && searchContainer) {
                let debounceTimer = null;

                const syncDropdownBounds = () => {
                    if (!dropdown.classList.contains('is-open')) return;

                    if (window.innerWidth > 991) {
                        dropdown.style.left = '';
                        dropdown.style.width = '';
                        dropdown.style.maxHeight = '';
                        return;
                    }

                    const vv = window.visualViewport;
                    const vw = vv ? vv.width : document.documentElement.clientWidth;
                    const vh = vv ? vv.height : window.innerHeight;
                    const vvTop = vv ? vv.offsetTop : 0;

                    const containerRect = searchContainer.getBoundingClientRect();
                    const barRect = searchForm.getBoundingClientRect();
                    const sideMargin = 12;
                    const safeWidth = Math.max(220, Math.floor(vw - sideMargin * 2));
                    const offsetLeft = Math.round(sideMargin - containerRect.left);

                    dropdown.style.left = `${offsetLeft}px`;
                    dropdown.style.width = `${safeWidth}px`;

                    const availableBelow = Math.floor((vvTop + vh) - barRect.bottom - 14);
                    const maxAllowedHeight = Math.max(120, Math.min(420, availableBelow));
                    dropdown.style.maxHeight = `${maxAllowedHeight}px`;
                };

                const setDropdownVisible = (isVisible) => {
                    dropdown.classList.toggle('is-open', isVisible);
                    if (isVisible) {
                        syncDropdownBounds();
                    } else {
                        dropdown.style.left = '';
                        dropdown.style.width = '';
                        dropdown.style.maxHeight = '';
                    }
                };

                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    const query = this.value.trim();

                    if (query.length < 2) {
                        setDropdownVisible(false);
                        dropdown.innerHTML = '';
                        return;
                    }

                    debounceTimer = setTimeout(() => {
                        fetch(`/buscar-sugerencias?q=${encodeURIComponent(query)}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            renderSuggestions(data, query);
                        })
                        .catch(err => {
                            console.error('Error fetching suggestions:', err);
                        });
                    }, 250);
                });

                // Cerrar al hacer clic fuera
                document.addEventListener('click', function (e) {
                    if (!searchContainer.contains(e.target)) {
                        setDropdownVisible(false);
                    }
                });

                // Reabrir al enfocar si tiene contenido y garantizar espacio visible ante teclado virtual
                searchInput.addEventListener('focus', function () {
                    if (window.innerWidth <= 991) {
                        const rect = searchForm.getBoundingClientRect();
                        if (rect.top < 0 || rect.bottom > window.innerHeight * 0.55) {
                            searchForm.scrollIntoView({ block: 'start', behavior: 'auto' });
                        }
                    }
                    if (this.value.trim().length >= 2 && dropdown.innerHTML.trim() !== '') {
                        setDropdownVisible(true);
                    }
                });

                // Cerrar con Escape
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        setDropdownVisible(false);
                    }
                });

                window.addEventListener('resize', syncDropdownBounds);
                if (window.visualViewport) {
                    window.visualViewport.addEventListener('resize', syncDropdownBounds);
                    window.visualViewport.addEventListener('scroll', syncDropdownBounds);
                }

                function renderSuggestions(data, query) {
                    if (!data || data.total === 0) {
                        dropdown.innerHTML = `
                            <div class="search-suggest-empty">
                                <i class="fas fa-search" aria-hidden="true"></i>
                                No se encontraron coincidencias para "<strong>${escapeHtml(query)}</strong>"
                            </div>
                        `;
                        setDropdownVisible(true);
                        return;
                    }

                    let html = '';

                    // 1. Productos Activos
                    if (data.productos && data.productos.length > 0) {
                        html += `<div class="search-suggest-group">
                            <i class="fas fa-box-open" aria-hidden="true"></i> Productos (${data.productos.length})
                        </div>`;
                        data.productos.forEach(prod => {
                            html += `
                                <a href="${prod.url}" class="search-suggest-item">
                                    <img src="${prod.imagen}" alt="${escapeHtml(prod.titulo)}" class="search-suggest-thumb" onerror="this.src='/assets/img/Tenebrios_img.png'">
                                    <div class="search-suggest-meta">
                                        <div class="search-suggest-title">${escapeHtml(prod.titulo)}</div>
                                        <div class="search-suggest-sub">${prod.subtitulo}</div>
                                    </div>
                                    <i class="fas fa-chevron-right search-suggest-arrow" aria-hidden="true"></i>
                                </a>
                            `;
                        });
                    }

                    // 2. Preguntas Frecuentes (FAQ)
                    if (data.faqs && data.faqs.length > 0) {
                        html += `<div class="search-suggest-group">
                            <i class="fas fa-circle-question" aria-hidden="true"></i> Preguntas Frecuentes (${data.faqs.length})
                        </div>`;
                        data.faqs.forEach(faq => {
                            html += `
                                <a href="${faq.url}" class="search-suggest-item search-suggest-item--block">
                                    <div class="search-suggest-title"><i class="fas fa-question" aria-hidden="true"></i>${escapeHtml(faq.titulo)}</div>
                                    <div class="search-suggest-sub">${escapeHtml(faq.subtitulo)}</div>
                                </a>
                            `;
                        });
                    }

                    // 3. Políticas de Envío (/envios)
                    if (data.envios && data.envios.length > 0) {
                        html += `<div class="search-suggest-group">
                            <i class="fas fa-truck-fast" aria-hidden="true"></i> Políticas de Envío (${data.envios.length})
                        </div>`;
                        data.envios.forEach(env => {
                            html += `
                                <a href="${env.url}" class="search-suggest-item search-suggest-item--block">
                                    <div class="search-suggest-title"><i class="fas fa-shield-halved" aria-hidden="true"></i>${escapeHtml(env.titulo)}</div>
                                    <div class="search-suggest-sub">${escapeHtml(env.subtitulo)}</div>
                                </a>
                            `;
                        });
                    }

                    // 4. Información Institucional (/nosotros)
                    if (data.institucional && data.institucional.length > 0) {
                        html += `<div class="search-suggest-group">
                            <i class="fas fa-building" aria-hidden="true"></i> Institucional (${data.institucional.length})
                        </div>`;
                        data.institucional.forEach(inst => {
                            html += `
                                <a href="${inst.url}" class="search-suggest-item search-suggest-item--block">
                                    <div class="search-suggest-title"><i class="fas fa-seedling" aria-hidden="true"></i>${escapeHtml(inst.titulo)}</div>
                                    <div class="search-suggest-sub">${escapeHtml(inst.subtitulo)}</div>
                                </a>
                            `;
                        });
                    }

                    // Enlace inferior a catálogo completo
                    html += `
                        <a href="/catalogo?q=${encodeURIComponent(query)}" class="search-suggest-all">
                            Ver todos los resultados en el catálogo <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    `;

                    dropdown.innerHTML = html;
                    setDropdownVisible(true);
                }

                function escapeHtml(str) {
                    if (!str) return '';
                    return str
                        .replace(/&/g, "&amp;")
                        .replace(/</g, "&lt;")
                        .replace(/>/g, "&gt;")
                        .replace(/"/g, "&quot;")
                        .replace(/'/g, "&#039;");
                }
            }
        });
    </script>
    <script>
        // Bloqueo en tiempo real de números en campos de solo letras y de letras en campos numéricos
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[data-only-letters="true"]').forEach(function (input) {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s.'-]/g, '').replace(/\s{2,}/g, ' ');
                });
            });
            document.querySelectorAll('input[data-only-digits]').forEach(function (input) {
                const maxLen = parseInt(input.getAttribute('data-only-digits'), 10) || 10;
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, maxLen);
                });
            });
        });

        window.addEventListener('storage', event => {
            if (event.key === 'biogest_product_catalog_sync') window.location.reload();
        });
    </script>

    @auth
    <script>
        (function () {
            const checkUrl = "{{ route('auth.session.status') }}";
            const homeUrl = "{{ route('home') }}";
            setInterval(async function () {
                try {
                    const res = await fetch(checkUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (res.status === 401 || res.status === 419) {
                        window.location.href = homeUrl;
                        return;
                    }
                    const data = await res.json();
                    if (data && data.active === false) {
                        window.location.href = data.redirect || homeUrl;
                    }
                } catch (e) {
                    // Ignorar errores de red temporales
                }
            }, 4000);
        })();
    </script>
    @endauth
    @auth
    <!-- Modal de Confirmación de Cierre de Sesión -->
    <div id="modalConfirmarLogoutApp" class="bio-logout-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="logoutAppModalTitle">
        <div class="bio-logout-modal__dialog">
            <div class="bio-logout-modal__icon">
                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
            </div>
            <h3 id="logoutAppModalTitle" class="bio-logout-modal__title">
                Cerrar sesión
            </h3>
            <p class="bio-logout-modal__text">
                ¿Estás seguro de que deseas cerrar sesión?
            </p>
            <div class="bio-logout-modal__actions">
                <button type="button" id="logoutAppCancelBtn" class="bio-logout-modal__btn bio-logout-modal__btn--cancel" onclick="cerrarModalLogoutApp()">
                    Cancelar
                </button>
                <button type="button" class="bio-logout-modal__btn bio-logout-modal__btn--confirm" onclick="confirmarLogoutAppSubmit()">
                    Sí, cerrar sesión
                </button>
            </div>
        </div>
    </div>
    <script>
        let logoutAppFormTargetId = null;
        let logoutAppOpenerEl = null;

        function abrirModalLogoutApp(formId) {
            logoutAppFormTargetId = formId || 'publicLogoutForm';
            logoutAppOpenerEl = document.activeElement;
            const modal = document.getElementById('modalConfirmarLogoutApp');
            if (modal) {
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                const cancelBtn = document.getElementById('logoutAppCancelBtn');
                if (cancelBtn) requestAnimationFrame(() => cancelBtn.focus());
            }
        }

        function cerrarModalLogoutApp() {
            const modal = document.getElementById('modalConfirmarLogoutApp');
            if (modal && modal.classList.contains('is-open')) {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                if (logoutAppOpenerEl && typeof logoutAppOpenerEl.focus === 'function') {
                    logoutAppOpenerEl.focus();
                }
            }
            logoutAppFormTargetId = null;
            logoutAppOpenerEl = null;
        }

        function confirmarLogoutAppSubmit() {
            const form = document.getElementById(logoutAppFormTargetId || 'publicLogoutForm');
            if (form) form.submit();
        }

        document.addEventListener('keydown', function (e) {
            const modal = document.getElementById('modalConfirmarLogoutApp');
            if (!modal || !modal.classList.contains('is-open')) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                cerrarModalLogoutApp();
                return;
            }

            if (e.key === 'Tab') {
                const buttons = Array.from(modal.querySelectorAll('button:not([disabled])'));
                if (buttons.length === 0) return;
                const first = buttons[0];
                const last = buttons[buttons.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });

        document.getElementById('modalConfirmarLogoutApp')?.addEventListener('click', function (e) {
            if (e.target === this) cerrarModalLogoutApp();
        });
    </script>
    @endauth
</body>
</html>
