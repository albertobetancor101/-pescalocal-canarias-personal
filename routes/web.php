<?php

use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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

// Bloque 4: casos de uso (facturas, catálogo, ventas y compras), todas con nombre
Route::prefix('miPortal')->group(function () {
    // Caso 1: facturar (create va antes que {pedido} para que no se confunda con un id)
    Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/create', [FacturaController::class, 'create'])->name('facturas.create');
    Route::post('/facturas', [FacturaController::class, 'store'])->name('facturas.store');
    Route::get('/facturas/{pedido}', [FacturaController::class, 'show'])->name('facturas.show')->whereNumber('pedido');

    // Caso 2: catálogo de las pescaderías
    Route::get('/pescaderias', [CatalogoController::class, 'index'])->name('catalogo.index');
    Route::get('/pescaderias/{vendedor}', [CatalogoController::class, 'show'])->name('catalogo.show')->whereNumber('vendedor');

    // Caso 3: nueva venta en una pescadería
    Route::get('/pescaderias/{vendedor}/venta', [VentaController::class, 'create'])->name('ventas.create')->whereNumber('vendedor');
    Route::post('/pescaderias/{vendedor}/venta', [VentaController::class, 'store'])->name('ventas.store')->whereNumber('vendedor');

    // Caso 4: compras de los clientes
    Route::get('/clientes', [CompraController::class, 'index'])->name('compras.index');
    Route::get('/clientes/{cliente}/compras', [CompraController::class, 'show'])->name('compras.show')->whereNumber('cliente');
});
