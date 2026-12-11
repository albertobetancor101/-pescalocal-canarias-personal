// Práctica 4, bloque 3 (AB - Alberto Betancor): AJAX con XMLHttpRequest.
// Se carga después de p4_sensores_ab.js y redefine algunas de sus funciones.

// Petición AJAX: cuando llega la respuesta llama a fin(estado, datos)
function ajax(metodo, url, fin) {
    const xhr = new XMLHttpRequest();
    xhr.open(metodo, url);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.onload = () => fin(xhr.status, JSON.parse(xhr.responseText));
    xhr.send();
}

// Con soloLocal marcado todo funciona menos cargarDatosSensor
function actualizarBotones() {
    const local = campo('soloLocal').checked;
    BOTONES.forEach((id) => { campo(id).disabled = false; });
    campo('cargarDatosSensor').disabled = local;
}

// 3.1 Rellena el select con los sensores que devuelve el API
function cargarSensores() {
    ajax('GET', '/api/sensores', (estado, sensores) => {
        const select = campo('sensor_id');
        select.length = 1; // deja solo "-- Elige un sensor --"
        sensores.forEach((s) => {
            const opcion = new Option(s.id + ' · ' + s.serie, s.id);
            opcion.dataset.serie = s.serie;
            opcion.dataset.tipo = s.tipo;
            opcion.dataset.periodicidad = s.periodicidad;
            select.add(opcion);
        });
        escribir('GET /api/sensores -> ' + estado + ': ' + sensores.length + ' sensores cargados');
    });
}

// 3.2 Con soloLocal desmarcado cada URL se envía al servidor y se muestra la respuesta
function procesarUrls(urls) {
    urls.forEach((url) => {
        if (campo('soloLocal').checked) {
            escribir('POST ' + url);
            return;
        }
        ajax('POST', url, (estado, datos) =>
            escribir('POST ' + url + ' -> ' + estado + (estado === 201 ? ' (lectura ' + datos.id + ' guardada)' : ': ' + datos.message)));
    });
}

// 3.3 Vacía el textarea y muestra las lecturas guardadas del sensor elegido
function cargarDatosSensor() {
    const id = campo('sensor_id').value;
    if (id === '') {
        alert('Error: elige un sensor.');
        return;
    }
    borrar();
    ajax('GET', '/api/sensores/' + id + '/lecturas', (estado, lecturas) => {
        escribir('Sensor ' + id + ': ' + lecturas.length + ' lecturas');
        lecturas.forEach((l) => escribir(l.fecha_hora.substring(0, 19).replace('T', ' ') + '   ' + l.valor + ' °C'));
    });
}

actualizarBotones();