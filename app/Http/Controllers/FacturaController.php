<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Productor;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Caso 1: un productor factura a una pescadería (una factura = un Pedido con una línea)
class FacturaController extends Controller
{
    // Lista todas las facturas emitidas. No recibe parámetros.
    public function index()
    {
        $pedidos = Pedido::with(['productor', 'vendedor', 'detalles'])
            ->orderBy('id', 'desc')
            ->get();

        return view('miPortal.facturas.index', ['pedidos' => $pedidos]);
    }

    // Muestra el formulario de nueva factura. No recibe parámetros.
    public function create()
    {
        return view('miPortal.facturas.create', [
            'productores' => Productor::with('productos')->get(),
            'vendedores' => Vendedor::all(),
        ]);
    }

    // Guarda la factura. Recibe por POST: id_productor, id_vendedor, numero_factura, fecha, id_producto y cantidad.
    public function store(Request $request)
    {
        $request->validate([
            'id_productor' => 'required|exists:productores,id',
            'id_vendedor' => 'required|exists:vendedores,id',
            'numero_factura' => 'required|max:20|unique:pedidos,numero_factura',
            'fecha' => 'required|date',
            'id_producto' => 'required|exists:productos,id',
            'cantidad' => 'required|numeric|gt:0',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'El valor elegido en :attribute no es válido.',
            'max' => 'El campo :attribute no puede superar los :max caracteres.',
            'unique' => 'Ya existe una factura con ese número.',
            'date' => 'El campo :attribute no es una fecha válida.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'gt' => 'El campo :attribute debe ser mayor que :value.',
        ], [
            'id_productor' => 'productor',
            'id_vendedor' => 'pescadería',
            'numero_factura' => 'número de factura',
            'fecha' => 'fecha',
            'id_producto' => 'producto',
            'cantidad' => 'cantidad',
        ]);

        // Regla de negocio: la factura solo puede incluir productos del productor que factura
        $producto = Producto::find($request->id_producto);
        if ($producto->id_productor != $request->id_productor) {
            return back()
                ->withErrors(['id_producto' => 'El producto elegido no pertenece al productor seleccionado.'])
                ->withInput();
        }

        // Transacción: o se guardan la factura y su línea, o no se guarda nada
        $pedido = DB::transaction(function () use ($request, $producto) {
            $pedido = Pedido::create([
                'id_productor' => $request->id_productor,
                'id_vendedor' => $request->id_vendedor,
                'numero_factura' => $request->numero_factura,
                'fecha' => $request->fecha,
            ]);

            DetallePedido::create([
                'id_pedido' => $pedido->id,
                'id_producto' => $producto->id,
                'cantidad' => $request->cantidad,
                'precio_unitario' => $producto->precio,
            ]);

            return $pedido;
        });

        return redirect()->route('facturas.show', $pedido)->with('exito', 'Factura emitida correctamente.');
    }

    // Muestra una factura con su línea. Recibe el Pedido por la URL (/facturas/{pedido}).
    public function show(Pedido $pedido)
    {
        $pedido->load(['productor', 'vendedor', 'detalles.producto']);

        return view('miPortal.facturas.show', ['pedido' => $pedido]);
    }
}
