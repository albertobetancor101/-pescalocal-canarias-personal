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
                    <p>{{ $producto->productor->nombre }} · {{ $producto->productor->puerto }}</p>
                </div>
                <div>
                    <div class="precio">{{ number_format($producto->pivot->precio, 2, ',', '.') }} € / kg</div>
                    <p>{{ number_format($producto->pivot->stock, 2, ',', '.') }} kg disponibles</p>
                                        {{-- Práctica 5: los clientes pueden añadir el producto al carrito --}}
                    @if (auth()->check() && auth()->user()->rol == 'cliente')
                        <form method="POST" action="{{ route('carrito.anadir') }}">
                            @csrf
                            <input type="hidden" name="id_vendedor" value="{{ $vendedor->id }}">
                            <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                            <input type="number" name="cantidad" value="1" min="0.1" step="0.1" style="width: 80px"> kg
                            <button type="submit">Añadir al carrito</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
        <br>
        <p><a href="{{ route('catalogo.index') }}">Volver a las pescaderías</a></p>
    </div>
@endsection
