@extends('app.layout')

@section('titulo', 'Tu Carrito — PuntoKampus UTB')

@section('styles')
<style>
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.15rem;
    }

    @media (min-width: 960px) {
        .cart-layout {
            grid-template-columns: 1.35fr 1fr;
            align-items: start;
        }
    }

    .cart-item-row {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.75rem 0;
        border-bottom: 1px dashed var(--borde);
    }
    .cart-item-row:last-child { border-bottom: none; padding-bottom: 0; }

    .cart-thumb {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        background: var(--crema);
        border: 1px solid var(--borde);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--icono-inactivo);
        flex-shrink: 0;
    }
    .cart-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .qty-stepper {
        display: inline-flex;
        align-items: center;
        background: var(--crema);
        border: 1px solid var(--borde);
        border-radius: 12px;
        padding: 2px;
        gap: 2px;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        border: none;
        background: var(--blanco);
        color: var(--texto-principal);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(25, 41, 29, 0.08);
        transition: background 0.15s;
    }
    .qty-btn:hover { background: var(--verde-pastel); color: var(--verde-principal); }

    .pay-method-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.45rem;
    }
    .pay-method-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        padding: 0.6rem 0.4rem;
        border-radius: 14px;
        border: 1.5px solid var(--borde);
        background: var(--blanco);
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--texto-secundario);
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: center;
    }
    .pay-method-input:checked + .pay-method-label {
        border-color: var(--verde-principal);
        background: var(--verde-pastel);
        color: var(--verde-principal);
        box-shadow: 0 3px 10px -2px rgba(22, 85, 54, 0.2);
    }
</style>
@endsection

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.9rem; flex-wrap:wrap; gap:0.5rem;">
        <h1 style="font-size:1.25rem; font-weight:800; margin:0; display:inline-flex; align-items:center; gap:0.45rem;">
            <x-pk-icon name="cart" size="21" style="color:var(--verde-principal);" />
            <span>Tu pedido</span>
        </h1>
        <button type="button" id="btnVaciarCarrito" class="btn btn-secondary" style="display:none; height:34px; padding:0 0.85rem; font-size:0.78rem; color:var(--notificacion);" onclick="PKStore.clearCart();">
            <x-pk-icon name="trash" size="14" />
            <span>Vaciar carrito</span>
        </button>
    </div>

    <!-- Estado vacío -->
    <div id="cartEmptyState" class="card" style="display:none; text-align:center; padding:2.75rem 1.25rem;">
        <img src="/images/nutria_curiosa.png" alt="Carrito vacío" width="90" height="112" style="object-fit:contain; margin:0 auto 0.5rem; display:block;">
        <h3 style="font-size:1.08rem; font-weight:700; margin:0; color:var(--texto-principal);">Tu carrito está vacío</h3>
        <p style="font-size:0.84rem; color:var(--texto-secundario); margin:0.35rem 0 1rem;">
            Explora la vitrina del campus y agrega productos de tu tienda favorita.
        </p>
        <a href="/app" class="btn btn-primary" style="display:inline-flex; width:auto; padding:0 1.4rem;">
            Ir a la Vitrina
        </a>
    </div>

    <!-- Carrito activo + Checkout -->
    <div id="cartActiveLayout" class="cart-layout" style="display:none;">
        <div>
            <div class="card" style="padding:1rem 1.2rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; padding-bottom:0.75rem; border-bottom:1px solid var(--borde); flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="width:34px; height:34px; border-radius:10px; background:var(--verde-pastel); color:var(--verde-principal); display:inline-flex; align-items:center; justify-content:center;">
                            <x-pk-icon name="store" size="18" />
                        </span>
                        <div>
                            <div style="font-size:0.72rem; color:var(--texto-secundario); font-weight:600;">Pedido para la tienda</div>
                            <strong id="cartStoreName" style="font-size:1rem; color:var(--texto-principal);">Tienda</strong>
                        </div>
                    </div>
                    <a id="cartStoreLink" href="/app" class="btn btn-secondary" style="height:32px; padding:0 0.8rem; font-size:0.76rem;">
                        <x-pk-icon name="plus" size="14" />
                        <span>Agregar más</span>
                    </a>
                </div>

                <div id="cartItemsContainer" style="margin-top:0.25rem;"></div>

                <div id="cartStorePausedWarn" style="display:none; background:var(--durazno-pastel); border:1px solid rgba(213,103,22,0.35); color:#8A3E08; padding:0.65rem 0.85rem; border-radius:12px; font-size:0.8rem; margin-top:0.75rem;">
                    <strong>Tienda pausada:</strong> Actualmente esta tienda no está recibiendo pedidos.
                </div>

                <div style="background:var(--verde-pastel); border-radius:14px; padding:0.75rem 0.9rem; margin-top:0.85rem; display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:var(--verde-principal); font-weight:600;">
                    <x-pk-icon name="check-circle" size="17" />
                    <span>Pedido de una sola tienda • Entregas presenciales en el campus UTB</span>
                </div>
            </div>
        </div>

        <div class="card" style="padding:1.15rem 1.25rem;">
            <h2 style="font-size:1.05rem; font-weight:800; margin:0 0 0.85rem; display:flex; align-items:center; gap:0.4rem;">
                <x-pk-icon name="receipt" size="18" style="color:var(--verde-principal);" />
                <span>Detalles de entrega y pago</span>
            </h2>

            @auth
                <form method="POST" action="/app/pedidos" id="cartCheckoutForm">
                    @csrf
                    <input type="hidden" name="tienda_id" id="checkoutTiendaId" value="">
                    <div id="checkoutItemsInputs"></div>

                    <div style="margin-bottom:0.85rem;">
                        <label for="cart_punto_entrega_id" style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:0.35rem;">Punto de entrega en UTB *</label>
                        <select name="punto_entrega_id" id="cart_punto_entrega_id" class="form-control" required>
                            @foreach ($puntosEntrega as $punto)
                                <option value="{{ $punto->id }}">{{ $punto->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:0.85rem;">
                        <label for="cart_hora_entrega" style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:0.35rem;">Día y hora de entrega *</label>
                        <input type="datetime-local" id="cart_hora_entrega" name="hora_entrega" class="form-control" required
                               min="{{ now('America/Guayaquil')->addMinutes(30)->format('Y-m-d\TH:i') }}"
                               max="{{ now('America/Guayaquil')->addDays(7)->format('Y-m-d\TH:i') }}"
                               value="{{ now('America/Guayaquil')->addHour()->format('Y-m-d\TH:i') }}">
                        <span id="cartHorarioHint" style="font-size:0.74rem; color:var(--texto-secundario); margin-top:0.25rem; display:block;">
                            Elige desde 30 minutos en adelante hasta 7 días.
                        </span>
                    </div>

                    <div style="margin-bottom:0.85rem;">
                        <span style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:0.35rem;">Forma de pago *</span>
                        <div class="pay-method-grid">
                            <div>
                                <input type="radio" name="forma_pago" id="pay_efectivo" value="efectivo" class="pay-method-input" checked hidden onchange="toggleDeunaBox()">
                                <label for="pay_efectivo" class="pay-method-label">
                                    <x-pk-icon name="bank" size="16" />
                                    <span>Efectivo</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="forma_pago" id="pay_transferencia" value="transferencia" class="pay-method-input" hidden onchange="toggleDeunaBox()">
                                <label for="pay_transferencia" class="pay-method-label">
                                    <x-pk-icon name="card" size="16" />
                                    <span>Transfer.</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="forma_pago" id="pay_deuna" value="deuna" class="pay-method-input" hidden onchange="toggleDeunaBox()">
                                <label for="pay_deuna" class="pay-method-label">
                                    <x-pk-icon name="qr" size="16" />
                                    <span>Deuna!</span>
                                </label>
                            </div>
                        </div>
                        <div id="cartDeunaBox" style="display:none; background:var(--lila-pastel); border-radius:14px; padding:0.75rem; margin-top:0.6rem; text-align:center;">
                            <div style="font-size:0.78rem; font-weight:700; color:var(--texto-principal); margin-bottom:0.4rem;">QR Deuna de la tienda</div>
                            <img id="cartDeunaImg" src="" alt="QR Deuna" style="max-width:160px; border-radius:10px; border:2px solid white; margin:0 auto; display:block;">
                        </div>
                    </div>

                    <div style="margin-bottom:0.95rem;">
                        <label for="cart_nota" style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:0.35rem;">Nota adicional (opcional)</label>
                        <input type="text" id="cart_nota" name="nota" maxlength="200" class="form-control" placeholder="Ej: Llevar cambio de $5, sin cebolla...">
                    </div>

                    <div style="background:var(--crema); border:1px solid var(--borde); border-radius:14px; padding:0.85rem 1rem; margin-bottom:1rem;">
                        <div style="display:flex; justify-content:space-between; font-size:0.82rem; color:var(--texto-secundario); margin-bottom:0.25rem;">
                            <span>Subtotal (<span id="cartCountLabel">0</span> artículos)</span>
                            <span id="cartSubtotalLabel">$0.00</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:1.05rem; font-weight:800; color:var(--verde-principal);">
                            <span>Total a pagar</span>
                            <span id="cartTotalLabel">$0.00</span>
                        </div>
                    </div>

                    <button type="submit" id="btnConfirmarCarrito" class="btn btn-primary" style="height:44px;">
                        <x-pk-icon name="chat" size="17" />
                        <span>Confirmar pedido</span>
                    </button>
                    <p style="font-size:0.74rem; color:var(--texto-secundario); text-align:center; margin:0.55rem 0 0; display:flex; align-items:center; justify-content:center; gap:0.3rem;">
                        <x-pk-icon name="chat" size="13" style="color:var(--verde-principal);" />
                        <span>Luego podrás abrir WhatsApp con el resumen listo para el vendedor.</span>
                    </p>
                </form>
            @else
                <div style="background:var(--crema); border:1px solid var(--borde); border-radius:14px; padding:1rem; text-align:center;">
                    <p style="font-size:0.86rem; color:var(--texto-secundario); margin:0 0 0.85rem;">
                        Tu carrito está guardado. Inicia sesión con tu correo UTB para confirmar tu pedido.
                    </p>
                    <div style="font-size:1.1rem; font-weight:800; color:var(--verde-principal); margin-bottom:0.85rem;">
                        Total: <span id="cartTotalGuestLabel">$0.00</span>
                    </div>
                    <a href="/app/login" class="btn btn-primary" style="height:42px;">
                        <x-pk-icon name="user" size="16" />
                        <span>Iniciar sesión para pedir</span>
                    </a>
                </div>
            @endauth
        </div>
    </div>

@endsection

@section('scripts')
<script>
    const PK_CATALOG = @json($productosCatalogo);
    let currentDeunaUrl = null;

    function toggleDeunaBox() {
        const isDeuna = document.getElementById('pay_deuna')?.checked;
        const box = document.getElementById('cartDeunaBox');
        const img = document.getElementById('cartDeunaImg');
        if (!box || !img) return;
        if (isDeuna && currentDeunaUrl) {
            img.src = currentDeunaUrl;
            box.style.display = 'block';
        } else {
            box.style.display = 'none';
        }
    }

    function renderCartPage() {
        const cart = PKStore.getCart();
        const emptyEl = document.getElementById('cartEmptyState');
        const activeEl = document.getElementById('cartActiveLayout');
        const vaciarBtn = document.getElementById('btnVaciarCarrito');

        if (!cart.items || cart.items.length === 0) {
            emptyEl.style.display = 'block';
            activeEl.style.display = 'none';
            if (vaciarBtn) vaciarBtn.style.display = 'none';
            return;
        }

        emptyEl.style.display = 'none';
        activeEl.style.display = 'grid';
        if (vaciarBtn) vaciarBtn.style.display = 'inline-flex';

        let storeMeta = null;
        let total = 0;
        let totalUnits = 0;
        const container = document.getElementById('cartItemsContainer');
        const inputsContainer = document.getElementById('checkoutItemsInputs');
        container.innerHTML = '';
        if (inputsContainer) inputsContainer.innerHTML = '';

        cart.items.forEach((item, idx) => {
            const live = PK_CATALOG[item.id] || PK_CATALOG[String(item.id)];
            const nombre = live ? live.nombre : item.nombre;
            const precio = live ? Number(live.precio_efectivo) : Number(item.precio);
            const imgUrl = live ? live.imagen_url : item.imagen_url;
            const cant = Number(item.cantidad || 1);
            const sub = precio * cant;
            total += sub;
            totalUnits += cant;

            if (live && !storeMeta) storeMeta = live;

            const row = document.createElement('div');
            row.className = 'cart-item-row';
            row.innerHTML = `
                <div class="cart-thumb">
                    ${imgUrl ? `<img src="${imgUrl}" alt="${escapeHtml(nombre)}">` : `<span style="font-size:0.72rem;">Sin foto</span>`}
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="font-size:0.9rem; font-weight:700; color:var(--texto-principal); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(nombre)}</div>
                    <div style="font-size:0.78rem; color:var(--texto-secundario);">$${precio.toFixed(2)} c/u ${!live ? '<span style="color:var(--notificacion);">(No disponible)</span>' : ''}</div>
                </div>
                <div class="qty-stepper">
                    <button type="button" class="qty-btn" aria-label="Disminuir" onclick="PKStore.updateCartQty(${item.id}, -1)">-</button>
                    <span style="min-width:24px; text-align:center; font-size:0.84rem; font-weight:700;">${cant}</span>
                    <button type="button" class="qty-btn" aria-label="Aumentar" onclick="PKStore.updateCartQty(${item.id}, 1)">+</button>
                </div>
                <div style="text-align:right; min-width:58px;">
                    <strong style="font-size:0.92rem; color:var(--verde-principal);">$${sub.toFixed(2)}</strong>
                </div>
                <button type="button" onclick="PKStore.removeCartItem(${item.id})" style="background:none; border:none; color:var(--icono-inactivo); cursor:pointer; padding:4px; display:inline-flex; align-items:center;" aria-label="Eliminar producto" title="Eliminar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                </button>
            `;
            container.appendChild(row);

            if (inputsContainer) {
                inputsContainer.innerHTML += `
                    <input type="hidden" name="items[${idx}][producto_id]" value="${item.id}">
                    <input type="hidden" name="items[${idx}][cantidad]" value="${cant}">
                `;
            }
        });

        document.getElementById('cartStoreName').textContent = (storeMeta?.tienda_nombre) || cart.tienda_nombre || 'Tienda UTB';
        const storeSlug = storeMeta?.tienda_slug || cart.tienda_slug;
        if (storeSlug) {
            document.getElementById('cartStoreLink').href = '/app/tienda/' + storeSlug;
        }

        const tiendaIdInput = document.getElementById('checkoutTiendaId');
        if (tiendaIdInput) tiendaIdInput.value = cart.tienda_id || storeMeta?.tienda_id || '';

        const countEl = document.getElementById('cartCountLabel');
        const subEl = document.getElementById('cartSubtotalLabel');
        const totEl = document.getElementById('cartTotalLabel');
        const guestTotEl = document.getElementById('cartTotalGuestLabel');
        if (countEl) countEl.textContent = totalUnits;
        if (subEl) subEl.textContent = '$' + total.toFixed(2);
        if (totEl) totEl.textContent = '$' + total.toFixed(2);
        if (guestTotEl) guestTotEl.textContent = '$' + total.toFixed(2);

        const puntoSelect = document.getElementById('cart_punto_entrega_id');
        if (puntoSelect && storeMeta?.tienda_punto_entrega_id && !puntoSelect.dataset.userChanged) {
            puntoSelect.value = storeMeta.tienda_punto_entrega_id;
        }

        const hintEl = document.getElementById('cartHorarioHint');
        if (hintEl && storeMeta?.tienda_hora_apertura && storeMeta?.tienda_hora_cierre) {
            hintEl.textContent = 'Horario de la tienda: ' + storeMeta.tienda_hora_apertura + ' a ' + storeMeta.tienda_hora_cierre;
        }

        const warnPaused = document.getElementById('cartStorePausedWarn');
        const submitBtn = document.getElementById('btnConfirmarCarrito');
        const paused = storeMeta ? !storeMeta.tienda_recibiendo_pedidos : false;
        if (warnPaused) warnPaused.style.display = paused ? 'block' : 'none';
        if (submitBtn) {
            submitBtn.disabled = paused;
            submitBtn.style.opacity = paused ? '0.6' : '1';
        }

        currentDeunaUrl = storeMeta?.tienda_deuna_qr_url || null;
        toggleDeunaBox();
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }

    document.addEventListener('DOMContentLoaded', () => {
        const puntoSelect = document.getElementById('cart_punto_entrega_id');
        if (puntoSelect) {
            puntoSelect.addEventListener('change', () => { puntoSelect.dataset.userChanged = '1'; });
        }
        renderCartPage();
        window.addEventListener('pk:cart-changed', renderCartPage);
    });
</script>
@endsection
