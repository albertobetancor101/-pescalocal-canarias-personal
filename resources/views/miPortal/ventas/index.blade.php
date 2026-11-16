{{-- Vista (pescadería): sus ventas. Recibe $tickets (solo los de la pescadería conectada, con vendedor, cliente y detalles.producto) e $ingresado. --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Mis ventas</h1>
    <p class="sub">Tickets emitidos por {{ auth()->user()->name }}.</p>

    <div class="panel">
        <div class="resumen">
            <div><strong>{{ $tickets->count() }}</strong>Tickets</div>
            <div><strong>{{ number_format($ingresado, 2, ',', '.') }} €</strong>Ingresado</div>
        </div>
        <br>
        <a class="boton" href="{{ route('ventas.create') }}">Nueva venta</a>
    </div>

    @foreach ($tickets as $ticket)
        <div class="panel">
            <h2>Ticket nº {{ $ticket->id }} · {{ $ticket->fecha->format('d/m/Y H:i') }}</h2>
            <p class="emisor">Emitido por: {{ $ticket->vendedor->nombre_comercial }}</p>
            <p class="destino">Cliente: {{ $ticket->cliente->nombre }}</p>
            @include('miPortal.partials.lineas', [
                'lineas' => $ticket->detalles,
                'total' => $ticket->total(),
                'etiqueta' => 'Total del ticket',
            ])
        </div>
    @endforeach
@endsection
