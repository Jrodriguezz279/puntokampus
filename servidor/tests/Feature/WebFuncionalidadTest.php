<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\PuntoEntrega;
use App\Models\Tienda;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\TestCase;

class WebFuncionalidadTest extends TestCase
{
    use DatabaseTransactions;

    protected function crearVendedor(): array
    {
        $cat = Categoria::first();
        $vendedor = Usuario::create([
            'correo'               => 'vend_web_' . uniqid() . '@utb.edu.ec',
            'nombres'              => 'Vendedor Web',
            'estado'               => 'activa',
            'es_admin'             => false,
            'acepto_privacidad_en' => now(),
            'whatsapp'             => '593991111111',
        ]);
        $tienda = Tienda::create([
            'usuario_id'         => $vendedor->id,
            'nombre'             => 'Tienda Web ' . uniqid(),
            'slug'               => 'tienda-web-' . uniqid(),
            'categoria_1_id'     => $cat->id,
            'plan'               => 'gratis',
            'estado'             => 'activa',
            'recibiendo_pedidos' => true,
        ]);

        return [$vendedor, $tienda];
    }

    protected function crearComprador(): Usuario
    {
        return Usuario::create([
            'correo'               => 'comp_web_' . uniqid() . '@utb.edu.ec',
            'nombres'              => 'Comprador Web',
            'estado'               => 'activa',
            'es_admin'             => false,
            'acepto_privacidad_en' => now(),
            'whatsapp'             => '593992222222',
        ]);
    }

    public function test_vitrina_favoritos_y_carrito_responden_200_con_accesos_sociales(): void
    {
        $resVitrina = $this->get('/app');
        $resVitrina->assertStatus(200);
        $resVitrina->assertSee('Instagram');
        $resVitrina->assertSee('TikTok');
        $resVitrina->assertSee('Facebook');
        $resVitrina->assertSee('/app/favoritos');
        $resVitrina->assertSee('/app/carrito');

        $resFav = $this->get('/app/favoritos');
        $resFav->assertStatus(200);
        $resFav->assertSee('Mis Favoritos');
        $resFav->assertSee('Tiendas');
        $resFav->assertSee('Productos');

        $resCarrito = $this->get('/app/carrito');
        $resCarrito->assertStatus(200);
        $resCarrito->assertSee('Tu pedido');
    }

    public function test_pedidos_pendientes_con_plazo_vencido_expiran_automaticamente_al_consultar(): void
    {
        [$vendedor, $tienda] = $this->crearVendedor();
        $comprador = $this->crearComprador();
        $punto = PuntoEntrega::first();

        $pedidoExpirado = Pedido::create([
            'codigo'           => 'PK-' . strtoupper(Str::random(6)),
            'comprador_id'     => $comprador->id,
            'tienda_id'        => $tienda->id,
            'punto_entrega_id' => $punto->id,
            'hora_entrega'     => now()->subHours(26),
            'forma_pago'       => 'efectivo',
            'total'            => 5.00,
            'estado'           => 'pendiente',
            'codigo_entrega'   => Crypt::encryptString('1234'),
        ]);

        $pedidoReciente = Pedido::create([
            'codigo'           => 'PK-' . strtoupper(Str::random(6)),
            'comprador_id'     => $comprador->id,
            'tienda_id'        => $tienda->id,
            'punto_entrega_id' => $punto->id,
            'hora_entrega'     => now()->subHours(2),
            'forma_pago'       => 'efectivo',
            'total'            => 4.00,
            'estado'           => 'pendiente',
            'codigo_entrega'   => Crypt::encryptString('5678'),
        ]);

        // Al visitar Mi Tienda, el vencido (>24h) debe pasar automáticamente a 'vencido'
        $resTienda = $this->actingAs($vendedor)->get('/app/mi-tienda');
        $resTienda->assertStatus(200);
        $resTienda->assertSee('Vencidos');
        $resTienda->assertSee('Pendientes');
        $resTienda->assertSee('Entregados');
        $resTienda->assertSee('Cancelados');

        $pedidoExpirado->refresh();
        $pedidoReciente->refresh();
        $this->assertEquals('vencido', $pedidoExpirado->estado);
        $this->assertEquals('sistema', $pedidoExpirado->cancelado_por);
        $this->assertEquals('pendiente', $pedidoReciente->estado);

        // El comprador también ve los filtros y estado actualizado
        $resComprador = $this->actingAs($comprador)->get('/app/mis-pedidos');
        $resComprador->assertStatus(200);
        $resComprador->assertSee('Vencidos');
        $resComprador->assertSee('Entregados');
    }

    public function test_crear_pedido_desde_carrito_multitem_crea_todos_los_items(): void
    {
        [, $tienda] = $this->crearVendedor();
        $comprador = $this->crearComprador();
        $punto = PuntoEntrega::first();

        $prod1 = Producto::create([
            'tienda_id'   => $tienda->id,
            'nombre'      => 'Brownie UTB',
            'precio'      => 1.50,
            'disponible'  => true,
        ]);
        $prod2 = Producto::create([
            'tienda_id'   => $tienda->id,
            'nombre'      => 'Jugo Natural',
            'precio'      => 2.00,
            'disponible'  => true,
        ]);

        $res = $this->actingAs($comprador)->post('/app/pedidos', [
            'tienda_id'        => $tienda->id,
            'punto_entrega_id' => $punto->id,
            'forma_pago'       => 'efectivo',
            'hora_entrega'     => now('America/Guayaquil')->addHours(2)->format('Y-m-d\TH:i'),
            'items'            => [
                ['producto_id' => $prod1->id, 'cantidad' => 2],
                ['producto_id' => $prod2->id, 'cantidad' => 1],
            ],
        ]);

        $res->assertRedirect('/app/mis-pedidos');
        $res->assertSessionHas('pedido_creado', true);
        $res->assertSessionHas('clear_cart', true);

        $pedido = Pedido::where('comprador_id', $comprador->id)->latest('id')->first();
        $this->assertNotNull($pedido);
        $this->assertEquals(5.00, (float) $pedido->total);
        $this->assertCount(2, $pedido->items);
    }
}
