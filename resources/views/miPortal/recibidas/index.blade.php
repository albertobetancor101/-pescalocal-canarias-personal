{{-- Vista (pescadería): facturas recibidas. Recibe $pedidos (solo las dirigidas a la pescadería conectada). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Facturas recibidas</h1>
    <p class="sub">Facturas que los productores han emitido a {{ auth()->user()->name }}.</p>

    <div class="panel">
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
                    <td><a href="{{ route('recibidas.show', $pedido) }}">Ver</a></td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
