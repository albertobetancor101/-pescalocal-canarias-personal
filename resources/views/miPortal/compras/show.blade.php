{{-- Vista: compras de un cliente. Recibe $cliente, $tickets (con vendedor y detalles.producto) y $gastado. --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Mis compras</h1>
    <p class="sub">Cuenta de {{ $cliente->nombre }}.</p>

    <div class="panel">
        <div class="resumen">
            <div><strong>{{ $tickets->count() }}</strong>Tickets</div>
            <div><strong>{{ number_format($gastado, 2, ',', '.') }} €</strong>Gastado</div>
        </div>
    </div>

    @foreach ($tickets as $ticket)
        <div class="panel">
            <h2>Ticket nº {{ $ticket->id }} · {{ $ticket->vendedor->nombre_comercial }} · {{ $ticket->fecha->format('d/m/Y H:i') }}</h2>
            @include('miPortal.partials.lineas', [
                'lineas' => $ticket->detalles,
                'total' => $ticket->total(),
                'etiqueta' => 'Total del ticket',
            ])
        </div>
    @endforeach

    <p><a href="{{ route('compras.index') }}">Volver a los clientes</a></p>
@endsection
