{{-- Vista (productor): formulario de nuevo producto. No recibe datos; el productor es el usuario conectado. --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Nuevo producto</h1>
    <p class="sub">El producto se añade a {{ auth()->user()->name }}.</p>

    <form method="POST" action="{{ route('productos.store') }}">
        @csrf
        <div class="panel">
            <div class="fila">
                <div>
                    <label for="nombre">Nombre</label>
                    <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}">
                </div>
                <div>
                    <label for="descripcion">Descripción</label>
                    <input id="descripcion" type="text" name="descripcion" value="{{ old('descripcion') }}">
                </div>
                <div>
                    <label for="precio">Precio (€/kg)</label>
                    <input id="precio" type="text" name="precio" value="{{ old('precio') }}">
                </div>
                <div>
                    <label for="stock">Stock (kg)</label>
                    <input id="stock" type="text" name="stock" value="{{ old('stock', '0') }}">
                </div>
            </div>
            <p><button type="submit">Guardar producto</button></p>
            <p><a href="{{ route('productos.index') }}">Volver a mis productos</a></p>
        </div>
    </form>
@endsection
