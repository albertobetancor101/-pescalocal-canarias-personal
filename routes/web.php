<?php

use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\FacturaRecibidaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Practica4ABController;
use App\Http\Controllers\Practica4Controller;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\MuroController;

Route::get('/', function () {
    return redirect('/miPortal');
});

//Rutas Públicas

// Opción 1: Redirección HTTP (redirect) para Reinaldo
Route::get('/Reinaldo', function () {
    return redirect('ReinaldoPublico.html');
});

// Opción 2: Inclusión directa (include) para Bryan
Route::get('/Bryan', function () {
    return include public_path('BryanPublico.html');
});

// Opción 2: Inclusión directa (include) para Alberto
Route::get('/Alberto', function () {
    return include public_path('AlbertoPublico.html');
});

Route::get('/ReinaldoPrivado', function () {
    return file_get_contents(base_path('practica/ReinaldoPrivado.html'));
});

//Rutas Privadas

Route::get('/BryanPrivado', function () {
    return file_get_contents(base_path('practica/BryanPrivado.html'));
});

Route::get('/AlbertoPrivado', function () {
    return file_get_contents(base_path('practica/AlbertoPrivado.html'));
});

// Bloque 4: plantilla común para las páginas personales privadas
Route::get('/paginaPersonal/{nombre}', function ($nombre) {
    $archivo = base_path("practica/{$nombre}Privado.html");

    if (!file_exists($archivo)) {
        abort(404);
    }

    return view('paginaPersonal_Grupo2', [
        'nombre' => $nombre,
        'contenido' => file_get_contents($archivo),
    ]);
})->where('nombre', '[A-Za-z]+');

// Bloque 4: página del grupo
Route::get('/elGrupo', function () {
    return view('elGrupo');
});

Route::get('/miPortal/', function () {
    return view('miPortal.home');
});

//Bloque 5: Ruta para la plantilla miPortal.home
Route::get('/miPortal/home', function () {
    return view('miPortal.home');
});

// Bloque 5: resto de enlaces del menú de miPortal
Route::get('/miPortal/elEquipo', function () {
    return view('miPortal.elEquipo');
});

Route::get('/miPortal/acercaDe', function () {
    return view('miPortal.acercaDe');
});

// Casos de uso de miPortal: rutas públicas, autenticación y rutas separadas por rol
Route::prefix('miPortal')->group(function () {
    // Públicas: el catálogo de cada pescadería se puede ver sin iniciar sesión
    Route::get('/pescaderias', [CatalogoController::class, 'index'])->name('catalogo.index');
    Route::get('/pescaderias/{vendedor}', [CatalogoController::class, 'show'])->name('catalogo.show')->whereNumber('vendedor');

    // Autenticación: login (la ruta 'login' es a la que redirige el middleware auth), registro y logout
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Práctica 5, bloque 1: documentos legales
    Route::view('/aviso-legal', 'miPortal.legal.aviso')->name('legal.aviso');
    Route::view('/privacidad', 'miPortal.legal.privacidad')->name('legal.privacidad');
    Route::view('/cookies', 'miPortal.legal.cookies')->name('legal.cookies');
    Route::view('/condiciones', 'miPortal.legal.condiciones')->name('legal.condiciones');
    Route::get('/registro', [RegistroController::class, 'create'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

    // Práctica 4, bloque 1 (RH): JavaScript básico
    Route::get('/practica4/basico-rh', [Practica4Controller::class, 'basicoRH'])->name('practica4.basico_rh');

    // Práctica 4, bloque 2 (RH): formulario de sensores
    Route::get('/practica4/sensores-rh', [Practica4Controller::class, 'sensoresRH'])->name('practica4.sensores_rh');

    // Práctica 4, bloque 4 (RH): gráfico de lecturas con Chart.js
    Route::get('/practica4/graficos-rh', [Practica4Controller::class, 'graficosRH'])->name('practica4.graficos_rh');
    
    // Práctica 4 (AB - Alberto Betancor)
    Route::get('/practica4/basico-ab', [Practica4ABController::class, 'basico'])->name('practica4.basico_ab');
    Route::get('/practica4/sensores-ab', [Practica4ABController::class, 'sensores'])->name('practica4.sensores_ab');
    Route::get('/practica4/graficos-ab', [Practica4ABController::class, 'graficos'])->name('practica4.graficos_ab');
    
    // PRODUCTOR: sus facturas (create va antes que {pedido}) y sus productos
    Route::middleware(['auth', 'rol:productor'])->group(function () {
        Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
        Route::get('/facturas/create', [FacturaController::class, 'create'])->name('facturas.create');
        Route::post('/facturas', [FacturaController::class, 'store'])->name('facturas.store');
        Route::get('/facturas/{pedido}', [FacturaController::class, 'show'])->name('facturas.show')->whereNumber('pedido');

        Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
        Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
        Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    });

    // PESCADERÍA: facturas recibidas (solo lectura), ventas y nueva venta
    Route::middleware(['auth', 'rol:pescaderia'])->group(function () {
        Route::get('/facturas-recibidas', [FacturaRecibidaController::class, 'index'])->name('recibidas.index');
        Route::get('/facturas-recibidas/{pedido}', [FacturaRecibidaController::class, 'show'])->name('recibidas.show')->whereNumber('pedido');

        Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
        Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
        Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
    });

    // CLIENTE: sus compras
    Route::middleware(['auth', 'rol:cliente'])->group(function () {
        Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
        
    // Práctica 5, bloque 2: carrito de la compra (Alberto)
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/anadir', [CarritoController::class, 'anadir'])->name('carrito.anadir');
    Route::post('/carrito/quitar/{id}', [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::get('/carrito/confirmar', [CarritoController::class, 'confirmar'])->name('carrito.confirmar');
    
    // Práctica 5, bloque 3: pago con PayPal (Alberto)
    Route::post('/carrito/pago', [CarritoController::class, 'crearPago'])->name('carrito.crearPago');
    Route::post('/carrito/pago/{id}', [CarritoController::class, 'capturarPago'])->name('carrito.capturarPago');
    });

    // Práctica 6: muro de mensajes (cualquier usuario registrado)
    Route::middleware('auth')->group(function () {
    Route::get('/muro', [MuroController::class, 'index'])->name('muro.index');
    Route::get('/muro/crear', [MuroController::class, 'create'])->name('muro.create');
    Route::post('/muro', [MuroController::class, 'store'])->name('muro.store');
    });
});
