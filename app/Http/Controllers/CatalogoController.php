<?php

namespace App\Http\Controllers;

use App\Models\Vendedor;

// Caso 2: catálogo de productos de cada pescadería (solo consulta)
class CatalogoController extends Controller
{
    // Lista las pescaderías con el número de productos que tienen en tienda. No recibe parámetros.
    public function index()
    {
        $vendedores = Vendedor::withCount('tienda')->get();

        return view('miPortal.catalogo.index', ['vendedores' => $vendedores]);
    }

    // Muestra los productos de una pescadería con su precio y stock. Recibe el Vendedor por la URL.
    public function show(Vendedor $vendedor)
    {
        // El precio y el stock salen de la tabla tienda (pivot), no de la tabla productos
        $productos = $vendedor->productos()->with('productor')->get();

        return view('miPortal.catalogo.show', [
            'vendedor' => $vendedor,
            'productos' => $productos,
        ]);
    }
}
