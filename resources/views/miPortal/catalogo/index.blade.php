{{-- Vista: lista de pescaderías. Recibe $vendedores (con tienda_count). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Pescaderías</h1>
    <p class="sub">Elige una pescadería para ver su catálogo.</p>

    <div class="panel">
        @foreach ($vendedores as $vendedor)
            <div class="producto">
                <div>
                    <h3>{{ $vendedor->nombre_comercial }}</h3>
                    <p>{{ $vendedor->direccion }} · código postal {{ $vendedor->codigo_postal }}</p>
                </div>
                <div>
                    <p>{{ $vendedor->tienda_count }} productos</p>
                    <a href="{{ route('catalogo.show', $vendedor) }}">Ver catálogo</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
