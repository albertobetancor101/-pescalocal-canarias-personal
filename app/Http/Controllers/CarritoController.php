<?php

namespace App\Http\Controllers;

use App\Models\DetalleTicket;
use App\Models\Ticket;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// Práctica 5 (Alberto): carrito de la compra del cliente.
// El carrito se guarda en la sesión así: ['vendedor' => id, 'lineas' => [id_producto => kilos]]
class CarritoController extends Controller
{
    // Muestra el carrito
    public function index()
    {
        return view('miPortal.carrito.index', $this->datosCarrito());
    }

    // Añade un producto al carrito (viene del formulario del catálogo)
    public function anadir(Request $request)
    {
        $request->validate([
            'id_vendedor' => 'required|exists:vendedores,id',
            'id_producto' => 'required|integer',
            'cantidad' => 'required|numeric|min:0.1',
        ]);

        // Buscamos el producto en esa pescadería para saber su stock
        $vendedor = Vendedor::find($request->id_vendedor);
        $producto = $vendedor->productos()->find($request->id_producto);
        if (! $producto) {
            abort(404);
        }
        if ($request->cantidad > $producto->pivot->stock) {
            return back()->withErrors(['cantidad' => 'No hay suficiente stock de '.$producto->nombre.'.']);
        }

        // Solo se puede comprar en una pescadería a la vez: si cambia, empezamos un carrito nuevo
        $carrito = session('carrito');
        if ($carrito == null || $carrito['vendedor'] != $request->id_vendedor) {
            $carrito = ['vendedor' => $request->id_vendedor, 'lineas' => []];
        }

        $carrito['lineas'][$producto->id] = $request->cantidad;
        session(['carrito' => $carrito]);

        return redirect()->route('carrito.index')->with('exito', $producto->nombre.' añadido al carrito.');
    }

    // Quita un producto del carrito
    public function quitar($id)
    {
        $carrito = session('carrito');
        unset($carrito['lineas'][$id]);
        session(['carrito' => $carrito]);

        return redirect()->route('carrito.index');
    }

    // Resumen de la compra antes de pagar
    public function confirmar()
    {
        $datos = $this->datosCarrito();
        if (count($datos['lineas']) == 0) {
            return redirect()->route('carrito.index');
        }

        return view('miPortal.carrito.confirmar', $datos);
    }

        // ---------- Bloque 3: pago con PayPal (modo sandbox) ----------

    // Pide a PayPal un token de acceso usando el Client ID y el Secret del .env
    private function tokenPaypal()
    {
        $respuesta = Http::asForm()
            ->withBasicAuth(config('services.paypal.client_id'), config('services.paypal.secret'))
            ->post(config('services.paypal.url').'/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        return $respuesta['access_token'];
    }

    // Crea en PayPal un pedido por el total del carrito y devuelve su id al botón de PayPal
    public function crearPago()
    {
        $datos = $this->datosCarrito();

        $respuesta = Http::withToken($this->tokenPaypal())->post(config('services.paypal.url').'/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => ['currency_code' => 'EUR', 'value' => number_format($datos['total'], 2, '.', '')],
            ]],
        ]);

        return ['id' => $respuesta['id']];
    }

    // Cobra el pedido cuando el cliente lo aprueba en PayPal.
    // Si el pago se completa, guarda el ticket con sus líneas, descuenta el stock y vacía el carrito.
    public function capturarPago($idPedido)
    {
        $respuesta = Http::withToken($this->tokenPaypal())->withBody('{}', 'application/json')
            ->post(config('services.paypal.url').'/v2/checkout/orders/'.$idPedido.'/capture');

        if ($respuesta['status'] != 'COMPLETED') {
            return response()->json(['error' => 'El pago no se ha completado'], 422);
        }

        $datos = $this->datosCarrito();

        // Ticket de la compra con los datos del pago
        $ticket = Ticket::create([
            'id_vendedor' => $datos['vendedor']->id,
            'id_cliente' => $datos['cliente']->id,
            'estado' => 'pagado',
            'metodo_pago' => 'paypal',
            'id_pago' => $respuesta['purchase_units'][0]['payments']['captures'][0]['id'],
        ]);

        // Una línea por producto y se descuenta el stock de la pescadería
        foreach ($datos['lineas'] as $linea) {
            DetalleTicket::create([
                'id_ticket' => $ticket->id,
                'id_producto' => $linea['producto']->id,
                'cantidad' => $linea['cantidad'],
                'precio_unitario' => $linea['producto']->pivot->precio,
            ]);
            $datos['vendedor']->productos()->updateExistingPivot($linea['producto']->id, [
                'stock' => $linea['producto']->pivot->stock - $linea['cantidad'],
            ]);
        }

        session()->forget('carrito');
        session()->flash('exito', 'Pago realizado con PayPal. Ticket nº '.$ticket->id.'.');

        return ['ticket' => $ticket->id];
    }

    // Calcula las líneas del carrito (producto, kilos y subtotal) y el total
    private function datosCarrito()
    {
        $carrito = session('carrito', ['vendedor' => null, 'lineas' => []]);
        $vendedor = Vendedor::find($carrito['vendedor']);
        $lineas = [];
        $total = 0;

        if ($vendedor) {
            foreach ($carrito['lineas'] as $idProducto => $kilos) {
                $producto = $vendedor->productos()->find($idProducto);
                $subtotal = round($producto->pivot->precio * $kilos, 2);
                $lineas[] = ['producto' => $producto, 'cantidad' => $kilos, 'subtotal' => $subtotal];
                $total = $total + $subtotal;
            }
        }

        return [
            'cliente' => auth()->user()->cliente,
            'vendedor' => $vendedor,
            'lineas' => $lineas,
            'total' => $total,
        ];
    }
}