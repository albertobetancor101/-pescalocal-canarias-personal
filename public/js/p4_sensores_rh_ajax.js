// Práctica 4, bloque 3 (RH): AJAX con el API de sensores.
// Se carga después de p4_sensores_rh.js y reutiliza sus funciones (mostrarSensor, anadir1vez...).

// Cabeceras de todas las peticiones: así los errores de validación llegan como JSON (422)
var cabeceras = { 'Accept': 'application/json' };

// Reglas de los botones: solo cargarDatosSensor depende de soloLocal (activo si está desmarcado)
function actualizarBotonesAjax() {
    var local = document.getElementById('soloLocal').checked;
    document.getElementById('cargarSensores').disabled = false;
    document.getElementById('anadir1vez').disabled = false;
    document.getElementById('anadirNveces').disabled = false;
    document.getElementById('borrar').disabled = false;
    document.getElementById('cargarDatosSensor').disabled = local;
}

// Convierte 2026-10-13T08:00:00.000000Z en 2026-10-13 08:00:00
function quitarTZ(fechaHora) {
    return fechaHora.substring(0, 19).replace('T', ' ');
}

// Añade una línea de traza al final del textarea
function escribirTraza(texto) {
    var area = document.getElementById('textarea');
    area.value = area.value + texto + '\n';
}

// cargarSensores: pide los sensores al API y rellena el select sensor_id
function cargarSensoresAjax() {
    fetch(location.origin + '/api/sensores', { headers: cabeceras })
        .then(function (respuesta) {
            return respuesta.json();
        })
        .then(function (sensores) {
            var select = document.getElementById('sensor_id');
            var elegido = select.value;

            // Se deja solo la primera opción ("-- Elige un sensor --")
            while (select.options.length > 1) {
                select.remove(1);
            }

            // Una opción por sensor, con los data- que usa mostrarSensor()
            for (var i = 0; i < sensores.length; i++) {
                var opcion = document.createElement('option');
                opcion.value = sensores[i].id;
                opcion.text = sensores[i].id + ' · ' + sensores[i].serie;
                opcion.setAttribute('data-descripcion', sensores[i].serie + ' · ' + sensores[i].tipo);
                opcion.setAttribute('data-periodicidad', sensores[i].periodicidad);
                select.add(opcion);
            }

            // Se intenta mantener el sensor que estaba elegido
            select.value = elegido;
            mostrarSensor();

            escribirTraza('GET /api/sensores -> ' + sensores.length + ' sensores cargados');
        })
        .catch(function () {
            escribirTraza('Error de conexión');
        });
}

// Escribe en el textarea el resultado de un POST (201 = guardado, otro código = error)
function trazarRespuesta(estado, datos) {
    if (estado === 201) {
        escribirTraza('-> Guardado (201): valor ' + datos.valor + ', fecha_hora ' + quitarTZ(datos.fecha_hora));
    } else {
        escribirTraza('-> Error (' + estado + '): ' + datos.message);
    }
}

// Envía las líneas "POST <url>" de una en una; al terminar la petición i lanza la i+1
function enviarLineas(lineas, i) {
    if (i >= lineas.length) {
        return;
    }
    // La última línea del texto añadido está vacía: se salta
    if (lineas[i] === '') {
        enviarLineas(lineas, i + 1);
        return;
    }

    var url = lineas[i].replace('POST ', '');
    fetch(url, { method: 'POST', headers: cabeceras })
        .then(function (respuesta) {
            var estado = respuesta.status;
            return respuesta.json().then(function (datos) {
                trazarRespuesta(estado, datos);
                enviarLineas(lineas, i + 1);
            });
        })
        .catch(function () {
            escribirTraza('Error de conexión');
        });
}

// Con soloLocal marcado solo simula; desmarcado, además guarda las líneas nuevas en la BD
function anadirYGuardar(funcionBloque2) {
    var area = document.getElementById('textarea');

    if (document.getElementById('soloLocal').checked) {
        funcionBloque2();
        return;
    }

    // La función del bloque 2 valida y escribe las líneas; después se toma lo añadido
    var longitudAntes = area.value.length;
    funcionBloque2();
    var textoNuevo = area.value.substring(longitudAntes);
    enviarLineas(textoNuevo.split('\n'), 0);
}

// añadir1vez con AJAX
function anadir1vezAjax() {
    anadirYGuardar(anadir1vez);
}

// añadirNveces con AJAX
function anadirNvecesAjax() {
    anadirYGuardar(anadirNveces);
}

// cargarDatosSensor: vacía el textarea y muestra las lecturas del sensor elegido
function cargarDatosSensorAjax() {
    var id = document.getElementById('sensor_id').value;
    if (id === '') {
        alert('Error: elige un sensor.');
        return;
    }

    borrar();
    fetch(location.origin + '/api/sensores/' + id + '/lecturas', { headers: cabeceras })
        .then(function (respuesta) {
            return respuesta.json();
        })
        .then(function (lecturas) {
            if (lecturas.length === 0) {
                escribirTraza('El sensor ' + id + ' no tiene lecturas');
                return;
            }
            escribirTraza('Sensor ' + id + ': ' + lecturas.length + ' lecturas');
            for (var i = 0; i < lecturas.length; i++) {
                escribirTraza(quitarTZ(lecturas[i].fecha_hora) + '  ' + lecturas[i].valor);
            }
        })
        .catch(function () {
            escribirTraza('Error de conexión');
        });
}

// Sustituye las funciones del bloque 2 por las de AJAX (borrar se queda como estaba)
document.getElementById('soloLocal').onchange = actualizarBotonesAjax;
document.getElementById('cargarSensores').onclick = cargarSensoresAjax;
document.getElementById('cargarDatosSensor').onclick = cargarDatosSensorAjax;
document.getElementById('anadir1vez').onclick = anadir1vezAjax;
document.getElementById('anadirNveces').onclick = anadirNvecesAjax;

// Estado inicial: soloLocal desmarcado
actualizarBotonesAjax();
