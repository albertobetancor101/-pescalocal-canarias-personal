<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DetalleTicket;
use App\Models\Ticket;
use App\Models\Tienda;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Caso 3: una pescadería registra una venta a un cliente (un ticket con una línea)
class VentaController extends Controller
{
    // Muestra el formulario de venta. Recibe el Vendedor por la URL.
    public function create(Vendedor $vendedor)
    {
        return view('miPortal.ventas.create', [
            'vendedor' => $vendedor,
            'clientes' => Cliente::all(),
            'productos' => $vendedor->productos, // con precio y stock de la tienda
        ]);
    }

    // Guarda el ticket y descuenta el stock. Recibe el Vendedor por la URL y por POST: id_cliente, id_producto y cantidad.
    public function store(Request $request, Vendedor $vendedor)
    {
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

        // Fila de la tienda: contiene el precio y el stock de este producto en esta pescadería
        $tienda = Tienda::where('id_vendedor', $vendedor->id)
            ->where('id_producto', $request->id_producto)
            ->first();

        if (!$tienda) {
            return back()->withErrors(['id_producto' => 'Esta pescadería no vende ese producto.'])->withInput();
        }

        // Regla de negocio: no se puede vender más kilos de los que hay en stock
        if ($request->cantidad > $tienda->stock) {
            return back()
                ->withErrors(['cantidad' => 'No hay stock suficiente: solo quedan ' . $tienda->stock . ' kg.'])
                ->withInput();
        }

        // Transacción: se crea el ticket, su línea y se descuenta el stock, o no se hace nada
        DB::transaction(function () use ($request, $vendedor, $tienda) {
            $ticket = Ticket::create([
                'id_vendedor' => $vendedor->id,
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

        return redirect()->route('compras.show', $request->id_cliente)
            ->with('exito', 'Venta registrada y stock actualizado.');
    }
}
