{{-- Vista: Práctica 4, Básico RH. Formulario con tres botones controlados por JavaScript. No recibe datos. --}}
@extends('miPortal.layout')

@section('contenido')
    <link rel="stylesheet" href="{{ asset('css/p4_basico_rh.css') }}">

    <h1>Práctica 4 · Básico RH</h1>
    <p class="sub">Manejo básico del DOM con JavaScript.</p>

    <div class="panel">
        <form onsubmit="return false;">
            {{-- Fila superior: texto ancho y boton1 --}}
            <div class="rh-superior">
                <input type="text" id="text-1" placeholder="Texto a añadir (o un color para boton3)">
                <button type="button" id="boton1">boton1</button>
            </div>

            {{-- Fila inferior: textarea a la izquierda y columna de controles a la derecha --}}
            <div class="rh-inferior">
                <textarea id="textarea" rows="10"></textarea>
                <div class="rh-columna">
                    <button type="button" id="boton2">boton2</button>
                    <input type="text" id="text-2" placeholder="Segundos (1-60)">
                    <button type="button" id="boton3">boton3</button>
                </div>
            </div>
        </form>
    </div>

    {{-- JavaScript de este bloque --}}
    <script src="{{ asset('js/p4_basico_rh.js') }}"></script>
@endsection
