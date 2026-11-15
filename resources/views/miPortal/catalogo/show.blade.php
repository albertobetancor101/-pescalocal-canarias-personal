{{-- Vista: catálogo de una pescadería. Recibe $vendedor y $productos (con pivot precio y stock, y productor). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Catálogo de {{ $vendedor->nombre_comercial }}</h1>
    <p class="sub">{{ $vendedor->direccion }} · código postal {{ $vendedor->codigo_postal }}</p>

    <div class="panel">
        <h2>Productos a la venta</h2>
        @foreach ($productos as $producto)
            <div class="producto">
                <div>
                    <h3>{{ $producto->nombre }}</h3>
                    <p>{{ $producto->productor->nombre }} · Puerto de {{ $producto->productor->puerto }}</p>
                </div>
                <div>
                    <div class="precio">{{ number_format($producto->pivot->precio, 2, ',', '.') }} € / kg</div>
                    <p>{{ number_format($producto->pivot->stock, 2, ',', '.') }} kg disponibles</p>
                </div>
            </div>
        @endforeach
        <br>
        <a class="boton" href="{{ route('ventas.create', $vendedor) }}">Registrar una venta</a>
        <p><a href="{{ route('catalogo.index') }}">Volver a las pescaderías</a></p>
    </div>
@endsection
