{{-- Vista (pescadería): detalle de una factura recibida (solo lectura). Recibe $pedido (con productor, vendedor y detalles.producto). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Factura {{ $pedido->numero_factura }}</h1>
    <p class="emisor">Emitida por: {{ $pedido->productor->nombre }}</p>
    <p class="destino">Para: {{ $pedido->vendedor->nombre_comercial }} · Fecha: {{ $pedido->fecha->format('d/m/Y') }}</p>

    <div class="panel">
        <h2>Líneas de la factura</h2>
        @include('miPortal.partials.lineas', [
            'lineas' => $pedido->detalles,
            'total' => $pedido->total(),
            'etiqueta' => 'Total de la factura',
        ])
        <p><a href="{{ route('recibidas.index') }}">Volver a las facturas recibidas</a></p>
    </div>
@endsection
