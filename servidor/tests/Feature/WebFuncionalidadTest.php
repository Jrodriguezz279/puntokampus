<?php

namespace Tests\Feature;

use App\Mail\CodigoAccesoMailable;
use App\Models\Categoria;
use App\Models\CodigoAcceso;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\PuntoEntrega;
use App\Models\Tienda;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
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

    public function test_registro_web_envia_codigo_por_correo_y_completa_registro(): void
    {
        Mail::fake();
        $correo = 'nuevo_reg_' . uniqid() . '@est.utb.edu.ec';

        $res = $this->post('/app/registro/codigo', [
            'correo' => $correo,
        ]);
        $res->assertRedirect('/app/registro/verificar');
        $res->assertSessionHas('registro_correo', $correo);

        $codigoEnviado = null;
        Mail::assertSent(CodigoAccesoMailable::class, function (CodigoAccesoMailable $mail) use ($correo, &$codigoEnviado) {
            $codigoEnviado = $mail->codigo;
            return $mail->hasTo($correo);
        });

        $this->assertNotNull($codigoEnviado);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $codigoEnviado);

        $resCompletar = $this->post('/app/registro/verificar', [
            'codigo'     => $codigoEnviado,
            'nombres'    => 'Estudiante Prueba',
            'contrasena' => 'ClaveSeguraUTB2026!',
        ]);
        $resCompletar->assertRedirect('/app');
        $this->assertDatabaseHas('usuarios', [
            'correo'  => $correo,
            'nombres' => 'Estudiante Prueba',
        ]);
    }

    public function test_brevo_transport_envia_correo_por_https_y_no_bloquea_throttle_si_falla(): void
    {
        config([
            'mail.default'      => 'brevo',
            'services.brevo.key' => 'xkeysib-test-12345',
            'mail.from.address' => 'puntokampus@gmail.com',
            'mail.from.name'    => 'PuntoKampus',
        ]);

        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::sequence()
                ->push(['messageId' => '<abc@brevo.com>'], 201)
                ->push(['message' => 'unauthorized'], 401),
        ]);

        $correoOk = 'brevo_ok_' . uniqid() . '@est.utb.edu.ec';
        $resOk = $this->post('/app/registro/codigo', ['correo' => $correoOk]);
        $resOk->assertRedirect('/app/registro/verificar');

        Http::assertSent(function ($request) use ($correoOk) {
            return $request->url() === 'https://api.brevo.com/v3/smtp/email'
                && $request->hasHeader('api-key', 'xkeysib-test-12345')
                && ($request['sender']['email'] ?? null) === 'puntokampus@gmail.com'
                && ($request['to'][0]['email'] ?? null) === $correoOk
                && str_contains((string) ($request['htmlContent'] ?? ''), 'Tu código de PuntoKampus');
        });

        // Si el envío falla, no debe dejar el registro de CodigoAcceso bloqueando reintentos
        $correoFail = 'brevo_fail_' . uniqid() . '@est.utb.edu.ec';
        $resFail = $this->post('/app/registro/codigo', ['correo' => $correoFail]);
        $resFail->assertSessionHasErrors('correo');
        $this->assertEquals(0, CodigoAcceso::where('correo', $correoFail)->count());
    }

    public function test_vitrina_muestra_solo_tiendas_con_rating_cero_y_busca_por_producto(): void
    {
        [, $tienda] = $this->crearVendedor();
        $producto = Producto::create([
            'tienda_id'   => $tienda->id,
            'nombre'      => 'Empanada Especial UTB ' . uniqid(),
            'descripcion' => 'Crujiente recien hecha',
            'precio'      => 1.50,
            'disponible'  => true,
        ]);

        // Vitrina web: muestra categorías y tiendas únicamente, y rating 0.0 (0) sin texto "Nueva"
        $resWeb = $this->get('/app');
        $resWeb->assertStatus(200);
        $resWeb->assertSee('Categorías');
        $resWeb->assertSee('Tiendas en el campus');
        $resWeb->assertSee('0.0 (0)');
        $resWeb->assertDontSee('Destacadas y Ofertas');
        $resWeb->assertDontSee('Catálogo de Productos');
        $resWeb->assertDontSee('id="tab-btn-products"', false);

        // Detalle de tienda web sin calificaciones también muestra 0.0 y (0)
        $resTienda = $this->get('/app/tienda/' . $tienda->slug);
        $resTienda->assertStatus(200);
        $resTienda->assertSee('0.0');
        $resTienda->assertDontSee('Nueva • Sin calificaciones');

        // API de tiendas encuentra la tienda al buscar por el nombre de uno de sus productos
        $resApi = $this->getJson('/api/v1/tiendas?buscar=Empanada');
        $resApi->assertStatus(200);
        $ids = collect($resApi->json('tiendas'))->pluck('id')->all();
        $this->assertContains($tienda->id, $ids);
        $this->assertNotNull($producto->id);
    }

    public function test_assetlinks_y_confirmar_qr_android_con_fallback_web(): void
    {
        putenv('ANDROID_SHA256_FINGERPRINTS=AA:BB:CC:DD:EE:FF');
        $resLinks = $this->getJson('/.well-known/assetlinks.json');
        $resLinks->assertStatus(200)
            ->assertJsonPath('0.target.package_name', 'ec.edu.utb.puntokampus')
            ->assertJsonPath('0.target.sha256_cert_fingerprints.0', 'AA:BB:CC:DD:EE:FF');
        putenv('ANDROID_SHA256_FINGERPRINTS');

        [$vendedor, $tienda] = $this->crearVendedor();
        $comprador = $this->crearComprador();
        $punto = PuntoEntrega::first();

        $pedido = Pedido::create([
            'codigo'           => 'PK-' . strtoupper(Str::random(6)),
            'comprador_id'     => $comprador->id,
            'tienda_id'        => $tienda->id,
            'punto_entrega_id' => $punto->id,
            'hora_entrega'     => now()->addHours(2),
            'forma_pago'       => 'efectivo',
            'total'            => 4.50,
            'estado'           => 'pendiente',
            'codigo_entrega'   => Crypt::encryptString('4829'),
        ]);

        // Desde móvil Android sin ?web=1 muestra pantalla bridge con intent:// a la app y fallback a web
        $resAndroid = $this->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14; Pixel 8) Chrome/126.0')
            ->get("/app/pedidos/{$pedido->codigo}/confirmar?c=4829");
        $resAndroid->assertStatus(200);
        $resAndroid->assertSee('ec.edu.utb.puntokampus', false);
        $resAndroid->assertSee('intent://', false);
        $resAndroid->assertSee('web=1', false);

        // Con ?web=1 (fallback cuando no está instalada la app) confirma directo en la web
        $resWeb = $this->actingAs($vendedor)
            ->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14; Pixel 8) Chrome/126.0')
            ->get("/app/pedidos/{$pedido->codigo}/confirmar?c=4829&web=1");
        $resWeb->assertRedirect('/app/mi-tienda');
        $pedido->refresh();
        $this->assertEquals('entregado', $pedido->estado);
    }
}
