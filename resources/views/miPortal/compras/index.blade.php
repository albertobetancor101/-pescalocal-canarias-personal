{{-- Vista: lista de clientes. Recibe $clientes (con tickets_count). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Mis compras</h1>
    <p class="sub">Elige un cliente para ver sus compras.</p>

    <div class="panel">
        <table>
            <tr>
                <th>Cliente</th>
                <th>Email</th>
                <th class="num">Tickets</th>
                <th></th>
            </tr>
            @foreach ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td class="num">{{ $cliente->tickets_count }}</td>
                    <td><a href="{{ route('compras.show', $cliente) }}">Ver compras</a></td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
