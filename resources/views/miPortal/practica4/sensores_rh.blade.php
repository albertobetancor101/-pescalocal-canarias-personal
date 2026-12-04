{{-- Vista: Práctica 4, Sensores RH. Recibe $sensores (todos los sensores). Simula en el textarea las llamadas al API. --}}
@extends('miPortal.layout')

@section('contenido')
    <link rel="stylesheet" href="{{ asset('css/p4_sensores_rh.css') }}">

    <h1>Práctica 4 · Sensores RH</h1>
    <p class="sub">Genera en el textarea las URL del API para guardar lecturas. Con soloLocal desmarcado se envían al servidor.</p>

    <div class="panel">
        <form onsubmit="return false;">
            {{-- Datos del sensor: el select se genera con los sensores de la BD --}}
            <div class="fila">
                <div>
                    <label for="sensor_id">sensor_id</label>
                    <select id="sensor_id">
                        <option value="">-- Elige un sensor --</option>
                        @foreach ($sensores as $sensor)
                            <option value="{{ $sensor->id }}"
                                    data-descripcion="{{ $sensor->serie }} · {{ $sensor->tipo }}"
                                    data-periodicidad="{{ $sensor->periodicidad }}">
                                {{ $sensor->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="descripcion">descripcion</label>
                    <input type="text" id="descripcion" readonly>
                </div>
                <div>
                    <label for="periodicidad">periodicidad</label>
                    <input type="text" id="periodicidad" readonly>
                </div>
            </div>

            {{-- Datos de la lectura --}}
            <div class="fila">
                <div>
                    <label for="fecha">fecha</label>
                    <input type="date" id="fecha">
                </div>
                <div>
                    <label for="hora">hora</label>
                    <input type="time" id="hora" step="1">
                </div>
                <div>
                    <label for="valor">valor</label>
                    <input type="number" id="valor" step="0.01">
                </div>
            </div>

            {{-- Opciones para repetir --}}
            <div class="fila">
                <div>
                    <label for="repetirNveces">repetirNveces</label>
                    <input type="number" id="repetirNveces" min="1" value="1">
                </div>
                <div>
                    <label for="incrementoValor">incrementoValor</label>
                    <input type="number" id="incrementoValor" step="0.01" value="0">
                </div>
                <div class="solo-local">
                    <label for="soloLocal">
                        <input type="checkbox" id="soloLocal"> soloLocal
                    </label>
                </div>
            </div>
            <p class="nota">soloLocal marcado: solo se simula en el textarea. Desmarcado: se guarda en la base de datos.</p>

            {{-- Botones --}}
            <div class="rh-botones">
                <button type="button" id="anadir1vez">añadir1vez</button>
                <button type="button" id="anadirNveces">añadirNveces</button>
                <button type="button" id="cargarSensores">cargarSensores</button>
                <button type="button" id="cargarDatosSensor">cargarDatosSensor</button>
                <button type="button" id="borrar">borrar</button>
            </div>

            <textarea id="textarea" rows="12"></textarea>
        </form>
    </div>

    {{-- JavaScript de este bloque --}}
    <script src="{{ asset('js/p4_sensores_rh.js') }}"></script>
    <script src="{{ asset('js/p4_sensores_rh_ajax.js') }}"></script>
@endsection
