// Práctica 4, bloque 4 (RH): gráfico de las lecturas de un sensor con Chart.js.

// Guarda el gráfico dibujado para poder destruirlo antes de crear otro (null = ninguno)
var grafico = null;

// Convierte 2026-10-13T08:00:00.000000Z en 2026-10-13 08:00:00
function quitarTZ(fechaHora) {
    return fechaHora.substring(0, 19).replace('T', ' ');
}

// Escribe un mensaje en el párrafo de la página
function mostrarMensaje(texto) {
    document.getElementById('mensaje').textContent = texto;
}

// Crea el gráfico de líneas: las lecturas y una línea horizontal en el límite máximo
function crearGrafico(titulo, etiquetas, valores, limite) {
    // Si ya había un gráfico, se destruye antes de crear el nuevo
    if (grafico !== null) {
        grafico.destroy();
    }

    // La línea del límite tiene el mismo valor en todos los puntos
    var limites = [];
    for (var i = 0; i < etiquetas.length; i++) {
        limites.push(limite);
    }

    var lienzo = document.getElementById('grafico');
    grafico = new Chart(lienzo, {
        type: 'line',
        data: {
            labels: etiquetas,
            datasets: [
                {
                    label: titulo,
                    data: valores,
                    borderColor: '#12a3a0',
                    backgroundColor: '#12a3a0'
                },
                {
                    label: 'Límite máximo (' + limite + ')',
                    data: limites,
                    borderColor: '#c0392b',
                    borderDash: [6, 6],
                    pointRadius: 0
                }
            ]
        }
    });
}

// dibujar: pide las lecturas del sensor elegido al API y dibuja el gráfico
function dibujar() {
    var select = document.getElementById('sensor_id');
    if (select.value === '') {
        alert('Error: elige un sensor.');
        return;
    }

    var id = select.value;
    var opcion = select.options[select.selectedIndex];
    var titulo = opcion.getAttribute('data-descripcion');
    var limite = Number(opcion.getAttribute('data-limite'));

    mostrarMensaje('');
    fetch(location.origin + '/api/sensores/' + id + '/lecturas', { headers: { 'Accept': 'application/json' } })
        .then(function (respuesta) {
            return respuesta.json();
        })
        .then(function (lecturas) {
            // Sin lecturas: mensaje y sin gráfico (se quita el anterior si lo había)
            if (lecturas.length === 0) {
                if (grafico !== null) {
                    grafico.destroy();
                    grafico = null;
                }
                mostrarMensaje('El sensor ' + id + ' no tiene lecturas.');
                return;
            }

            var etiquetas = [];
            var valores = [];
            for (var i = 0; i < lecturas.length; i++) {
                etiquetas.push(quitarTZ(lecturas[i].fecha_hora));
                valores.push(Number(lecturas[i].valor));
            }
            crearGrafico(titulo, etiquetas, valores, limite);
        })
        .catch(function () {
            mostrarMensaje('Error de conexión');
        });
}

// Asocia el botón con su función (el gráfico solo se dibuja con el botón)
document.getElementById('dibujar').onclick = dibujar;
