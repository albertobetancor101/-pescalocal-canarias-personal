<?php

namespace App\Http\Controllers;

use App\Models\Cliente;

// Caso 4: el cliente consulta sus compras (tickets)
class CompraController extends Controller
{
    // Lista los clientes con su número de tickets. No recibe parámetros.
    public function index()
    {
        $clientes = Cliente::withCount('tickets')->get();

        return view('miPortal.compras.index', ['clientes' => $clientes]);
    }

    // Muestra los tickets de un cliente y lo que ha gastado en total. Recibe el Cliente por la URL.
    public function show(Cliente $cliente)
    {
        $tickets = $cliente->tickets()
            ->with(['vendedor', 'detalles.producto'])
            ->orderBy('fecha', 'desc')
            ->get();

        // Suma del total de cada ticket
        $gastado = $tickets->sum(fn ($ticket) => $ticket->total());

        return view('miPortal.compras.show', [
            'cliente' => $cliente,
            'tickets' => $tickets,
            'gastado' => $gastado,
        ]);
    }
}
