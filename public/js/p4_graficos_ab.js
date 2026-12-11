// Práctica 4, bloque 4 (AB - Alberto Betancor): gráfico de lecturas con ApexCharts.
const grafico = new ApexCharts(document.getElementById('grafico'), {
    chart: { type: 'line', height: 350 },
    series: [{ name: 'Temperatura (°C)', data: [] }],
    xaxis: { type: 'datetime' },
    markers: { size: 4 },
    annotations: { yaxis: [{ y: 4, borderColor: 'red', label: { text: 'Límite 4 °C' } }] },
});
grafico.render();

// Pide al API las lecturas del sensor elegido y las pone en el gráfico
async function dibujar() {
    const id = document.getElementById('sensor_id').value;
    const lecturas = await (await fetch('/api/sensores/' + id + '/lecturas')).json();
    grafico.updateSeries([{
        name: 'Temperatura (°C)',
        data: lecturas.map((l) => ({ x: l.fecha_hora.substring(0, 19), y: Number(l.valor) })),
    }]);
}

document.getElementById('sensor_id').addEventListener('change', dibujar);
dibujar();