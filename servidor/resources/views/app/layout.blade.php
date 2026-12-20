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

            /* Bordes redondeados con vida */
            --radius: 20px;
            --radius-lg: 24px;
            --radius-md: 12px;
            --radius-sm: 10px;
            --radius-pill: 9999px;

            /* Elevación y sombras modernas */
            --shadow-level-1: 0 2px 10px -2px rgba(25, 41, 29, 0.06), 0 6px 20px -4px rgba(25, 41, 29, 0.05);
            --shadow-level-2: 0 10px 28px -6px rgba(22, 85, 54, 0.14), 0 4px 12px -2px rgba(25, 41, 29, 0.06);
            --shadow-level-3: 0 20px 44px -8px rgba(25, 41, 29, 0.18), 0 8px 20px -4px rgba(25, 41, 29, 0.08);
            --shadow-cta: 0 4px 14px -2px rgba(22, 85, 54, 0.34);

            --shadow: var(--shadow-level-1);
            --shadow-md: var(--shadow-level-2);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--crema);
            color: var(--texto-principal);
            line-height: 1.45;
            -webkit-tap-highlight-color: transparent;
            padding-bottom: 84px;
        }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--verde-principal);
            outline-offset: 2px;
        }

        /* =========================================================
           APP SHELL — Mobile header + Desktop Left Sidebar
           ========================================================= */
        .app-shell {
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
        }

        .sidebar {
            display: none;
        }

        .top-bar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(25, 41, 29, 0.07);
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px -4px rgba(25, 41, 29, 0.07);
        }

        .top-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-weight: 800;
            font-size: 1.12rem;
            color: var(--texto-principal);
            text-decoration: none;
            white-space: nowrap;
            letter-spacing: -0.02em;
        }

        .top-brand span.campus { color: var(--verde-principal); }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            background: var(--verde-pastel);
            color: var(--verde-principal);
            padding: 0.38rem 0.8rem;
            border-radius: var(--radius-pill);
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: transform 0.15s, background 0.15s, box-shadow 0.15s;
            box-shadow: 0 2px 6px rgba(22, 85, 54, 0.1);
        }

        .user-pill:hover { background: var(--beige); transform: translateY(-1px); }

        .app-workspace {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .workspace-topbar {
            display: none;
        }

        .main-container {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0.85rem 1rem 1.5rem;
        }

        /* =========================================================
           FLOATING BOTTOM NAV — mobile only
           ========================================================= */
        .bottom-nav {
            position: fixed;
            bottom: 0.65rem;
            left: 0.75rem;
            right: 0.75rem;
            z-index: 50;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(25, 41, 29, 0.08);
            border-radius: 20px;
            display: flex;
            height: 62px;
            padding: 0 0.35rem;
            box-shadow: 0 10px 28px -6px rgba(25, 41, 29, 0.18), 0 2px 8px rgba(25, 41, 29, 0.06);
        }

        .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--icono-inactivo);
            font-size: 0.7rem;
            font-weight: 600;
            gap: 0.2rem;
            border-radius: 14px;
            margin: 5px 2px;
            transition: color 0.15s, background 0.15s;
        }

        .nav-item.active {
            color: var(--verde-principal);
            background: var(--verde-pastel);
            font-weight: 700;
        }

        .nav-item { position: relative; }

        .pk-nav-badge {
            display: none;
            position: absolute;
            top: 4px;
            right: 12px;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 9999px;
            background: var(--notificacion);
            color: var(--blanco);
            font-size: 0.64rem;
            font-weight: 800;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        .pk-nav-badge.visible { display: inline-flex; }

        .sidebar-count-pill {
            margin-left: auto;
            display: none;
            min-width: 22px;
            height: 20px;
            padding: 0 6px;
            border-radius: 9999px;
            background: var(--verde-pastel);
            color: var(--verde-principal);
            font-size: 0.72rem;
            font-weight: 800;
            align-items: center;
            justify-content: center;
        }
        .sidebar-count-pill.visible { display: inline-flex; }
        .sidebar-link[aria-current="page"] .sidebar-count-pill {
            background: rgba(255,255,255,0.22);
            color: var(--blanco);
        }

        .pk-fav-btn {
            width: 32px;
            height: 32px;
            border-radius: 9999px;
            border: 1px solid rgba(25, 41, 29, 0.1);
            background: rgba(255, 255, 255, 0.94);
            color: var(--icono-inactivo);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.15s ease, color 0.15s ease, background 0.15s ease, border-color 0.15s ease;
            box-shadow: 0 2px 8px rgba(25, 41, 29, 0.1);
            padding: 0;
            flex-shrink: 0;
        }
        .pk-fav-btn:hover { transform: scale(1.08); color: var(--notificacion); }
        .pk-fav-btn.is-fav {
            color: var(--notificacion);
            border-color: rgba(216, 22, 20, 0.25);
            background: #FFF5F5;
        }
        .pk-fav-btn.is-fav svg { fill: var(--notificacion); }

        .pk-filter-bar {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
            margin-bottom: 0.9rem;
        }
        .pk-filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            height: 34px;
            padding: 0 0.85rem;
            border-radius: var(--radius-pill);
            border: 1px solid var(--borde);
            background: var(--blanco);
            color: var(--texto-secundario);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s ease;
            box-shadow: 0 1px 4px rgba(25, 41, 29, 0.04);
        }
        .pk-filter-chip:hover {
            border-color: rgba(22, 85, 54, 0.3);
            color: var(--verde-principal);
        }
        .pk-filter-chip.active {
            background: linear-gradient(135deg, var(--verde-principal) 0%, var(--verde-secundario) 100%);
            color: var(--blanco);
            border-color: transparent;
            box-shadow: 0 4px 12px -3px rgba(22, 85, 54, 0.35);
        }
        .pk-filter-chip .pk-chip-count {
            font-size: 0.72rem;
            padding: 0.08rem 0.42rem;
            border-radius: 9999px;
            background: var(--crema);
            color: var(--texto-principal);
            font-weight: 700;
        }
        .pk-filter-chip.active .pk-chip-count {
            background: rgba(255, 255, 255, 0.22);
            color: var(--blanco);
        }

        /* =========================================================
           SHARED COMPONENTS — Compact, soft borders & elevation
           ========================================================= */
        .card {
            background: var(--blanco);
            border-radius: var(--radius);
            padding: 1.1rem 1.25rem;
            margin-bottom: 0.9rem;
            border: 1px solid rgba(25, 41, 29, 0.07);
            box-shadow: var(--shadow);
            transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 1rem;
            border-radius: var(--radius-md);
            font-size: 0.88rem;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            gap: 0.45rem;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease, border-color 0.16s ease;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--verde-principal) 0%, var(--verde-secundario) 100%);
            color: var(--blanco);
            width: 100%;
            box-shadow: var(--shadow-cta);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px -2px rgba(22, 85, 54, 0.42);
        }
        .btn-primary:active { transform: translateY(0); }

        .btn-accent {
            background: var(--verde-secundario);
            color: var(--blanco);
            box-shadow: var(--shadow-cta);
        }
        .btn-accent:hover { background: var(--verde-oscuro); transform: translateY(-1px); }

        .btn-secondary {
            background: var(--blanco);
            color: var(--texto-principal);
            border: 1px solid var(--borde);
            box-shadow: 0 1px 4px rgba(25, 41, 29, 0.05);
        }

        .btn-secondary:hover {
            background: var(--verde-pastel);
            border-color: rgba(22, 85, 54, 0.25);
            color: var(--verde-principal);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.22rem 0.6rem;
            border-radius: var(--radius-pill);
            font-family: inherit;
        }

        .badge-matriculado { background: var(--verde-pastel); color: var(--verde-principal); }
        .badge-saco10 { background: var(--durazno-pastel); color: #8A3E08; border: 1px solid rgba(241, 170, 31, 0.45); }
        .badge-pendiente { background: var(--durazno-pastel); color: #8A3E08; }
        .badge-entregado { background: var(--verde-pastel); color: var(--verde-principal); }
        .badge-cancelado { background: #FDECEC; color: var(--notificacion); }

        .alert-flash {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            background: #E3EBD9;
            border: 1.5px solid rgba(22, 85, 54, 0.35);
            border-left: 4px solid var(--verde-principal);
            color: var(--verde-principal);
            padding: 0.78rem 1.05rem;
            border-radius: 14px;
            margin-bottom: 0.9rem;
            font-size: 0.88rem;
            font-weight: 700;
            box-shadow: 0 6px 16px -4px rgba(22, 85, 54, 0.16);
        }

        .pk-toast-region {
            position: fixed;
            bottom: 82px;
            right: 1.25rem;
            z-index: 260;
            pointer-events: none;
        }

        .pk-toast-popover {
            pointer-events: auto;
            position: fixed;
            inset: auto 1.25rem 82px auto;
            margin: 0;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: linear-gradient(135deg, var(--verde-principal) 0%, var(--verde-secundario) 100%);
            color: var(--blanco);
            padding: 0.78rem 1rem;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(22, 85, 54, 0.32);
            display: none;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.85rem;
            font-weight: 600;
            max-width: min(370px, calc(100vw - 2rem));
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.2s ease, transform 0.2s ease, display 0.2s;
            transition-behavior: allow-discrete;
        }

        .pk-toast-popover:is(:popover-open, .\:popover-open),
        .pk-toast-popover.is-open {
            display: flex;
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .pk-toast-popover {
                transition: none;
                transform: none;
            }
        }

        .alert-error {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            background: #FDECEC;
            border: 1px solid rgba(216, 22, 20, 0.25);
            color: #8B1110;
            padding: 0.7rem 1rem;
            border-radius: var(--radius-md);
            margin-bottom: 0.9rem;
            font-size: 0.88rem;
            font-weight: 500;
            box-shadow: var(--shadow);
        }

        .form-control {
            width: 100%;
            padding: 0.58rem 0.85rem;
            border: 1.5px solid var(--borde);
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            font-family: inherit;
            background: var(--blanco);
            color: var(--texto-principal);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus {
            border-color: var(--verde-principal);
            box-shadow: 0 0 0 3px rgba(22, 85, 54, 0.14);
            outline: none;
        }

        /* Pantalla de carga con mascota */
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
            .btn, .card, .badge, .nav-item.active, .sidebar-link[aria-current="page"] {
                border: 1.5px solid CanvasText;
            }
        }

        /* =========================================================
           TABLET — ≥ 768px
           ========================================================= */
        @media (min-width: 768px) {
            .main-container {
                max-width: 960px;
                padding: 1rem 1.5rem 2rem;
            }
        }

        /* =========================================================
           DESKTOP SIDEBAR SHELL — ≥ 1024px
           ========================================================= */
        @media (min-width: 1024px) {
            body { padding-bottom: 0; }

            .top-bar, .bottom-nav { display: none; }

            .app-shell {
                display: grid;
                grid-template-columns: 248px minmax(0, 1fr);
                min-height: 100dvh;
            }

            .sidebar {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: sticky;
                top: 0;
                height: 100dvh;
                padding: 1.1rem 0.9rem;
                background: rgba(255, 255, 255, 0.94);
                backdrop-filter: blur(14px);
                border-right: 1px solid rgba(25, 41, 29, 0.08);
                box-shadow: 4px 0 24px -8px rgba(25, 41, 29, 0.07);
                z-index: 30;
            }

            .sidebar-brand {
                display: flex;
                align-items: center;
                gap: 0.6rem;
                padding: 0.35rem 0.4rem 0.95rem;
                border-bottom: 1px solid rgba(25, 41, 29, 0.07);
                margin-bottom: 0.85rem;
                text-decoration: none;
            }

            .sidebar-brand-text {
                display: flex;
                flex-direction: column;
                line-height: 1.15;
            }

            .sidebar-brand-title {
                font-size: 1.1rem;
                font-weight: 800;
                color: var(--texto-principal);
                letter-spacing: -0.02em;
            }

            .sidebar-brand-title span { color: var(--verde-principal); }

            .sidebar-brand-sub {
                font-size: 0.68rem;
                font-weight: 700;
                color: var(--verde-secundario);
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .sidebar-section-label {
                font-size: 0.68rem;
                font-weight: 700;
                color: var(--icono-inactivo);
                text-transform: uppercase;
                letter-spacing: 0.06em;
                padding: 0 0.7rem 0.4rem;
            }

            .sidebar-nav {
                display: flex;
                flex-direction: column;
                gap: 0.28rem;
            }

            .sidebar-link {
                display: flex;
                align-items: center;
                gap: 0.65rem;
                padding: 0.62rem 0.85rem;
                border-radius: 14px;
                font-size: 0.88rem;
                font-weight: 600;
                color: var(--texto-secundario);
                text-decoration: none;
                transition: all 0.16s ease;
                border: 1px solid transparent;
            }

            .sidebar-link:hover {
                background: var(--verde-pastel);
                color: var(--verde-principal);
                transform: translateX(2px);
            }

            .sidebar-link[aria-current="page"] {
                background: linear-gradient(135deg, var(--verde-principal) 0%, var(--verde-secundario) 100%);
                color: var(--blanco);
                font-weight: 700;
                box-shadow: 0 6px 16px -4px rgba(22, 85, 54, 0.34);
            }

            .sidebar-footer {
                padding-top: 0.85rem;
                border-top: 1px solid rgba(25, 41, 29, 0.07);
            }

            .sidebar-user-card {
                display: flex;
                align-items: center;
                gap: 0.6rem;
                padding: 0.6rem 0.7rem;
                border-radius: 16px;
                background: var(--crema);
                border: 1px solid var(--borde);
                text-decoration: none;
                color: inherit;
                transition: all 0.15s ease;
            }

            .sidebar-user-card:hover {
                border-color: rgba(22, 85, 54, 0.3);
                box-shadow: var(--shadow);
            }

            .sidebar-avatar {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                background: var(--verde-pastel);
                color: var(--verde-principal);
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: 0.9rem;
                flex-shrink: 0;
            }

            .workspace-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0.75rem 1.75rem 0.25rem;
                max-width: 1200px;
                width: 100%;
                margin: 0 auto;
            }

            .workspace-breadcrumb {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                font-size: 0.78rem;
                font-weight: 700;
                color: var(--texto-secundario);
                background: rgba(255, 255, 255, 0.75);
                padding: 0.32rem 0.75rem;
                border-radius: var(--radius-pill);
                border: 1px solid rgba(25, 41, 29, 0.07);
            }

            .main-container {
                max-width: 1200px;
                padding: 0.75rem 1.75rem 2.25rem;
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
                        }, 420);
                    });
                }
            } catch (e) {}
        })();
    </script>

    @php
        $esVitrina = request()->is('app') || (request()->is('app/tienda*') && !request()->is('app/mi-tienda*'));
        $esFavoritos = request()->is('app/favoritos*');
        $esCarrito = request()->is('app/carrito*');
        $esPedidos = request()->is('app/mis-pedidos*');
        $esMiTienda = request()->is('app/mi-tienda*');
        $esCuenta = request()->is('app/cuenta*');
        $esLogin = request()->is('app/login*') || request()->is('app/registro*');
    @endphp

    <div class="app-shell">
        <!-- Sidebar Fijo en Escritorio (≥ 1024px) -->
        <aside class="sidebar" aria-label="Navegación principal">
            <div>
                <a href="/app" class="sidebar-brand">
                    <img src="/images/logo_pk.png" alt="Logo PuntoKampus" width="36" height="36" style="object-fit:contain;">
                    <div class="sidebar-brand-text">
                        <span class="sidebar-brand-title">Punto<span>Kampus</span></span>
                        <span class="sidebar-brand-sub">Campus UTB</span>
                    </div>
                </a>

                <div class="sidebar-section-label">Explorar</div>
                <nav class="sidebar-nav">
                    <a href="/app" class="sidebar-link" @if($esVitrina) aria-current="page" @endif>
                        <x-pk-icon name="store" size="18" />
                        <span>Vitrina</span>
                    </a>
                    <a href="/app/favoritos" class="sidebar-link" @if($esFavoritos) aria-current="page" @endif>
                        <x-pk-icon name="heart" size="18" />
                        <span>Favoritos</span>
                        <span id="sidebar-fav-count" class="sidebar-count-pill">0</span>
                    </a>
                    <a href="/app/carrito" class="sidebar-link" @if($esCarrito) aria-current="page" @endif>
                        <x-pk-icon name="cart" size="18" />
                        <span>Carrito</span>
                        <span id="sidebar-cart-count" class="sidebar-count-pill">0</span>
                    </a>
                    @auth
                        <a href="/app/mis-pedidos" class="sidebar-link" @if($esPedidos) aria-current="page" @endif>
                            <x-pk-icon name="receipt" size="18" />
                            <span>Mis pedidos</span>
                        </a>
                        <a href="/app/mi-tienda" class="sidebar-link" @if($esMiTienda) aria-current="page" @endif>
                            <x-pk-icon name="bag" size="18" />
                            <span>Mi tienda</span>
                        </a>
                        <a href="/app/cuenta" class="sidebar-link" @if($esCuenta) aria-current="page" @endif>
                            <x-pk-icon name="user" size="18" />
                            <span>Mi cuenta</span>
                        </a>
                    @else
                        <a href="/app/login" class="sidebar-link">
                            <x-pk-icon name="receipt" size="18" />
                            <span>Mis pedidos</span>
                        </a>
                        <a href="/app/login" class="sidebar-link">
                            <x-pk-icon name="bag" size="18" />
                            <span>Mi tienda</span>
                        </a>
                    @endauth
                </nav>
            </div>

            <div class="sidebar-footer">
                @auth
                    <a href="/app/cuenta" class="sidebar-user-card">
                        <div class="sidebar-avatar">
                            {{ mb_strtoupper(mb_substr(Auth::user()->nombres ?: Auth::user()->correo, 0, 1)) }}
                        </div>
                        <div style="min-width:0; flex:1;">
                            <div style="font-size:0.82rem; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ Auth::user()->nombres ?: 'Estudiante UTB' }}
                            </div>
                            <div style="font-size:0.7rem; color:var(--texto-secundario); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ Auth::user()->correo }}
                            </div>
                        </div>
                        <x-pk-icon name="chevron-right" size="15" style="color:var(--icono-inactivo);" />
                    </a>
                @else
                    <div style="background:var(--verde-pastel); border-radius:16px; padding:0.85rem; border:1px solid rgba(22,85,54,0.12);">
                        <div style="font-size:0.8rem; font-weight:700; color:var(--texto-principal); margin-bottom:0.2rem;">
                            Comunidad UTB
                        </div>
                        <p style="font-size:0.72rem; color:var(--texto-secundario); margin-bottom:0.65rem; line-height:1.35;">
                            Entra con tu correo institucional para comprar o abrir tu tienda.
                        </p>
                        <a href="/app/login" class="btn btn-primary" style="height:36px; font-size:0.82rem;">
                            <x-pk-icon name="user" size="15" />
                            <span>Iniciar sesión</span>
                        </a>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Área Principal Derecha -->
        <div class="app-workspace">
            <!-- Barra Móvil (< 1024px) -->
            <header class="top-bar">
                <a href="/app" class="top-brand">
                    <img src="/images/logo_pk.png" alt="Logo PuntoKampus" width="30" height="30" style="object-fit:contain;">
                    <span>Punto<span class="campus">Kampus</span></span>
                </a>

                @auth
                    <a href="/app/cuenta" class="user-pill">
                        <x-pk-icon name="user" size="14" />
                        <span>{{ Str::limit(Auth::user()->nombres ?: Auth::user()->correo, 16) }}</span>
                    </a>
                @else
                    <a href="/app/login" class="btn btn-primary" style="width:auto; height:34px; padding:0 0.85rem; font-size:0.8rem;">
                        <x-pk-icon name="user" size="14" />
                        <span>Entrar</span>
                    </a>
                @endauth
            </header>

            <!-- Barra contextual compacta en Desktop -->
            <div class="workspace-topbar">
                <div class="workspace-breadcrumb">
                    <x-pk-icon name="graduation" size="15" style="color:var(--verde-principal);" />
                    <span>Universidad Técnica de Babahoyo • Marketplace Estudiantil</span>
                </div>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <a href="/app/carrito" class="btn btn-secondary" style="height:34px; font-size:0.8rem; padding:0 0.8rem;">
                        <x-pk-icon name="cart" size="15" />
                        <span>Carrito</span>
                        <span id="topbar-cart-count" style="display:none; background:var(--verde-principal); color:var(--blanco); border-radius:9999px; padding:0 6px; font-size:0.7rem; font-weight:800; line-height:18px; min-width:18px; text-align:center;">0</span>
                    </a>
                    @auth
                        <a href="/app/mi-tienda" class="btn btn-secondary" style="height:34px; font-size:0.8rem; padding:0 0.8rem;">
                            <x-pk-icon name="bag" size="15" />
                            <span>Panel Vendedor</span>
                        </a>
                    @else
                        <a href="/app/registro" class="btn btn-secondary" style="height:34px; font-size:0.8rem; padding:0 0.8rem;">
                            <span>Crear cuenta UTB</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Contenido Principal -->
            <main class="main-container">
                @if (session('mensaje'))
                    <div class="alert-flash">
                        <x-pk-icon name="check-circle" size="18" style="color:var(--verde-principal);" />
                        <span>{{ session('mensaje') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        <x-pk-icon name="alert" size="18" style="color:var(--notificacion);" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Barra Inferior Flotante — solo visible en móvil (<1024px) -->
    <nav class="bottom-nav" aria-label="Navegación móvil">
        <a href="/app" class="nav-item {{ $esVitrina ? 'active' : '' }}" @if($esVitrina) aria-current="page" @endif>
            <x-pk-icon name="store" size="20" />
            <span>Vitrina</span>
        </a>

        <a href="/app/favoritos" class="nav-item {{ $esFavoritos ? 'active' : '' }}" @if($esFavoritos) aria-current="page" @endif>
            <x-pk-icon name="heart" size="20" />
            <span>Favoritos</span>
            <span id="bottom-fav-count" class="pk-nav-badge">0</span>
        </a>

        <a href="/app/carrito" class="nav-item {{ $esCarrito ? 'active' : '' }}" @if($esCarrito) aria-current="page" @endif>
            <x-pk-icon name="cart" size="20" />
            <span>Carrito</span>
            <span id="bottom-cart-count" class="pk-nav-badge">0</span>
        </a>

        @auth
            <a href="/app/mis-pedidos" class="nav-item {{ $esPedidos ? 'active' : '' }}" @if($esPedidos) aria-current="page" @endif>
                <x-pk-icon name="receipt" size="20" />
                <span>Pedidos</span>
            </a>

            <a href="/app/mi-tienda" class="nav-item {{ $esMiTienda ? 'active' : '' }}" @if($esMiTienda) aria-current="page" @endif>
                <x-pk-icon name="bag" size="20" />
                <span>Mi tienda</span>
            </a>
        @else
            <a href="/app/login" class="nav-item">
                <x-pk-icon name="receipt" size="20" />
                <span>Pedidos</span>
            </a>

            <a href="/app/login" class="nav-item {{ $esLogin ? 'active' : '' }}" @if($esLogin) aria-current="page" @endif>
                <x-pk-icon name="user" size="20" />
                <span>Entrar</span>
            </a>
        @endauth
    </nav>

    <!-- Toast verde de confirmación (notificaciones) -->
    <div role="region" aria-label="Notificaciones" class="pk-toast-region">
        <div id="pkToast" popover="manual" role="status" aria-live="polite" class="pk-toast-popover">
            <x-pk-icon name="check-circle" size="18" style="color:var(--blanco);" />
            <span id="pkToastMsg" style="flex:1;"></span>
            <a id="pkToastLink" href="/app/carrito" style="display:none; color:var(--amarillo-brillante); text-decoration:none; font-weight:800; white-space:nowrap;">Ver carrito</a>
            <button type="button" popovertarget="pkToast" popovertargetaction="hide" onclick="PKStore.hideToast()" style="background:none; border:none; color:rgba(255,255,255,0.85); cursor:pointer; display:inline-flex; padding:2px;" aria-label="Cerrar notificación">
                <x-pk-icon name="x" size="15" />
            </button>
        </div>
    </div>

    <!-- Modal confirmación cambio de tienda en carrito (R11) -->
    <div id="pkSwitchCartModal" style="display:none; position:fixed; inset:0; background:rgba(25,41,29,0.55); z-index:300; align-items:center; justify-content:center; padding:1rem; backdrop-filter:blur(4px);">
        <div style="background:var(--blanco); width:100%; max-width:390px; border-radius:24px; padding:1.4rem; box-shadow:var(--shadow-lg);">
            <h3 style="font-size:1.05rem; font-weight:800; margin:0 0 0.45rem; color:var(--texto-principal); display:flex; align-items:center; gap:0.45rem;">
                <x-pk-icon name="cart" size="18" style="color:var(--alerta);" />
                <span>¿Cambiar de tienda en el carrito?</span>
            </h3>
            <p id="pkSwitchCartText" style="font-size:0.86rem; color:var(--texto-secundario); margin:0 0 1.1rem; line-height:1.45;"></p>
            <div style="display:flex; gap:0.6rem; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" style="height:38px; padding:0 1rem;" onclick="PKStore._resolveSwitchModal(false)">Mantener actual</button>
                <button type="button" class="btn btn-primary" style="width:auto; height:38px; padding:0 1rem;" onclick="PKStore._resolveSwitchModal(true)">Vaciar y agregar</button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const KEY_CART = 'pk_cart_v1';
            const KEY_FAV_STORES = 'pk_fav_stores_v1';
            const KEY_FAV_PRODUCTS = 'pk_fav_products_v1';
            let toastTimer = null;
            let switchCallback = null;

            function readJson(key, fallback) {
                try {
                    const raw = localStorage.getItem(key);
                    return raw ? JSON.parse(raw) : fallback;
                } catch (e) {
                    return fallback;
                }
            }

            function writeJson(key, val) {
                try {
                    localStorage.setItem(key, JSON.stringify(val));
                } catch (e) {}
            }

            window.PKStore = {
                getFavStores() { return readJson(KEY_FAV_STORES, []).map(Number); },
                getFavProducts() { return readJson(KEY_FAV_PRODUCTS, []).map(Number); },
                isFavStore(id) { return this.getFavStores().includes(Number(id)); },
                isFavProduct(id) { return this.getFavProducts().includes(Number(id)); },

                toggleFavStore(id) {
                    id = Number(id);
                    let list = this.getFavStores();
                    const added = !list.includes(id);
                    list = added ? [...list, id] : list.filter(x => x !== id);
                    writeJson(KEY_FAV_STORES, list);
                    this.syncBadges();
                    this.showToast(added ? 'Tienda guardada en Favoritos' : 'Tienda quitada de Favoritos', '/app/favoritos', 'Ver favoritos');
                    window.dispatchEvent(new CustomEvent('pk:favorites-changed'));
                    return added;
                },

                toggleFavProduct(id) {
                    id = Number(id);
                    let list = this.getFavProducts();
                    const added = !list.includes(id);
                    list = added ? [...list, id] : list.filter(x => x !== id);
                    writeJson(KEY_FAV_PRODUCTS, list);
                    this.syncBadges();
                    this.showToast(added ? 'Producto guardado en Favoritos' : 'Producto quitado de Favoritos', '/app/favoritos', 'Ver favoritos');
                    window.dispatchEvent(new CustomEvent('pk:favorites-changed'));
                    return added;
                },

                getCart() {
                    const cart = readJson(KEY_CART, { tienda_id: null, tienda_nombre: '', tienda_slug: '', items: [] });
                    if (!Array.isArray(cart.items)) cart.items = [];
                    return cart;
                },

                saveCart(cart) {
                    writeJson(KEY_CART, cart);
                    this.syncBadges();
                    window.dispatchEvent(new CustomEvent('pk:cart-changed'));
                },

                clearCart() {
                    this.saveCart({ tienda_id: null, tienda_nombre: '', tienda_slug: '', items: [] });
                },

                addFromEl(el) {
                    try {
                        const raw = el.getAttribute('data-cart-item');
                        if (!raw) return;
                        this.addToCart(JSON.parse(raw));
                    } catch (e) {}
                },

                addToCart(item) {
                    const cart = this.getCart();
                    const tiendaId = Number(item.tienda_id);
                    if (cart.tienda_id && Number(cart.tienda_id) !== tiendaId && cart.items.length > 0) {
                        document.getElementById('pkSwitchCartText').textContent =
                            'Tu carrito tiene productos de "' + cart.tienda_nombre + '". ¿Deseas vaciarlo y agregar "' + item.nombre + '" de "' + item.tienda_nombre + '"?';
                        document.getElementById('pkSwitchCartModal').style.display = 'flex';
                        switchCallback = (confirmed) => {
                            if (confirmed) {
                                this._commitAdd({ tienda_id: tiendaId, tienda_nombre: item.tienda_nombre, tienda_slug: item.tienda_slug, items: [] }, item);
                            }
                        };
                        return;
                    }
                    this._commitAdd(cart, item);
                },

                _resolveSwitchModal(confirmed) {
                    document.getElementById('pkSwitchCartModal').style.display = 'none';
                    const cb = switchCallback;
                    switchCallback = null;
                    if (cb) cb(confirmed);
                },

                _commitAdd(cart, item) {
                    cart.tienda_id = Number(item.tienda_id);
                    cart.tienda_nombre = item.tienda_nombre || '';
                    cart.tienda_slug = item.tienda_slug || '';
                    const prodId = Number(item.id);
                    const qtyToAdd = Math.max(1, Math.min(20, Number(item.cantidad || 1)));
                    const existing = cart.items.find(x => Number(x.id) === prodId);
                    if (existing) {
                        existing.cantidad = Math.min(20, Number(existing.cantidad) + qtyToAdd);
                        existing.precio = Number(item.precio);
                    } else {
                        cart.items.push({
                            id: prodId,
                            nombre: item.nombre,
                            precio: Number(item.precio),
                            imagen_url: item.imagen_url || '',
                            cantidad: qtyToAdd,
                        });
                    }
                    this.saveCart(cart);
                    this.showToast('Agregado: ' + item.nombre, '/app/carrito', 'Ver carrito');
                },

                updateCartQty(prodId, delta) {
                    const cart = this.getCart();
                    const item = cart.items.find(x => Number(x.id) === Number(prodId));
                    if (!item) return;
                    item.cantidad = Number(item.cantidad) + delta;
                    if (item.cantidad <= 0) {
                        cart.items = cart.items.filter(x => Number(x.id) !== Number(prodId));
                    } else if (item.cantidad > 20) {
                        item.cantidad = 20;
                    }
                    if (cart.items.length === 0) {
                        this.clearCart();
                        return;
                    }
                    this.saveCart(cart);
                },

                removeCartItem(prodId) {
                    const cart = this.getCart();
                    cart.items = cart.items.filter(x => Number(x.id) !== Number(prodId));
                    if (cart.items.length === 0) {
                        this.clearCart();
                        return;
                    }
                    this.saveCart(cart);
                },

                showToast(msg, href, linkText) {
                    const el = document.getElementById('pkToast');
                    const msgEl = document.getElementById('pkToastMsg');
                    const linkEl = document.getElementById('pkToastLink');
                    if (!el || !msgEl) return;
                    msgEl.textContent = msg;
                    if (href && linkEl) {
                        linkEl.href = href;
                        linkEl.textContent = linkText || 'Ver';
                        linkEl.style.display = 'inline';
                    } else if (linkEl) {
                        linkEl.style.display = 'none';
                    }
                    try {
                        if (typeof el.showPopover === 'function') {
                            if (!el.matches(':popover-open')) el.showPopover();
                        } else {
                            el.classList.add('is-open');
                        }
                    } catch (e) {
                        el.classList.add('is-open');
                    }
                    if (typeof ariaNotify === 'function') {
                        try { ariaNotify(msg); } catch (e) {}
                    }
                    clearTimeout(toastTimer);
                    toastTimer = setTimeout(() => this.hideToast(), 3800);
                },

                hideToast() {
                    const el = document.getElementById('pkToast');
                    if (!el) return;
                    clearTimeout(toastTimer);
                    try {
                        if (typeof el.hidePopover === 'function' && el.matches(':popover-open')) {
                            el.hidePopover();
                        }
                    } catch (e) {}
                    el.classList.remove('is-open');
                },

                syncBadges() {
                    const favTotal = this.getFavStores().length + this.getFavProducts().length;
                    const cartTotal = this.getCart().items.reduce((s, i) => s + Number(i.cantidad || 1), 0);

                    const toggleCount = (id, count) => {
                        const el = document.getElementById(id);
                        if (!el) return;
                        el.textContent = count;
                        el.classList.toggle('visible', count > 0);
                        if (id === 'topbar-cart-count') {
                            el.style.display = count > 0 ? 'inline-block' : 'none';
                        }
                    };

                    toggleCount('sidebar-fav-count', favTotal);
                    toggleCount('bottom-fav-count', favTotal);
                    toggleCount('sidebar-cart-count', cartTotal);
                    toggleCount('bottom-cart-count', cartTotal);
                    toggleCount('topbar-cart-count', cartTotal);

                    document.querySelectorAll('[data-fav-store]').forEach(btn => {
                        btn.classList.toggle('is-fav', this.isFavStore(btn.dataset.favStore));
                    });
                    document.querySelectorAll('[data-fav-product]').forEach(btn => {
                        btn.classList.toggle('is-fav', this.isFavProduct(btn.dataset.favProduct));
                    });
                }
            };

            @if(session('clear_cart'))
                try { PKStore.clearCart(); } catch (e) {}
            @endif

            document.addEventListener('DOMContentLoaded', () => PKStore.syncBadges());
        })();
    </script>

    @yield('scripts')
</body>
</html>
