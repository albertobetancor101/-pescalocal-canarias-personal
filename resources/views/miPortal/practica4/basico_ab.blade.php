@extends('miPortal.layout')

@section('contenido')
    <link rel="stylesheet" href="{{ asset('css/p4_basico_ab.css') }}">

    <h1>Práctica 4 · Básico AB</h1>

    <div class="panel">
        <form class="ab-rejilla" onsubmit="return false;">
            <textarea id="textarea" rows="12"></textarea>
            <div class="ab-controles">
                <div class="ab-linea">
                    <input type="text" id="text-1">
                    <button type="button" id="boton1">boton1</button>
                </div>
                <button type="button" id="boton3">boton3</button>
                <div class="ab-linea">
                    <input type="text" id="text-2">
                    <button type="button" id="boton2">boton2</button>
                </div>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/p4_basico_ab.js') }}"></script>
@endsection