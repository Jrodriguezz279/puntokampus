@extends('app.layout')

@section('titulo', 'Panel de Mi Tienda — PuntoKampus')

@section('styles')
<style>
    /* =============================================
       STORE HEADER & STATS
       ============================================= */
    .store-dashboard-header {
        background: var(--blanco);
        border-radius: var(--radius-lg);
        padding: 1.15rem 1.25rem;
        border: 1px solid rgba(25, 41, 29, 0.08);
        box-shadow: var(--shadow);
        margin-bottom: 1rem;
    }

    .store-profile-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        flex-wrap: wrap;
        margin-bottom: 0.95rem;
    }

    .store-identity {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .store-logo-box {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: var(--verde-pastel);
        border: 1px solid rgba(22, 85, 54, 0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--verde-principal);
        flex-shrink: 0;
    }

    .store-logo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .store-title-group h1 {
        font-size: 1.35rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .store-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f3f4f6;
    }

    .kpi-card {
        background: var(--crema);
        border: 1px solid var(--borde);
        border-radius: 14px;
        padding: 0.65rem 0.85rem;
        text-align: center;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .kpi-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

    .kpi-num {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
    }

    .kpi-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* =============================================
       TABS NAVIGATION
       ============================================= */
    .tabs-bar {
        display: inline-flex;
        gap: 0.35rem;
        background: var(--blanco);
        padding: 4px;
        border-radius: 16px;
        border: 1px solid rgba(25, 41, 29, 0.08);
        box-shadow: var(--shadow);
        margin-bottom: 1rem;
        overflow-x: auto;
        max-width: 100%;
        scrollbar-width: none;
    }

    .tabs-bar::-webkit-scrollbar { display: none; }

    .tab-btn {
        background: transparent;
        border: none;
        border-radius: 12px;
        padding: 0.5rem 0.9rem;
        font-size: 0.84rem;
        font-weight: 600;
        font-family: inherit;
        color: var(--texto-secundario);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
        transition: all 0.15s;
    }

    .tab-btn:hover {
        color: var(--verde-principal);
        background: var(--crema);
    }

    .tab-btn.active {
        background: var(--verde-pastel);
        color: var(--verde-principal);
        font-weight: 700;
    }

    .tab-badge {
        font-size: 0.72rem;
        padding: 0.15rem 0.45rem;
        border-radius: 10px;
        background: #f3f4f6;
        color: var(--text);
        font-weight: 700;
    }

    .tab-btn.active .tab-badge {
        background: var(--primary-light);
        color: var(--primary);
    }

    .tab-pane {
        display: none;
    }

    .tab-pane.active {
        display: block;
        animation: fadeIn 0.2s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* =============================================
       PEDIDOS CARDS
       ============================================= */
    .orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 1rem;
    }

    @media (max-width: 600px) {
        .orders-grid { grid-template-columns: 1fr; }
    }

    .order-card {
        background: var(--blanco);
        border-radius: var(--radius);
        padding: 1rem 1.15rem;
        border: 1px solid rgba(25, 41, 29, 0.08);
        box-shadow: var(--shadow);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .order-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    /* =============================================
       PRODUCTOS GRID
       ============================================= */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1rem;
    }

    .product-mgmt-card {
        background: white;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: box-shadow 0.15s, transform 0.15s;
    }

    .product-mgmt-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .product-mgmt-img {
        width: 100%;
        height: 160px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .product-mgmt-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-mgmt-body {
        padding: 1rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-mgmt-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.85rem;
        padding-top: 0.75rem;
        border-top: 1px solid #f3f4f6;
    }

    /* =============================================
       FORMS
       ============================================= */
    .form-group { margin-bottom: 1rem; }
    .form-group label {
        display: block;
        font-size: 0.84rem;
        font-weight: 600;
        margin-bottom: 0.35rem;
    }
    .form-control {
        width: 100%;
        padding: 0.65rem 0.85rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.95rem;
        font-family: inherit;
    }
</style>
@endsection

@section('content')

    @php
        $pedidosPendientes = $pedidos->where('estado', 'pendiente')->count();
        $pedidosEntregados = $pedidos->where('estado', 'entregado')->count();
    @endphp

    <!-- HEADER PRINCIPAL DE MI TIENDA -->
    <div class="store-dashboard-header">
        <div class="store-profile-row">
            <div class="store-identity">
                <div class="store-logo-box">
                    @if ($tienda->logo_url)
                        <img src="{{ $tienda->logo_url }}" alt="{{ $tienda->nombre }}"
                             onerror="this.onerror=null;this.parentElement.innerHTML='{{ mb_substr($tienda->nombre, 0, 1) }}';">
                    @else
                        {{ mb_substr($tienda->nombre, 0, 1) }}
                    @endif
                </div>
                <div class="store-title-group">
                    <h1>
                        {{ $tienda->nombre }}
                        @if ($tienda->plan === 'premium')
                            <span class="badge badge-saco10">
                                <x-pk-icon name="star" size="11" filled="true" />
                                <span>Sacó 10</span>
                            </span>
                        @else
                            <span class="badge badge-matriculado">Matriculado</span>
                        @endif
                    </h1>
                    <span style="font-size:0.8rem; color:var(--texto-secundario); display:inline-flex; align-items:center; gap:0.45rem; margin-top:0.2rem; flex-wrap:wrap;">
                        <span style="display:inline-flex; align-items:center; gap:0.2rem;"><x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" /> {{ $tienda->puntoEntrega->nombre ?? 'Campus UTB' }}</span>
                        <span>•</span>
                        <span style="display:inline-flex; align-items:center; gap:0.2rem;"><x-pk-icon name="tag" size="13" /> {{ $tienda->categoria1->nombre }}</span>
                    </span>
                </div>
            </div>

            <!-- Botones de Acción Superior -->
            <div style="display:flex; gap:0.45rem; flex-wrap:wrap; align-items:center;">
                <button type="button" onclick="cambiarPestana('editar-tienda')" class="btn btn-primary" style="font-size:0.8rem; height:36px; padding:0 0.85rem; width:auto;">
                    <x-pk-icon name="pencil" size="14" />
                    <span>Editar Tienda</span>
                </button>
                <a href="/app/tienda/{{ $tienda->slug }}" target="_blank" class="btn btn-secondary" style="font-size:0.8rem; height:36px; padding:0 0.8rem;">
                    <x-pk-icon name="eye" size="14" />
                    <span>Ver pública</span>
                </a>
                <button type="button" onclick="mostrarModalLogo()" class="btn btn-secondary" style="font-size:0.8rem; height:36px; padding:0 0.8rem;">
                    <x-pk-icon name="camera" size="14" />
                    <span>Logo</span>
                </button>
            </div>
        </div>

        <!-- INTERRUPTOR RECIBIENDO PEDIDOS -->
        @if ($tienda->recibiendo_pedidos)
            <div style="background:var(--verde-pastel); border:1px solid rgba(22,85,54,0.2); border-radius:14px; padding:0.65rem 0.9rem; margin-bottom:0.85rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem;">
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <x-pk-icon name="check-circle" size="19" style="color:var(--verde-principal);" />
                    <div>
                        <strong style="color:var(--verde-principal); font-size:0.88rem;">Recibiendo pedidos activamente</strong>
                        <div style="font-size:0.76rem; color:var(--texto-secundario);">Los compradores pueden realizar pedidos dentro de tu horario.</div>
                    </div>
                </div>
                <form method="POST" action="/app/mi-tienda/toggle-pedidos" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="background:#FDECEC; border-color:rgba(216,22,20,0.25); color:var(--notificacion); font-size:0.78rem; padding:0 0.75rem; height:32px;">
                        <x-pk-icon name="pause" size="13" />
                        <span>Pausar pedidos</span>
                    </button>
                </form>
            </div>
        @else
            <div style="background:var(--durazno-pastel); border:1px solid rgba(213,103,22,0.35); border-radius:14px; padding:0.65rem 0.9rem; margin-bottom:0.85rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem;">
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <x-pk-icon name="pause" size="19" style="color:var(--alerta);" />
                    <div>
                        <strong style="color:#8A3E08; font-size:0.88rem;">Tienda pausada: no estás recibiendo pedidos</strong>
                        <div style="font-size:0.76rem; color:#8A3E08;">{{ $tienda->siguienteAperturaTexto() }}</div>
                    </div>
                </div>
                <form method="POST" action="/app/mi-tienda/toggle-pedidos" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width:auto; font-size:0.78rem; padding:0 0.85rem; height:32px;">
                        <x-pk-icon name="play" size="13" />
                        <span>Reanudar pedidos</span>
                    </button>
                </form>
            </div>
        @endif

        <p style="font-size:0.84rem; color:var(--texto-secundario); margin-bottom:0.85rem;">
            {{ $tienda->descripcion ?: 'Tienda universitaria activa en el campus de la UTB.' }}
        </p>

        <!-- KPI Stats -->
        <div class="store-kpi-grid" style="padding-top:0.9rem;">
            <div class="kpi-card" onclick="cambiarPestana('pedidos')" style="cursor:pointer;">
                <div class="kpi-num">{{ $pedidos->count() }}</div>
                <div class="kpi-label">Pedidos Recibidos</div>
            </div>
            <div class="kpi-card" onclick="cambiarPestana('pedidos')" style="cursor:pointer; {{ $pedidosPendientes > 0 ? 'background:var(--durazno-pastel); border-color:rgba(213,103,22,0.35);' : '' }}">
                <div class="kpi-num" style="{{ $pedidosPendientes > 0 ? 'color:var(--alerta);' : '' }}">{{ $pedidosPendientes }}</div>
                <div class="kpi-label">Pendientes</div>
            </div>
            <div class="kpi-card" onclick="cambiarPestana('productos')" style="cursor:pointer;">
                <div class="kpi-num">{{ $productos->count() }}</div>
                <div class="kpi-label">Productos Activos</div>
            </div>
            <div class="kpi-card" onclick="cambiarPestana('premium')" style="cursor:pointer;">
                <div class="kpi-num" style="font-size:1.05rem; color: {{ $tienda->plan === 'premium' ? 'var(--alerta)' : 'var(--verde-principal)' }};">
                    {{ $tienda->plan === 'premium' ? 'Sacó 10' : 'Matriculado' }}
                </div>
                <div class="kpi-label">Plan Actual</div>
            </div>
        </div>
    </div>

    <!-- PESTAÑAS DE NAVEGACIÓN ORGANIZADA -->
    <div class="tabs-bar">
        <button type="button" class="tab-btn active" id="btn-tab-pedidos" onclick="cambiarPestana('pedidos')">
            <x-pk-icon name="receipt" size="15" />
            <span>Pedidos</span>
            <span class="tab-badge" style="{{ $pedidosPendientes > 0 ? 'background:var(--notificacion); color:white;' : '' }}">
                {{ $pedidos->count() }}
            </span>
        </button>
        <button type="button" class="tab-btn" id="btn-tab-productos" onclick="cambiarPestana('productos')">
            <x-pk-icon name="package" size="15" />
            <span>Productos</span>
            <span class="tab-badge">{{ $productos->count() }}</span>
        </button>
        <button type="button" class="tab-btn" id="btn-tab-nuevo" onclick="cambiarPestana('nuevo')">
            <x-pk-icon name="plus" size="15" />
            <span>Publicar</span>
        </button>
        <button type="button" class="tab-btn" id="btn-tab-editar-tienda" onclick="cambiarPestana('editar-tienda')">
            <x-pk-icon name="settings" size="15" />
            <span>Editar Tienda</span>
        </button>
        <button type="button" class="tab-btn" id="btn-tab-premium" onclick="cambiarPestana('premium')">
            <x-pk-icon name="star" size="15" />
            <span>Plan Sacó 10</span>
        </button>
    </div>

    <!-- ========================================================
         PESTAÑA 1: PEDIDOS RECIBIDOS
         ======================================================== -->
    <div id="pane-pedidos" class="tab-pane active">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; flex-wrap:wrap; gap:0.5rem;">
            <div>
                <h2 style="font-size:1.15rem; font-weight:800; margin:0;">Pedidos de Compradores</h2>
                <span style="font-size:0.82rem; color:var(--text-muted);">
                    Los pedidos pendientes requieren el código de 4 dígitos dado por el comprador para confirmarse.
                </span>
            </div>
            @if ($pedidosPendientes > 0)
                <span class="badge" style="background:var(--durazno-pastel); border:1px solid rgba(213,103,22,0.35); color:#8A3E08; font-size:0.78rem; padding:0.3rem 0.7rem;">
                    <x-pk-icon name="alert" size="14" />
                    <span>Tienes {{ $pedidosPendientes }} pedido(s) por entregar</span>
                </span>
            @endif
        </div>

        @php
            $tTodos = $pedidos->count();
            $tPend = $pedidos->where('estado', 'pendiente')->count();
            $tEnt = $pedidos->where('estado', 'entregado')->count();
            $tVen = $pedidos->where('estado', 'vencido')->count();
            $tCanc = $pedidos->where('estado', 'cancelado')->count();
        @endphp

        <div class="pk-filter-bar" role="tablist" aria-label="Filtrar pedidos recibidos por estado">
            <button type="button" class="pk-filter-chip active" onclick="filtrarPedidosTienda('todos', this)">
                <span>Todos</span> <span class="pk-chip-count">{{ $tTodos }}</span>
            </button>
            <button type="button" class="pk-filter-chip" onclick="filtrarPedidosTienda('pendiente', this)">
                <span>Pendientes</span> <span class="pk-chip-count">{{ $tPend }}</span>
            </button>
            <button type="button" class="pk-filter-chip" onclick="filtrarPedidosTienda('entregado', this)">
                <span>Entregados</span> <span class="pk-chip-count">{{ $tEnt }}</span>
            </button>
            <button type="button" class="pk-filter-chip" onclick="filtrarPedidosTienda('vencido', this)">
                <span>Vencidos</span> <span class="pk-chip-count">{{ $tVen }}</span>
            </button>
            <button type="button" class="pk-filter-chip" onclick="filtrarPedidosTienda('cancelado', this)">
                <span>Cancelados</span> <span class="pk-chip-count">{{ $tCanc }}</span>
            </button>
        </div>

        <div id="tiendaPedidosFiltroVacio" class="card" style="display:none; text-align:center; padding:2rem 1.25rem; color:var(--texto-secundario);">
            <img src="/images/nutria_curiosa.png" alt="Sin resultados" width="76" height="94" style="object-fit:contain; margin: 0 auto 0.4rem; display:block;">
            <h3 style="font-size:1rem; color:var(--texto-principal); margin:0;">No hay pedidos recibidos en este estado</h3>
            <p style="font-size:0.82rem; margin:0.3rem 0 0;">Cambia de filtro arriba para revisar otros pedidos.</p>
        </div>

        <div class="orders-grid" id="tiendaPedidosGrid">
            @forelse ($pedidos as $pedido)
                <div class="order-card" data-estado="{{ $pedido->estado }}" style="{{ $pedido->estado === 'pendiente' ? 'border-left: 4px solid var(--verde-principal);' : '' }}">
                    <div class="order-header">
                        <div>
                            <strong style="color:var(--primary); font-size:0.98rem;">#{{ $pedido->codigo }}</strong>
                            <span style="font-size:0.75rem; color:var(--text-muted); margin-left:0.35rem;">
                                {{ $pedido->creado_en ? $pedido->creado_en->format('d/m/Y H:i') : '' }}
                            </span>
                        </div>
                        @if ($pedido->estado === 'entregado')
                            <span class="badge badge-entregado">Entregado</span>
                        @elseif ($pedido->estado === 'pendiente')
                            <span class="badge badge-pendiente">Pendiente</span>
                        @elseif ($pedido->estado === 'vencido')
                            <span class="badge badge-cancelado">Vencido</span>
                        @else
                            <span class="badge badge-cancelado">{{ ucfirst($pedido->estado) }}</span>
                        @endif
                    </div>

                    @if ($pedido->paso_hora)
                        <div style="background:var(--durazno-pastel); border-left:3px solid var(--alerta); color:#8A3E08; padding:0.5rem 0.75rem; border-radius:8px; font-size:0.78rem; margin:0.45rem 0;">
                            <strong style="display:inline-flex; align-items:center; gap:0.25rem;"><x-pk-icon name="alert" size="13" /> Pasó la hora de entrega</strong><br>
                            <span>Confirma o cancela antes del {{ $pedido->vence_en ? $pedido->vence_en->format('d/m/Y H:i') : '' }}.</span>
                        </div>
                    @endif

                    @if ($pedido->estado === 'vencido')
                        <div style="background:#FDECEC; border-left:3px solid var(--notificacion); color:var(--notificacion); padding:0.5rem 0.75rem; border-radius:8px; font-size:0.78rem; margin:0.45rem 0;">
                            Este pedido venció porque no se confirmó la entrega. Ya no se puede cambiar.
                        </div>
                    @endif

                    <div style="font-size:0.85rem; margin:0.35rem 0; display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                        <x-pk-icon name="user" size="14" style="color:var(--verde-principal);" />
                        <strong>{{ $pedido->comprador->nombres }}</strong>
                        <span style="color:var(--text-muted); font-size:0.78rem;">({{ $pedido->comprador->correo }})</span>
                        @if ($pedido->comprador->estrellasPromedioComprador())
                            <span class="badge" style="background:var(--durazno-pastel); color:var(--texto-principal); font-size:0.7rem;">
                                <x-pk-icon name="star" size="11" filled="true" style="color:var(--amarillo-dorado);" />
                                {{ number_format($pedido->comprador->estrellasPromedioComprador(), 1) }} ({{ $pedido->comprador->estrellasTotalComprador() }})
                            </span>
                        @endif
                    </div>

                    <div style="background:var(--crema); padding:0.65rem 0.8rem; border-radius:12px; font-size:0.82rem; margin:0.45rem 0; border:1px solid var(--borde);">
                        @foreach ($pedido->items as $item)
                            <div style="display:flex; justify-content:space-between; margin-bottom:0.2rem;">
                                <span>{{ $item->cantidad }}x {{ $item->nombre_producto }}</span>
                                <strong>${{ number_format($item->subtotal, 2) }}</strong>
                            </div>
                        @endforeach
                        <div style="border-top:1px dashed var(--borde); margin-top:0.35rem; padding-top:0.35rem; display:flex; justify-content:space-between; font-weight:700;">
                            <span>Total a cobrar:</span>
                            <span style="color:var(--verde-principal); font-size:0.92rem;">${{ number_format($pedido->total, 2) }} ({{ ucfirst($pedido->forma_pago) }})</span>
                        </div>
                    </div>

                    <div style="font-size:0.78rem; color:var(--text-muted); margin-bottom:0.65rem;">
                        <span style="display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" />
                            <strong>{{ $pedido->puntoEntrega->nombre ?? 'Campus' }}</strong>
                        </span>
                        <span> • </span>
                        <span style="display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="clock" size="13" />
                            <span>{{ $pedido->hora_entrega ? \Carbon\Carbon::parse($pedido->hora_entrega)->format('d/m/Y H:i') : 'No especificada' }}</span>
                        </span>
                        @if ($pedido->nota)
                            <div style="margin-top:0.25rem; display:flex; align-items:center; gap:0.25rem;">
                                <x-pk-icon name="chat" size="13" />
                                <em>"{{ $pedido->nota }}"</em>
                            </div>
                        @endif
                    </div>

                    @if ($pedido->estado === 'pendiente')
                        <div style="background:var(--verde-pastel); border:1px solid rgba(22,85,54,0.22); border-radius:14px; padding:0.75rem; margin-top:0.5rem;">
                            <div style="font-size:0.78rem; font-weight:700; color:var(--verde-principal); margin-bottom:0.4rem; display:inline-flex; align-items:center; gap:0.3rem;">
                                <x-pk-icon name="key" size="14" />
                                <span>Confirmar entrega con código del comprador:</span>
                            </div>
                            @if ($pedido->codigo_bloqueado)
                                <div style="font-size:0.78rem; color:var(--notificacion); font-weight:600; padding:0.25rem 0;">
                                    Código bloqueado tras 5 intentos fallidos. Contacta al administrador.
                                </div>
                            @else
                                <form method="POST" action="/app/mi-tienda/pedidos/{{ $pedido->codigo }}/confirmar-entrega" style="display:flex; gap:0.5rem; align-items:center; margin-bottom:0.45rem;">
                                    @csrf
                                    <input type="text" name="codigo_entrega" maxlength="4" pattern="[0-9]{4}" placeholder="0000" required
                                           style="width:92px; text-align:center; font-size:1.15rem; font-weight:800; letter-spacing:5px; padding:0.35rem; border:1.5px solid var(--borde); border-radius:10px; font-family:inherit; background:var(--blanco);"
                                           title="Código de 4 dígitos dado por el comprador">
                                    <button type="submit" class="btn btn-primary" style="flex:1; height:38px; font-size:0.82rem;">
                                        <x-pk-icon name="check" size="15" />
                                        <span>Confirmar entrega</span>
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="/app/mi-tienda/pedidos/{{ $pedido->codigo }}/cancelar">
                                @csrf
                                <button type="submit" class="btn btn-secondary" style="width:100%; height:30px; font-size:0.75rem; color:var(--notificacion); padding:0;" onclick="return confirm('¿Estás seguro de cancelar este pedido?');">
                                    <x-pk-icon name="x" size="13" />
                                    <span>Cancelar pedido</span>
                                </button>
                            </form>
                        </div>
                    @endif
                    @if ($pedido->estado === 'entregado')
                        @php
                            $calDada = $pedido->calificaciones()->where('direccion', 'a_comprador')->first();
                            $calRecibida = $pedido->calificacionesSonVisibles() ? $pedido->calificaciones()->where('direccion', 'a_tienda')->first() : null;
                        @endphp
                        <div style="background:var(--crema); border:1px solid var(--borde); border-radius:12px; padding:0.55rem 0.75rem; margin-top:0.55rem; font-size:0.8rem;">
                            @if ($calDada)
                                <div style="color:var(--alerta); font-weight:600; display:inline-flex; align-items:center; gap:0.25rem;">
                                    <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                                    <span>Calificaste al comprador con {{ $calDada->estrellas }} {{ $calDada->estrellas === 1 ? 'estrella' : 'estrellas' }}</span>
                                </div>
                            @endif
                            @if ($calRecibida)
                                <div style="color:var(--verde-principal); font-weight:600; display:flex; align-items:center; gap:0.25rem; margin-top:2px;">
                                    <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                                    <span>Calificación recibida: {{ $calRecibida->estrellas }} {{ $calRecibida->estrellas === 1 ? 'estrella' : 'estrellas' }}</span>
                                </div>
                            @endif
                            @if ($pedido->puedeCalificarVendedor())
                                <form method="POST" action="/app/mi-tienda/pedidos/{{ $pedido->codigo }}/calificar" style="margin-top:0.4rem;">
                                    @csrf
                                    <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                                        <span style="font-size:0.78rem; font-weight:600; color:var(--text);">Calificar comprador:</span>
                                        <select name="estrellas" style="padding:0.25rem 0.5rem; border-radius:8px; border:1px solid var(--borde); font-size:0.78rem;">
                                            <option value="5">5 estrellas</option>
                                            <option value="4">4 estrellas</option>
                                            <option value="3">3 estrellas</option>
                                            <option value="2">2 estrellas</option>
                                            <option value="1">1 estrella</option>
                                        </select>
                                        <button type="submit" class="btn btn-secondary" style="font-size:0.75rem; padding:0 0.7rem; height:28px;">
                                            Enviar
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="card" style="text-align:center; color:var(--text-muted); padding:3.5rem 1.5rem; grid-column:1/-1;">
                    <img src="/images/nutria_curiosa.png" alt="Sin pedidos recibidos" width="92" height="115" style="object-fit:contain; margin: 0 auto 0.5rem; display:block;">
                    <h3 style="font-size:1.15rem; color:var(--text);">Aún no tienes pedidos recibidos</h3>
                    <p style="font-size:0.88rem; margin:0.3rem 0 1rem;">Cuando los compradores hagan un pedido en tu vitrina, aparecerá aquí inmediatamente.</p>
                    <a href="/app/tienda/{{ $tienda->slug }}" target="_blank" class="btn btn-secondary" style="display:inline-flex; width:auto;">
                        Ver cómo ven mi tienda los estudiantes
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ========================================================
         PESTAÑA 2: MIS PRODUCTOS (CATÁLOGO)
         ======================================================== -->
    <div id="pane-productos" class="tab-pane">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem; flex-wrap:wrap; gap:0.5rem;">
            <div>
                <h2 style="font-size:1.15rem; font-weight:800; margin:0;">Catálogo de Productos ({{ $productos->count() }})</h2>
                <span style="font-size:0.82rem; color:var(--text-muted);">Edita precios, fotos o descripciones en cualquier momento.</span>
            </div>
            <button type="button" class="btn btn-primary" style="width:auto; height:36px; padding:0 0.9rem; font-size:0.82rem;" onclick="cambiarPestana('nuevo')">
                <x-pk-icon name="plus" size="15" />
                <span>Publicar Producto</span>
            </button>
        </div>

        @if ($productos->isEmpty())
            <div class="card" style="text-align:center; color:var(--text-muted); padding:2.5rem 1.25rem;">
                <img src="/images/nutria_curiosa.png" alt="Sin productos" width="90" height="112" style="object-fit:contain; margin: 0 auto 0.5rem; display:block;">
                <h3 style="font-size:1.05rem; color:var(--text);">Tu tienda no tiene productos publicados</h3>
                <p style="font-size:0.85rem; margin:0.3rem 0 1rem;">Comienza publicando los productos o servicios que ofrecerás a los estudiantes.</p>
                <button type="button" class="btn btn-primary" style="display:inline-flex; width:auto; padding:0 1.25rem;" onclick="cambiarPestana('nuevo')">
                    <x-pk-icon name="plus" size="15" />
                    <span>Publicar mi primer producto</span>
                </button>
            </div>
        @else
            <div class="products-grid">
                @foreach ($productos as $prod)
                    <div class="product-mgmt-card">
                        <div class="product-mgmt-img">
                            @if ($prod->fotos->isNotEmpty() && $prod->fotos->first()->url)
                                <img src="{{ $prod->fotos->first()->url }}" alt="{{ $prod->nombre }}"
                                     onerror="this.onerror=null;this.parentElement.innerHTML='Sin foto';">
                            @else
                                <x-pk-icon name="package" size="34" style="color:var(--icono-inactivo);" />
                            @endif
                            <div style="position:absolute; top:8px; right:8px; display:flex; gap:0.25rem;">
                                @if ($prod->tiene_descuento)
                                    <span style="background:var(--alerta); color:white; font-size:0.72rem; font-weight:700; padding:0.2rem 0.5rem; border-radius:9999px;">
                                        -{{ $prod->descuento_porcentaje ?: $prod->porcentaje_descuento }}%
                                    </span>
                                    <span style="background:rgba(25,41,29,0.78); color:white; font-size:0.72rem; font-weight:700; padding:0.2rem 0.5rem; border-radius:9999px;">
                                        ${{ number_format($prod->precio_efectivo, 2) }}
                                    </span>
                                @else
                                    <span style="background:rgba(25,41,29,0.78); color:white; font-size:0.72rem; font-weight:700; padding:0.2rem 0.5rem; border-radius:9999px;">
                                        ${{ number_format($prod->precio, 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="product-mgmt-body">
                            <div>
                                <h3 style="font-size:0.95rem; font-weight:700; margin:0 0 0.25rem;">{{ $prod->nombre }}</h3>
                                <p style="font-size:0.8rem; color:var(--text-muted); margin:0; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                    {{ $prod->descripcion ?: 'Sin descripción detallada.' }}
                                </p>
                            </div>
                            <div class="product-mgmt-actions">
                                <button type="button" class="btn btn-secondary" style="flex:1; height:34px; font-size:0.8rem; padding:0;"
                                        onclick="abrirEditarProducto({{ $prod->id }}, '{{ addslashes($prod->nombre) }}', '{{ addslashes($prod->descripcion ?? '') }}', {{ $prod->precio }}, '{{ $prod->fotos->first()?->url ?? '' }}', {{ $prod->precio_descuento ?: 'null' }})">
                                    <x-pk-icon name="pencil" size="14" />
                                    <span>Editar</span>
                                </button>
                                <form method="POST" action="/app/mi-tienda/producto/{{ $prod->id }}/eliminar" onsubmit="return confirm('¿Eliminar {{ addslashes($prod->nombre) }}?');" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary" style="height:34px; font-size:0.8rem; padding:0 0.65rem; color:var(--notificacion);" title="Eliminar producto" aria-label="Eliminar producto">
                                        <x-pk-icon name="trash" size="15" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ========================================================
         PESTAÑA 3: PUBLICAR NUEVO PRODUCTO
         ======================================================== -->
    <div id="pane-nuevo" class="tab-pane">
        <div style="max-width: 620px; margin: 0 auto;">
            <div class="card" style="padding: 1.4rem;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1rem;">
                    <x-pk-icon name="plus" size="20" style="color:var(--verde-principal);" />
                    <h2 style="font-size: 1.1rem; font-weight: 800; margin:0;">Publicar Nuevo Producto</h2>
                </div>

                <form method="POST" action="/app/mi-tienda/producto" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto *</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej: Pastel de Zanahoria, Cuaderno Universitario..." class="form-control" required maxlength="80">
                    </div>

                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <div class="form-group" style="flex:1; min-width:130px;">
                            <label for="precio">Precio Normal ($) *</label>
                            <input type="number" id="precio" name="precio" step="0.05" min="0.25" max="50" placeholder="1.25" class="form-control" required>
                        </div>
                        <div class="form-group" style="flex:1; min-width:130px;">
                            <label for="precio_descuento">Precio Oferta ($) (opcional)</label>
                            <input type="number" id="precio_descuento" name="precio_descuento" step="0.01" min="0.01" max="50" placeholder="Ej: 1.00" class="form-control">
                            <span style="font-size:0.72rem; color:var(--text-muted);">Menor al precio normal para activar oferta.</span>
                        </div>
                        <div class="form-group" style="flex:1.5; min-width:180px;">
                            <label for="foto">Foto del Producto (opcional)</label>
                            <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/jpg" class="form-control" style="padding:0.4rem;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción o ingredientes (opcional)</label>
                        <textarea id="descripcion" name="descripcion" rows="3" placeholder="Casero, recién horneado, porción generosa..." class="form-control" maxlength="300"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="height:42px; font-size:0.92rem;">
                        <x-pk-icon name="upload" size="16" />
                        <span>Publicar en mi Tienda</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================
         PESTAÑA 4: PLAN PREMIUM SACÓ 10
         ======================================================== -->
    <div id="pane-premium" class="tab-pane">
        <div style="max-width: 720px; margin: 0 auto;">
            <div class="card" style="border: 1.5px solid var(--amarillo-dorado); background: linear-gradient(180deg, var(--durazno-pastel) 0%, #FFFFFF 45%); padding:1.4rem;">
                <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.9rem;">
                    <img src="/images/nutria_sorprendida.png" alt="Sacó 10" width="60" height="76" style="object-fit:contain; flex-shrink:0;">
                    <div>
                        <h2 style="font-size: 1.2rem; font-weight: 800; color: #8A3E08; margin:0;">
                            Plan Premium "Sacó 10"
                        </h2>
                        <span style="font-size:0.84rem; color:var(--text-muted);">
                            Destaca tu tienda ante toda la universidad por ${{ number_format($config->precio_premium ?? 5.00, 2) }} / semestre
                        </span>
                    </div>
                </div>

                <div style="background:white; border:1px solid var(--borde); border-radius:14px; padding:0.9rem; margin-bottom:1rem;">
                    <h3 style="font-size:0.88rem; font-weight:700; color:var(--verde-principal); margin-bottom:0.45rem;">Beneficios Exclusivos:</h3>
                    <ul style="font-size: 0.84rem; line-height: 1.55; color: var(--text); padding-left: 1.2rem; margin:0;">
                        <li>Insignia dorada oficial <strong>Sacó 10</strong> visible en el catálogo y tu perfil.</li>
                        <li>Posición prioritaria destacada en búsquedas y categorías.</li>
                        <li>Recepción ilimitada de pedidos sin restricciones.</li>
                    </ul>
                </div>

                @if ($tienda->plan === 'premium')
                    <div style="background:var(--verde-pastel); border:1px solid rgba(22,85,54,0.2); border-radius:14px; padding:1rem; color:var(--verde-principal); text-align:center;">
                        <x-pk-icon name="verified" size="28" style="margin-bottom:0.3rem;" />
                        <strong style="font-size:1rem; display:block;">¡Tu tienda ya cuenta con el Plan Sacó 10 activo!</strong>
                        <p style="font-size:0.82rem; margin:0.25rem 0 0; color:var(--texto-secundario);">Tu insignia dorada y ventajas de visibilidad están activas para toda la UTB.</p>
                    </div>
                @elseif ($ultimaSolicitudPremium && $ultimaSolicitudPremium->estado === 'pendiente')
                    <div style="background:var(--durazno-pastel); border:1px solid rgba(213,103,22,0.35); border-radius:14px; padding:1rem; color:#8A3E08;">
                        <strong style="font-size:0.95rem; display:inline-flex; align-items:center; gap:0.35rem; margin-bottom:0.25rem;">
                            <x-pk-icon name="clock" size="16" />
                            <span>Solicitud en revisión</span>
                        </strong>
                        <div style="font-size:0.84rem;">Hemos recibido tu comprobante (N° <strong>{{ $ultimaSolicitudPremium->numero_comprobante }}</strong>). Nuestro equipo lo verificará en un plazo máximo de 24 horas.</div>
                    </div>
                @else
                    @if ($ultimaSolicitudPremium && $ultimaSolicitudPremium->estado === 'rechazada')
                        <div style="background:#FDECEC; border:1px solid rgba(216,22,20,0.25); border-radius:14px; padding:0.8rem; color:var(--notificacion); font-size:0.82rem; margin-bottom:0.9rem;">
                            <strong>Solicitud anterior rechazada:</strong> {{ $ultimaSolicitudPremium->motivo_rechazo ?? 'Comprobante no legible o datos no coincidentes.' }}<br>
                            Puedes corregir los datos y enviar un nuevo comprobante a continuación.
                        </div>
                    @endif

                    <div style="background:var(--crema); border:1px solid var(--borde); border-radius:14px; padding:0.9rem; font-size:0.84rem; margin-bottom:1rem;">
                        <div style="font-weight:700; margin-bottom:0.35rem; color:var(--primary); display:inline-flex; align-items:center; gap:0.35rem;">
                            <x-pk-icon name="bank" size="16" />
                            <span>Datos para Transferencia o Depósito:</span>
                        </div>
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:0.4rem; margin-top:0.35rem;">
                            <div><strong>Banco:</strong> {{ $config->banco ?? 'Banco Pichincha' }}</div>
                            <div><strong>Tipo de Cuenta:</strong> {{ $config->tipo_cuenta ?? 'Ahorros' }}</div>
                            <div><strong>N° Cuenta:</strong> {{ $config->numero_cuenta ?? '2200123456' }}</div>
                            <div><strong>Titular:</strong> {{ $config->titular_cuenta ?? 'PuntoKampus UTB' }}</div>
                            @if ($config->usuario_deuna ?? '@puntokampus')
                                <div><strong>Deuna!:</strong> {{ $config->usuario_deuna ?? '@puntokampus' }}</div>
                            @endif
                        </div>
                    </div>

                    <form method="POST" action="/app/mi-tienda/premium" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="numero_comprobante">Número de Comprobante / Transacción *</label>
                            <input type="text" id="numero_comprobante" name="numero_comprobante" placeholder="Ej: 12345678" required class="form-control" maxlength="50" value="{{ old('numero_comprobante') }}">
                        </div>

                        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                            <div class="form-group" style="flex:1; min-width:140px;">
                                <label for="monto">Monto transferido ($) *</label>
                                <input type="number" id="monto" name="monto" step="0.01" min="0.01" max="1000" class="form-control" required value="{{ old('monto', $config->precio_premium ?? '5.00') }}">
                            </div>
                            <div class="form-group" style="flex:1.5; min-width:200px;">
                                <label for="foto_comprobante">Foto del Comprobante *</label>
                                <input type="file" id="foto_comprobante" name="foto_comprobante" accept="image/png,image/jpeg,image/jpg" required class="form-control" style="padding:0.4rem;">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="height:42px;">
                            <x-pk-icon name="star" size="16" filled="true" />
                            <span>Enviar Comprobante para Activación</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- ========================================================
         PESTAÑA 5: EDITAR INFORMACIÓN DE LA TIENDA
         ======================================================== -->
    <div id="pane-editar-tienda" class="tab-pane">
        <div style="max-width: 660px; margin: 0 auto;">
            <div class="card" style="padding: 1.4rem;">
                <div style="display:flex; align-items:center; gap:0.55rem; margin-bottom:1rem;">
                    <x-pk-icon name="settings" size="20" style="color:var(--verde-principal);" />
                    <div>
                        <h2 style="font-size: 1.15rem; font-weight: 800; margin:0;">Editar Información de la Tienda</h2>
                        <span style="font-size:0.8rem; color:var(--text-muted);">Actualiza nombre, categorías, punto de entrega, contacto y horarios.</span>
                    </div>
                </div>

                <form method="POST" action="/app/mi-tienda/actualizar" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="tienda_nombre">Nombre de la Tienda *</label>
                        <input type="text" id="tienda_nombre" name="nombre" value="{{ old('nombre', $tienda->nombre) }}" required maxlength="40" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="tienda_whatsapp">WhatsApp para pedidos *</label>
                        <input type="text" id="tienda_whatsapp" name="whatsapp" value="{{ old('whatsapp', Auth::user()->whatsapp) }}" placeholder="Ej: 0991234567" required maxlength="20" class="form-control">
                        <span style="font-size:0.75rem; color:var(--text-muted);">Los compradores se comunicarán a este número para coordinar la entrega.</span>
                    </div>

                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <div class="form-group" style="flex:1; min-width:200px;">
                            <label for="tienda_categoria_1_id">Categoría Principal *</label>
                            <select name="categoria_1_id" id="tienda_categoria_1_id" class="form-control" required>
                                @foreach ($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_1_id', $tienda->categoria_1_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" style="flex:1; min-width:200px;">
                            <label for="tienda_categoria_2_id">Segunda Categoría (opcional)</label>
                            <select name="categoria_2_id" id="tienda_categoria_2_id" class="form-control">
                                <option value="">Ninguna</option>
                                @foreach ($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_2_id', $tienda->categoria_2_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="tienda_punto_entrega_id">Punto de Entrega Habitual en el Campus *</label>
                        <select name="punto_entrega_id" id="tienda_punto_entrega_id" class="form-control">
                            @foreach ($puntos as $punto)
                                <option value="{{ $punto->id }}" {{ old('punto_entrega_id', $tienda->punto_entrega_id) == $punto->id ? 'selected' : '' }}>
                                    {{ $punto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="background:#f9fafb; border:1px solid var(--border); padding:0.85rem; border-radius:var(--radius-sm);">
                        <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; font-weight:700; margin:0;">
                            <input type="checkbox" name="recibiendo_pedidos" value="1" {{ old('recibiendo_pedidos', $tienda->recibiendo_pedidos) ? 'checked' : '' }} style="width:18px; height:18px;">
                            <span>Aceptar pedidos activamente en la tienda</span>
                        </label>
                        <span style="font-size:0.75rem; color:var(--text-muted); display:block; margin-top:0.25rem;">
                            Desmárcalo si quieres poner tu tienda en pausa ("No estoy recibiendo pedidos").
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="tienda_dias_atencion">Días de Atención (opcional)</label>
                        <input type="text" id="tienda_dias_atencion" name="dias_atencion" value="{{ old('dias_atencion', $tienda->diasAtencionLegible()) }}" placeholder="Ej: Lunes a Viernes, o Lun a Sáb" class="form-control">
                    </div>

                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <div class="form-group" style="flex:1; min-width:130px;">
                            <label for="tienda_hora_apertura">Hora Apertura (HH:MM)</label>
                            <input type="time" id="tienda_hora_apertura" name="hora_apertura" value="{{ old('hora_apertura', $tienda->hora_apertura) }}" class="form-control">
                        </div>
                        <div class="form-group" style="flex:1; min-width:130px;">
                            <label for="tienda_hora_cierre">Hora Cierre (HH:MM)</label>
                            <input type="time" id="tienda_hora_cierre" name="hora_cierre" value="{{ old('hora_cierre', $tienda->hora_cierre) }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="tienda_horario">Texto de Horario resumido (opcional)</label>
                        <input type="text" id="tienda_horario" name="horario" value="{{ old('horario', $tienda->horario) }}" placeholder="Ej: Lunes a Viernes de 10:00 a 14:00" maxlength="100" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="tienda_descripcion">Descripción de la Tienda (opcional)</label>
                        <textarea id="tienda_descripcion" name="descripcion" rows="3" maxlength="300" placeholder="¿Qué ofreces? Cuéntale a tus compañeros de la UTB..." class="form-control">{{ old('descripcion', $tienda->descripcion) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="tienda_logo">Cambiar Logo de la Tienda (opcional)</label>
                        <input type="file" id="tienda_logo" name="logo" accept="image/png,image/jpeg,image/jpg" class="form-control" style="padding:0.4rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted);">Imagen cuadrada (1:1), máx. 5MB. Si no seleccionas ningún archivo, se conserva el logo actual.</span>
                    </div>

                    <button type="submit" class="btn btn-primary" style="font-size:0.95rem; height:44px;">
                        <x-pk-icon name="check" size="16" />
                        <span>Guardar Cambios de la Tienda</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL: ACTUALIZAR LOGO DE LA TIENDA -->
    <div id="modalLogo" style="display:none; position:fixed; inset:0; background:rgba(25,41,29,0.55); z-index:200; align-items:center; justify-content:center; padding:1rem; backdrop-filter:blur(4px);" onclick="if(event.target===this) cerrarModalLogo()">
        <div style="background:white; width:100%; max-width:420px; border-radius:24px; padding:1.4rem; box-shadow:var(--shadow-level-3);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
                <h3 style="font-size:1.05rem; font-weight:700; margin:0; display:inline-flex; align-items:center; gap:0.4rem;">
                    <x-pk-icon name="camera" size="17" style="color:var(--verde-principal);" />
                    <span>Actualizar Logo de la Tienda</span>
                </h3>
                <button type="button" onclick="cerrarModalLogo()" style="background:none; border:none; cursor:pointer; color:var(--icono-inactivo); display:flex;" aria-label="Cerrar">
                    <x-pk-icon name="x" size="20" />
                </button>
            </div>
            <form method="POST" action="/app/mi-tienda/logo" enctype="multipart/form-data">
                @csrf
                <p style="font-size:0.82rem; color:var(--text-muted); margin-bottom:0.85rem;">
                    Elige una imagen cuadrada (1:1, ej: 400x400 px en JPG o PNG) para tu vitrina.
                </p>
                <div class="form-group">
                    <input type="file" name="logo" accept="image/png,image/jpeg,image/jpg" required class="form-control" style="padding:0.4rem;">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; height:42px;">
                    <x-pk-icon name="upload" size="16" />
                    <span>Subir y Actualizar Logo</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL: EDITAR PRODUCTO -->
    <div id="modalEditarProducto" style="display:none; position:fixed; inset:0; background:rgba(25,41,29,0.55); z-index:200; align-items:center; justify-content:center; padding:1rem; backdrop-filter:blur(4px);" onclick="if(event.target===this) cerrarEditarProducto()">
        <div style="background:white; width:100%; max-width:540px; border-radius:24px; padding:1.4rem; max-height:88vh; overflow-y:auto; box-shadow:var(--shadow-level-3);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
                <h3 style="font-size:1.05rem; font-weight:700; margin:0; display:inline-flex; align-items:center; gap:0.4rem;">
                    <x-pk-icon name="pencil" size="17" style="color:var(--verde-principal);" />
                    <span>Editar Producto</span>
                </h3>
                <button type="button" onclick="cerrarEditarProducto()" style="background:none; border:none; cursor:pointer; color:var(--icono-inactivo); display:flex;" aria-label="Cerrar">
                    <x-pk-icon name="x" size="20" />
                </button>
            </div>
            <form id="formEditarProducto" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="edit_nombre">Nombre del Producto *</label>
                    <input type="text" id="edit_nombre" name="nombre" class="form-control" required maxlength="80">
                </div>
                <div class="form-group">
                    <label for="edit_descripcion">Descripción (opcional)</label>
                    <input type="text" id="edit_descripcion" name="descripcion" class="form-control" maxlength="300">
                </div>
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                    <div class="form-group" style="flex:1; min-width:120px;">
                        <label for="edit_precio">Precio ($) *</label>
                        <input type="number" id="edit_precio" name="precio" step="0.05" min="0.25" max="50" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex:1; min-width:120px;">
                        <label for="edit_precio_descuento">Precio Oferta ($)</label>
                        <input type="number" id="edit_precio_descuento" name="precio_descuento" step="0.01" min="0.01" max="50" placeholder="Opcional" class="form-control">
                    </div>
                    <div class="form-group" style="flex:1.5; min-width:180px;">
                        <label for="edit_foto">Cambiar Foto (opcional)</label>
                        <input type="file" id="edit_foto" name="foto" accept="image/png,image/jpeg,image/jpg" class="form-control" style="padding:0.4rem;">
                    </div>
                </div>
                <!-- Vista previa de la foto actual -->
                <div id="edit_foto_preview" style="display:none; align-items:center; gap:0.6rem; margin-bottom:0.75rem;">
                    <img id="edit_foto_img" src="" alt="Foto actual" style="width:64px; height:64px; object-fit:cover; border-radius:12px; border:1px solid var(--borde);">
                    <span style="font-size:0.76rem; color:var(--text-muted);">Foto actual (selecciona un archivo arriba para reemplazarla)</span>
                </div>
                <button type="submit" class="btn btn-primary" style="height:42px; width:100%;">
                    <x-pk-icon name="check" size="16" />
                    <span>Guardar Cambios</span>
                </button>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    // Control de pestañas
    function cambiarPestana(id) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));

        const btn = document.getElementById('btn-tab-' + id);
        const pane = document.getElementById('pane-' + id);

        if (btn) btn.classList.add('active');
        if (pane) pane.classList.add('active');

        // Actualizar URL hash sin salto brusco
        if (history.replaceState) {
            history.replaceState(null, null, '#' + id);
        }
    }

    // Modal Logo
    function mostrarModalLogo() {
        document.getElementById('modalLogo').style.display = 'flex';
    }
    function cerrarModalLogo() {
        document.getElementById('modalLogo').style.display = 'none';
    }

    // Modal Editar Producto
    function abrirEditarProducto(id, nombre, descripcion, precio, fotoUrl, precioDescuento = null) {
        document.getElementById('formEditarProducto').action = '/app/mi-tienda/producto/' + id;
        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_descripcion').value = descripcion;
        document.getElementById('edit_precio').value = precio;
        document.getElementById('edit_precio_descuento').value = (precioDescuento && precioDescuento > 0) ? precioDescuento : '';

        const preview = document.getElementById('edit_foto_preview');
        const img = document.getElementById('edit_foto_img');
        if (fotoUrl && fotoUrl.trim() !== '') {
            img.src = fotoUrl;
            preview.style.display = 'flex';
        } else {
            preview.style.display = 'none';
        }

        document.getElementById('edit_foto').value = '';
        document.getElementById('modalEditarProducto').style.display = 'flex';
    }

    function cerrarEditarProducto() {
        document.getElementById('modalEditarProducto').style.display = 'none';
    }

    // Activar pestaña según hash en la URL al cargar
    window.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.replace('#', '');
        if (['pedidos', 'productos', 'nuevo', 'premium', 'editar-tienda'].includes(hash)) {
            cambiarPestana(hash);
        }
    });

    function filtrarPedidosTienda(estado, btn) {
        document.querySelectorAll('#pane-pedidos .pk-filter-chip').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');

        const cards = document.querySelectorAll('#tiendaPedidosGrid .order-card');
        let visibles = 0;
        cards.forEach(card => {
            const match = estado === 'todos' || card.dataset.estado === estado;
            card.style.display = match ? '' : 'none';
            if (match) visibles++;
        });

        const emptyEl = document.getElementById('tiendaPedidosFiltroVacio');
        if (emptyEl) {
            emptyEl.style.display = (cards.length > 0 && visibles === 0) ? 'block' : 'none';
        }
    }
</script>
@endsection
