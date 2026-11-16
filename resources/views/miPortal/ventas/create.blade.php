{{-- Vista (pescadería): formulario de nueva venta.
     Recibe $vendedor (la pescadería conectada), $clientes y $productos (solo los de su tienda, con pivot precio y stock). --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Registrar una venta</h1>
    <p class="emisor">Emitido por: {{ $vendedor->nombre_comercial }}</p>
    <p class="destino">Se genera un ticket para el cliente.</p>

    <form method="POST" action="{{ route('ventas.store') }}">
        @csrf
        <div class="panel">
            <h2>Datos del ticket</h2>
            <div class="fila">
                <div>
                    <label for="id_cliente">Cliente</label>
                    <select id="id_cliente" name="id_cliente">
                        <option value="">-- Elige --</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(old('id_cliente') == $cliente->id)>{{ $cliente->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Línea del ticket</h2>
            <div class="fila">
                <div>
                    <label for="id_producto">Producto</label>
                    <select id="id_producto" name="id_producto">
                        <option value="">-- Elige --</option>
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}" @selected(old('id_producto') == $producto->id)>
                                {{ $producto->nombre }} · {{ number_format($producto->pivot->precio, 2, ',', '.') }} €/kg · {{ number_format($producto->pivot->stock, 2, ',', '.') }} kg en stock
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cantidad">Kilos</label>
                    <input id="cantidad" type="text" name="cantidad" value="{{ old('cantidad') }}">
                </div>
            </div>
            <p class="nota">Al registrar el ticket se descuentan los kilos vendidos del stock de la pescadería.</p>
            <p><button type="submit">Registrar ticket</button></p>
        </div>
    </form>
@endsection
