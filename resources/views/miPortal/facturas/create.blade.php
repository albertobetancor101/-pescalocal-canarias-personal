{{-- Vista: formulario de nueva factura. Recibe $productores (con sus productos) y $vendedores. --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Facturar a una pescadería</h1>
    <p class="sub">Panel del productor. La factura recoge lo que la pescadería compra al productor.</p>

    <form method="POST" action="{{ route('facturas.store') }}">
        @csrf
        <div class="panel">
            <h2>Datos de la factura</h2>
            <div class="fila">
                <div>
                    <label for="id_productor">Productor</label>
                    <select id="id_productor" name="id_productor">
                        <option value="">-- Elige --</option>
                        @foreach ($productores as $productor)
                            <option value="{{ $productor->id }}" @selected(old('id_productor') == $productor->id)>{{ $productor->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="id_vendedor">Pescadería</label>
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
                        {{-- Los productos se agrupan por productor; el precio unitario es el del producto --}}
                        @foreach ($productores as $productor)
                            <optgroup label="{{ $productor->nombre }}">
                                @foreach ($productor->productos as $producto)
                                    <option value="{{ $producto->id }}" @selected(old('id_producto') == $producto->id)>
                                        {{ $producto->nombre }} ({{ number_format($producto->precio, 2, ',', '.') }} €/kg)
                                    </option>
                                @endforeach
                            </optgroup>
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
