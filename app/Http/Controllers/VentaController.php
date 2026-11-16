<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DetalleTicket;
use App\Models\Ticket;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Ventas de la PESCADERÍA conectada (rutas con auth + rol:pescaderia).
// La pescadería sale siempre del usuario (auth()->user()), no de la URL.
class VentaController extends Controller
{
    // Lista los tickets emitidos por la pescadería conectada y lo ingresado. No recibe parámetros.
    public function index()
    {
        $vendedor = auth()->user()->vendedor;

        $tickets = Ticket::where('id_vendedor', $vendedor->id)
            ->with(['vendedor', 'cliente', 'detalles.producto'])
            ->orderBy('fecha', 'desc')
            ->get();

        return view('miPortal.ventas.index', [
            'tickets' => $tickets,
            'ingresado' => $tickets->sum(fn ($ticket) => $ticket->total()),
        ]);
    }

    // Formulario de venta en la tienda de la pescadería conectada. No recibe parámetros.
    public function create()
    {
        $vendedor = auth()->user()->vendedor;

        return view('miPortal.ventas.create', [
            'vendedor' => $vendedor,
            'clientes' => Cliente::all(),
            'productos' => $vendedor->productos, // con precio y stock de la tienda
        ]);
    }

    // Guarda el ticket y descuenta el stock. Recibe por POST: id_cliente, id_producto y cantidad.
    public function store(Request $request)
    {
        $vendedor = auth()->user()->vendedor;

        $request->validate([
            'id_cliente' => 'required|exists:clientes,id',
            'id_producto' => 'required|exists:productos,id',
            'cantidad' => 'required|numeric|gt:0',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'El valor elegido en :attribute no es válido.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'gt' => 'El campo :attribute debe ser mayor que :value.',
        ], [
            'id_cliente' => 'cliente',
            'id_producto' => 'producto',
            'cantidad' => 'kilos',
        ]);

        // Fila de la tienda de ESTA pescadería: contiene el precio y el stock del producto
        $tienda = Tienda::where('id_vendedor', $vendedor->id)
            ->where('id_producto', $request->id_producto)
            ->first();

        if (! $tienda) {
            return back()->withErrors(['id_producto' => 'Tu pescadería no vende ese producto.'])->withInput();
        }

        // Regla de negocio: no se puede vender más kilos de los que hay en stock
        if ($request->cantidad > $tienda->stock) {
            return back()
                ->withErrors(['cantidad' => 'No hay stock suficiente: solo quedan '.$tienda->stock.' kg.'])
                ->withInput();
        }

        // Transacción: se crea el ticket, su línea y se descuenta el stock, o no se hace nada
        DB::transaction(function () use ($request, $vendedor, $tienda) {
            $ticket = Ticket::create([
                'id_vendedor' => $vendedor->id, // sale del usuario, no del formulario
                'id_cliente' => $request->id_cliente,
                'fecha' => now(),
            ]);

            DetalleTicket::create([
                'id_ticket' => $ticket->id,
                'id_producto' => $tienda->id_producto,
                'cantidad' => $request->cantidad,
                'precio_unitario' => $tienda->precio, // precio de la tienda, no el del productor
            ]);

            $tienda->decrement('stock', $request->cantidad);
        });

        return redirect()->route('ventas.index')->with('exito', 'Venta registrada y stock actualizado.');
    }
}
