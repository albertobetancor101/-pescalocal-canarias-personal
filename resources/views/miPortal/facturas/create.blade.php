{{-- Vista (productor): formulario de nueva factura.
     Recibe $productor (el emisor, el usuario conectado), $productos (solo los suyos) y $vendedores (receptoras). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Nueva factura</h1>
    <p class="emisor">Emitida por: {{ $productor->nombre }}</p>
    <p class="destino">La factura recoge lo que la pescadería compra a este productor.</p>

    <form method="POST" action="{{ route('facturas.store') }}">
        @csrf
        <div class="panel">
            <h2>Datos de la factura</h2>
            <div class="fila">
                <div>
                    <label for="id_vendedor">Pescadería receptora</label>
                    <select id="id_vendedor" name="id_vendedor">
                        <option value="">-- Elige --</option>
                        @foreach ($vendedores as $vendedor)
                            <option value="{{ $vendedor->id }}" @selected(old('id_vendedor') == $vendedor->id)>{{ $vendedor->nombre_comercial }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="numero_factura">Número de factura</label>
                    <input id="numero_factura" type="text" name="numero_factura" value="{{ old('numero_factura') }}">
                </div>
                <div>
                    <label for="fecha">Fecha</label>
                    <input id="fecha" type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}">
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Línea de la factura</h2>
            <div class="fila">
                <div>
                    <label for="id_producto">Producto</label>
                    <select id="id_producto" name="id_producto">
                        <option value="">-- Elige --</option>
                        {{-- Solo aparecen los productos del productor conectado --}}
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}" @selected(old('id_producto') == $producto->id)>
                                {{ $producto->nombre }} ({{ number_format($producto->precio, 2, ',', '.') }} €/kg)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cantidad">Cantidad (kg)</label>
                    <input id="cantidad" type="text" name="cantidad" value="{{ old('cantidad') }}">
                </div>
            </div>
            <p class="nota">Cada factura solo incluye productos del productor que la emite.</p>
            <p><button type="submit">Emitir factura</button></p>
        </div>
    </form>
@endsection
