<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#165536">
    <link rel="icon" type="image/png" href="/favicon.png">
    <title>@yield('titulo', 'PuntoKampus — Marketplace UTB')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Marca */
            --verde-principal: #165536;
            --verde-secundario: #256C45;
            --verde-oscuro: #19291D;
            --verde-natural: #629961;

            /* Neutros */
            --crema: #F8F4E9;
            --blanco: #FFFFFF;
            --beige: #E6DBB2;
            --gris-claro: #D9D9D9;

            /* Acentos */
            --amarillo-dorado: #F1AA1F;
            --amarillo-brillante: #FCC42F;
            --lila-pastel: #EADFF2;
            --durazno-pastel: #FCE2C5;
            --azul-pastel: #DCE9F5;
            --verde-pastel: #E3EBD9;

            /* Textos e interacción */
            --texto-principal: #19291D;
            --texto-secundario: #5B6656;
            --borde: #E5E0D6;
            --icono-inactivo: #777777;
            --alerta: #D56716;
            --notificacion: #D81614;

            /* Alias compatibles */
            --primary: var(--verde-principal);
            --primary-dark: var(--verde-secundario);
            --primary-light: var(--verde-pastel);
            --accent: var(--verde-secundario);
            --bg: var(--crema);
            --surface: var(--blanco);
            --text: var(--texto-principal);
            --text-muted: var(--texto-secundario);
            --border: var(--borde);

            /* Radii */
            --radius: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --radius-pill: 9999px;

            /* Elevation */
            --shadow-level-1: 0 2px 8px -2px rgba(25, 41, 29, 0.06), 0 4px 16px -4px rgba(25, 41, 29, 0.04);
            --shadow-level-2: 0 6px 16px -2px rgba(25, 41, 29, 0.10), 0 10px 24px -4px rgba(25, 41, 29, 0.05);
            --shadow-level-3: 0 16px 36px -6px rgba(25, 41, 29, 0.14), 0 8px 16px -4px rgba(25, 41, 29, 0.06);

            --shadow: var(--shadow-level-1);
            --shadow-md: var(--shadow-level-2);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            -webkit-tap-highlight-color: transparent;
        }

        /* =========================================================
           TOP BAR — mobile default, transforms to full nav on desktop
           ========================================================= */
        .top-bar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
        }

        .top-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--texto-principal);
            text-decoration: none;
            white-space: nowrap;
        }

        .top-brand span.campus { color: var(--verde-principal); }

        /* Desktop nav links — hidden on mobile */
        .desktop-nav {
            display: none;
        }

        .desktop-nav a {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--icono-inactivo);
            text-decoration: none;
            padding: 0.4rem 0.75rem;
            border-radius: var(--radius-sm);
            transition: color 0.15s, background 0.15s;
        }

        .desktop-nav a:hover,
        .desktop-nav a.active {
            color: var(--verde-principal);
            background: var(--verde-pastel);
        }

        .user-pill {
            font-size: 0.8rem;
            background: var(--verde-pastel);
            color: var(--verde-principal);
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            text-decoration: none;
            font-family: inherit;
            white-space: nowrap;
            transition: background 0.15s;
        }

        .user-pill:hover { background: var(--beige); }

        /* =========================================================
           MAIN CONTAINER
           ========================================================= */
        .main-container {
            max-width: 100%;
            margin: 0 auto;
            padding: 1rem;
        }

        /* =========================================================
           BOTTOM NAV — mobile only
           ========================================================= */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: var(--surface);
            border-top: 1px solid var(--border);
            display: flex;
            height: 64px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.04);
        }

        body { padding-bottom: 75px; }

        .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--icono-inactivo);
            font-size: 0.72rem;
            font-weight: 600;
            gap: 0.2rem;
            transition: color 0.15s;
            font-family: inherit;
        }

        .nav-item.active { color: var(--verde-principal); }
        .nav-item .icon { font-size: 1.25rem; }

        /* =========================================================
           SHARED COMPONENTS
           ========================================================= */
        .card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            padding: 0 20px;
            border-radius: var(--radius-md);
            font-size: 15px;
            font-weight: 600;
            line-height: 20px;
            letter-spacing: 0.005em;
            cursor: pointer;
            text-decoration: none;
            border: none;
            gap: 0.5rem;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--verde-principal);
            color: var(--blanco);
            width: 100%;
        }

        .btn-primary:hover { background: var(--verde-secundario); }
        .btn-primary:active { transform: translateY(1px); background: var(--verde-oscuro); }

        .btn-accent {
            background: var(--verde-secundario);
            color: var(--blanco);
        }
        .btn-accent:hover { background: var(--verde-oscuro); }

        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--bg);
            border-color: var(--text-muted);
        }

        .badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            font-family: inherit;
        }

        .badge-matriculado { background: var(--verde-pastel); color: var(--verde-principal); }
        .badge-saco10 { background: var(--durazno-pastel); color: #8A3E08; border: 1px solid rgba(241, 170, 31, 0.5); }
        .badge-pendiente { background: var(--durazno-pastel); color: #8A3E08; }
        .badge-entregado { background: var(--verde-pastel); color: var(--verde-principal); }
        .badge-cancelado { background: #FDECEC; color: var(--notificacion); }

        .alert-flash {
            background: var(--verde-pastel);
            border-left: 4px solid var(--verde-principal);
            color: var(--verde-oscuro);
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .alert-error {
            background: #FDECEC;
            border-left: 4px solid var(--notificacion);
            color: #8B1110;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        /* Pantalla de carga con mascota (Splash web) */
        .pk-web-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: var(--blanco);
            display: none;
            align-items: center;
            justify-content: center;
            transition: opacity 0.35s ease;
        }
        .pk-web-loader.visible { display: flex; }
        .pk-web-loader.fade-out { opacity: 0; pointer-events: none; }
        .pk-loader-track { display: flex; align-items: center; gap: 14px; }
        .pk-loader-dots { display: flex; gap: 8px; }
        .pk-loader-dots span {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--verde-principal);
            animation: pkDotBounce 0.9s infinite ease-in-out;
        }
        .pk-loader-dots span:nth-child(2) { animation-delay: 0.15s; }
        .pk-loader-dots span:nth-child(3) { animation-delay: 0.3s; }
        @keyframes pkDotBounce {
            0%, 80%, 100% { opacity: 0.35; transform: scale(0.85); }
            40% { opacity: 1; transform: scale(1.2); }
        }

        @media (forced-colors: active) {
            .btn, .card, .badge, .nav-item.active, .desktop-nav a.active {
                border: 1px solid CanvasText;
            }
        }

        /* =========================================================
           TABLET — ≥ 768px
           ========================================================= */
        @media (min-width: 768px) {
            .main-container {
                max-width: 900px;
                padding: 1.5rem 2rem;
            }
        }

        /* =========================================================
           DESKTOP — ≥ 1024px
           ========================================================= */
        @media (min-width: 1024px) {
            /* Show horizontal desktop nav, hide bottom nav */
            .bottom-nav { display: none; }
            body { padding-bottom: 0; }

            /* Header layout */
            .top-bar {
                padding: 0 2rem;
                height: 60px;
                gap: 1.5rem;
            }

            .top-brand { font-size: 1.3rem; }

            .desktop-nav {
                display: flex;
                align-items: center;
                gap: 0.25rem;
                flex: 1;
                justify-content: center;
            }

            .desktop-nav a {
                font-size: 0.92rem;
                padding: 0.45rem 0.9rem;
            }

            .user-pill {
                font-size: 0.85rem;
                padding: 0.35rem 0.9rem;
            }

            /* Main container */
            .main-container {
                max-width: 1200px;
                padding: 2rem 2.5rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Pantalla de carga inicial con mascota -->
    <div id="pk-web-loader" class="pk-web-loader" aria-hidden="true">
        <div class="pk-loader-track">
            <div class="pk-loader-dots"><span></span><span></span><span></span></div>
            <img src="/images/nutria_corriendo.png" alt="Cargando PuntoKampus" width="96" height="87" style="object-fit:contain;">
        </div>
    </div>
    <script>
        (function() {
            try {
                if (!sessionStorage.getItem('pk_splash_visto')) {
                    var el = document.getElementById('pk-web-loader');
                    el.classList.add('visible');
                    sessionStorage.setItem('pk_splash_visto', '1');
                    window.addEventListener('DOMContentLoaded', function() {
                        setTimeout(function() {
                            el.classList.add('fade-out');
                            setTimeout(function() { el.classList.remove('visible'); }, 360);
                        }, 450);
                    });
                }
            } catch (e) {}
        })();
    </script>

    <!-- Barra Superior / Header -->
    <header class="top-bar">
        <a href="/app" class="top-brand">
            <img src="/images/logo_pk.png" alt="Logo PuntoKampus" width="32" height="32" style="object-fit:contain;">
            <span>Punto<span class="campus">Kampus</span></span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="desktop-nav">
            <a href="/app" class="{{ request()->is('app') || (request()->is('app/tienda*') && !request()->is('app/mi-tienda*')) ? 'active' : '' }}">
                🛍️ Vitrina
            </a>
            @auth
                <a href="/app/mis-pedidos" class="{{ request()->is('app/mis-pedidos*') ? 'active' : '' }}">
                    📦 Mis Pedidos
                </a>
                <a href="/app/mi-tienda" class="{{ request()->is('app/mi-tienda*') ? 'active' : '' }}">
                    🏪 Mi Tienda
                </a>
            @else
                <a href="/app/login">📦 Mis Pedidos</a>
                <a href="/app/login">🏪 Mi Tienda</a>
            @endauth
        </nav>

        <!-- User Pill -->
        @auth
            <a href="/app/cuenta" class="user-pill">
                👤 {{ Str::limit(Auth::user()->nombres ?: Auth::user()->correo, 18) }}
            </a>
        @else
            <a href="/app/login" class="user-pill" style="background:var(--accent); color:white;">
                Entrar
            </a>
        @endauth
    </header>

    <!-- Contenido Principal -->
    <main class="main-container">
        @if (session('mensaje'))
            <div class="alert-flash">{{ session('mensaje') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Barra Inferior — solo visible en móvil (oculta ≥1024px via CSS) -->
    <nav class="bottom-nav">
        <a href="/app" class="nav-item {{ request()->is('app') || (request()->is('app/tienda*') && !request()->is('app/mi-tienda*')) ? 'active' : '' }}">
            <span class="icon">🛍️</span>
            <span>Vitrina</span>
        </a>

        @auth
            <a href="/app/mis-pedidos" class="nav-item {{ request()->is('app/mis-pedidos*') ? 'active' : '' }}">
                <span class="icon">📦</span>
                <span>Mis pedidos</span>
            </a>

            <a href="/app/mi-tienda" class="nav-item {{ request()->is('app/mi-tienda*') ? 'active' : '' }}">
                <span class="icon">🏪</span>
                <span>Mi tienda</span>
            </a>

            <a href="/app/cuenta" class="nav-item {{ request()->is('app/cuenta*') ? 'active' : '' }}">
                <span class="icon">👤</span>
                <span>Cuenta</span>
            </a>
        @else
            <a href="/app/login" class="nav-item">
                <span class="icon">📦</span>
                <span>Mis pedidos</span>
            </a>

            <a href="/app/login" class="nav-item">
                <span class="icon">🏪</span>
                <span>Mi tienda</span>
            </a>

            <a href="/app/login" class="nav-item {{ request()->is('app/login*') ? 'active' : '' }}">
                <span class="icon">👤</span>
                <span>Entrar</span>
            </a>
        @endauth
    </nav>

    @yield('scripts')
</body>
</html>
