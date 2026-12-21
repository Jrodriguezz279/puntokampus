<?php

use App\Http\Controllers\Web\AppEstudianteController;
use App\Http\Controllers\Web\DemoController;
use App\Http\Controllers\Web\PaginasPublicasController;
use Illuminate\Support\Facades\Route;

// Redirigir la raíz al Portal Oficial de Estudiantes
Route::get('/', function () {
    return redirect('/app');
});

// Verificación Android App Links (.well-known/assetlinks.json)
Route::get('/.well-known/assetlinks.json', function () {
    $raw = (string) env('ANDROID_SHA256_FINGERPRINTS', '');
    $fingerprints = array_values(array_filter(array_map('trim', explode(',', $raw))));

    if (empty($fingerprints)) {
        return response()->json([]);
    }

    return response()->json([
        [
            'relation' => ['delegate_permission/common.handle_all_urls'],
            'target'   => [
                'namespace'                => 'android_app',
                'package_name'             => 'ec.edu.utb.puntokampus',
                'sha256_cert_fingerprints' => $fingerprints,
            ],
        ],
    ]);
});

// Páginas Públicas Exigidas por Google Play y Políticas
Route::get('/privacidad', [PaginasPublicasController::class, 'privacidad']);
Route::get('/borrar-cuenta', [PaginasPublicasController::class, 'borrarCuentaForm']);
Route::post('/borrar-cuenta/codigo', [PaginasPublicasController::class, 'enviarCodigoWeb']);
Route::post('/borrar-cuenta/confirmar', [PaginasPublicasController::class, 'confirmarBorradoWeb']);

// ==============================================================================
// Web App Oficial de Estudiantes (Material 3 - Vendedores y Compradores)
// ==============================================================================
Route::prefix('app')->group(function () {
    // Rutas públicas (con o sin sesión)
    Route::get('/', [AppEstudianteController::class, 'vitrina']);
    Route::get('/tienda/{slug}', [AppEstudianteController::class, 'verTienda']);
    Route::get('/favoritos', [AppEstudianteController::class, 'favoritos']);
    Route::get('/carrito', [AppEstudianteController::class, 'carrito']);

    // Autenticación con Contraseña y Códigos UTB
    Route::get('/login', [AppEstudianteController::class, 'loginView'])->name('login');
    Route::post('/login/entrar', [AppEstudianteController::class, 'entrarWeb']);
    Route::post('/login/codigo', [AppEstudianteController::class, 'solicitarCodigo']);
    Route::get('/login/verificar', [AppEstudianteController::class, 'verificarView']);
    Route::post('/login/verificar', [AppEstudianteController::class, 'verificarCodigo']);

    // Registro de Cuenta Nueva con Código y Creación de Contraseña
    Route::get('/registro', [AppEstudianteController::class, 'registroView']);
    Route::post('/registro/codigo', [AppEstudianteController::class, 'solicitarCodigoRegistro']);
    Route::get('/registro/verificar', [AppEstudianteController::class, 'verificarRegistroView']);
    Route::post('/registro/verificar', [AppEstudianteController::class, 'completarRegistroWeb']);

    // Olvidé mi Contraseña vía Código al Correo
    Route::get('/olvide-contrasena', [AppEstudianteController::class, 'olvideContrasenaView']);
    Route::post('/olvide-contrasena/codigo', [AppEstudianteController::class, 'solicitarCodigoRecuperacionWeb']);
    Route::get('/olvide-contrasena/recuperar', [AppEstudianteController::class, 'recuperarContrasenaView']);
    Route::post('/olvide-contrasena/recuperar', [AppEstudianteController::class, 'procesarRecuperacionWeb']);
    Route::get('/pedidos/{codigo}/confirmar', [AppEstudianteController::class, 'confirmarEntregaWeb']);

    // Rutas con Sesión Activa (Compradores y Vendedores)
    Route::middleware('auth')->group(function () {
        // Modo Comprador
        Route::get('/mis-pedidos', [AppEstudianteController::class, 'misPedidos']);
        Route::get('/pedidos/{codigo}/qr', [AppEstudianteController::class, 'verQrWeb']);
        Route::get('/app/pedidos/{codigo}/qr', [AppEstudianteController::class, 'verQrWeb']);
        Route::post('/mis-pedidos/{codigo}/calificar', [AppEstudianteController::class, 'calificarTiendaWeb']);
        Route::post('/pedidos', [AppEstudianteController::class, 'crearPedido']);
        Route::post('/tienda/{slug}/reportar', [AppEstudianteController::class, 'reportarTienda']);

        // Modo Vendedor ("Mi Tienda")
        Route::get('/mi-tienda', [AppEstudianteController::class, 'miTienda']);
        Route::post('/mi-tienda/toggle-pedidos', [AppEstudianteController::class, 'toggleRecibiendoPedidos']);
        Route::post('/mi-tienda/crear', [AppEstudianteController::class, 'guardarTienda']);
        Route::post('/mi-tienda/actualizar', [AppEstudianteController::class, 'actualizarTienda']);
        Route::post('/mi-tienda/logo', [AppEstudianteController::class, 'subirLogo']);
        Route::post('/mi-tienda/producto', [AppEstudianteController::class, 'guardarProducto']);
        Route::post('/mi-tienda/producto/{id}', [AppEstudianteController::class, 'actualizarProducto']);
        Route::post('/mi-tienda/producto/{id}/eliminar', [AppEstudianteController::class, 'eliminarProducto']);
        Route::post('/mi-tienda/premium', [AppEstudianteController::class, 'solicitarPremium']);
        Route::post('/mi-tienda/pedidos/{codigo}/confirmar-entrega', [AppEstudianteController::class, 'confirmarEntrega']);
        Route::post('/mi-tienda/pedidos/{codigo}/entregado', [AppEstudianteController::class, 'marcarEntregado']);
        Route::post('/mi-tienda/pedidos/{codigo}/cancelar', [AppEstudianteController::class, 'marcarCancelado']);
        Route::post('/mi-tienda/pedidos/{codigo}/calificar', [AppEstudianteController::class, 'calificarCompradorWeb']);

        // Perfil y Sesión
        Route::get('/cuenta', [AppEstudianteController::class, 'cuenta']);
        Route::post('/cuenta/salir', [AppEstudianteController::class, 'salir']);
    });
});

// Atajo para cerrar sesión de estudiante e ir al login de Administrador
Route::get('/admin-login', function () {
    \Illuminate\Support\Facades\Auth::logout();
    return redirect('/admin/login');
});

// Ruta protegida para fotos de comprobante (solo admin y la tienda dueña)
Route::get('/comprobantes/{id}/foto', [\App\Http\Controllers\Api\PremiumController::class, 'verFotoComprobante'])->name('comprobantes.foto');
Route::get('/pedidos/{codigo}/qr', [AppEstudianteController::class, 'verQrWeb'])->middleware('auth');

// Entrega directa de archivos de storage (soporta cualquier entorno independientemente del symlink)
Route::get('/storage/{path}', function (string $path) {
    // Proteger comprobantes privados de pago para que nadie los acceda públicamente
    if (str_starts_with($path, 'comprobantes/') || str_starts_with($path, 'public/comprobantes/')) {
        abort(403, 'Acceso no autorizado.');
    }

    // 1. Probar en storage/app/public/{path}
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
        return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path($path));
    }
    // 2. Probar si tiene prefijo public/ en storage/app/public/public/{path}
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists("public/{$path}")) {
        return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path("public/{$path}"));
    }
    // 3. Probar en storage/app/private/public/{path} (guardados previamente por error)
    if (\Illuminate\Support\Facades\Storage::disk('local')->exists("public/{$path}")) {
        return response()->file(\Illuminate\Support\Facades\Storage::disk('local')->path("public/{$path}"));
    }
    // 4. Probar en storage/app/private/{path}
    if (\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
        return response()->file(\Illuminate\Support\Facades\Storage::disk('local')->path($path));
    }
    abort(404);
})->where('path', '.*');

