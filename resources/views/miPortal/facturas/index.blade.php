{{-- Vista (productor): sus facturas emitidas. Recibe $pedidos (solo los del productor conectado, con productor, vendedor y detalles). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Mis facturas</h1>
    <p class="sub">Facturas emitidas por {{ auth()->user()->name }} a las pescaderías.</p>

    <div class="panel">
        <p><a class="boton" href="{{ route('facturas.create') }}">Nueva factura</a></p>
        <br>
        <table>
            <tr>
                <th>Nº factura</th>
                <th>Fecha</th>
                <th>Emitida por</th>
                <th>Para</th>
                <th class="num">Total</th>
                <th></th>
            </tr>
            @foreach ($pedidos as $pedido)
                <tr>
                    <td>{{ $pedido->numero_factura }}</td>
                    <td>{{ $pedido->fecha->format('d/m/Y') }}</td>
                    <td class="emisor-celda">{{ $pedido->productor->nombre }}</td>
                    <td>{{ $pedido->vendedor->nombre_comercial }}</td>
                    <td class="num">{{ number_format($pedido->total(), 2, ',', '.') }} €</td>
                    <td><a href="{{ route('facturas.show', $pedido) }}">Ver</a></td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
