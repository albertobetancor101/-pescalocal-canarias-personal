{{-- Vista: resumen de la compra antes de pagar. Recibe $cliente, $vendedor, $lineas y $total --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Confirmar compra</h1>

    <div class="panel">
        <p><strong>Cliente:</strong> {{ $cliente->nombre }} ({{ $cliente->email }})</p>
        <p><strong>Pescadería:</strong> {{ $vendedor->nombre_comercial }} · {{ $vendedor->direccion }} · CIF {{ $vendedor->cif }}</p>
        <p><strong>Entrega:</strong> recogida en la pescadería en un plazo máximo de 24 horas.</p>

        <table>
            <thead>
                <tr><th>Producto</th><th class="num">Kilos</th><th class="num">Precio/kg</th><th class="num">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach ($lineas as $linea)
                    <tr>
                        <td>{{ $linea['producto']->nombre }}</td>
                        <td class="num">{{ $linea['cantidad'] }}</td>
                        <td class="num">{{ number_format($linea['producto']->pivot->precio, 2, ',', '.') }} €</td>
                        <td class="num">{{ number_format($linea['subtotal'], 2, ',', '.') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>Total a pagar: {{ number_format($total, 2, ',', '.') }} € (IGIC incluido)</strong></p>
        <p>Al pagar aceptas las <a href="{{ route('legal.condiciones') }}">condiciones de venta</a>.</p>
        <a href="{{ route('carrito.index') }}">Volver al carrito</a>
    </div>

    
    {{-- Bloque 3: botón de pago de PayPal --}}
    <div class="panel">
        <h2>Pago</h2>
        <div id="paypal-button-container" style="max-width: 400px"></div>
    </div>

    <script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=EUR"></script>
    <script>
        const cabeceras = { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' };

        paypal.Buttons({
            // Al pulsar el botón: nuestro servidor crea el pedido en PayPal y devuelve su id
            createOrder: function () {
                return fetch('{{ route('carrito.crearPago') }}', { method: 'POST', headers: cabeceras })
                    .then(function (respuesta) { return respuesta.json(); })
                    .then(function (pedido) { return pedido.id; });
            },
            // Cuando el cliente aprueba el pago: nuestro servidor lo cobra y guarda el ticket
            onApprove: function (data) {
                return fetch('{{ url('/miPortal/carrito/pago') }}/' + data.orderID, { method: 'POST', headers: cabeceras })
                    .then(function (respuesta) {
                        if (respuesta.ok) {
                            window.location.href = '{{ route('compras.index') }}';
                        } else {
                            alert('No se ha podido completar el pago.');
                        }
                    });
            }
        }).render('#paypal-button-container');
    </script>
@endsection