<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Facturas del PRODUCTOR conectado (rutas protegidas con auth + rol:productor).
// El productor sale siempre del usuario (auth()->user()), nunca del formulario ni de la URL.
class FacturaController extends Controller
{
    // Lista solo las facturas emitidas por el productor conectado. No recibe parámetros.
    public function index()
    {
        $productor = auth()->user()->productor;

        $pedidos = Pedido::where('id_productor', $productor->id)
            ->with(['productor', 'vendedor', 'detalles'])
            ->orderBy('id', 'desc')
            ->get();

        return view('miPortal.facturas.index', ['pedidos' => $pedidos]);
    }

    // Formulario de nueva factura. Solo ofrece los productos del productor conectado.
    public function create()
    {
        $productor = auth()->user()->productor;

        return view('miPortal.facturas.create', [
            'productor' => $productor,
            'productos' => $productor->productos,
            'vendedores' => Vendedor::all(),
        ]);
    }

    // Guarda la factura. Recibe por POST: id_vendedor, numero_factura, fecha, id_producto y cantidad.
    public function store(Request $request)
    {
        $productor = auth()->user()->productor;

        $request->validate([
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
            'id_vendedor' => 'pescadería',
            'numero_factura' => 'número de factura',
            'fecha' => 'fecha',
            'id_producto' => 'producto',
            'cantidad' => 'cantidad',
        ]);

        // Regla de negocio: se busca el producto SOLO entre los del productor conectado.
        // Si es de otro productor, no aparece y se rechaza.
        $producto = $productor->productos()->find($request->id_producto);
        if (! $producto) {
            return back()
                ->withErrors(['id_producto' => 'Solo puedes facturar tus propios productos.'])
                ->withInput();
        }

        // Transacción: o se guardan la factura y su línea, o no se guarda nada
        $pedido = DB::transaction(function () use ($request, $productor, $producto) {
            $pedido = Pedido::create([
                'id_productor' => $productor->id, // sale del usuario, no del formulario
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

    // Muestra una factura. Recibe el Pedido por la URL (/facturas/{pedido}); 403 si no es del productor.
    public function show(Pedido $pedido)
    {
        if ($pedido->id_productor != auth()->user()->id_productor) {
            abort(403);
        }

        $pedido->load(['productor', 'vendedor', 'detalles.producto']);

        return view('miPortal.facturas.show', ['pedido' => $pedido]);
    }
}
