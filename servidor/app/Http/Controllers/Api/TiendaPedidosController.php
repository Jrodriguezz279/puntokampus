<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PedidoResource;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class TiendaPedidosController extends Controller
{
    public function index(Request $request)
    {
        Pedido::vencerPendientesExpirados();
        $tienda = $request->user()->tienda;

        if (!$tienda) {
            return response()->json([
                'message' => 'No tienes una tienda registrada.',
            ], 404);
        }

        $query = Pedido::with(['comprador', 'puntoEntrega', 'items', 'tienda.usuario'])
            ->where('tienda_id', $tienda->id);

        if ($request->filled('estado')) {
            $estado = $request->input('estado');
            if (in_array($estado, ['pendiente', 'entregado', 'cancelado', 'vencido'])) {
                $query->where('estado', $estado);
            }
        }

        // CAMBIO 2: Dentro del filtro actual, los pedidos pendientes con paso_hora van primero
        // (los más antiguos arriba con hora_entrega ASC), y después el orden habitual (creado_en DESC).
        $now = now();
        $pedidos = $query
            ->orderByRaw("CASE WHEN estado = 'pendiente' AND hora_entrega < ? THEN 0 ELSE 1 END", [$now])
            ->orderByRaw("CASE WHEN estado = 'pendiente' AND hora_entrega < ? THEN hora_entrega END ASC", [$now])
            ->orderBy('creado_en', 'desc')
            ->paginate(15);

        return PedidoResource::collection($pedidos);
    }

    /**
     * R17: Confirmar entrega con código de 4 dígitos.
     * El vendedor ingresa el código que el comprador le muestra.
     */
    public function confirmarEntrega(Request $request, string $codigo)
    {
        Pedido::vencerPendientesExpirados();
        $tienda = $request->user()->tienda;

        if (!$tienda) {
            return response()->json(['message' => 'No tienes una tienda registrada.'], 404);
        }

        $codigoEntrega = trim((string) $request->input('codigo_entrega', ''));
        // Soporte QR (Tramo 2): Soporta URL con ?c=1234, payload PK:CODIGO:1234 o 4 dígitos
        if (preg_match('/[?&]c=(\d{4})/', $codigoEntrega, $m)) {
            $codigoEntrega = $m[1];
        } elseif (preg_match('/PK:[^:]+:(\d{4})/', $codigoEntrega, $m)) {
            $codigoEntrega = $m[1];
        } elseif (str_contains($codigoEntrega, ':')) {
            $partes = explode(':', $codigoEntrega);
            $codigoEntrega = end($partes);
        }
        $codigoEntrega = trim($codigoEntrega);

        if (strlen($codigoEntrega) !== 4) {
            return response()->json(['message' => 'El código debe tener exactamente 4 dígitos.'], 422);
        }

        $pedido = Pedido::where('codigo', $codigo)
            ->where('tienda_id', $tienda->id)
            ->first();

        if (!$pedido) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        }

        if ($pedido->estado !== 'pendiente') {
            return response()->json([
                'message' => "Solo se puede confirmar entrega de pedidos pendientes. Estado actual: '{$pedido->estado}'.",
            ], 422);
        }

        if ($pedido->codigo_bloqueado) {
            return response()->json([
                'message' => 'Código bloqueado tras demasiados intentos fallidos. Contacta al administrador.',
            ], 429);
        }

        if (!$pedido->verificarCodigoEntrega($codigoEntrega)) {
            $pedido->refresh();
            if ($pedido->codigo_bloqueado) {
                return response()->json([
                    'message' => 'Código bloqueado tras 5 intentos fallidos. Contacta al administrador.',
                ], 429);
            }
            $restantes = 5 - $pedido->intentos_codigo;
            return response()->json([
                'message' => "Código incorrecto. Intentos restantes: {$restantes}.",
            ], 422);
        }

        $pedido->update([
            'estado'             => 'entregado',
            'estado_cambiado_en' => now(),
            'codigo_entrega'     => null,
            'intentos_codigo'    => 0,
            'entregado_con'      => 'codigo',
        ]);

        $pedido->load(['comprador', 'puntoEntrega', 'items', 'tienda.usuario']);

        return new PedidoResource($pedido);
    }

    /**
     * Compatibilidad: marcar como entregado sin código (método previo a R17).
     */
    public function entregar(Request $request, string $codigo)
    {
        Pedido::vencerPendientesExpirados();
        $tienda = $request->user()->tienda;

        if (!$tienda) {
            return response()->json([
                'message' => 'No tienes una tienda registrada.',
            ], 404);
        }

        $pedido = Pedido::where('codigo', $codigo)
            ->where('tienda_id', $tienda->id)
            ->first();

        if (!$pedido) {
            return response()->json([
                'message' => 'Pedido no encontrado.',
            ], 404);
        }

        // R17: Solo si el estado es pendiente puede marcarse como entregado
        if ($pedido->estado !== 'pendiente') {
            return response()->json([
                'message' => "No se puede marcar como entregado un pedido en estado '{$pedido->estado}'.",
            ], 422);
        }

        $pedido->update([
            'estado'             => 'entregado',
            'estado_cambiado_en' => now(),
            'entregado_con'      => 'boton',
        ]);

        $pedido->load(['comprador', 'puntoEntrega', 'items', 'tienda.usuario']);

        return new PedidoResource($pedido);
    }

    public function cancelar(Request $request, string $codigo)
    {
        Pedido::vencerPendientesExpirados();
        $tienda = $request->user()->tienda;

        if (!$tienda) {
            return response()->json([
                'message' => 'No tienes una tienda registrada.',
            ], 404);
        }

        $pedido = Pedido::where('codigo', $codigo)
            ->where('tienda_id', $tienda->id)
            ->first();

        if (!$pedido) {
            return response()->json([
                'message' => 'Pedido no encontrado.',
            ], 404);
        }

        // R17: Solo si el estado es pendiente puede cancelarse
        if ($pedido->estado !== 'pendiente') {
            return response()->json([
                'message' => "No se puede cancelar un pedido en estado '{$pedido->estado}'.",
            ], 422);
        }

        $pedido->update([
            'estado'             => 'cancelado',
            'cancelado_por'      => 'vendedor',
            'estado_cambiado_en' => now(),
        ]);

        $pedido->load(['comprador', 'puntoEntrega', 'items', 'tienda.usuario']);

        return new PedidoResource($pedido);
    }
}
