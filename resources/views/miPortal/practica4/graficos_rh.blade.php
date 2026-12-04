{{-- Vista: Práctica 4, Gráficos RH. Recibe $sensores (todos los sensores). Dibuja sus lecturas con Chart.js. --}}
@extends('miPortal.layout')

@section('contenido')
    <link rel="stylesheet" href="{{ asset('css/p4_graficos_rh.css') }}">

    <h1>Práctica 4 · Gráficos RH</h1>
    <p class="sub">Gráfico de las lecturas de un sensor con Chart.js. La línea roja es el límite máximo.</p>

    <div class="panel">
        <form onsubmit="return false;">
            {{-- Select de sensores: cada opción lleva la serie y el límite máximo --}}
            <div class="fila">
                <div>
                    <label for="sensor_id">sensor_id</label>
                    <select id="sensor_id">
                        <option value="">-- Elige un sensor --</option>
                        @foreach ($sensores as $sensor)
                            <option value="{{ $sensor->id }}"
                                    data-descripcion="{{ $sensor->serie }} · {{ $sensor->tipo }}"
                                    data-limite="{{ $sensor->limite_max }}">
                                {{ $sensor->id }} · {{ $sensor->serie }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="boton-dibujar">
                    <button type="button" id="dibujar">dibujar</button>
                </div>
            </div>
        </form>

        {{-- Mensajes (sin lecturas, errores) y gráfico --}}
        <p id="mensaje" class="nota"></p>
        <div class="grafico-caja">
            <canvas id="grafico"></canvas>
        </div>
    </div>

    {{-- Librería Chart.js (CDN con versión fija) y JavaScript de este bloque --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.1/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/p4_graficos_rh.js') }}"></script>
@endsection
