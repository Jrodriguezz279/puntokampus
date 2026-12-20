@extends('app.layout')

@section('titulo', 'Vitrina del Campus — PuntoKampus UTB')

@section('styles')
<style>
    .pk-vitrina {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* 1. Hero compacto con buscador integrado */
    .pk-hero-card {
        background: linear-gradient(135deg, var(--verde-pastel) 0%, #EFF5E8 55%, var(--blanco) 100%);
        border: 1px solid rgba(22, 85, 54, 0.12);
        border-radius: var(--radius-lg);
        padding: 0.95rem 1.25rem;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .pk-hero-left {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        flex: 1.3;
        min-width: 240px;
    }

    .pk-hero-title {
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--texto-principal);
        margin: 0 0 0.15rem;
    }

    .pk-hero-sub {
        font-size: 0.82rem;
        color: var(--texto-secundario);
        margin: 0;
        line-height: 1.35;
    }

    .pk-hero-search {
        flex: 1;
        min-width: 240px;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .pk-socials-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pk-socials-links {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
    }

    .pk-social-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        height: 30px;
        padding: 0 0.68rem;
        border-radius: 9999px;
        font-size: 0.74rem;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .pk-social-pill:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(25, 41, 29, 0.1); }
    .pk-social-ig { background: #FDF2F8; color: #C13584; border-color: #FBCFE8; }
    .pk-social-tt { background: #F3F4F6; color: #111827; border-color: #D1D5DB; }
    .pk-social-fb { background: #EFF6FF; color: #1877F2; border-color: #BFDBFE; }

    .pk-search-box {
        position: relative;
        display: flex;
        align-items: center;
        background: var(--blanco);
        border: 1.5px solid var(--borde);
        border-radius: 9999px;
        height: 44px;
        box-shadow: 0 4px 14px rgba(25, 41, 29, 0.06);
        transition: border-color 0.16s, box-shadow 0.16s;
    }

    .pk-search-box:focus-within {
        border-color: var(--verde-principal);
        box-shadow: 0 0 0 3px rgba(22, 85, 54, 0.14);
    }

    .pk-search-icon {
        position: absolute;
        left: 0.85rem;
        color: var(--icono-inactivo);
        pointer-events: none;
        display: flex;
    }

    .pk-search-input {
        width: 100%;
        height: 100%;
        padding: 0 2.5rem;
        border: none;
        background: transparent;
        outline: none;
        font-size: 0.88rem;
        font-family: inherit;
        color: var(--texto-principal);
    }

    .pk-search-input::placeholder { color: var(--texto-secundario); opacity: 0.75; }

    .pk-search-clear {
        position: absolute;
        right: 0.5rem;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--texto-secundario);
        text-decoration: none;
        transition: background 0.15s;
    }

    .pk-search-clear:hover { background: var(--verde-pastel); color: var(--verde-principal); }

    /* 2. Categorías pastel + Selector segmentado en fila compacta */
    .pk-controls-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .pk-categories-scroll {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        overflow-x: auto;
        padding: 0.2rem 0.15rem 0.35rem;
        scrollbar-width: none;
        flex: 1;
        min-width: 0;
    }
    .pk-categories-scroll::-webkit-scrollbar { display: none; }

    .pk-cat-tile {
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none;
        color: var(--texto-principal);
        width: 76px;
        transition: transform 0.16s ease;
    }
    .pk-cat-tile:hover { transform: translateY(-2px); }

    .pk-cat-box {
        width: 66px;
        height: 62px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--blanco);
        border: 1.5px solid rgba(25, 41, 29, 0.07);
        box-shadow: 0 3px 10px -2px rgba(25, 41, 29, 0.07);
        color: var(--verde-principal);
        transition: border-color 0.16s, box-shadow 0.16s, background 0.16s;
    }
    .pk-cat-tile.pastel-0 .pk-cat-box { background: var(--durazno-pastel); color: #9C4207; }
    .pk-cat-tile.pastel-1 .pk-cat-box { background: var(--verde-pastel); color: var(--verde-principal); }
    .pk-cat-tile.pastel-2 .pk-cat-box { background: var(--azul-pastel); color: #1E4E8C; }
    .pk-cat-tile.pastel-3 .pk-cat-box { background: var(--lila-pastel); color: #6B3FA0; }
    .pk-cat-tile.active .pk-cat-box {
        background: linear-gradient(135deg, var(--verde-principal), var(--verde-secundario));
        color: var(--blanco);
        border-color: var(--verde-principal);
        box-shadow: 0 6px 14px -3px rgba(22, 85, 54, 0.36);
    }

    .pk-cat-label {
        font-size: 0.74rem;
        font-weight: 600;
        text-align: center;
        line-height: 1.15;
        max-width: 76px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .pk-cat-tile.active .pk-cat-label {
        color: var(--verde-principal);
        font-weight: 800;
    }

    .pk-segmented {
        display: inline-flex;
        background: var(--blanco);
        padding: 3px;
        border-radius: 14px;
        border: 1px solid var(--borde);
        box-shadow: 0 1px 4px rgba(25, 41, 29, 0.05);
    }

    .pk-seg-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.38rem 0.85rem;
        border-radius: 10px;
        border: none;
        background: transparent;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--texto-secundario);
        cursor: pointer;
        font-family: inherit;
        transition: all 0.15s ease;
    }

    .pk-seg-btn.active {
        background: var(--verde-pastel);
        color: var(--verde-principal);
        font-weight: 700;
    }

    /* 3. Carrusel compacto */
    .pk-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.55rem;
    }

    .pk-section-title {
        font-size: 1rem;
        font-weight: 800;
        color: var(--texto-principal);
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin: 0;
    }

    .pk-carousel-track {
        display: flex;
        gap: 0.9rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        padding: 0.15rem 0.15rem 0.55rem;
        scrollbar-width: none;
    }
    .pk-carousel-track::-webkit-scrollbar { display: none; }

    .pk-carousel-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid var(--borde);
        background: var(--blanco);
        color: var(--texto-principal);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 1px 4px rgba(25, 41, 29, 0.06);
        transition: all 0.15s;
    }
    .pk-carousel-btn:hover { background: var(--verde-pastel); color: var(--verde-principal); border-color: rgba(22,85,54,0.3); }

    .pk-carousel-card {
        flex: 0 0 270px;
        scroll-snap-align: start;
        background: var(--blanco);
        border: 1px solid rgba(25, 41, 29, 0.08);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .pk-carousel-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: rgba(22, 85, 54, 0.28);
    }

    .pk-carousel-cover {
        position: relative;
        height: 112px;
        background: var(--verde-pastel);
        overflow: hidden;
    }
    .pk-carousel-cover img { width: 100%; height: 100%; object-fit: cover; }
    .pk-carousel-cover .scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(25, 41, 29, 0.52) 0%, transparent 65%);
    }

    .pk-badge-top {
        position: absolute;
        top: 8px;
        left: 8px;
        display: flex;
        gap: 4px;
        z-index: 2;
    }

    .pk-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.2rem 0.55rem;
        border-radius: var(--radius-pill);
        font-size: 0.7rem;
        font-weight: 700;
    }
    .pk-pill-open { background: var(--verde-pastel); color: var(--verde-principal); }
    .pk-pill-closed { background: #EFEAE0; color: var(--texto-secundario); }
    .pk-pill-offer { background: var(--alerta); color: var(--blanco); }
    .pk-pill-rating { background: var(--durazno-pastel); color: var(--texto-principal); }

    .pk-carousel-body {
        padding: 0.75rem 0.9rem;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        flex: 1;
        justify-content: space-between;
    }

    /* 4. Grid compacto de Tiendas */
    .pk-stores-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.85rem;
    }

    @media (min-width: 720px) {
        .pk-stores-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1120px) {
        .pk-stores-grid { grid-template-columns: repeat(3, 1fr); }
    }

    .pk-store-card {
        background: var(--blanco);
        border: 1px solid rgba(25, 41, 29, 0.08);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .pk-store-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-color: rgba(22, 85, 54, 0.28);
    }

    .pk-store-cover {
        position: relative;
        height: 122px;
        background: linear-gradient(135deg, var(--verde-pastel) 0%, #DFEAD4 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .pk-store-cover img { width: 100%; height: 100%; object-fit: cover; }

    .pk-store-body {
        padding: 0.85rem 1rem 0.95rem;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        flex: 1;
        justify-content: space-between;
    }

    .pk-store-avatar-fallback {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: var(--blanco);
        color: var(--verde-principal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.4rem;
        box-shadow: var(--shadow);
        border: 1px solid rgba(22, 85, 54, 0.12);
    }

    .pk-store-footer {
        padding-top: 0.6rem;
        border-top: 1px solid rgba(25, 41, 29, 0.07);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--texto-secundario);
    }

    /* 5. Grid compacto de Productos */
    .pk-products-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.85rem;
    }
    @media (min-width: 720px) {
        .pk-products-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (min-width: 1120px) {
        .pk-products-grid { grid-template-columns: repeat(4, 1fr); }
    }

    .pk-product-card {
        background: var(--blanco);
        border: 1px solid rgba(25, 41, 29, 0.08);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .pk-product-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: rgba(22, 85, 54, 0.28);
    }

    .pk-product-img {
        position: relative;
        height: 132px;
        background: var(--crema);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--icono-inactivo);
    }
    .pk-product-img img { width: 100%; height: 100%; object-fit: cover; }

    .pk-product-body {
        padding: 0.75rem 0.85rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.5rem;
        flex: 1;
    }

    .pk-empty-card {
        background: var(--blanco);
        border: 1px solid rgba(25, 41, 29, 0.08);
        border-radius: var(--radius-lg);
        padding: 2.25rem 1.25rem;
        text-align: center;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.6rem;
        grid-column: 1 / -1;
    }
</style>
@endsection

@section('content')
<div class="pk-vitrina">

    <!-- 1. Hero compacto con mascota y buscador -->
    <section class="pk-hero-card">
        <div class="pk-hero-left">
            <img src="/images/nutria_saludo.png" alt="Mascota PuntoKampus saludando" width="70" height="86" style="object-fit:contain; flex-shrink:0;">
            <div>
                <h1 class="pk-hero-title">¡Hola! Vitrina del Campus</h1>
                <p class="pk-hero-sub">Emprendimientos estudiantiles UTB • Entregas presenciales en puntos del campus.</p>
            </div>
        </div>

        <div class="pk-hero-search">
            <form method="GET" action="/app" style="margin:0;">
                <div class="pk-search-box">
                    <span class="pk-search-icon"><x-pk-icon name="search" size="17" /></span>
                    <input type="text" name="q" value="{{ $busqueda }}"
                           placeholder="Buscar tiendas, postres, tutorías..."
                           class="pk-search-input" autocomplete="off">
                    @if ($categoriaId)
                        <input type="hidden" name="categoria" value="{{ $categoriaId }}">
                    @endif
                    @if ($busqueda)
                        <a href="/app{{ $categoriaId ? '?categoria='.$categoriaId : '' }}" class="pk-search-clear" title="Limpiar búsqueda">
                            <x-pk-icon name="x" size="16" />
                        </a>
                    @endif
                </div>
            </form>
            <div class="pk-socials-row">
                <span style="font-size:0.74rem; font-weight:700; color:var(--texto-secundario);">Síguenos en redes:</span>
                <div class="pk-socials-links">
                    <a href="{{ $instagramUrl ?? 'https://instagram.com/puntokampus' }}" target="_blank" rel="noopener" class="pk-social-pill pk-social-ig" aria-label="Instagram de PuntoKampus">
                        <x-pk-icon name="instagram" size="14" />
                        <span>Instagram</span>
                    </a>
                    <a href="{{ $tiktokUrl ?? 'https://tiktok.com/@puntokampus' }}" target="_blank" rel="noopener" class="pk-social-pill pk-social-tt" aria-label="TikTok de PuntoKampus">
                        <x-pk-icon name="tiktok" size="14" />
                        <span>TikTok</span>
                    </a>
                    <a href="{{ $facebookUrl ?? 'https://facebook.com/puntokampus' }}" target="_blank" rel="noopener" class="pk-social-pill pk-social-fb" aria-label="Facebook de PuntoKampus">
                        <x-pk-icon name="facebook" size="14" />
                        <span>Facebook</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Categorías pastel intuitivas + Selector Tiendas / Productos -->
    <section class="pk-controls-bar" style="align-items:center;">
        <div class="pk-categories-scroll" aria-label="Categorías de la vitrina">
            <a href="/app{{ $busqueda ? '?q='.$busqueda : '' }}"
               class="pk-cat-tile {{ !$categoriaId ? 'active' : '' }}">
                <div class="pk-cat-box">
                    <x-pk-icon name="grid" size="24" />
                </div>
                <span class="pk-cat-label">Todas</span>
            </a>
            @php
                $catIcons = ['tag', 'sparkles', 'graduation', 'package', 'store', 'flame'];
            @endphp
            @foreach ($categorias as $idx => $cat)
                @php
                    $lowerName = mb_strtolower($cat->nombre);
                    $iconName = str_contains($lowerName, 'tutor') || str_contains($lowerName, 'clase')
                        ? 'graduation'
                        : (str_contains($lowerName, 'postre') || str_contains($lowerName, 'dulce')
                            ? 'sparkles'
                            : (str_contains($lowerName, 'comida') || str_contains($lowerName, 'snack')
                                ? 'flame'
                                : $catIcons[$idx % count($catIcons)]));
                @endphp
                <a href="/app?categoria={{ $cat->id }}{{ $busqueda ? '&q='.$busqueda : '' }}"
                   class="pk-cat-tile pastel-{{ $idx % 4 }} {{ $categoriaId == $cat->id ? 'active' : '' }}"
                   title="{{ $cat->nombre }}">
                    <div class="pk-cat-box">
                        <x-pk-icon :name="$iconName" size="24" />
                    </div>
                    <span class="pk-cat-label">{{ $cat->nombre }}</span>
                </a>
            @endforeach
        </div>

        <div class="pk-segmented" role="tablist">
            <button class="pk-seg-btn active" id="tab-btn-stores" onclick="switchVitrinaTab('stores')" type="button">
                <x-pk-icon name="store" size="15" />
                <span>Tiendas ({{ $tiendas->total() }})</span>
            </button>
            <button class="pk-seg-btn" id="tab-btn-products" onclick="switchVitrinaTab('products')" type="button">
                <x-pk-icon name="package" size="15" />
                <span>Productos ({{ $productos->total() }})</span>
            </button>
        </div>
    </section>

    <!-- 3. Carrusel de Destacadas y Ofertas -->
    @if (($carruselTiendas && $carruselTiendas->isNotEmpty()) || ($carruselOfertas && $carruselOfertas->isNotEmpty()))
        <section>
            <div class="pk-section-head">
                <h2 class="pk-section-title">
                    <x-pk-icon name="flame" size="18" style="color:var(--alerta);" />
                    <span>Destacadas y Ofertas</span>
                </h2>
                <div style="display:flex; gap:0.35rem;">
                    <button type="button" class="pk-carousel-btn" onclick="desplazarStitchCarrusel(-1)" aria-label="Anterior">
                        <x-pk-icon name="arrow-left" size="15" />
                    </button>
                    <button type="button" class="pk-carousel-btn" onclick="desplazarStitchCarrusel(1)" aria-label="Siguiente">
                        <x-pk-icon name="arrow-right" size="15" />
                    </button>
                </div>
            </div>

            <div class="pk-carousel-track" id="stitchCarouselTrack">
                @foreach ($carruselTiendas as $cTienda)
                    <a href="/app/tienda/{{ $cTienda->slug }}" class="pk-carousel-card">
                        <div class="pk-carousel-cover">
                            @if ($cTienda->logo_url)
                                <img src="{{ $cTienda->logo_url }}" alt="{{ $cTienda->nombre }}" loading="lazy">
                            @else
                                <div style="width:100%; height:100%; background:linear-gradient(135deg, var(--verde-principal) 0%, var(--verde-secundario) 100%);"></div>
                            @endif
                            <div class="scrim"></div>
                            <div class="pk-badge-top">
                                <span class="pk-pill {{ $cTienda->estaAbiertoAhora() ? 'pk-pill-open' : 'pk-pill-closed' }}">
                                    {{ $cTienda->estaAbiertoAhora() ? 'Abierto' : ($cTienda->recibiendo_pedidos ? 'Cerrado' : 'Pausada') }}
                                </span>
                                @if ($cTienda->plan === 'premium')
                                    <span class="badge badge-saco10">
                                        <x-pk-icon name="star" size="11" filled="true" />
                                        <span>Sacó 10</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="pk-carousel-body">
                            <div>
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.4rem;">
                                    <h3 style="font-size:0.92rem; font-weight:700; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $cTienda->nombre }}</h3>
                                    @if ($cTienda->estrellasPromedio())
                                        <span class="pk-pill pk-pill-rating">
                                            <x-pk-icon name="star" size="11" filled="true" style="color:var(--amarillo-dorado);" />
                                            <span>{{ number_format($cTienda->estrellasPromedio(), 1) }}</span>
                                        </span>
                                    @endif
                                </div>
                                <p style="font-size:0.76rem; color:var(--texto-secundario); margin:0.2rem 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $cTienda->categoria1->nombre ?? 'Campus UTB' }}
                                </p>
                            </div>
                            <div class="pk-store-footer">
                                <span style="display:inline-flex; align-items:center; gap:0.25rem; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                    <x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" />
                                    <span>{{ $cTienda->puntoEntrega?->nombre ?? 'Campus UTB' }}</span>
                                </span>
                                <span style="color:var(--verde-principal); font-weight:700; display:inline-flex; align-items:center; gap:0.2rem; flex-shrink:0;">
                                    <span>Entrar</span>
                                    <x-pk-icon name="arrow-right" size="13" />
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach

                @foreach ($carruselOfertas as $cOferta)
                    @if($cOferta->tienda)
                        <a href="/app/tienda/{{ $cOferta->tienda->slug }}" class="pk-carousel-card">
                            <div class="pk-carousel-cover">
                                @if ($cOferta->fotos->isNotEmpty())
                                    <img src="{{ $cOferta->fotos->first()->url }}" alt="{{ $cOferta->nombre }}" loading="lazy">
                                @else
                                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--icono-inactivo);">
                                        <x-pk-icon name="package" size="32" />
                                    </div>
                                @endif
                                <div class="scrim"></div>
                                <div class="pk-badge-top">
                                    <span class="pk-pill pk-pill-offer">
                                        -{{ $cOferta->descuento_porcentaje ?: $cOferta->porcentaje_descuento }}% OFF
                                    </span>
                                </div>
                            </div>
                            <div class="pk-carousel-body">
                                <div>
                                    <div style="font-size:0.72rem; color:var(--texto-secundario); font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        {{ $cOferta->tienda->nombre }}
                                    </div>
                                    <h3 style="font-size:0.9rem; font-weight:700; margin:0.1rem 0 0.25rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $cOferta->nombre }}</h3>
                                    <div style="display:flex; align-items:baseline; gap:0.4rem;">
                                        <span style="font-size:1rem; font-weight:800; color:var(--verde-principal);">${{ number_format($cOferta->precio_efectivo, 2) }}</span>
                                        <s style="font-size:0.76rem; color:var(--icono-inactivo);">${{ number_format($cOferta->precio, 2) }}</s>
                                    </div>
                                </div>
                                <div class="pk-store-footer">
                                    <span style="display:inline-flex; align-items:center; gap:0.25rem;">
                                        <x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" />
                                        <span>{{ $cOferta->tienda->puntoEntrega?->nombre ?? 'Campus UTB' }}</span>
                                    </span>
                                    <span style="color:var(--verde-principal); font-weight:700; display:inline-flex; align-items:center; gap:0.2rem;">
                                        <span>Pedir</span>
                                        <x-pk-icon name="arrow-right" size="13" />
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    <!-- 4. PESTAÑA A: TIENDAS -->
    <section id="view-stores-section">
        <div class="pk-section-head">
            <h2 class="pk-section-title">
                <x-pk-icon name="store" size="18" style="color:var(--verde-principal);" />
                <span>Tiendas en el campus</span>
            </h2>
            <span style="font-size:0.78rem; color:var(--texto-secundario);">
                @if ($busqueda)
                    Resultados para "{{ $busqueda }}" ({{ $tiendas->total() }})
                @else
                    {{ $tiendas->total() }} activas
                @endif
            </span>
        </div>

        <div class="pk-stores-grid">
            @forelse ($tiendas as $tienda)
                <article class="pk-store-card">
                    <div class="pk-store-cover">
                        @if ($tienda->portada_url)
                            <img src="{{ $tienda->portada_url }}" alt="{{ $tienda->nombre }}" loading="lazy">
                        @elseif ($tienda->logo_url)
                            <img src="{{ $tienda->logo_url }}" alt="{{ $tienda->nombre }}" loading="lazy"
                                 onerror="this.onerror=null;this.outerHTML='<div class=\'pk-store-avatar-fallback\'>{{ mb_substr($tienda->nombre, 0, 1) }}</div>';">
                        @else
                            <div class="pk-store-avatar-fallback">{{ mb_substr($tienda->nombre, 0, 1) }}</div>
                        @endif
                        <div class="pk-badge-top" style="right:8px; justify-content:space-between; align-items:flex-start;">
                            <div style="display:flex; gap:4px; flex-wrap:wrap;">
                                <span class="pk-pill {{ $tienda->estaAbiertoAhora() ? 'pk-pill-open' : 'pk-pill-closed' }}">
                                    {{ $tienda->estaAbiertoAhora() ? 'Abierto' : ($tienda->recibiendo_pedidos ? 'Cerrado' : 'Pausada') }}
                                </span>
                                @if ($tienda->plan === 'premium')
                                    <span class="badge badge-saco10">
                                        <x-pk-icon name="star" size="11" filled="true" />
                                        <span>Sacó 10</span>
                                    </span>
                                @endif
                            </div>
                            <button type="button" class="pk-fav-btn" data-fav-store="{{ $tienda->id }}"
                                    onclick="PKStore.toggleFavStore({{ $tienda->id }})"
                                    aria-label="Guardar tienda {{ $tienda->nombre }} en favoritos" title="Favorito">
                                <x-pk-icon name="heart" size="15" />
                            </button>
                        </div>
                    </div>

                    <div class="pk-store-body">
                        <div>
                            <h3 style="font-size:0.98rem; font-weight:800; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:var(--texto-principal);">{{ $tienda->nombre }}</h3>
                            <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap; margin-top:0.28rem;">
                                @if ($tienda->estrellasPromedio())
                                    <span style="display:inline-flex; align-items:center; gap:0.22rem; font-size:0.78rem; font-weight:700; color:var(--texto-principal);">
                                        <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                                        <span>{{ number_format($tienda->estrellasPromedio(), 1) }} ({{ $tienda->estrellasTotal() }})</span>
                                    </span>
                                @else
                                    <span style="font-size:0.75rem; color:var(--texto-secundario); display:inline-flex; align-items:center; gap:0.2rem;">
                                        <x-pk-icon name="sparkles" size="12" />
                                        <span>Nueva</span>
                                    </span>
                                @endif
                                <span style="color:var(--borde);">•</span>
                                <span style="font-size:0.74rem; color:var(--texto-secundario); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $tienda->categoria1->nombre }}</span>
                            </div>

                            <p style="font-size:0.78rem; color:var(--texto-secundario); margin:0.4rem 0 0; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                {{ $tienda->descripcion ?: ($tienda->puntoEntrega->nombre ?? 'Campus UTB') }}
                            </p>
                        </div>

                        <a href="/app/tienda/{{ $tienda->slug }}" class="btn btn-primary" style="width:100%; height:36px; font-size:0.84rem; border-radius:9999px; font-weight:700;">
                            <span>Entrar</span>
                            <x-pk-icon name="arrow-right" size="14" />
                        </a>
                    </div>
                </article>
            @empty
                <div class="pk-empty-card">
                    <img src="/images/nutria_curiosa.png" alt="Sin tiendas" width="90" height="112" style="object-fit:contain;">
                    <h3 style="font-size:1.05rem; font-weight:700; margin:0;">No encontramos tiendas con "{{ $busqueda }}"</h3>
                    <p style="font-size:0.84rem; color:var(--texto-secundario); max-width:420px; margin:0;">
                        Prueba con otro término o selecciona una categoría distinta.
                    </p>
                    <a href="/app" class="btn btn-primary" style="width:auto; padding:0 1.25rem; margin-top:0.25rem;">
                        Ver todas las tiendas
                    </a>
                </div>
            @endforelse
        </div>

        @if ($tiendas->hasPages())
            <div style="display:flex; justify-content:center; padding-top:1rem;">
                {{ $tiendas->withQueryString()->links() }}
            </div>
        @endif
    </section>

    <!-- 5. PESTAÑA B: PRODUCTOS -->
    <section id="view-products-section" style="display: none;">
        <div class="pk-section-head">
            <h2 class="pk-section-title">
                <x-pk-icon name="package" size="18" style="color:var(--verde-principal);" />
                <span>Catálogo de Productos</span>
            </h2>
            <span style="font-size:0.78rem; color:var(--texto-secundario);">
                {{ $productos->total() }} disponibles
            </span>
        </div>

        <div class="pk-products-grid">
            @forelse ($productos as $prod)
                <article class="pk-product-card">
                    <div class="pk-product-img">
                        @if ($prod->fotos->isNotEmpty())
                            <img src="{{ $prod->fotos->first()->url }}" alt="{{ $prod->nombre }}" loading="lazy">
                        @else
                            <x-pk-icon name="package" size="34" />
                        @endif
                        <div class="pk-badge-top">
                            <div style="display:flex; gap:0.3rem; flex-wrap:wrap; align-items:center;">
                                @if ($prod->tiene_descuento)
                                    <span class="pk-pill pk-pill-offer">
                                        -{{ $prod->descuento_porcentaje ?: $prod->porcentaje_descuento }}%
                                    </span>
                                @endif
                                <span class="pk-pill {{ $prod->disponible ? 'pk-pill-open' : 'pk-pill-closed' }}">
                                    {{ $prod->disponible ? 'Disponible' : 'Agotado' }}
                                </span>
                            </div>
                            <button type="button" class="pk-fav-btn" data-fav-product="{{ $prod->id }}"
                                    onclick="PKStore.toggleFavProduct({{ $prod->id }})"
                                    aria-label="Guardar producto {{ $prod->nombre }} en favoritos" title="Favorito">
                                <x-pk-icon name="heart" size="15" />
                            </button>
                        </div>
                    </div>

                    <div class="pk-product-body">
                        <div>
                            <div style="display:flex; align-items:center; justify-content:space-between; font-size:0.72rem; color:var(--texto-secundario); gap:0.35rem;">
                                <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $prod->tienda->nombre }}</span>
                                @if ($prod->tienda->estrellasPromedio())
                                    <span style="display:inline-flex; align-items:center; gap:2px; font-weight:700; color:var(--texto-principal); flex-shrink:0;">
                                        <x-pk-icon name="star" size="11" filled="true" style="color:var(--amarillo-dorado);" />
                                        {{ number_format($prod->tienda->estrellasPromedio(), 1) }}
                                    </span>
                                @endif
                            </div>

                            <h3 style="font-size:0.88rem; font-weight:700; margin:0.2rem 0 0.35rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                {{ $prod->nombre }}
                            </h3>

                            <div style="display:flex; align-items:baseline; gap:0.4rem;">
                                <span style="font-size:1.05rem; font-weight:800; color:var(--verde-principal);">${{ number_format($prod->precio_efectivo, 2) }}</span>
                                @if ($prod->tiene_descuento)
                                    <s style="font-size:0.75rem; color:var(--icono-inactivo);">${{ number_format($prod->precio, 2) }}</s>
                                @endif
                            </div>
                        </div>

                        <div style="display:flex; gap:0.4rem;">
                            @if ($prod->disponible && $prod->tienda->recibiendo_pedidos)
                                @php
                                    $vitrinaCartItem = [
                                        'id' => $prod->id,
                                        'nombre' => $prod->nombre,
                                        'precio' => (float) $prod->precio_efectivo,
                                        'imagen_url' => $prod->fotos->first()?->url,
                                        'tienda_id' => $prod->tienda_id,
                                        'tienda_nombre' => $prod->tienda->nombre,
                                        'tienda_slug' => $prod->tienda->slug,
                                        'cantidad' => 1,
                                    ];
                                @endphp
                                <button type="button" class="btn btn-primary" style="flex:1; height:34px; font-size:0.78rem; border-radius:10px; padding:0 0.6rem;"
                                        data-cart-item="{{ json_encode($vitrinaCartItem) }}"
                                        onclick="PKStore.addFromEl(this)">
                                    <x-pk-icon name="cart" size="14" />
                                    <span>Agregar</span>
                                </button>
                            @endif
                            <a href="/app/tienda/{{ $prod->tienda->slug }}" class="btn btn-secondary" style="height:34px; font-size:0.78rem; border-radius:10px; padding:0 0.7rem;" title="Ver en tienda">
                                <x-pk-icon name="store" size="14" />
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="pk-empty-card">
                    <img src="/images/nutria_curiosa.png" alt="Sin productos" width="90" height="112" style="object-fit:contain;">
                    <h3 style="font-size:1.05rem; font-weight:700; margin:0;">No encontramos productos con este filtro</h3>
                    <p style="font-size:0.84rem; color:var(--texto-secundario); max-width:420px; margin:0;">
                        Prueba con otra categoría o limpia tu búsqueda para ver todo el catálogo del campus.
                    </p>
                    <a href="/app" class="btn btn-primary" style="width:auto; padding:0 1.25rem; margin-top:0.25rem;">
                        Explorar catálogo
                    </a>
                </div>
            @endforelse
        </div>

        @if ($productos->hasPages())
            <div style="display:flex; justify-content:center; padding-top:1rem;">
                {{ $productos->withQueryString()->links() }}
            </div>
        @endif
    </section>

</div>
@endsection

@section('scripts')
<script>
    function desplazarStitchCarrusel(dir) {
        const track = document.getElementById('stitchCarouselTrack');
        if (track) track.scrollBy({ left: dir * 300, behavior: 'smooth' });
    }

    function switchVitrinaTab(tab) {
        const storesSection = document.getElementById('view-stores-section');
        const productsSection = document.getElementById('view-products-section');
        const btnStores = document.getElementById('tab-btn-stores');
        const btnProducts = document.getElementById('tab-btn-products');

        if (tab === 'stores') {
            storesSection.style.display = 'block';
            productsSection.style.display = 'none';
            btnStores.classList.add('active');
            btnProducts.classList.remove('active');
            history.replaceState(null, '', updateQueryParam('tab', 'stores'));
        } else {
            storesSection.style.display = 'none';
            productsSection.style.display = 'block';
            btnStores.classList.remove('active');
            btnProducts.classList.add('active');
            history.replaceState(null, '', updateQueryParam('tab', 'products'));
        }
    }

    function updateQueryParam(key, value) {
        const url = new URL(window.location.href);
        url.searchParams.set(key, value);
        return url.pathname + url.search;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'products' || urlParams.has('p_page')) {
            switchVitrinaTab('products');
        }
    });
</script>
@endsection
