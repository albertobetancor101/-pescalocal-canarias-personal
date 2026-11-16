{{-- Vista (productor): sus productos. Recibe $productor y $productos (solo los del productor conectado). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Mis productos</h1>
    <p class="sub">Productos de {{ $productor->nombre }}.</p>

    <div class="panel">
        <p><a class="boton" href="{{ route('productos.create') }}">Nuevo producto</a></p>
        <br>
        <table>
            <tr>
                <th>Producto</th>
                <th>Descripción</th>
                <th class="num">Precio/kg</th>
                <th class="num">Stock (kg)</th>
            </tr>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->descripcion }}</td>
                    <td class="num">{{ number_format($producto->precio, 2, ',', '.') }} €</td>
                    <td class="num">{{ number_format($producto->stock, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
