@extends('app.layout')

@section('titulo', 'Mis Pedidos — PuntoKampus')

@section('styles')
<style>
    .orders-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.9rem;
    }

    @media (min-width: 840px) {
        .orders-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .order-card {
        background: var(--blanco);
        border-radius: var(--radius);
        padding: 1rem 1.15rem;
        border: 1px solid rgba(25, 41, 29, 0.08);
        box-shadow: var(--shadow);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .whatsapp-banner {
        background: var(--verde-pastel);
        border: 1px solid rgba(22, 85, 54, 0.2);
        border-radius: var(--radius);
        padding: 0.95rem 1.15rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        flex-wrap: wrap;
        box-shadow: var(--shadow);
    }
</style>
@endsection

@section('content')

    @if (session('pedido_creado') && session('url_whatsapp_pedido'))
        <div class="whatsapp-banner">
            <div>
                <strong style="color:var(--verde-principal); font-size:0.95rem; display:inline-flex; align-items:center; gap:0.35rem;">
                    <x-pk-icon name="check-circle" size="18" />
                    <span>¡Pedido enviado con éxito!</span>
                </strong>
                <div style="font-size:0.82rem; color:var(--texto-secundario); margin-top:2px;">
                    Código: <strong>{{ session('ultimo_pedido_codigo') }}</strong>. Envía el detalle al vendedor para coordinar la entrega.
                </div>
            </div>
            <a href="{{ session('url_whatsapp_pedido') }}" target="_blank" class="btn btn-primary" style="width:auto; flex-shrink:0;">
                <x-pk-icon name="chat" size="16" />
                <span>Abrir WhatsApp</span>
            </a>
        </div>
    @endif

    @php
        $cntTodos = $pedidos->count();
        $cntPend = $pedidos->where('estado', 'pendiente')->count();
        $cntEnt = $pedidos->where('estado', 'entregado')->count();
        $cntVen = $pedidos->where('estado', 'vencido')->count();
        $cntCanc = $pedidos->where('estado', 'cancelado')->count();
    @endphp

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem; flex-wrap:wrap; gap:0.5rem;">
        <h1 style="font-size: 1.15rem; font-weight: 800; margin:0; display:inline-flex; align-items:center; gap:0.45rem;">
            <x-pk-icon name="receipt" size="20" style="color:var(--verde-principal);" />
            <span>Mis pedidos ({{ $cntTodos }})</span>
        </h1>
        <a href="/app" class="btn btn-secondary" style="height:34px; padding:0 0.8rem; font-size:0.8rem;">
            <x-pk-icon name="store" size="15" />
            <span>Explorar vitrina</span>
        </a>
    </div>

    <div class="pk-filter-bar" role="tablist" aria-label="Filtrar mis pedidos por estado">
        <button type="button" class="pk-filter-chip active" data-filter="todos" onclick="filtrarMisPedidos('todos', this)">
            <span>Todos</span> <span class="pk-chip-count">{{ $cntTodos }}</span>
        </button>
        <button type="button" class="pk-filter-chip" data-filter="pendiente" onclick="filtrarMisPedidos('pendiente', this)">
            <span>Pendientes</span> <span class="pk-chip-count">{{ $cntPend }}</span>
        </button>
        <button type="button" class="pk-filter-chip" data-filter="entregado" onclick="filtrarMisPedidos('entregado', this)">
            <span>Entregados</span> <span class="pk-chip-count">{{ $cntEnt }}</span>
        </button>
        <button type="button" class="pk-filter-chip" data-filter="vencido" onclick="filtrarMisPedidos('vencido', this)">
            <span>Vencidos</span> <span class="pk-chip-count">{{ $cntVen }}</span>
        </button>
        <button type="button" class="pk-filter-chip" data-filter="cancelado" onclick="filtrarMisPedidos('cancelado', this)">
            <span>Cancelados</span> <span class="pk-chip-count">{{ $cntCanc }}</span>
        </button>
    </div>

    <div id="misPedidosFiltroVacio" class="card" style="display:none; text-align:center; padding:2rem 1.25rem; color:var(--texto-secundario);">
        <img src="/images/nutria_curiosa.png" alt="Sin resultados" width="76" height="94" style="object-fit:contain; margin: 0 auto 0.4rem; display:block;">
        <h3 style="font-size:1rem; color:var(--texto-principal); margin:0;">No hay pedidos con este estado</h3>
        <p style="font-size:0.82rem; margin:0.3rem 0 0;">Prueba seleccionando otra pestaña de estado arriba.</p>
    </div>

    <div class="orders-grid" id="misPedidosGrid">
    @forelse ($pedidos as $pedido)
        <div class="order-card" data-estado="{{ $pedido->estado }}">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.55rem;">
                <div style="width:46px; height:46px; border-radius:9999px; background:var(--verde-pastel); color:var(--verde-principal); display:flex; align-items:center; justify-content:center; font-weight:800; overflow:hidden; flex-shrink:0; border:1px solid rgba(22,85,54,0.12);">
                    @if ($pedido->tienda->logo_url)
                        <img src="{{ $pedido->tienda->logo_url }}" alt="{{ $pedido->tienda->nombre }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        {{ mb_substr($pedido->tienda->nombre, 0, 1) }}
                    @endif
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:0.4rem;">
                        <strong style="font-size:0.98rem; color:var(--texto-principal); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $pedido->tienda->nombre }}</strong>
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
                    <div style="font-size:0.76rem; color:var(--texto-secundario); margin-top:2px;">
                        <strong style="color:var(--verde-principal);">#{{ $pedido->codigo }}</strong> • ${{ number_format($pedido->total, 2) }} • {{ $pedido->creado_en ? $pedido->creado_en->format('d/m/Y H:i') : '' }}
                    </div>
                </div>
            </div>

            @if ($pedido->paso_hora)
                <div style="background:var(--durazno-pastel); border-left:3px solid var(--alerta); color:#8A3E08; padding:0.4rem 0.65rem; border-radius:8px; font-size:0.78rem; margin:0.45rem 0; font-weight:600; display:flex; align-items:center; gap:0.35rem;">
                    <x-pk-icon name="alert" size="14" />
                    <span>Pasó la hora de entrega</span>
                </div>
            @endif

            @if ($pedido->estado === 'vencido')
                <div style="background:#FDECEC; border-left:3px solid var(--notificacion); color:var(--notificacion); padding:0.45rem 0.7rem; border-radius:8px; font-size:0.78rem; margin:0.45rem 0;">
                    Este pedido venció porque no se confirmó la entrega.
                </div>
            @endif

            @if ($pedido->estado === 'pendiente' && !empty($pedido->codigo_entrega_descifrado))
                <div style="background:var(--verde-pastel); border:1px solid rgba(22,85,54,0.22); border-radius:14px; padding:0.75rem; margin:0.6rem 0; text-align:center;">
                    <span style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--verde-principal); font-weight:700; display:inline-flex; align-items:center; gap:0.3rem;">
                        <x-pk-icon name="key" size="13" />
                        <span>Código de entrega</span>
                    </span>
                    <div style="font-size:1.7rem; font-weight:900; letter-spacing:7px; color:var(--verde-principal); margin:0.2rem 0;">
                        {{ $pedido->codigo_entrega_descifrado }}
                    </div>
                    <span style="font-size:0.74rem; color:var(--texto-secundario); display:block; margin-bottom:0.5rem;">
                        Muéstralo al vendedor o deja que escanee tu QR al recibir.
                    </span>
                    <button type="button" class="btn btn-secondary"
                            style="height:32px; font-size:0.78rem; padding:0 0.85rem; width:auto;"
                            onclick="mostrarModalQr('{{ $pedido->codigo }}', '{{ $pedido->codigo_entrega_descifrado }}')">
                        <x-pk-icon name="qr" size="15" />
                        <span>Ver Código QR</span>
                    </button>
                </div>
            @endif

            <div style="background:var(--crema); padding:0.65rem 0.8rem; border-radius:12px; font-size:0.82rem; margin-bottom:0.65rem; border:1px solid var(--borde);">
                @foreach ($pedido->items as $item)
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.2rem;">
                        <span>{{ $item->cantidad }}x {{ $item->nombre_producto }}</span>
                        <strong>${{ number_format($item->subtotal, 2) }}</strong>
                    </div>
                @endforeach
                <div style="border-top:1px dashed var(--borde); margin-top:0.35rem; padding-top:0.35rem; display:flex; justify-content:space-between; font-weight:700;">
                    <span>Total:</span>
                    <span style="color:var(--verde-principal); font-size:0.92rem;">${{ number_format($pedido->total, 2) }} ({{ ucfirst($pedido->forma_pago) }})</span>
                </div>
            </div>

            <div style="font-size:0.78rem; color:var(--texto-secundario); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.4rem;">
                <span style="display:inline-flex; align-items:center; gap:0.3rem; flex-wrap:wrap;">
                    <x-pk-icon name="map-pin" size="13" style="color:var(--verde-principal);" />
                    <strong>{{ $pedido->puntoEntrega->nombre ?? 'Campus' }}</strong>
                    <span>•</span>
                    <x-pk-icon name="clock" size="13" />
                    <span>{{ $pedido->hora_entrega ? \Carbon\Carbon::parse($pedido->hora_entrega)->format('d/m/Y H:i') : 'Por coordinar' }}</span>
                </span>
                @if ($pedido->tienda->usuario->whatsapp)
                    <a href="https://wa.me/{{ $pedido->tienda->usuario->whatsapp }}?text={{ urlencode('Hola, tengo una consulta sobre mi pedido ' . $pedido->codigo . ' en PuntoKampus.') }}"
                       target="_blank" style="color:var(--verde-principal); font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:0.25rem;">
                        <x-pk-icon name="chat" size="14" />
                        <span>WhatsApp</span>
                    </a>
                @endif
            </div>

            @if ($pedido->estado === 'entregado')
                @php
                    $calDada = $pedido->calificaciones()->where('direccion', 'a_tienda')->first();
                    $calRecibida = $pedido->calificacionesSonVisibles() ? $pedido->calificaciones()->where('direccion', 'a_comprador')->first() : null;
                @endphp
                <div style="background:var(--crema); border:1px solid var(--borde); border-radius:12px; padding:0.55rem 0.75rem; margin-top:0.55rem; font-size:0.8rem;">
                    @if ($calDada)
                        <div style="color:var(--alerta); font-weight:600; display:inline-flex; align-items:center; gap:0.25rem;">
                            <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                            <span>Calificaste con {{ $calDada->estrellas }} {{ $calDada->estrellas === 1 ? 'estrella' : 'estrellas' }}</span>
                        </div>
                    @endif
                    @if ($calRecibida)
                        <div style="color:var(--verde-principal); font-weight:600; display:flex; align-items:center; gap:0.25rem; margin-top:2px;">
                            <x-pk-icon name="star" size="13" filled="true" style="color:var(--amarillo-dorado);" />
                            <span>Recibiste {{ $calRecibida->estrellas }} {{ $calRecibida->estrellas === 1 ? 'estrella' : 'estrellas' }}</span>
                        </div>
                    @endif
                    @if ($pedido->puedeCalificarComprador())
                        <form method="POST" action="/app/mis-pedidos/{{ $pedido->codigo }}/calificar" style="margin-top:0.4rem;">
                            @csrf
                            <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                                <span style="font-size:0.78rem; font-weight:600;">Calificar tienda:</span>
                                <select name="estrellas" style="padding:0.25rem 0.5rem; border-radius:8px; border:1px solid var(--borde); font-size:0.78rem;">
                                    <option value="5">5 estrellas</option>
                                    <option value="4">4 estrellas</option>
                                    <option value="3">3 estrellas</option>
                                    <option value="2">2 estrellas</option>
                                    <option value="1">1 estrella</option>
                                </select>
                                <button type="submit" class="btn btn-primary" style="width:auto; height:30px; font-size:0.76rem; padding:0 0.7rem;">
                                    Enviar
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="card" style="text-align:center; padding:2.5rem 1.25rem; color:var(--texto-secundario); grid-column:1/-1;">
            <img src="/images/nutria_curiosa.png" alt="Sin pedidos" width="90" height="112" style="object-fit:contain; margin: 0 auto 0.5rem; display:block;">
            <h3 style="font-size:1.05rem; color:var(--texto-principal); margin:0;">Aún no has hecho ningún pedido</h3>
            <p style="font-size:0.85rem; margin:0.35rem 0 1rem;">Visita la vitrina y descubre lo que preparan y venden tus compañeros.</p>
            <a href="/app" class="btn btn-primary" style="display:inline-flex; width:auto; padding:0 1.4rem;">
                Ir a la Vitrina
            </a>
        </div>
    @endforelse
    </div>

    <!-- MODAL QR DE ENTREGA -->
    <div id="modalQrPedido" style="display:none; position:fixed; inset:0; background:rgba(25,41,29,0.55); z-index:200; align-items:center; justify-content:center; padding:1rem; backdrop-filter:blur(4px);" onclick="if(event.target===this) cerrarModalQr()">
        <div style="background:var(--blanco); width:100%; max-width:360px; border-radius:24px; padding:1.5rem; text-align:center; box-shadow:var(--shadow-level-3);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:inline-flex; align-items:center; gap:0.4rem;">
                    <x-pk-icon name="qr" size="18" style="color:var(--verde-principal);" />
                    <span>Código QR de Entrega</span>
                </h3>
                <button type="button" onclick="cerrarModalQr()" style="background:none; border:none; cursor:pointer; color:var(--icono-inactivo); display:flex;" aria-label="Cerrar">
                    <x-pk-icon name="x" size="20" />
                </button>
            </div>
            <p style="font-size:0.8rem; color:var(--texto-secundario); margin-bottom:0.85rem;">
                Muéstrale este código QR al vendedor para confirmar la entrega presencial.
            </p>
            <div style="background:var(--crema); padding:0.9rem; border-radius:16px; display:inline-block; margin-bottom:0.85rem; border:1px solid var(--borde);">
                <img id="imgQrModal" src="" alt="Código QR" style="width:210px; height:210px; display:block; margin:0 auto;">
            </div>
            <div style="font-size:0.8rem; color:var(--texto-secundario);">O indícale este código:</div>
            <div id="pinQrModal" style="font-size:1.85rem; font-weight:900; letter-spacing:6px; color:var(--verde-principal); margin:0.2rem 0 0.75rem;">
                0000
            </div>
            <button type="button" onclick="cerrarModalQr()" class="btn btn-secondary" style="width:100%;">
                Cerrar
            </button>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function mostrarModalQr(codigo, pin) {
        document.getElementById('imgQrModal').src = '/app/pedidos/' + codigo + '/qr?formato=svg';
        document.getElementById('pinQrModal').innerText = pin;
        document.getElementById('modalQrPedido').style.display = 'flex';
    }

    function cerrarModalQr() {
        document.getElementById('modalQrPedido').style.display = 'none';
        document.getElementById('imgQrModal').src = '';
    }

    function filtrarMisPedidos(estado, btn) {
        document.querySelectorAll('.pk-filter-chip').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');

        const cards = document.querySelectorAll('#misPedidosGrid .order-card');
        let visibles = 0;
        cards.forEach(card => {
            const match = estado === 'todos' || card.dataset.estado === estado;
            card.style.display = match ? '' : 'none';
            if (match) visibles++;
        });

        const emptyEl = document.getElementById('misPedidosFiltroVacio');
        if (emptyEl) {
            emptyEl.style.display = (cards.length > 0 && visibles === 0) ? 'block' : 'none';
        }
    }
</script>
@endsection
