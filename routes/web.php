<?php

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