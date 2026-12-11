{{-- Vista: carrito del cliente. Recibe $cliente, $vendedor, $lineas y $total --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Mi carrito</h1>

    <div class="panel">
        @if (count($lineas) == 0)
            <p>El carrito está vacío. Elige una <a href="{{ route('catalogo.index') }}">pescadería</a> para empezar a comprar.</p>
        @else
            <h2>{{ $vendedor->nombre_comercial }}</h2>
            <table>
                <thead>
                    <tr><th>Producto</th><th class="num">Kilos</th><th class="num">Precio/kg</th><th class="num">Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($lineas as $linea)
                        <tr>
                            <td>{{ $linea['producto']->nombre }}</td>
                            <td class="num">{{ $linea['cantidad'] }}</td>
                            <td class="num">{{ number_format($linea['producto']->pivot->precio, 2, ',', '.') }} €</td>
                            <td class="num">{{ number_format($linea['subtotal'], 2, ',', '.') }} €</td>
                            <td>
                                <form method="POST" action="{{ route('carrito.quitar', $linea['producto']->id) }}">
                                    @csrf
                                    <button type="submit">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p><strong>Total: {{ number_format($total, 2, ',', '.') }} €</strong></p>
            <a class="boton" href="{{ route('catalogo.show', $vendedor) }}">Seguir comprando</a>
            <a class="boton" href="{{ route('carrito.confirmar') }}">Tramitar pedido</a>
        @endif
    </div>
@endsection