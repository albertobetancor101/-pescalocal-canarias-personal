@extends('miPortal.layout')

@section('contenido')
    <link rel="stylesheet" href="{{ asset('css/p4_sensores_ab.css') }}">

    <h1>Práctica 4 · Sensores AB {{ $bloque == 2 ? '(bloque 2)' : '(bloque 3)' }}</h1>

    <div class="panel">
        <form onsubmit="return false;">
            <div class="fila">
                <div>
                    <label for="sensor_id">sensor_id</label>
                    <select id="sensor_id">
                        <option value="">-- Elige un sensor --</option>
                        @foreach ($sensores as $sensor)
                            <option value="{{ $sensor->id }}" data-serie="{{ $sensor->serie }}"
                                    data-tipo="{{ $sensor->tipo }}" data-periodicidad="{{ $sensor->periodicidad }}">
                                {{ $sensor->id }} · {{ $sensor->serie }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div><label for="descripcion">descripcion</label><input type="text" id="descripcion" readonly></div>
                <div><label for="periodicidad">periodicidad</label><input type="text" id="periodicidad" readonly></div>
            </div>
            <div class="fila">
                <div><label for="fecha">fecha</label><input type="date" id="fecha"></div>
                <div><label for="hora">hora</label><input type="time" id="hora"></div>
                <div><label for="valor">valor</label><input type="number" id="valor" step="0.01"></div>
            </div>
            <div class="fila">
                <div><label for="repetirNveces">repetirNveces</label><input type="number" id="repetirNveces" value="3"></div>
                <div><label for="incrementoValor">incrementoValor</label><input type="number" id="incrementoValor" step="0.01" value="0.1"></div>
                <div><label><input type="checkbox" id="soloLocal" checked> soloLocal</label></div>
            </div>

            <div class="ab-botones">
                <button type="button" id="anadir1vez">añadir1vez</button>
                <button type="button" id="anadirNveces">añadirNveces</button>
                <button type="button" id="cargarSensores">cargarSensores</button>
                <button type="button" id="cargarDatosSensor">cargarDatosSensor</button>
                <button type="button" id="borrar">borrar</button>
            </div>
            <textarea id="textarea" rows="12" readonly></textarea>
        </form>
    </div>

    <script src="{{ asset('js/p4_sensores_ab.js') }}"></script>
    {{-- Con ?bloque=2 en la URL solo se carga el JavaScript del bloque 2 --}}
    @if ($bloque != 2)
        <script src="{{ asset('js/p4_sensores_ab_ajax.js') }}"></script>
    @endif
@endsection