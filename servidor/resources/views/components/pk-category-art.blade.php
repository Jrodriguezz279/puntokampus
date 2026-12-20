@props([
    'name' => '',
    'size' => 42,
])

@php
    $lower = mb_strtolower((string) $name);
    if ($lower === '' || $lower === 'todas') {
        $tipo = 'todas';
    } elseif (str_contains($lower, 'postre') || str_contains($lower, 'dulce') || str_contains($lower, 'pastel')) {
        $tipo = 'postres';
    } elseif (str_contains($lower, 'comida') || str_contains($lower, 'snack') || str_contains($lower, 'almuerz')) {
        $tipo = 'comida';
    } elseif (str_contains($lower, 'bebida') || str_contains($lower, 'caf') || str_contains($lower, 'jugo')) {
        $tipo = 'bebidas';
    } elseif (str_contains($lower, 'ropa') || str_contains($lower, 'accesor') || str_contains($lower, 'moda')) {
        $tipo = 'ropa';
    } elseif (str_contains($lower, 'tecnolog') || str_contains($lower, 'compu') || str_contains($lower, 'electr')) {
        $tipo = 'tecnologia';
    } elseif (str_contains($lower, 'papel') || str_contains($lower, 'impres') || str_contains($lower, 'util') || str_contains($lower, 'útiles')) {
        $tipo = 'papeleria';
    } elseif (str_contains($lower, 'serv') || str_contains($lower, 'tutor') || str_contains($lower, 'clase')) {
        $tipo = 'servicios';
    } else {
        $tipo = 'otros';
    }
@endphp

<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 64 64" aria-hidden="true" style="display:block; filter: drop-shadow(0 3px 4px rgba(25,41,29,0.12));">
@switch($tipo)
    @case('todas')
        <rect x="8" y="8" width="22" height="22" rx="7" fill="#165536"/>
        <rect x="11" y="11" width="10" height="4" rx="2" fill="#629961" opacity="0.65"/>
        <rect x="34" y="8" width="22" height="22" rx="7" fill="#F1AA1F"/>
        <circle cx="45" cy="19" r="5" fill="#FFF7DF"/>
        <rect x="8" y="34" width="22" height="22" rx="7" fill="#D56716"/>
        <circle cx="19" cy="45" r="4.5" fill="#FCE2C5"/>
        <rect x="34" y="34" width="22" height="22" rx="7" fill="#256C45"/>
        <path d="M40 45l3.5 3.5L50 42" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        @break

    @case('comida')
        <!-- Plato de cerámica con brillo + cubiertos duotono -->
        <circle cx="32" cy="34" r="22" fill="#FFFFFF" stroke="#165536" stroke-width="2.2"/>
        <circle cx="32" cy="34" r="15.5" fill="#E3EBD9" stroke="#629961" stroke-width="1.5" stroke-dasharray="4 3"/>
        <!-- Tenedor izquierdo -->
        <path d="M21 15v11c0 3 2.2 4.8 4.2 5v18c0 1.4 2.6 1.4 2.6 0V31c2-.2 4.2-2 4.2-5V15h-2.2v9h-1.8v-9h-2.2v9h-1.8v-9H21z" fill="#165536"/>
        <!-- Cuchillo derecho -->
        <path d="M38 15c4.5 1.8 6.5 7.5 6.5 15.5 0 2.5-1.5 4.2-3.5 4.5v14c0 1.4-3 1.4-3 0V15z" fill="#256C45"/>
        <path d="M39.5 18.5c2 2.2 3 6.2 3 11.2" stroke="#E3EBD9" stroke-width="1.6" stroke-linecap="round" fill="none"/>
        @break

    @case('postres')
        <!-- Capacillo estriado + crema batida + cereza -->
        <path d="M18 33h28l-4 20c-.4 2-2.2 3.4-4.2 3.4H26.2c-2 0-3.8-1.4-4.2-3.4L18 33z" fill="#165536"/>
        <path d="M24 35l1.5 19M32 35v19M40 35l-1.5 19" stroke="#629961" stroke-width="2" stroke-linecap="round"/>
        <!-- Frosting -->
        <path d="M15 33c-1.5-5.5 3-10 8-10.5 1-6 7.5-9.5 13-7.5 5-2 10.5 1.5 11 7.5 5 .8 8.5 5.5 7 10.5-1.2 3.8-5.5 4.5-9.5 3.5-3 1.5-6.5 1.5-9.5 0-3 1.5-6.5 1.5-9.5 0-4 1-9.3.3-10.5-3.5z" fill="#F6B89E" stroke="#165536" stroke-width="2" stroke-linejoin="round"/>
        <path d="M22 28c3-3 7-3.5 10-2" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" fill="none" opacity="0.85"/>
        <!-- Cereza -->
        <path d="M33 13c1.5-3.5 5-5 8-4.5" stroke="#165536" stroke-width="2" stroke-linecap="round" fill="none"/>
        <circle cx="32" cy="14" r="5" fill="#D81614" stroke="#165536" stroke-width="1.8"/>
        <circle cx="30.5" cy="12.5" r="1.3" fill="#FFFFFF"/>
        @break

    @case('bebidas')
        <!-- Vaso frappe / boba con tapa domo, sorbete y perlas -->
        <path d="M36 6l-5 15" stroke="#165536" stroke-width="4" stroke-linecap="round"/>
        <path d="M36 6l-5 15" stroke="#FCC42F" stroke-width="2" stroke-linecap="round"/>
        <path d="M18 24c0-7.5 6.2-13 14-13s14 5.5 14 13H18z" fill="#E3EBD9" stroke="#165536" stroke-width="2.2"/>
        <path d="M19 24h26l-3.5 29c-.3 2.2-2.2 3.8-4.4 3.8H26.9c-2.2 0-4.1-1.6-4.4-3.8L19 24z" fill="#FFFFFF" stroke="#165536" stroke-width="2.2"/>
        <path d="M21.2 33h21.6l-2.3 19c-.2 1.5-1.5 2.6-3 2.6H26.5c-1.5 0-2.8-1.1-3-2.6L21.2 33z" fill="#F1AA1F" opacity="0.88"/>
        <circle cx="27" cy="48" r="2.6" fill="#19291D"/>
        <circle cx="34" cy="50" r="2.6" fill="#19291D"/>
        <circle cx="37" cy="43" r="2.6" fill="#19291D"/>
        <rect x="16" y="22" width="32" height="4.5" rx="2.2" fill="#256C45"/>
        @break

    @case('ropa')
        <!-- Camiseta / hoodie universitaria estilizada con cuello y detalle -->
        <path d="M22 12l-11 6-5 11 9 5 4-6v24h26V28l4 6 9-5-5-11-11-6c-2 4-8 4-10 0z" fill="#256C45" stroke="#165536" stroke-width="2.2" stroke-linejoin="round"/>
        <path d="M24 12c2.5 5 13.5 5 16 0" fill="#EADFF2" stroke="#165536" stroke-width="2"/>
        <rect x="24" y="34" width="16" height="10" rx="3" fill="#E3EBD9"/>
        <circle cx="38" cy="24" r="3" fill="#FCC42F"/>
        @break

    @case('tecnologia')
        <!-- Laptop moderna con pantalla iluminada -->
        <rect x="12" y="13" width="40" height="27" rx="4" fill="#165536" stroke="#19291D" stroke-width="2"/>
        <rect x="15.5" y="16.5" width="33" height="20" rx="2" fill="#DCE9F5"/>
        <path d="M19 31l7-7 6 4 10-8" stroke="#256C45" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        <circle cx="42" cy="20" r="2.5" fill="#F1AA1F"/>
        <path d="M6 42h52l-3.5 7.5c-.7 1.3-2 2-3.5 2H13c-1.5 0-2.8-.7-3.5-2L6 42z" fill="#256C45" stroke="#165536" stroke-width="2" stroke-linejoin="round"/>
        <rect x="26" y="45" width="12" height="2.5" rx="1.2" fill="#E3EBD9"/>
        @break

    @case('papeleria')
        <!-- Impresora / papelería detallada con hoja saliendo -->
        <rect x="18" y="9" width="28" height="13" rx="3" fill="#FFFFFF" stroke="#165536" stroke-width="2.2"/>
        <rect x="10" y="20" width="44" height="22" rx="6" fill="#256C45" stroke="#165536" stroke-width="2.2"/>
        <circle cx="46" cy="27" r="2.5" fill="#FCC42F"/>
        <rect x="18" y="34" width="28" height="20" rx="3" fill="#FFFFFF" stroke="#165536" stroke-width="2.2"/>
        <path d="M23 41h18M23 47h12" stroke="#629961" stroke-width="2.4" stroke-linecap="round"/>
        @break

    @case('servicios')
        <!-- Birrete 3D académico + libro / estrella -->
        <polygon points="32,12 56,24 32,36 8,24" fill="#256C45" stroke="#165536" stroke-width="2.2" stroke-linejoin="round"/>
        <path d="M16 28v13c0 5 7.2 9 16 9s16-4 16-9V28L32 36 16 28z" fill="#165536"/>
        <path d="M52 26v15" stroke="#F1AA1F" stroke-width="2.6" stroke-linecap="round"/>
        <circle cx="52" cy="43" r="3.4" fill="#FCC42F" stroke="#165536" stroke-width="1.5"/>
        <circle cx="32" cy="24" r="2.5" fill="#E3EBD9"/>
        @break

    @default
        <!-- Bolsa de compras PuntoKampus con destello -->
        <path d="M22 22v-3a10 10 0 0 1 20 0v3" fill="none" stroke="#165536" stroke-width="3.2" stroke-linecap="round"/>
        <path d="M14 22h36l3 29c.3 2.5-1.7 4.6-4.2 4.6H15.2c-2.5 0-4.5-2.1-4.2-4.6L14 22z" fill="#256C45" stroke="#165536" stroke-width="2.2" stroke-linejoin="round"/>
        <path d="M32 31l2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5-3.6-3.5 5-.7L32 31z" fill="#FCC42F"/>
@endswitch
</svg>
