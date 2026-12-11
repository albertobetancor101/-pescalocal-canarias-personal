{{-- Vista: formulario para crear un mensaje. Recibe $muro --}}
@extends('miPortal.layout')

@section('contenido')
    <h1>Crear mensaje</h1>
    <p class="sub">Se publicará en el muro de {{ $muro }}.</p>

    <div class="panel">
        <form method="POST" action="{{ route('muro.store') }}">
            @csrf
            <label for="titulo">Título (máximo 64 caracteres)</label>
            <input id="titulo" type="text" name="titulo" maxlength="64" value="{{ old('titulo') }}">

            <label for="cuerpo">Mensaje (máximo 255 caracteres)</label>
            <textarea id="cuerpo" name="cuerpo" rows="4" maxlength="255" style="width: 100%">{{ old('cuerpo') }}</textarea>

            <p>
                <button type="submit">Publicar</button>
                <a href="{{ route('muro.index') }}">Volver al muro</a>
            </p>
        </form>
    </div>
@endsection