{{-- Vista (cliente): sus compras. Recibe $cliente, $tickets (solo los del cliente conectado, con vendedor y detalles.producto) y $gastado. --}}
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
            <h2>Ticket nº {{ $ticket->id }} · {{ $ticket->fecha->format('d/m/Y H:i') }}</h2>
            <p class="emisor">Emitido por: {{ $ticket->vendedor->nombre_comercial }}</p>
                @if ($ticket->metodo_pago == 'paypal')
                <p>Pagado con PayPal · id del pago: {{ $ticket->id_pago }}</p>
            @endif
            @include('miPortal.partials.lineas', [
                'lineas' => $ticket->detalles,
                'total' => $ticket->total(),
                'etiqueta' => 'Total del ticket',
            ])
        </div>
    @endforeach
@endsection
