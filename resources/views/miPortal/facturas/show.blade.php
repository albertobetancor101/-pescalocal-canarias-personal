{{-- Vista: detalle de una factura. Recibe $pedido (con productor, vendedor y detalles.producto). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Factura {{ $pedido->numero_factura }}</h1>
    <p class="sub">
        {{ $pedido->fecha->format('d/m/Y') }} · {{ $pedido->productor->nombre }}
        → {{ $pedido->vendedor->nombre_comercial }}
    </p>

    <div class="panel">
        <h2>Líneas de la factura</h2>
        @include('miPortal.partials.lineas', [
            'lineas' => $pedido->detalles,
            'total' => $pedido->total(),
            'etiqueta' => 'Total de la factura',
        ])
        <p><a href="{{ route('facturas.index') }}">Volver a las facturas</a></p>
    </div>
@endsection
