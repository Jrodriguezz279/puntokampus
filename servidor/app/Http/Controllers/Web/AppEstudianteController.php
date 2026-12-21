<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\CodigoAcceso;
use App\Models\Configuracion;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Producto;
use App\Models\PuntoEntrega;
use App\Models\Reporte;
use App\Models\SolicitudPremium;
use App\Models\Tienda;
use App\Models\Usuario;
use App\Services\AuthService;
use App\Services\ImagenService;
use App\Services\QrService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AppEstudianteController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected ImagenService $imagenService,
    ) {}

    /**
     * P05: Vitrina Principal
     */
    public function vitrina(Request $request): View
    {
        $categoriaId = $request->query('categoria');
        $busqueda = trim((string) $request->query('q', ''));

        $query = Tienda::where('estado', 'activa')
            ->with(['categoria1', 'categoria2', 'puntoEntrega', 'usuario']);

        if ($categoriaId) {
            $query->where(function ($q) use ($categoriaId) {
                $q->where('categoria_1_id', $categoriaId)
                  ->orWhere('categoria_2_id', $categoriaId);
            });
        }

        if ($busqueda !== '') {
            $query->where(function ($q) use ($busqueda) {
                $q->whereRaw('unaccent(lower(nombre)) LIKE unaccent(lower(?))', ["%{$busqueda}%"])
                  ->orWhereRaw('unaccent(lower(descripcion)) LIKE unaccent(lower(?))', ["%{$busqueda}%"])
                  ->orWhereHas('productos', function ($pq) use ($busqueda) {
                      $pq->whereNull('eliminado_en')
                         ->where(function ($sub) use ($busqueda) {
                             $sub->whereRaw('unaccent(lower(nombre)) LIKE unaccent(lower(?))', ["%{$busqueda}%"])
                                 ->orWhereRaw('unaccent(lower(descripcion)) LIKE unaccent(lower(?))', ["%{$busqueda}%"]);
                         });
                  });
            });
        }

        // Premium primero en su categoría / vitrina
        $tiendas = $query->orderByRaw("CASE WHEN plan = 'premium' THEN 0 ELSE 1 END")
            ->orderBy('creado_en', 'desc')
            ->paginate(20);
        $categorias = Categoria::orderBy('orden')->get();

        // Tramo 2: Tiendas destacadas (Premium) y ofertas para el Carrusel de la Vitrina
        $carruselTiendas = Tienda::where('estado', 'activa')
            ->where('plan', 'premium')
            ->with(['categoria1', 'productos' => function ($q) {
                $q->whereNull('eliminado_en')->where('disponible', true);
            }])
            ->take(6)
            ->get();

        $carruselOfertas = Producto::whereNull('eliminado_en')
            ->where('disponible', true)
            ->where('descuento_activo', true)
            ->whereNotNull('precio_descuento')
            ->whereColumn('precio_descuento', '<', 'precio')
            ->where('precio_descuento', '>', 0)
            ->whereHas('tienda', fn($q) => $q->where('estado', 'activa'))
            ->with(['tienda.puntoEntrega', 'fotos'])
            ->take(6)
            ->get();

        $productosQuery = Producto::whereNull('eliminado_en')
            ->where('disponible', true)
            ->whereHas('tienda', fn($q) => $q->where('estado', 'activa'))
            ->with(['tienda.puntoEntrega', 'fotos']);

        if ($categoriaId) {
            $productosQuery->whereHas('tienda', function ($q) use ($categoriaId) {
                $q->where('categoria_1_id', $categoriaId)
                  ->orWhere('categoria_2_id', $categoriaId);
            });
        }

        if ($busqueda !== '') {
            $productosQuery->where(function ($q) use ($busqueda) {
                $q->whereRaw('unaccent(lower(nombre)) LIKE unaccent(lower(?))', ["%{$busqueda}%"])
                  ->orWhereRaw('unaccent(lower(descripcion)) LIKE unaccent(lower(?))', ["%{$busqueda}%"]);
            });
        }

        $productos = $productosQuery->orderBy('creado_en', 'desc')->paginate(24, ['*'], 'p_page');
        $config = Configuracion::first();
        $instagramUrl = $config?->instagram_url ?: 'https://instagram.com/puntokampus';
        $tiktokUrl = $config?->tiktok_url ?: 'https://tiktok.com/@puntokampus';
        $facebookUrl = $config?->facebook_url ?: 'https://facebook.com/puntokampus';

        return view('app.vitrina', compact(
            'tiendas',
            'categorias',
            'categoriaId',
            'busqueda',
            'carruselTiendas',
            'carruselOfertas',
            'productos',
            'instagramUrl',
            'tiktokUrl',
            'facebookUrl'
        ));
    }

    /**
     * Favoritos (Tiendas y Productos guardados localmente en navegador)
     */
    public function favoritos(): View
    {
        $tiendas = Tienda::where('estado', 'activa')
            ->with(['categoria1', 'categoria2', 'puntoEntrega', 'usuario', 'productos'])
            ->orderByRaw("CASE WHEN plan = 'premium' THEN 0 ELSE 1 END")
            ->orderBy('creado_en', 'desc')
            ->get();

        $productos = Producto::whereNull('eliminado_en')
            ->where('disponible', true)
            ->whereHas('tienda', fn($q) => $q->where('estado', 'activa'))
            ->with(['tienda.puntoEntrega', 'fotos'])
            ->orderBy('creado_en', 'desc')
            ->get();

        return view('app.favoritos', compact('tiendas', 'productos'));
    }

    /**
     * Carrito de compras y confirmación de pedido
     */
    public function carrito(): View
    {
        $puntosEntrega = PuntoEntrega::where('activa', true)->orderBy('orden')->get();

        $productosCatalogo = Producto::whereNull('eliminado_en')
            ->where('disponible', true)
            ->whereHas('tienda', fn($q) => $q->where('estado', 'activa'))
            ->with(['tienda.puntoEntrega', 'tienda.usuario', 'fotos'])
            ->get()
            ->mapWithKeys(function ($p) {
                return [
                    $p->id => [
                        'id' => $p->id,
                        'nombre' => $p->nombre,
                        'precio' => (float) $p->precio,
                        'precio_efectivo' => (float) $p->precio_efectivo,
                        'tiene_descuento' => (bool) $p->tiene_descuento,
                        'imagen_url' => $p->fotos->first()?->url,
                        'tienda_id' => $p->tienda_id,
                        'tienda_nombre' => $p->tienda?->nombre,
                        'tienda_slug' => $p->tienda?->slug,
                        'tienda_recibiendo_pedidos' => (bool) ($p->tienda?->recibiendo_pedidos ?? false),
                        'tienda_punto_entrega_id' => $p->tienda?->punto_entrega_id,
                        'tienda_hora_apertura' => $p->tienda?->hora_apertura,
                        'tienda_hora_cierre' => $p->tienda?->hora_cierre,
                        'tienda_deuna_qr_url' => $p->tienda?->deuna_qr_url,
                    ],
                ];
            });

        return view('app.carrito', compact('puntosEntrega', 'productosCatalogo'));
    }

    /**
     * P07: Ver Tienda Pública y sus Productos
     */
    public function verTienda(string $slug): View
    {
        $tienda = Tienda::where('slug', $slug)
            ->where('estado', 'activa')
            ->with(['categoria1', 'categoria2', 'puntoEntrega', 'usuario'])
            ->firstOrFail();

        $productos = Producto::where('tienda_id', $tienda->id)
            ->whereNull('eliminado_en')
            ->where('disponible', true)
            ->with('fotos')
            ->get();

        $puntosEntrega = PuntoEntrega::where('activa', true)->orderBy('orden')->get();

        return view('app.tienda', compact('tienda', 'productos', 'puntosEntrega'));
    }

    /**
     * P01 / P02: Pantalla de Login con Correo y Contraseña
     */
    public function loginView(): View
    {
        return view('app.login');
    }

    /**
     * Procesar inicio de sesión web con correo institucional y contraseña
     */
    public function entrarWeb(Request $request): RedirectResponse
    {
        $request->validate([
            'correo'     => ['required', 'email'],
            'contrasena' => ['required', 'string'],
        ]);

        $correo = strtolower(trim($request->input('correo')));
        $contrasena = $request->input('contrasena');
        $throttleKey = 'login_contrasena:' . $correo;

        // R2/Seguridad: 5 intentos fallidos obligan a esperar
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($seconds / 60);
            return back()->withErrors([
                'contrasena' => "Demasiados intentos fallidos. Por favor espera {$minutes} minuto(s) antes de volver a intentar.",
            ])->withInput();
        }

        $usuario = Usuario::where('correo', $correo)->first();
        if ($usuario && $usuario->estado === 'desactivada') {
            return back()->withErrors(['correo' => 'Tu cuenta está desactivada. Escribe al equipo para más información.'])->withInput();
        }

        $valida = false;
        if ($usuario && !empty($usuario->password)) {
            $valida = Hash::check($contrasena, $usuario->password);
        }

        if (!$usuario || !$valida) {
            RateLimiter::hit($throttleKey, 600);
            return back()->withErrors(['contrasena' => 'El correo o la contraseña son incorrectos.'])->withInput();
        }

        RateLimiter::clear($throttleKey);

        Auth::login($usuario);

        return redirect('/app')->with('mensaje', "¡Bienvenido/a de nuevo, {$usuario->nombres}!");
    }

    /**
     * Pantalla de Registro
     */
    public function registroView(): View
    {
        return view('app.registro');
    }

    /**
     * Solicitar código para registro de cuenta nueva
     */
    public function solicitarCodigoRegistro(Request $request): RedirectResponse
    {
        $request->validate(['correo' => ['required', 'email']]);
        $correo = strtolower(trim($request->input('correo')));

        if (!$this->authService->esCorreoUtbValido($correo)) {
            return back()->withErrors(['correo' => 'Solo se puede registrar con un correo de la UTB (termina en utb.edu.ec).'])->withInput();
        }

        try {
            $this->authService->solicitarCodigo($correo, 'registro');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            Log::error('Error enviando código de registro por correo', [
                'correo' => $correo,
                'error'  => $e->getMessage(),
            ]);
            return back()->withErrors([
                'correo' => 'No pudimos enviar el código a tu correo en este momento. Intenta nuevamente en unos segundos.',
            ])->withInput();
        }

        session([
            'registro_correo' => $correo,
        ]);

        return redirect('/app/registro/verificar')->with('mensaje', "Código de 6 dígitos enviado correctamente a {$correo}.");
    }

    /**
     * Pantalla de verificación para registro
     */
    public function verificarRegistroView(): View
    {
        $correo = session('registro_correo');
        if (!$correo) {
            return redirect('/app/registro');
        }
        return view('app.registro_verificar', compact('correo'));
    }

    /**
     * Completar registro con código y contraseña
     */
    public function completarRegistroWeb(Request $request): RedirectResponse
    {
        $request->validate([
            'codigo'     => ['required', 'string', 'size:6'],
            'contrasena' => ['required', 'string', 'min:12', 'max:128'],
            'nombres'    => ['nullable', 'string', 'max:150'],
        ]);

        $correo = session('registro_correo');
        if (!$correo) {
            return redirect('/app/registro');
        }

        try {
            $resultado = $this->authService->verificarCodigo(
                $correo,
                $request->input('codigo'),
                'web',
                $request->input('contrasena'),
                'registro'
            );

            $usuario = $resultado['usuario'];
            if ($request->filled('nombres')) {
                $usuario->nombres = trim($request->input('nombres'));
                $usuario->save();
            }

            Auth::login($usuario);
            session()->forget(['registro_correo', 'codigo_demo']);

            return redirect('/app')->with('mensaje', "¡Cuenta creada exitosamente! Bienvenido/a, {$usuario->nombres}.");
        } catch (\Throwable $e) {
            return back()->withErrors(['codigo' => $e->getMessage()]);
        }
    }

    /**
     * Pantalla de Olvidé mi Contraseña
     */
    public function olvideContrasenaView(): View
    {
        return view('app.olvide_contrasena');
    }

    /**
     * Solicitar código para restablecer contraseña
     */
    public function solicitarCodigoRecuperacionWeb(Request $request): RedirectResponse
    {
        $request->validate(['correo' => ['required', 'email']]);
        $correo = strtolower(trim($request->input('correo')));

        if (!$this->authService->esCorreoUtbValido($correo)) {
            return back()->withErrors(['correo' => 'Solo se puede solicitar con un correo de la UTB (termina en utb.edu.ec).'])->withInput();
        }

        try {
            $this->authService->solicitarCodigoRecuperacion($correo);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            Log::error('Error enviando código de recuperación por correo', [
                'correo' => $correo,
                'error'  => $e->getMessage(),
            ]);
            return back()->withErrors([
                'correo' => 'No pudimos enviar el código de recuperación en este momento. Intenta nuevamente en unos segundos.',
            ])->withInput();
        }

        session([
            'recuperar_correo' => $correo,
        ]);

        return redirect('/app/olvide-contrasena/recuperar')->with('mensaje', "Código de recuperación enviado correctamente a {$correo}.");
    }

    /**
     * Pantalla para ingresar código y nueva contraseña
     */
    public function recuperarContrasenaView(): View
    {
        $correo = session('recuperar_correo');
        if (!$correo) {
            return redirect('/app/olvide-contrasena');
        }
        return view('app.recuperar_contrasena', compact('correo'));
    }

    /**
     * Procesar cambio de contraseña con código
     */
    public function procesarRecuperacionWeb(Request $request): RedirectResponse
    {
        $request->validate([
            'codigo'     => ['required', 'string', 'size:6'],
            'contrasena' => ['required', 'string', 'min:12', 'max:128'],
        ]);

        $correo = session('recuperar_correo');
        if (!$correo) {
            return redirect('/app/olvide-contrasena');
        }

        try {
            $this->authService->recuperarContrasena(
                $correo,
                $request->input('codigo'),
                $request->input('contrasena')
            );

            session()->forget('recuperar_correo');

            return redirect('/app/login')->with('mensaje', '¡Tu contraseña ha sido actualizada con éxito! Inicia sesión con tu nueva contraseña.');
        } catch (\Throwable $e) {
            return back()->withErrors(['codigo' => $e->getMessage()]);
        }
    }

    /**
     * Procesar solicitud de código de 6 dígitos (modo compatible legacy)
     */
    public function solicitarCodigo(Request $request): RedirectResponse
    {
        $request->validate([
            'correo' => ['required', 'email'],
        ]);

        $correo = strtolower(trim($request->input('correo')));

        if (!$this->authService->esCorreoUtbValido($correo)) {
            return back()->withErrors(['correo' => 'Solo se puede entrar con un correo de la UTB (termina en utb.edu.ec).'])->withInput();
        }

        try {
            $this->authService->solicitarCodigo($correo, 'acceso');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            Log::error('Error enviando código de acceso por correo', [
                'correo' => $correo,
                'error'  => $e->getMessage(),
            ]);
            return back()->withErrors([
                'correo' => 'No pudimos enviar el código a tu correo en este momento. Intenta nuevamente en unos segundos.',
            ])->withInput();
        }

        session([
            'login_correo' => $correo,
        ]);

        return redirect('/app/login/verificar')->with('mensaje', "Código de 6 dígitos enviado correctamente a {$correo}.");
    }

    /**
     * P03: Pantalla de Verificación de Código de 6 Dígitos
     */
    public function verificarView(): View|RedirectResponse
    {
        $correo = session('login_correo');
        if (!$correo) {
            return redirect('/app/login');
        }

        return view('app.verificar', compact('correo'));
    }

    /**
     * Procesar verificación de código
     */
    public function verificarCodigo(Request $request): RedirectResponse
    {
        $request->validate([
            'codigo' => ['required', 'string', 'size:6'],
        ]);

        $correo = session('login_correo');
        if (!$correo) {
            return redirect('/app/login');
        }

        try {
            $resultado = $this->authService->verificarCodigo(
                $correo,
                trim($request->input('codigo')),
                'web',
                null,
                'acceso'
            );

            $usuario = $resultado['usuario'];
            Auth::login($usuario);

            session()->forget(['login_correo', 'codigo_demo']);

            return redirect('/app')->with('mensaje', "¡Bienvenido/a, {$usuario->nombres}!");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    /**
     * P14 / P15: Mi Tienda (Espacio del Vendedor)
     */
    public function miTienda(Request $request): View
    {
        Pedido::vencerPendientesExpirados();
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->with(['categoria1', 'categoria2', 'puntoEntrega'])->first();

        if (!$tienda) {
            $categorias = Categoria::orderBy('orden')->get();
            $puntos = PuntoEntrega::where('activa', true)->orderBy('orden')->get();
            return view('app.tienda_crear', compact('categorias', 'puntos'));
        }

        $productos = Producto::where('tienda_id', $tienda->id)
            ->whereNull('eliminado_en')
            ->with('fotos')
            ->orderBy('id', 'desc')
            ->get();

        $now = now();
        $pedidos = Pedido::where('tienda_id', $tienda->id)
            ->with(['comprador', 'puntoEntrega', 'items'])
            ->orderByRaw("CASE WHEN estado = 'pendiente' AND hora_entrega < ? THEN 0 ELSE 1 END", [$now])
            ->orderByRaw("CASE WHEN estado = 'pendiente' AND hora_entrega < ? THEN hora_entrega END ASC", [$now])
            ->orderBy('id', 'desc')
            ->get();

        $config = Configuracion::first();
        $ultimaSolicitudPremium = SolicitudPremium::where('tienda_id', $tienda->id)
            ->latest('id')
            ->first();

        $categorias = Categoria::orderBy('orden')->get();
        $puntos = PuntoEntrega::where('activa', true)->orderBy('orden')->get();

        return view('app.mi_tienda', compact('tienda', 'productos', 'pedidos', 'config', 'ultimaSolicitudPremium', 'categorias', 'puntos'));
    }

    /**
     * Actualizar información de la tienda
     */
    public function actualizarTienda(Request $request): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->first();

        if (!$tienda) {
            return back()->withErrors(['general' => 'No tienes una tienda creada.']);
        }

        $datos = $request->validate([
            'nombre'             => ['required', 'string', 'max:40'],
            'descripcion'        => ['nullable', 'string', 'max:300'],
            'categoria_1_id'     => ['required', 'exists:categorias,id'],
            'categoria_2_id'     => ['nullable', 'different:categoria_1_id', 'exists:categorias,id'],
            'punto_entrega_id'   => ['nullable', 'exists:puntos_entrega,id'],
            'horario'            => ['nullable', 'string', 'max:100'],
            'dias_atencion'      => ['nullable'],
            'hora_apertura'      => ['nullable', 'string', 'max:10'],
            'hora_cierre'        => ['nullable', 'string', 'max:10'],
            'recibiendo_pedidos' => ['nullable', 'boolean'],
            'whatsapp'           => ['required', 'string', 'max:20'],
            'logo'               => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        // Formatear WhatsApp
        $rawWhatsapp = preg_replace('/[^\d]/', '', $datos['whatsapp']);
        if (str_starts_with($rawWhatsapp, '09') && strlen($rawWhatsapp) === 10) {
            $rawWhatsapp = '593' . substr($rawWhatsapp, 1);
        }
        $usuario->update([
            'whatsapp' => $rawWhatsapp,
            'mostrar_whatsapp' => true,
        ]);

        // Actualizar slug si cambió el nombre
        if ($tienda->nombre !== $datos['nombre']) {
            $slugBase = Str::slug($datos['nombre']);
            $slug = $slugBase;
            $counter = 1;
            while (Tienda::where('slug', $slug)->where('id', '!=', $tienda->id)->exists()) {
                $slug = "{$slugBase}-{$counter}";
                $counter++;
            }
            $tienda->slug = $slug;
        }

        // Subir logo si se adjuntó
        if ($request->hasFile('logo')) {
            $url = $this->imagenService->procesarYGuardar($request->file('logo'), 'logos');
            $tienda->logo_url = $url;
        }

        $diasAtencion = is_array($datos['dias_atencion'] ?? null)
            ? json_encode(array_values(array_map('intval', $datos['dias_atencion'])))
            : ($datos['dias_atencion'] ?? null);

        $tienda->nombre = $datos['nombre'];
        $tienda->descripcion = $datos['descripcion'] ?? null;
        $tienda->categoria_1_id = $datos['categoria_1_id'];
        $tienda->categoria_2_id = $datos['categoria_2_id'] ?? null;
        $tienda->punto_entrega_id = $datos['punto_entrega_id'] ?? null;
        $tienda->horario = $datos['horario'] ?? null;
        $tienda->dias_atencion = $diasAtencion;
        $tienda->hora_apertura = $datos['hora_apertura'] ?? null;
        $tienda->hora_cierre = $datos['hora_cierre'] ?? null;
        $tienda->recibiendo_pedidos = $request->has('recibiendo_pedidos') ? (bool) $request->input('recibiendo_pedidos') : true;
        $tienda->save();

        return redirect('/app/mi-tienda')->with('mensaje', 'Información de la tienda actualizada con éxito.');
    }

    /**
     * Guardar nueva tienda del vendedor
     */
    public function guardarTienda(Request $request): RedirectResponse
    {
        $usuario = Auth::user();

        if (Tienda::where('usuario_id', $usuario->id)->exists()) {
            return back()->withErrors(['general' => 'Ya tienes una tienda creada.']);
        }

        $datos = $request->validate([
            'nombre'             => ['required', 'string', 'max:40'],
            'descripcion'        => ['nullable', 'string', 'max:300'],
            'categoria_1_id'     => ['required', 'exists:categorias,id'],
            'categoria_2_id'     => ['nullable', 'different:categoria_1_id', 'exists:categorias,id'],
            'punto_entrega_id'   => ['nullable', 'exists:puntos_entrega,id'],
            'horario'            => ['nullable', 'string', 'max:100'],
            'dias_atencion'      => ['nullable'],
            'hora_apertura'      => ['nullable', 'string', 'max:10'],
            'hora_cierre'        => ['nullable', 'string', 'max:10'],
            'recibiendo_pedidos' => ['nullable', 'boolean'],
            'whatsapp'           => ['required', 'string', 'max:20'],
            'logo'               => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        // Formatear WhatsApp
        $rawWhatsapp = preg_replace('/[^\d]/', '', $datos['whatsapp']);
        if (str_starts_with($rawWhatsapp, '09') && strlen($rawWhatsapp) === 10) {
            $rawWhatsapp = '593' . substr($rawWhatsapp, 1);
        }
        $usuario->update([
            'whatsapp' => $rawWhatsapp,
            'mostrar_whatsapp' => true,
        ]);

        $slugBase = Str::slug($datos['nombre']);
        $slug = $slugBase;
        $counter = 1;
        while (Tienda::where('slug', $slug)->exists()) {
            $slug = "{$slugBase}-{$counter}";
            $counter++;
        }

        $logoUrl = null;
        if ($request->hasFile('logo')) {
            $logoUrl = $this->imagenService->procesarYGuardar($request->file('logo'), 'logos');
        }

        $diasAtencion = is_array($datos['dias_atencion'] ?? null)
            ? json_encode(array_values(array_map('intval', $datos['dias_atencion'])))
            : ($datos['dias_atencion'] ?? null);

        Tienda::create([
            'usuario_id'         => $usuario->id,
            'nombre'             => $datos['nombre'],
            'slug'               => $slug,
            'descripcion'        => $datos['descripcion'] ?? null,
            'categoria_1_id'     => $datos['categoria_1_id'],
            'categoria_2_id'     => $datos['categoria_2_id'] ?? null,
            'punto_entrega_id'   => $datos['punto_entrega_id'] ?? null,
            'horario'            => $datos['horario'] ?? null,
            'dias_atencion'      => $diasAtencion,
            'hora_apertura'      => $datos['hora_apertura'] ?? null,
            'hora_cierre'        => $datos['hora_cierre'] ?? null,
            'recibiendo_pedidos' => $request->has('recibiendo_pedidos') ? (bool) $request->input('recibiendo_pedidos') : true,
            'logo_url'           => $logoUrl,
            'plan'               => 'gratis',
            'estado'             => 'activa',
        ]);

        return redirect('/app/mi-tienda')->with('mensaje', '¡Tu tienda ha sido creada y publicada con éxito!');
    }

    /**
     * Subir o actualizar logo de la tienda
     */
    public function subirLogo(Request $request): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();

        $request->validate([
            'logo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'logo.required' => 'Selecciona una imagen de logo.',
            'logo.image'    => 'El archivo debe ser una imagen.',
            'logo.max'      => 'El logo no puede pesar más de 5MB.',
        ]);

        $url = $this->imagenService->procesarYGuardar($request->file('logo'), 'logos');
        $tienda->update(['logo_url' => $url]);

        return back()->with('mensaje', '¡Logo de la tienda actualizado con éxito!');
    }

    /**
     * P16: Publicar nuevo producto en Mi Tienda
     */
    public function guardarProducto(Request $request): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();

        $datos = $request->validate([
            'nombre'           => ['required', 'string', 'max:80'],
            'descripcion'      => ['nullable', 'string', 'max:300'],
            'precio'           => ['required', 'numeric', 'min:0.25', 'max:50'],
            'precio_descuento' => ['nullable', 'numeric', 'min:0.01', 'lt:precio'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'precio_descuento.lt' => 'El precio con descuento debe ser menor al precio normal.',
        ]);

        $tieneDescuento = !empty($datos['precio_descuento']) && (float) $datos['precio_descuento'] > 0;

        $producto = Producto::create([
            'tienda_id'        => $tienda->id,
            'nombre'           => $datos['nombre'],
            'descripcion'      => $datos['descripcion'] ?? null,
            'precio'           => $datos['precio'],
            'precio_descuento' => $tieneDescuento ? $datos['precio_descuento'] : null,
            'descuento_activo' => $tieneDescuento,
            'disponible'       => true,
        ]);

        if ($request->hasFile('foto')) {
            $url = $this->imagenService->procesarYGuardar($request->file('foto'), 'productos');
            $producto->fotos()->create([
                'url'   => $url,
                'orden' => 1,
            ]);
        }

        return redirect('/app/mi-tienda')->with('mensaje', '¡Producto añadido exitosamente a tu tienda!');
    }

    /**
     * P16: Actualizar producto existente (incluyendo foto, disponibilidad y descuento)
     */
    public function actualizarProducto(Request $request, int $id): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $producto = Producto::where('tienda_id', $tienda->id)->whereNull('eliminado_en')->findOrFail($id);

        $datos = $request->validate([
            'nombre'           => ['required', 'string', 'max:80'],
            'descripcion'      => ['nullable', 'string', 'max:300'],
            'precio'           => ['required', 'numeric', 'min:0.25', 'max:50'],
            'precio_descuento' => ['nullable', 'numeric', 'min:0.01', 'lt:precio'],
            'disponible'       => ['nullable', 'boolean'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'precio_descuento.lt' => 'El precio con descuento debe ser menor al precio normal.',
        ]);

        $tieneDescuento = !empty($datos['precio_descuento']) && (float) $datos['precio_descuento'] > 0;

        $producto->update([
            'nombre'           => $datos['nombre'],
            'descripcion'      => $datos['descripcion'] ?? null,
            'precio'           => $datos['precio'],
            'precio_descuento' => $tieneDescuento ? $datos['precio_descuento'] : null,
            'descuento_activo' => $tieneDescuento,
            'disponible'       => $request->has('disponible') ? (bool) $request->input('disponible') : true,
        ]);

        if ($request->hasFile('foto')) {
            $url = $this->imagenService->procesarYGuardar($request->file('foto'), 'productos');
            $primeraFoto = $producto->fotos()->orderBy('orden')->first();
            if ($primeraFoto) {
                $primeraFoto->update(['url' => $url]);
            } else {
                $producto->fotos()->create([
                    'url'   => $url,
                    'orden' => 1,
                ]);
            }
        }

        return redirect('/app/mi-tienda')->with('mensaje', "¡Producto '{$producto->nombre}' actualizado con éxito!");
    }

    /**
     * P16: Eliminar producto desde la web
     */
    public function eliminarProducto(int $id): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $producto = Producto::where('tienda_id', $tienda->id)->whereNull('eliminado_en')->findOrFail($id);

        $producto->update(['eliminado_en' => now()]);

        return redirect('/app/mi-tienda')->with('mensaje', "Producto '{$producto->nombre}' eliminado.");
    }

    /**
     * P10: Realizar un Pedido como Comprador
     */
    public function crearPedido(Request $request): RedirectResponse
    {
        $usuario = Auth::user();

        if (!$request->filled('items') && $request->filled('producto_id')) {
            $request->merge([
                'items' => [
                    [
                        'producto_id' => $request->input('producto_id'),
                        'cantidad'    => $request->input('cantidad', 1),
                    ],
                ],
            ]);
        }

        $minima = now('America/Guayaquil')->addMinutes(25)->toDateTimeString();
        $maxima = now('America/Guayaquil')->addDays(7)->toDateTimeString();

        $datos = $request->validate([
            'tienda_id'            => ['required', 'exists:tiendas,id'],
            'items'                => ['required', 'array', 'min:1'],
            'items.*.producto_id'  => ['required', 'integer', 'exists:productos,id'],
            'items.*.cantidad'     => ['required', 'integer', 'min:1', 'max:20'],
            'punto_entrega_id'     => ['required', 'exists:puntos_entrega,id'],
            'forma_pago'           => ['required', 'in:efectivo,transferencia,deuna'],
            'hora_entrega'         => ['required', 'date', "after:{$minima}", "before:{$maxima}"],
            'nota'                 => ['nullable', 'string', 'max:200'],
        ], [
            'items.required'       => 'Tu carrito está vacío.',
            'hora_entrega.after'   => 'La hora de entrega debe ser de al menos 30 minutos en el futuro.',
            'hora_entrega.before'  => 'La hora de entrega no puede superar los 7 días en el futuro.',
        ]);

        $tienda = Tienda::findOrFail($datos['tienda_id']);

        // R12: No autoregalo
        if ($tienda->usuario_id === $usuario->id) {
            return back()->withErrors(['pedido' => 'No puedes hacer pedidos a tu propia tienda.']);
        }

        // Tramo 2: Tienda no recibiendo pedidos
        if (!$tienda->recibiendo_pedidos) {
            $msg = 'La tienda ha pausado la recepción de pedidos temporalmente.';
            $proxima = $tienda->siguienteAperturaTexto();
            if ($proxima) {
                $msg .= " {$proxima}.";
            }
            return back()->withErrors(['pedido' => $msg]);
        }

        // Tramo 2: Validar franja horaria de entrega si está configurada
        if (!empty($tienda->hora_apertura) && !empty($tienda->hora_cierre)) {
            $horaEntregaStr = Carbon::parse($datos['hora_entrega'])->timezone('America/Guayaquil')->format('H:i');
            if ($horaEntregaStr < $tienda->hora_apertura || $horaEntregaStr > $tienda->hora_cierre) {
                return back()->withErrors([
                    'hora_entrega' => "El horario de atención es de {$tienda->hora_apertura} a {$tienda->hora_cierre}" .
                        ($tienda->dias_atencion ? " ({$tienda->diasAtencionLegible()})" : '') .
                        ". Por favor selecciona una hora dentro del horario o desde la siguiente apertura."
                ]);
            }
        }

        // Agrupar cantidades repetidas del mismo producto y validar disponibilidad + tienda única (R11)
        $cantidadesPorProducto = [];
        foreach ($datos['items'] as $itemInput) {
            $pid = (int) $itemInput['producto_id'];
            $cant = (int) $itemInput['cantidad'];
            $cantidadesPorProducto[$pid] = min(20, ($cantidadesPorProducto[$pid] ?? 0) + $cant);
        }

        $productos = Producto::whereIn('id', array_keys($cantidadesPorProducto))
            ->where('tienda_id', $tienda->id)
            ->whereNull('eliminado_en')
            ->where('disponible', true)
            ->get();

        if ($productos->count() !== count($cantidadesPorProducto)) {
            return back()->withErrors(['pedido' => 'Uno o más productos seleccionados ya no están disponibles en esta tienda.']);
        }

        $total = 0;
        $itemsParaGuardar = [];
        foreach ($cantidadesPorProducto as $pid => $cant) {
            $prod = $productos->firstWhere('id', $pid);
            $precioUnitario = (float) $prod->precio_efectivo;
            $subtotal = round($precioUnitario * $cant, 2);
            $total += $subtotal;
            $itemsParaGuardar[] = [
                'producto_id'     => $prod->id,
                'nombre_producto' => $prod->nombre,
                'precio_unitario' => $precioUnitario,
                'cantidad'        => $cant,
                'subtotal'        => $subtotal,
            ];
        }

        // Generar código único PK-XXXXXX y código entrega R17
        $codigo = 'PK-' . strtoupper(Str::random(6));
        $codigoEntrega = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        $pedido = DB::transaction(function () use ($usuario, $tienda, $datos, $total, $codigo, $itemsParaGuardar, $codigoEntrega) {
            $nuevoPedido = Pedido::create([
                'codigo'           => $codigo,
                'comprador_id'     => $usuario->id,
                'tienda_id'        => $tienda->id,
                'punto_entrega_id' => $datos['punto_entrega_id'],
                'hora_entrega'     => $datos['hora_entrega'],
                'forma_pago'       => $datos['forma_pago'],
                'nota'             => $datos['nota'] ?? null,
                'total'            => $total,
                'estado'           => 'pendiente',
                'codigo_entrega'   => Crypt::encryptString($codigoEntrega),
                'intentos_codigo'  => 0,
                'codigo_bloqueado' => false,
            ]);

            foreach ($itemsParaGuardar as $itemData) {
                PedidoItem::create(array_merge(['pedido_id' => $nuevoPedido->id], $itemData));
            }

            return $nuevoPedido;
        });

        $urlWhatsApp = $pedido->whatsappUrl();

        session([
            'url_whatsapp_pedido' => $urlWhatsApp,
            'ultimo_pedido_codigo' => $pedido->codigo,
            'clear_cart' => true,
        ]);

        return redirect('/app/mis-pedidos')->with('pedido_creado', true);
    }

    /**
     * P12: Mis Pedidos (Comprador)
     */
    public function misPedidos(): View
    {
        Pedido::vencerPendientesExpirados();
        $usuario = Auth::user();
        $pedidos = Pedido::where('comprador_id', $usuario->id)
            ->with(['tienda', 'puntoEntrega', 'items'])
            ->orderBy('id', 'desc')
            ->get();

        // R17: Descifrar código de entrega solo para el comprador y solo si está pendiente
        foreach ($pedidos as $pedido) {
            $pedido->codigo_entrega_descifrado = null;
            if ($pedido->estado === 'pendiente' && !$pedido->codigo_bloqueado && !empty($pedido->codigo_entrega)) {
                try {
                    $pedido->codigo_entrega_descifrado = Crypt::decryptString($pedido->codigo_entrega);
                } catch (\Throwable $e) {
                    $pedido->codigo_entrega_descifrado = null;
                }
            }
        }

        return view('app.mis_pedidos', compact('pedidos'));
    }

    /**
     * R17: Confirmar entrega con código o escaneo QR por el vendedor
     */
    public function confirmarEntrega(Request $request, string $codigo): RedirectResponse
    {
        Pedido::vencerPendientesExpirados();
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $pedido = Pedido::where('codigo', $codigo)->where('tienda_id', $tienda->id)->firstOrFail();

        $codigoRaw = trim((string) $request->input('codigo_entrega', ''));

        // Tramo 2: Soporta URL con ?c=1234, payload escaneado del QR "PK:<codigo>:<pin>" o 4 dígitos directos
        if (preg_match('/[?&]c=(\d{4})/', $codigoRaw, $matches)) {
            $codigoEntrega = $matches[1];
        } elseif (preg_match('/PK:[^:]+:(\d{4})/', $codigoRaw, $matches)) {
            $codigoEntrega = $matches[1];
        } elseif (preg_match('/^(\d{4})$/', $codigoRaw, $matches)) {
            $codigoEntrega = $matches[1];
        } else {
            $codigoEntrega = $codigoRaw;
        }

        if (strlen($codigoEntrega) !== 4 || !ctype_digit($codigoEntrega)) {
            return back()->withErrors(['general' => 'El código de entrega debe ser de 4 dígitos numéricos o un código QR válido.']);
        }

        if ($pedido->estado !== 'pendiente') {
            return back()->withErrors(['general' => "Solo se puede confirmar entrega de pedidos pendientes. Estado: '{$pedido->estado}'."]);
        }

        if ($pedido->codigo_bloqueado) {
            return back()->withErrors(['general' => 'Código bloqueado tras 5 intentos fallidos. Contacta al administrador para desbloquear.']);
        }

        if (!$pedido->verificarCodigoEntrega($codigoEntrega)) {
            $pedido->refresh();
            if ($pedido->codigo_bloqueado) {
                return back()->withErrors(['general' => 'Código bloqueado tras 5 intentos fallidos. Contacta al administrador.']);
            }
            $restantes = 5 - $pedido->intentos_codigo;
            return back()->withErrors(['general' => "Código incorrecto. Intentos restantes: {$restantes}."]);
        }

        $pedido->update([
            'estado'             => 'entregado',
            'estado_cambiado_en' => now(),
            'codigo_entrega'     => null,
            'intentos_codigo'    => 0,
        ]);

        return back()->with('mensaje', "¡Pedido {$codigo} marcado como Entregado con éxito!");
    }

    /**
     * Tramo 2: Ver código QR del pedido (solo para el comprador)
     */
    public function verQrWeb(Request $request, string $codigo): Response
    {
        $usuario = Auth::user();
        $pedido = Pedido::where('codigo', $codigo)->first();
        if (!$pedido) {
            abort(404, 'Pedido no encontrado.');
        }

        // R17-a: Solo el comprador puede ver el QR de entrega
        if ((int) $pedido->comprador_id !== (int) $usuario->id) {
            abort(403, 'No autorizado para ver este código QR.');
        }

        $payload = $pedido->qr_payload;
        if (!$payload) {
            abort(404, 'Código QR no disponible o pedido ya entregado.');
        }

        $formato = $request->query('formato', 'svg');
        if ($formato === 'png') {
            $png = QrService::generarPng($payload, 280);
            return response($png, 200, [
                'Content-Type'  => 'image/png',
                'Cache-Control' => 'no-cache, private',
            ]);
        }

        $svg = QrService::generarSvg($payload, 280);
        return response($svg, 200, [
            'Content-Type'  => 'image/svg+xml',
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Tramo 2: Confirmación directa por escaneo de código QR desde la cámara del vendedor
     */
    public function confirmarEntregaWeb(Request $request, string $codigo): View|RedirectResponse
    {
        $codigoIngresado = trim((string) $request->query('c', ''));

        // Si el escaneo se abrió desde un navegador Android sin App Link verificado y no pidió ?web=1,
        // intentar abrir primero la app PuntoKampus (con fallback automático a la web si no está instalada).
        $ua = strtolower((string) $request->userAgent());
        if (str_contains($ua, 'android') && $request->query('web') !== '1') {
            $queryC = $codigoIngresado !== '' ? ('?c=' . rawurlencode($codigoIngresado)) : '';
            $webFallbackUrl = url("/app/pedidos/{$codigo}/confirmar") . ($queryC !== '' ? "{$queryC}&web=1" : '?web=1');
            $host = $request->getHttpHost() ?: 'puntokampus-app.onrender.com';
            $intentUrl = "intent://{$host}/app/pedidos/{$codigo}/confirmar{$queryC}#Intent;scheme=https;package=ec.edu.utb.puntokampus;S.browser_fallback_url=" . rawurlencode($webFallbackUrl) . ';end';

            return view('app.confirmar_qr_handoff', [
                'codigo'         => $codigo,
                'intentUrl'      => $intentUrl,
                'webFallbackUrl' => $webFallbackUrl,
            ]);
        }

        Pedido::vencerPendientesExpirados();
        $pedido = Pedido::where('codigo', $codigo)->firstOrFail();
        $usuario = Auth::user();

        // Si no ha iniciado sesión, guardar URL de destino y redirigir al login
        if (!$usuario) {
            session(['url.intended' => $request->fullUrl()]);
            return redirect('/app/login')->with('mensaje', 'Inicia sesión como vendedor para confirmar la entrega del pedido.');
        }

        // Verificar que el usuario sea el dueño de la tienda del pedido
        if ((int) $pedido->tienda->usuario_id !== (int) $usuario->id) {
            return redirect('/app')->withErrors(['general' => 'No tienes permiso para confirmar este pedido. Solo el vendedor de la tienda puede hacerlo.']);
        }

        if ($pedido->estado === 'entregado') {
            return redirect('/app/mi-tienda')->with('mensaje', "El pedido #{$codigo} ya fue marcado como entregado.");
        }

        if ($pedido->codigo_bloqueado) {
            return redirect('/app/mi-tienda')->withErrors(['general' => 'Código bloqueado tras 5 intentos fallidos. Contacta al administrador para desbloquear.']);
        }

        if (empty($codigoIngresado) || !$pedido->verificarCodigoEntrega($codigoIngresado)) {
            $pedido->refresh();
            if ($pedido->codigo_bloqueado) {
                return redirect('/app/mi-tienda')->withErrors(['general' => 'Código bloqueado tras 5 intentos fallidos. Contacta al administrador.']);
            }
            $restantes = 5 - $pedido->intentos_codigo;
            return redirect('/app/mi-tienda')->withErrors(['general' => "Código de entrega QR incorrecto o inválido. Intentos restantes: {$restantes}."]);
        }

        $pedido->update([
            'estado'             => 'entregado',
            'estado_cambiado_en' => now(),
            'codigo_entrega'     => null,
            'intentos_codigo'    => 0,
            'entregado_con'      => 'codigo',
        ]);

        return redirect('/app/mi-tienda')->with('mensaje', "🎉 ¡Excelente! Pedido #{$pedido->codigo} confirmado y entregado con éxito mediante el escaneo de código QR.");
    }

    /**
     * Tramo 2: Alternar rápidamente interruptor "recibiendo pedidos"
     */
    public function toggleRecibiendoPedidos(): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $tienda->recibiendo_pedidos = !$tienda->recibiendo_pedidos;
        $tienda->save();

        $estado = $tienda->recibiendo_pedidos ? 'activada (recibiendo pedidos con normalidad)' : 'pausada (no estás recibiendo pedidos)';
        return back()->with('mensaje', "Tu tienda ahora está {$estado}.");
    }

    /**
     * P18: Solicitar Plan Premium (Sacó 10) desde la web
     */
    public function solicitarPremium(Request $request): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();

        // R21: No permite otra solicitud mientras haya una pendiente
        $tienePendiente = SolicitudPremium::where('tienda_id', $tienda->id)
            ->where('estado', 'pendiente')
            ->exists();

        if ($tienePendiente) {
            return back()->withErrors(['general' => 'Ya tienes una solicitud en revisión.']);
        }

        $datos = $request->validate([
            'numero_comprobante' => ['required', 'string', 'min:4', 'max:50'],
            'monto'              => ['required', 'numeric', 'min:0.01', 'max:1000'],
            'foto_comprobante'   => ['required', 'file', 'image', 'max:5120'],
        ], [
            'numero_comprobante.required' => 'El número de comprobante es obligatorio.',
            'numero_comprobante.min'      => 'El número de comprobante debe tener al menos 4 caracteres.',
            'monto.required'              => 'El monto transferido es obligatorio.',
            'foto_comprobante.required'   => 'Debes adjuntar la foto del comprobante de pago.',
            'foto_comprobante.max'        => 'La foto del comprobante no puede pesar más de 5MB.',
        ]);

        $ruta = $request->file('foto_comprobante')->store('comprobantes', 'local');

        SolicitudPremium::create([
            'tienda_id'          => $tienda->id,
            'numero_comprobante' => $datos['numero_comprobante'],
            'monto'              => $datos['monto'],
            'foto_comprobante'   => $ruta,
            'estado'             => 'pendiente',
        ]);

        return back()->with('mensaje', '¡Solicitud de Plan Premium enviada! El equipo la revisará pronto.');
    }

    /**
     * P19: Reportar una tienda desde la web
     */
    public function reportarTienda(Request $request, string $slug): RedirectResponse
    {
        $usuario = Auth::user();
        $tienda = Tienda::where('slug', $slug)->firstOrFail();

        // R20: Prohibido autoreporte
        if ($tienda->usuario_id === $usuario->id) {
            return back()->withErrors(['general' => 'No puedes reportar tu propia tienda.']);
        }

        // R20: Límite de 1 reporte por tienda al día por usuario
        $yaReportoHoy = Reporte::where('tienda_id', $tienda->id)
            ->where('reportado_por', $usuario->id)
            ->whereDate('creado_en', Carbon::today())
            ->exists();

        if ($yaReportoHoy) {
            return back()->withErrors(['general' => 'Ya reportaste esta tienda hoy.']);
        }

        $datos = $request->validate([
            'motivo'  => ['required', 'string', 'in:prohibido,no_entrego,informacion_falsa,trato_inadecuado,otro'],
            'detalle' => [
                'nullable',
                'string',
                'max:300',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('motivo') === 'otro' && (!is_string($value) || mb_strlen(trim($value)) < 10)) {
                        $fail('Si el motivo es "otro", debes detallar la razón con al menos 10 caracteres.');
                    }
                },
            ],
        ], [
            'motivo.required' => 'Selecciona un motivo para el reporte.',
            'motivo.in'       => 'El motivo seleccionado no es válido.',
            'detalle.max'     => 'El detalle no puede superar los 300 caracteres.',
        ]);

        Reporte::create([
            'tienda_id'     => $tienda->id,
            'reportado_por' => $usuario->id,
            'motivo'        => $datos['motivo'],
            'detalle'       => $datos['detalle'] ?? null,
            'estado'        => 'nuevo',
        ]);

        return back()->with('mensaje', 'Gracias. El equipo lo revisará en 24 horas.');
    }

    /**
     * Cambiar estado a entregado por el vendedor
     */
    public function marcarEntregado(string $codigo): RedirectResponse
    {
        Pedido::vencerPendientesExpirados();
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $pedido = Pedido::where('codigo', $codigo)->where('tienda_id', $tienda->id)->firstOrFail();

        if ($pedido->estado !== 'pendiente') {
            return back()->withErrors(['general' => "No se puede marcar como entregado un pedido en estado '{$pedido->estado}'."]);
        }

        $pedido->update([
            'estado'             => 'entregado',
            'estado_cambiado_en' => now(),
        ]);

        return back()->with('mensaje', "¡Pedido {$codigo} marcado como Entregado!");
    }

    /**
     * Cancelar pedido por vendedor
     */
    public function marcarCancelado(string $codigo): RedirectResponse
    {
        Pedido::vencerPendientesExpirados();
        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $pedido = Pedido::where('codigo', $codigo)->where('tienda_id', $tienda->id)->firstOrFail();

        if ($pedido->estado !== 'pendiente') {
            return back()->withErrors(['general' => "No se puede cancelar un pedido en estado '{$pedido->estado}'."]);
        }

        $pedido->update([
            'estado'             => 'cancelado',
            'cancelado_por'      => 'vendedor',
            'estado_cambiado_en' => now(),
        ]);

        return back()->with('mensaje', "El pedido {$codigo} ha sido cancelado.");
    }

    /**
     * Calificar a la tienda desde la web
     */
    public function calificarTiendaWeb(Request $request, string $codigo): RedirectResponse
    {
        $request->validate([
            'estrellas' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $usuario = Auth::user();
        $pedido = Pedido::where('codigo', $codigo)->firstOrFail();

        if ((int) $pedido->comprador_id !== (int) $usuario->id) {
            abort(403);
        }

        if ($pedido->estado !== 'entregado' || !$pedido->enPlazoCalificacion() || !$pedido->puedeCalificarComprador()) {
            return back()->with('error', 'Este pedido ya no se puede calificar.');
        }

        \App\Models\Calificacion::create([
            'pedido_id' => $pedido->id,
            'direccion' => 'a_tienda',
            'autor_id'  => $usuario->id,
            'estrellas' => (int) $request->input('estrellas'),
            'creada_en' => now(),
        ]);

        return back()->with('mensaje', 'Gracias. Tu calificación se verá cuando la otra parte también califique o en 3 días.');
    }

    /**
     * Calificar al comprador desde la web
     */
    public function calificarCompradorWeb(Request $request, string $codigo): RedirectResponse
    {
        $request->validate([
            'estrellas' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $usuario = Auth::user();
        $tienda = Tienda::where('usuario_id', $usuario->id)->firstOrFail();
        $pedido = Pedido::where('codigo', $codigo)->where('tienda_id', $tienda->id)->firstOrFail();

        if ($pedido->estado !== 'entregado' || !$pedido->enPlazoCalificacion() || !$pedido->puedeCalificarVendedor()) {
            return back()->with('error', 'Este pedido ya no se puede calificar.');
        }

        \App\Models\Calificacion::create([
            'pedido_id' => $pedido->id,
            'direccion' => 'a_comprador',
            'autor_id'  => $usuario->id,
            'estrellas' => (int) $request->input('estrellas'),
            'creada_en' => now(),
        ]);

        return back()->with('mensaje', 'Gracias. Tu calificación se verá cuando la otra parte también califique o en 3 días.');
    }

    /**
     * P13: Cuenta del Estudiante
     */
    public function cuenta(): View
    {
        $usuario = Auth::user();
        return view('app.cuenta', compact('usuario'));
    }

    /**
     * Cerrar Sesión
     */
    public function salir(): RedirectResponse
    {
        Auth::logout();
        return redirect('/app')->with('mensaje', 'Sesión cerrada correctamente.');
    }
}
