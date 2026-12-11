{{-- Vista: muro de mensajes. Recibe $muro (vendedores / usuarios) y $mensajes (con su usuario) --}}
@extends('miPortal.layout')

@section('contenido')
    @if ($muro == 'vendedores')
        <h1>Muro de vendedores</h1>
        <p class="sub">Mensajes entre las pescaderías del portal.</p>
    @else
        <h1>Muro de usuarios</h1>
        <p class="sub">Mensajes de los clientes y productores del portal.</p>
    @endif

    <p><a class="boton" href="{{ route('muro.create') }}">Crear mensaje</a></p>

    @if (count($mensajes) == 0)
        <div class="panel">
            <p>Todavía no hay mensajes en este muro. ¡Publica el primero!</p>
        </div>
    @endif

    @foreach ($mensajes as $mensaje)
        <div class="panel">
            <h2>{{ $mensaje->titulo }}</h2>
            <p>{{ $mensaje->cuerpo }}</p>
            <p class="nota">Publicado por {{ $mensaje->user->name }} el {{ $mensaje->fecha->format('d/m/Y H:i') }}</p>
        </div>
    @endforeach
@endsection