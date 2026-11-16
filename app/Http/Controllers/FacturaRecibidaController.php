<?php

namespace App\Http\Controllers;

use App\Models\Pedido;

// Facturas que recibe la PESCADERÍA conectada (solo lectura; rutas con auth + rol:pescaderia)
class FacturaRecibidaController extends Controller
{
    // Lista las facturas cuyo destinatario es la pescadería conectada. No recibe parámetros.
    public function index()
    {
        $vendedor = auth()->user()->vendedor;

        $pedidos = Pedido::where('id_vendedor', $vendedor->id)
            ->with(['productor', 'vendedor', 'detalles'])
            ->orderBy('id', 'desc')
            ->get();

        return view('miPortal.recibidas.index', ['pedidos' => $pedidos]);
    }

    // Muestra una factura recibida. Recibe el Pedido por la URL; 403 si no va dirigida a esta pescadería.
    public function show(Pedido $pedido)
    {
        if ($pedido->id_vendedor != auth()->user()->id_vendedor) {
            abort(403);
        }

        $pedido->load(['productor', 'vendedor', 'detalles.producto']);

        return view('miPortal.recibidas.show', ['pedido' => $pedido]);
    }
}
