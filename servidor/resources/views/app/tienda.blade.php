@extends('app.layout')

@section('titulo', $tienda->nombre . ' — PuntoKampus')

@section('styles')
<style>
    /* =============================================
       DESKTOP 2-COLUMN WRAPPER
       ============================================= */
    .tienda-layout {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* =============================================
       STORE HERO
       ============================================= */
    .store-hero {
        background: white;
        border-radius: 22px;
        overflow: hidden;
        border: 1px solid rgba(25, 41, 29, 0.08);
        box-shadow: var(--shadow-lg);
    }

    .store-cover {
        height: 120px;
        background: linear-gradient(135deg, var(--verde-principal) 0%, var(--verde-secundario) 100%);
        background-size: cover;
        background-position: center;
    }

    .store-hero-body {
        padding: 1.25rem;
        position: relative;
    }

    .store-hero-avatar {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        background: white;
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        position: absolute;
        top: -35px;
        left: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--primary);
        overflow: hidden;
    }

    .store-hero-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .store-hero-title {
        margin-top: 2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .meta-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 0.75rem 0;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .meta-tag {
        background: var(--verde-pastel);
        color: var(--texto-principal);
        padding: 0.25rem 0.6rem;
        border-radius: var(--radius-sm);
        font-size: 0.82rem;
    }

    /* =============================================
       PRODUCTS SECTION & GRID
       ============================================= */
    .products-section {
        flex: 1.6;
        min-width: 0;
    }

    .products-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .products-section-header h2 {
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0;
    }

    .products-catalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 1.15rem;
    }

    @media (max-width: 480px) {
        .products-catalog-grid {
            grid-template-columns: 1fr;
        }
    }

    .product-card {
        background: white;
        border-radius: 20px;
        border: 1px solid rgba(25, 41, 29, 0.08);
        box-shadow: var(--shadow);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .product-photo {
        width: 100%;
        height: 170px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.8rem;
        color: var(--text-muted);
        position: relative;
        overflow: hidden;
    }

    .product-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-price-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0,0,0,0.75);
        color: white;
        font-size: 0.85rem;
        font-weight: 800;
        padding: 0.25rem 0.6rem;
        border-radius: 8px;
        backdrop-filter: blur(4px);
    }

    .product-details {
        padding: 1rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-name {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
        color: var(--text);
    }

    .product-desc {
        font-size: 0.84rem;
        color: var(--text-muted);
        margin-bottom: 0.85rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 0.75rem;
        border-top: 1px solid #f3f4f6;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--verde-principal);
    }

    /* =============================================
       MODAL CHECKOUT
       ============================================= */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 100;
        display: none;
        align-items: flex-end;
        justify-content: center;
    }

    .modal-sheet {
        background: white;
        width: 100%;
        max-width: 600px;
        border-radius: 20px 20px 0 0;
        padding: 1.5rem;
        max-height: 85vh;
        overflow-y: auto;
    }

    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; }
    .form-control {
        width: 100%;
        padding: 0.65rem 0.85rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.95rem;
        font-family: inherit;
    }

    /* =============================================
       DESKTOP — ≥ 1024px: 2 columns
       ============================================= */
    @media (min-width: 1024px) {
        .tienda-layout {
            flex-direction: row;
            align-items: flex-start;
            gap: 1.75rem;
        }

        /* Left column: products (wider) */
        .products-section {
            flex: 1.6;
            min-width: 0;
        }

        /* Right column: store info */
        .store-sidebar {
            flex: 1;
            min-width: 280px;
            position: sticky;
            top: 80px;
        }

        .store-cover {
            height: 160px;
        }
    }
</style>
@endsection

@section('content')

<div class="tienda-layout">

    {{-- ======================================================
         RIGHT COLUMN (sidebar on desktop): Store Hero / Info
         Rendered first in HTML but pushed right via flex order
         ====================================================== --}}
    <aside class="store-sidebar">
        <div class="store-hero" style="border-radius:var(--radius-lg); box-shadow:var(--shadow);">
            <div class="store-cover"
                 style="{{ $tienda->portada_url ? 'background-image:url('.$tienda->portada_url.')' : '' }}">
            </div>
            <div class="store-hero-body">
                <div class="store-hero-avatar">
                    @if ($tienda->logo_url)
                        <img src="{{ $tienda->logo_url }}" alt="{{ $tienda->nombre }}"
                             onerror="this.onerror=null;this.parentElement.innerText='{{ mb_substr($tienda->nombre, 0, 1) }}';">
                    @else
                        {{ mb_substr($tienda->nombre, 0, 1) }}
                    @endif
                </div>

                <div class="store-hero-title" style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                    <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap; min-width:0;">
                        <h1 style="font-size: 1.25rem; font-weight: 800; margin:0;">{{ $tienda->nombre }}</h1>
                        @if ($tienda->plan === 'premium')
                            <span class="badge badge-saco10">
                                <x-pk-icon name="star" size="12" filled="true" />
                                <span>Sacó 10</span>
                            </span>
                        @else
                            <span class="badge badge-matriculado">Matriculado</span>
                        @endif
                    </div>
                    <button type="button" class="pk-fav-btn" data-fav-store="{{ $tienda->id }}"
                            onclick="PKStore.toggleFavStore({{ $tienda->id }})"
                            aria-label="Guardar tienda {{ $tienda->nombre }} en favoritos" title="Favorito">
                        <x-pk-icon name="heart" size="16" />
                    </button>
                </div>

                <div style="display:flex; align-items:center; gap:0.45rem; margin-top:0.4rem; flex-wrap:wrap;">
                    @if ($tienda->estrellasPromedio())
                        <div style="display:inline-flex; align-items:center; gap:0.3rem; background:var(--durazno-pastel); border:1px solid rgba(241,170,31,0.45); padding:2px 8px; border-radius:9999px;">
                            <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                            <strong style="font-size:0.88rem; font-weight:800; color:var(--texto-principal);">{{ number_format($tienda->estrellasPromedio(), 1) }}</strong>
                            <span style="color:var(--texto-secundario); font-size:0.75rem; font-weight:600;">({{ $tienda->estrellasTotal() }})</span>
                        </div>
                    @else
                        <span class="badge" style="background:var(--crema); color:var(--texto-secundario);">
                            <x-pk-icon name="sparkles" size="12" />
                            <span>Nueva • Sin calificaciones</span>
                        </span>
                    @endif

                    @if ($tienda->estaAbiertoAhora())
                        <span class="badge" style="color:var(--verde-principal); background:var(--verde-pastel);">
                            Abierto ahora
                        </span>
                    @elseif ($tienda->recibiendo_pedidos)
                        <span class="badge badge-cancelado">
                            Cerrado ahora
                        </span>
                    @endif
                </div>

                <p style="font-size: 0.85rem; color: var(--texto-secundario); margin-top: 0.45rem;">
                    {{ $tienda->descripcion ?: 'Tienda oficial de estudiante UTB.' }}
                </p>

                @if (!$tienda->recibiendo_pedidos)
                    <div style="background:var(--durazno-pastel); border:1px solid rgba(213,103,22,0.35); color:#8A3E08; padding:0.65rem 0.85rem; border-radius:14px; margin:0.6rem 0; font-size:0.82rem; display:flex; align-items:center; gap:0.7rem;">
                        <img src="/images/nutria_dormida.png" alt="Tienda pausada" width="52" height="41" style="object-fit:contain; flex-shrink:0;">
                        <div>
                            <strong>Tienda pausada</strong><br>
                            No está recibiendo pedidos en este momento. {{ $tienda->siguienteAperturaTexto() }}
                        </div>
                    </div>
                @endif

                <div class="meta-tags">
                    <span class="meta-tag" style="display:inline-flex; align-items:center; gap:0.25rem;">
                        <x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" />
                        <span>{{ $tienda->puntoEntrega->nombre ?? 'Campus' }}</span>
                    </span>
                    @if ($tienda->dias_atencion)
                        <span class="meta-tag" style="display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="calendar" size="13" />
                            <span>{{ $tienda->diasAtencionLegible() }}</span>
                        </span>
                    @endif
                    @if ($tienda->hora_apertura && $tienda->hora_cierre)
                        <span class="meta-tag" style="display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="clock" size="13" />
                            <span>{{ $tienda->hora_apertura }} - {{ $tienda->hora_cierre }}</span>
                        </span>
                    @elseif ($tienda->horario)
                        <span class="meta-tag" style="display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="clock" size="13" />
                            <span>{{ $tienda->horario }}</span>
                        </span>
                    @endif
                    <span class="meta-tag" style="display:inline-flex; align-items:center; gap:0.25rem;">
                        <x-pk-icon name="tag" size="13" />
                        <span>{{ $tienda->categoria1->nombre }}</span>
                    </span>
                    @if ($tienda->categoria2)
                        <span class="meta-tag" style="display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="tag" size="13" />
                            <span>{{ $tienda->categoria2->nombre }}</span>
                        </span>
                    @endif
                </div>

                <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.4rem;">
                    @if ($tienda->usuario->whatsapp)
                        <a href="https://wa.me/{{ $tienda->usuario->whatsapp }}" target="_blank"
                           class="btn btn-secondary" style="font-size: 0.82rem; padding: 0 0.85rem; height:36px;">
                            <x-pk-icon name="chat" size="15" />
                            <span>WhatsApp</span>
                        </a>
                    @endif
                    @auth
                        @if (Auth::id() !== $tienda->usuario_id)
                            <button type="button" onclick="abrirReporte()"
                                    class="btn btn-secondary"
                                    style="font-size: 0.82rem; padding: 0 0.85rem; height:36px; color: var(--notificacion);">
                                <x-pk-icon name="flag" size="15" />
                                <span>Reportar</span>
                            </button>
                        @endif
                    @else
                        <a href="/app/login" class="btn btn-secondary"
                           style="font-size: 0.82rem; padding: 0 0.85rem; height:36px; color: var(--texto-secundario);">
                            <x-pk-icon name="flag" size="15" />
                            <span>Reportar</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </aside>

    {{-- ======================================================
         LEFT COLUMN (main): Products catalog grid
         ====================================================== --}}
    <section class="products-section">
        <div class="products-section-header">
            <h2>Productos disponibles ({{ $productos->count() }})</h2>
        </div>

        @if ($productos->isEmpty())
            <div class="card" style="text-align:center; color:var(--text-muted); padding:3rem 1.5rem;">
                <img src="/images/nutria_curiosa.png" alt="Sin productos" width="92" height="115" style="object-fit:contain; margin: 0 auto 0.5rem; display:block;">
                <h3 style="color:var(--text);">Esta tienda aún no tiene productos disponibles</h3>
                <p style="font-size:0.88rem; margin-top:0.3rem;">Vuelve pronto o contacta al vendedor por WhatsApp.</p>
            </div>
        @else
            <div class="products-catalog-grid">
                @foreach ($productos as $producto)
                    <div class="product-card">
                        <div class="product-photo">
                            @if ($producto->fotos->isNotEmpty() && $producto->fotos->first()->url)
                                <img src="{{ $producto->fotos->first()->url }}" alt="{{ $producto->nombre }}"
                                     onerror="this.onerror=null;this.parentElement.innerHTML='Sin foto';">
                            @else
                                <x-pk-icon name="package" size="36" />
                            @endif
                            <button type="button" class="pk-fav-btn" data-fav-product="{{ $producto->id }}"
                                    style="position:absolute; top:10px; right:10px; z-index:2;"
                                    onclick="PKStore.toggleFavProduct({{ $producto->id }})"
                                    aria-label="Guardar producto {{ $producto->nombre }} en favoritos" title="Favorito">
                                <x-pk-icon name="heart" size="15" />
                            </button>
                            @if ($producto->tiene_descuento)
                                <span class="badge" style="background:var(--alerta); color:white; font-size:0.72rem; font-weight:700; position:absolute; top:10px; left:10px;">
                                    -{{ $producto->descuento_porcentaje ?: $producto->porcentaje_descuento }}% OFF
                                </span>
                                <span class="product-price-badge" style="background:var(--alerta);">
                                    ${{ number_format($producto->precio_efectivo, 2) }}
                                </span>
                            @else
                                <span class="product-price-badge">${{ number_format($producto->precio, 2) }}</span>
                            @endif
                        </div>
                        <div class="product-details">
                            <div>
                                <h3 class="product-name">{{ $producto->nombre }}</h3>
                                <p class="product-desc">{{ $producto->descripcion ?: 'Producto preparado para la comunidad de la UTB.' }}</p>
                            </div>
                            <div class="product-footer">
                                <div>
                                    @if ($producto->tiene_descuento)
                                        <s style="font-size:0.82rem; color:var(--texto-secundario); display:block;">${{ number_format($producto->precio, 2) }}</s>
                                        <span class="product-price" style="color:var(--alerta);">${{ number_format($producto->precio_efectivo, 2) }}</span>
                                    @else
                                        <span class="product-price">${{ number_format($producto->precio, 2) }}</span>
                                    @endif
                                </div>
                                @if (!$tienda->recibiendo_pedidos)
                                    <button type="button"
                                            class="btn btn-secondary"
                                            style="height:34px; padding:0 0.75rem; font-size:0.78rem; opacity:0.6; cursor:not-allowed;"
                                            title="La tienda no está recibiendo pedidos" disabled>
                                        <x-pk-icon name="pause" size="13" />
                                        <span>Pausada</span>
                                    </button>
                                @else
                                    <div style="display:flex; align-items:center; gap:0.35rem;">
                                        @php
                                            $tiendaCartItem = [
                                                'id' => $producto->id,
                                                'nombre' => $producto->nombre,
                                                'precio' => (float) $producto->precio_efectivo,
                                                'imagen_url' => $producto->fotos->first()?->url,
                                                'tienda_id' => $tienda->id,
                                                'tienda_nombre' => $tienda->nombre,
                                                'tienda_slug' => $tienda->slug,
                                                'cantidad' => 1,
                                            ];
                                        @endphp
                                        <button type="button"
                                                class="btn btn-secondary"
                                                style="height:34px; padding:0 0.65rem; font-size:0.78rem; width:auto;"
                                                title="Agregar al carrito"
                                                data-cart-item="{{ json_encode($tiendaCartItem) }}"
                                                onclick="PKStore.addFromEl(this)">
                                            <x-pk-icon name="plus" size="14" />
                                            <span>Carrito</span>
                                        </button>
                                        @auth
                                            <button type="button"
                                                    class="btn btn-primary"
                                                    style="height:34px; padding:0 0.85rem; font-size:0.8rem; width:auto;"
                                                    onclick="abrirPedido({{ $producto->id }}, '{{ addslashes($producto->nombre) }}', {{ $producto->precio_efectivo }}, {{ $producto->tiene_descuento ? 'true' : 'false' }}, {{ $producto->precio }})">
                                                <x-pk-icon name="cart" size="14" />
                                                <span>Pedir</span>
                                            </button>
                                        @else
                                            <a href="/app/carrito" class="btn btn-primary"
                                               style="height:34px; padding:0 0.8rem; font-size:0.8rem; width:auto;">
                                                <span>Ir al carrito</span>
                                            </a>
                                        @endauth
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>{{-- end .tienda-layout --}}

<!-- Modal de Checkout / Confirmación de Pedido -->
<div id="modalPedido" class="modal-overlay" onclick="if(event.target===this) cerrarPedido()">
    <div class="modal-sheet">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h3 id="modalProductoNombre" style="font-size:1.15rem; font-weight:700;">Hacer Pedido</h3>
            <button type="button" onclick="cerrarPedido()"
                    style="background:none; border:none; cursor:pointer; color:var(--icono-inactivo); display:flex;" aria-label="Cerrar">
                <x-pk-icon name="x" size="20" />
            </button>
        </div>

        <form method="POST" action="/app/pedidos">
            @csrf
            <input type="hidden" name="tienda_id" value="{{ $tienda->id }}">
            <input type="hidden" id="modalProductoId" name="producto_id" value="">

            <div class="form-group">
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="20"
                       class="form-control" required onchange="actualizarTotal()">
            </div>

            <div class="form-group">
                <label for="punto_entrega_id">Punto de Entrega en la UTB</label>
                <select name="punto_entrega_id" id="punto_entrega_id" class="form-control" required>
                    @foreach ($puntosEntrega as $punto)
                        <option value="{{ $punto->id }}"
                            {{ $tienda->punto_entrega_id == $punto->id ? 'selected' : '' }}>
                            {{ $punto->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="hora_entrega">Día y Hora de Entrega</label>
                <input type="datetime-local" id="hora_entrega" name="hora_entrega" class="form-control" required
                       min="{{ date('Y-m-d\TH:i', strtotime('+30 minutes')) }}"
                       max="{{ date('Y-m-d\TH:i', strtotime('+7 days')) }}"
                       value="{{ date('Y-m-d\TH:i', strtotime('+1 hour')) }}">
                <span style="font-size:0.75rem; color:var(--text-muted);">
                    Elige entre 30 minutos a partir de ahora y hasta 7 días posteriores.
                </span>
            </div>

            <div class="form-group">
                <label for="forma_pago">Forma de Pago</label>
                <select name="forma_pago" id="forma_pago" class="form-control" required>
                    <option value="efectivo">Efectivo al recibir</option>
                    <option value="transferencia">Transferencia Bancaria</option>
                    <option value="deuna">Deuna!</option>
                </select>
            </div>

            <div class="form-group">
                <label for="nota">Nota para el vendedor (opcional)</label>
                <input type="text" name="nota" placeholder="Ej: Llevar cambio de $5, sin cebolla..."
                       class="form-control" maxlength="200">
            </div>

            <div style="background:#f3f4f6; padding:0.85rem; border-radius:var(--radius-sm); margin-bottom:1.25rem;
                        display:flex; justify-content:space-between; align-items:center;">
                <span style="font-weight:600;">Total a pagar:</span>
                <span id="modalTotal" style="font-size:1.25rem; font-weight:800; color:var(--verde-principal);">$0.00</span>
            </div>

            <button type="submit" class="btn btn-primary">
                <x-pk-icon name="chat" size="16" />
                <span>Confirmar Pedido y Abrir WhatsApp</span>
            </button>
        </form>
    </div>
</div>

<!-- Modal Reportar Tienda -->
<div id="modalReporte" class="modal-overlay" onclick="if(event.target===this) cerrarReporte()">
    <div class="modal-sheet" style="max-width: 500px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h3 style="font-size:1.1rem; font-weight:700; color:var(--notificacion); margin:0; display:inline-flex; align-items:center; gap:0.4rem;">
                <x-pk-icon name="flag" size="17" />
                <span>Reportar tienda</span>
            </h3>
            <button type="button" onclick="cerrarReporte()"
                    style="background:none; border:none; cursor:pointer; color:var(--icono-inactivo); display:flex;" aria-label="Cerrar">
                <x-pk-icon name="x" size="20" />
            </button>
        </div>

        <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:1rem;">
            Tu reporte es anónimo para el vendedor y será revisado por el equipo de moderación en un plazo de 24 horas.
        </p>

        <form method="POST" action="/app/tienda/{{ $tienda->slug }}/reportar">
            @csrf
            <div class="form-group">
                <label for="motivo">Motivo del reporte</label>
                <select name="motivo" id="motivo" class="form-control" required onchange="toggleDetalleReporte()">
                    <option value="">Selecciona un motivo...</option>
                    <option value="prohibido">Producto o servicio prohibido / no permitido</option>
                    <option value="no_entrego">No entregó el pedido acordado</option>
                    <option value="informacion_falsa">Información falsa o engañosa</option>
                    <option value="trato_inadecuado">Trato inadecuado o irrespetuoso</option>
                    <option value="otro">Otro motivo (especificar)</option>
                </select>
            </div>

            <div class="form-group" id="grupoDetalleReporte">
                <label for="detalle">Detalle adicional</label>
                <textarea name="detalle" id="detalle" rows="3" class="form-control" maxlength="300"
                          placeholder="Describe brevemente lo ocurrido (mín. 10 caracteres si eliges 'Otro')..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary"
                    style="background:var(--notificacion); border-color:var(--notificacion); width:100%;">
                Enviar Reporte a Moderación
            </button>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let precioUnitarioActual = 0;

    function abrirPedido(id, nombre, precio, tieneDescuento = false, precioOriginal = 0) {
        document.getElementById('modalProductoId').value = id;
        let titulo = 'Pedir: ' + nombre;
        if (tieneDescuento) {
            titulo += ' (Oferta)';
        }
        document.getElementById('modalProductoNombre').innerText = titulo;
        document.getElementById('cantidad').value = 1;
        precioUnitarioActual = precio;
        actualizarTotal();
        document.getElementById('modalPedido').style.display = 'flex';
    }

    function cerrarPedido() {
        document.getElementById('modalPedido').style.display = 'none';
    }

    function actualizarTotal() {
        const cant = parseInt(document.getElementById('cantidad').value) || 1;
        const total = (precioUnitarioActual * cant).toFixed(2);
        document.getElementById('modalTotal').innerText = '$' + total;
    }

    function abrirReporte() {
        document.getElementById('modalReporte').style.display = 'flex';
    }

    function cerrarReporte() {
        document.getElementById('modalReporte').style.display = 'none';
    }

    function toggleDetalleReporte() {
        const motivo = document.getElementById('motivo').value;
        const textarea = document.getElementById('detalle');
        if (motivo === 'otro') {
            textarea.required = true;
            textarea.setAttribute('minlength', '10');
        } else {
            textarea.required = false;
            textarea.removeAttribute('minlength');
        }
    }
</script>
@endsection
