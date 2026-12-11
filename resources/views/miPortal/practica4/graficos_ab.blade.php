@extends('miPortal.layout')

@section('contenido')
    <h1>Práctica 4 · Gráficos AB</h1>

    <div class="panel">
        <select id="sensor_id">
            @foreach ($sensores as $sensor)
                <option value="{{ $sensor->id }}">{{ $sensor->serie }} ({{ $sensor->periodicidad }})</option>
            @endforeach
        </select>
        <div id="grafico"></div>
    </div>

    {{-- Librería externa ApexCharts desde un CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1"></script>
    <script src="{{ asset('js/p4_graficos_ab.js') }}"></script>
@endsection