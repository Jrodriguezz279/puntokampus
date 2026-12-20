@extends('app.layout')

@section('titulo', 'Mis Favoritos — PuntoKampus UTB')

@section('styles')
<style>
    .fav-tabs {
        display: inline-flex;
        background: var(--blanco);
        padding: 4px;
        border-radius: 16px;
        border: 1px solid var(--borde);
        box-shadow: var(--shadow);
        gap: 0.25rem;
    }

    .fav-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        height: 36px;
        padding: 0 1rem;
        border-radius: 12px;
        border: none;
        background: transparent;
        color: var(--texto-secundario);
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.16s ease;
    }

    .fav-tab-btn.active {
        background: linear-gradient(135deg, var(--verde-principal), var(--verde-secundario));
        color: var(--blanco);
        box-shadow: 0 4px 12px -2px rgba(22, 85, 54, 0.3);
    }

    .fav-count-pill {
        font-size: 0.72rem;
        padding: 1px 7px;
        border-radius: 9999px;
        background: var(--verde-pastel);
        color: var(--verde-principal);
        font-weight: 800;
    }

    .fav-tab-btn.active .fav-count-pill {
        background: rgba(255, 255, 255, 0.22);
        color: var(--blanco);
    }

    .fav-grid-stores {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 0.9rem;
    }

    .fav-grid-products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 0.9rem;
    }

    .fav-card {
        background: var(--blanco);
        border: 1px solid rgba(25, 41, 29, 0.08);
        border-radius: var(--radius);
        padding: 1rem;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.75rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .fav-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }

    .fav-prod-img {
        width: 100%;
        height: 135px;
        border-radius: 14px;
        background: var(--crema);
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--icono-inactivo);
    }
    .fav-prod-img img { width: 100%; height: 100%; object-fit: cover; }
</style>
@endsection

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; flex-wrap:wrap; gap:0.75rem;">
        <div>
            <h1 style="font-size:1.25rem; font-weight:800; margin:0; display:inline-flex; align-items:center; gap:0.45rem;">
                <x-pk-icon name="heart" size="21" filled="true" style="color:var(--notificacion);" />
                <span>Mis Favoritos</span>
            </h1>
            <p style="font-size:0.82rem; color:var(--texto-secundario); margin:0.2rem 0 0;">
                Guarda tus tiendas y productos favoritos de la UTB para volver rápido a ellos.
            </p>
        </div>

        <div class="fav-tabs" role="tablist">
            <button type="button" class="fav-tab-btn active" id="favTabBtnStores" onclick="switchFavTab('stores')">
                <x-pk-icon name="store" size="15" />
                <span>Tiendas</span>
                <span class="fav-count-pill" id="favTabCountStores">0</span>
            </button>
            <button type="button" class="fav-tab-btn" id="favTabBtnProducts" onclick="switchFavTab('products')">
                <x-pk-icon name="package" size="15" />
                <span>Productos</span>
                <span class="fav-count-pill" id="favTabCountProducts">0</span>
            </button>
        </div>
    </div>

    <!-- Sección Tiendas Favoritas -->
    <section id="favSectionStores">
        <div id="favStoresEmpty" class="card" style="display:none; text-align:center; padding:2.5rem 1.25rem;">
            <img src="/images/nutria_curiosa.png" alt="Sin tiendas favoritas" width="88" height="108" style="object-fit:contain; margin:0 auto 0.5rem; display:block;">
            <h3 style="font-size:1.05rem; font-weight:700; margin:0; color:var(--texto-principal);">Sin tiendas favoritas</h3>
            <p style="font-size:0.84rem; color:var(--texto-secundario); margin:0.35rem 0 1rem;">
                Toca el ícono de corazón en cualquier tienda para guardarla aquí.
            </p>
            <a href="/app" class="btn btn-primary" style="display:inline-flex; width:auto; padding:0 1.4rem;">
                Explorar vitrina
            </a>
        </div>

        <div class="fav-grid-stores" id="favStoresGrid">
            @foreach ($tiendas as $tienda)
                <article class="fav-card" data-fav-store-card="{{ $tienda->id }}" style="display:none;">
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.65rem;">
                            <div style="display:flex; align-items:center; gap:0.65rem; min-width:0;">
                                <div style="width:46px; height:46px; border-radius:14px; background:var(--verde-pastel); color:var(--verde-principal); display:flex; align-items:center; justify-content:center; font-weight:800; font-size:1.05rem; overflow:hidden; flex-shrink:0; border:1px solid rgba(22,85,54,0.12);">
                                    @if ($tienda->logo_url)
                                        <img src="{{ $tienda->logo_url }}" alt="{{ $tienda->nombre }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        {{ mb_substr($tienda->nombre, 0, 1) }}
                                    @endif
                                </div>
                                <div style="min-width:0;">
                                    <h3 style="font-size:0.95rem; font-weight:700; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $tienda->nombre }}</h3>
                                    <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap; margin-top:0.1rem;">
                                        <span style="display:inline-flex; align-items:center; gap:0.2rem; font-size:0.75rem; font-weight:700; color:var(--texto-principal);">
                                            <x-pk-icon name="star" size="12" filled="true" style="color:var(--amarillo-dorado);" />
                                            <span>{{ $tienda->estrellasPromedio() ? number_format($tienda->estrellasPromedio(), 1) . ' (' . $tienda->estrellasTotal() . ')' : '0.0 (0)' }}</span>
                                        </span>
                                        <span style="font-size:0.72rem; color:var(--texto-secundario);">• {{ $tienda->categoria1->nombre ?? 'Campus UTB' }}</span>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="pk-fav-btn is-fav" data-fav-store="{{ $tienda->id }}"
                                    onclick="PKStore.toggleFavStore({{ $tienda->id }}); renderFavoritesView();"
                                    title="Quitar de favoritos" aria-label="Quitar {{ $tienda->nombre }} de favoritos">
                                <x-pk-icon name="heart" size="15" />
                            </button>
                        </div>

                        <p style="font-size:0.8rem; color:var(--texto-secundario); margin:0.6rem 0 0; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                            {{ $tienda->descripcion ?: 'Emprendimiento estudiantil UTB.' }}
                        </p>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:0.55rem; border-top:1px dashed var(--borde); font-size:0.78rem; color:var(--texto-secundario);">
                        <span style="display:inline-flex; align-items:center; gap:0.25rem; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            <x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" />
                            <span>{{ $tienda->puntoEntrega->nombre ?? 'Campus UTB' }}</span>
                        </span>
                        <a href="/app/tienda/{{ $tienda->slug }}" class="btn btn-primary" style="width:auto; height:32px; padding:0 0.85rem; font-size:0.78rem; border-radius:10px;">
                            <span>Entrar</span>
                            <x-pk-icon name="arrow-right" size="13" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Sección Productos Favoritos -->
    <section id="favSectionProducts" style="display:none;">
        <div id="favProductsEmpty" class="card" style="display:none; text-align:center; padding:2.5rem 1.25rem;">
            <img src="/images/nutria_curiosa.png" alt="Sin productos favoritos" width="88" height="108" style="object-fit:contain; margin:0 auto 0.5rem; display:block;">
            <h3 style="font-size:1.05rem; font-weight:700; margin:0; color:var(--texto-principal);">Sin productos favoritos</h3>
            <p style="font-size:0.84rem; color:var(--texto-secundario); margin:0.35rem 0 1rem;">
                Toca el ícono de corazón en cualquier producto para guardarlo aquí.
            </p>
            <a href="/app" class="btn btn-primary" style="display:inline-flex; width:auto; padding:0 1.4rem;">
                Explorar tiendas
            </a>
        </div>

        <div class="fav-grid-products" id="favProductsGrid">
            @foreach ($productos as $prod)
                <article class="fav-card" data-fav-product-card="{{ $prod->id }}" style="display:none; padding:0; overflow:hidden; gap:0;">
                    <div class="fav-prod-img" style="border-radius:0;">
                        @if ($prod->fotos->isNotEmpty())
                            <img src="{{ $prod->fotos->first()->url }}" alt="{{ $prod->nombre }}" loading="lazy">
                        @else
                            <x-pk-icon name="package" size="34" />
                        @endif
                        <button type="button" class="pk-fav-btn is-fav" data-fav-product="{{ $prod->id }}"
                                style="position:absolute; top:10px; right:10px;"
                                onclick="PKStore.toggleFavProduct({{ $prod->id }}); renderFavoritesView();"
                                title="Quitar de favoritos" aria-label="Quitar {{ $prod->nombre }} de favoritos">
                            <x-pk-icon name="heart" size="15" />
                        </button>
                    </div>
                    <div style="padding:0.8rem 0.9rem 0.9rem; display:flex; flex-direction:column; gap:0.5rem; flex:1; justify-content:space-between;">
                        <div>
                            <div style="font-size:0.72rem; color:var(--texto-secundario); font-weight:600;">{{ $prod->tienda->nombre }}</div>
                            <h3 style="font-size:0.9rem; font-weight:700; margin:0.15rem 0 0.3rem;">{{ $prod->nombre }}</h3>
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
                                    $favCartItem = [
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
                                        data-cart-item="{{ json_encode($favCartItem) }}"
                                        onclick="PKStore.addFromEl(this)">
                                    <x-pk-icon name="cart" size="14" />
                                    <span>Agregar</span>
                                </button>
                            @endif
                            <a href="/app/tienda/{{ $prod->tienda->slug }}" class="btn btn-secondary" style="height:34px; font-size:0.78rem; border-radius:10px; padding:0 0.7rem;" title="Ver tienda">
                                <x-pk-icon name="store" size="14" />
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

@endsection

@section('scripts')
<script>
    function switchFavTab(tab) {
        const sBtn = document.getElementById('favTabBtnStores');
        const pBtn = document.getElementById('favTabBtnProducts');
        const sSec = document.getElementById('favSectionStores');
        const pSec = document.getElementById('favSectionProducts');

        if (tab === 'stores') {
            sBtn.classList.add('active');
            pBtn.classList.remove('active');
            sSec.style.display = 'block';
            pSec.style.display = 'none';
        } else {
            pBtn.classList.add('active');
            sBtn.classList.remove('active');
            pSec.style.display = 'block';
            sSec.style.display = 'none';
        }
    }

    function renderFavoritesView() {
        const storeIds = new Set(PKStore.getFavStores());
        const productIds = new Set(PKStore.getFavProducts());

        let visibleStores = 0;
        document.querySelectorAll('[data-fav-store-card]').forEach(card => {
            const show = storeIds.has(Number(card.dataset.favStoreCard));
            card.style.display = show ? 'flex' : 'none';
            if (show) visibleStores++;
        });
        document.getElementById('favStoresEmpty').style.display = visibleStores === 0 ? 'block' : 'none';
        document.getElementById('favTabCountStores').textContent = visibleStores;

        let visibleProducts = 0;
        document.querySelectorAll('[data-fav-product-card]').forEach(card => {
            const show = productIds.has(Number(card.dataset.favProductCard));
            card.style.display = show ? 'flex' : 'none';
            if (show) visibleProducts++;
        });
        document.getElementById('favProductsEmpty').style.display = visibleProducts === 0 ? 'block' : 'none';
        document.getElementById('favTabCountProducts').textContent = visibleProducts;
    }

    document.addEventListener('DOMContentLoaded', renderFavoritesView);
</script>
@endsection
