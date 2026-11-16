<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

// Compras del CLIENTE conectado (ruta con auth + rol:cliente)
class CompraController extends Controller
{
    // Lista solo los tickets del cliente conectado y lo que ha gastado. No recibe parámetros.
    public function index()
    {
        $cliente = auth()->user()->cliente;

        $tickets = Ticket::where('id_cliente', $cliente->id)
            ->with(['vendedor', 'detalles.producto'])
            ->orderBy('fecha', 'desc')
            ->get();

        // Suma del total de cada ticket
        $gastado = $tickets->sum(fn ($ticket) => $ticket->total());

        return view('miPortal.compras.index', [
            'cliente' => $cliente,
            'tickets' => $tickets,
            'gastado' => $gastado,
        ]);
    }
}
