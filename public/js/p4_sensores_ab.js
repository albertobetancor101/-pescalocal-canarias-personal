// Práctica 4, bloque 2 (AB - Alberto Betancor): simula en el textarea las llamadas al API
// POST /api/sensores/{id}/lecturas?valor=...&fecha_hora=...
const campo = (id) => document.getElementById(id);
const BOTONES = ['anadir1vez', 'anadirNveces', 'cargarSensores', 'cargarDatosSensor', 'borrar'];
const SEGUNDOS = { minuto: 60, hora: 3600 }; // periodicidad de cada sensor

function escribir(linea) {
    campo('textarea').value += linea + '\n';
}

// Los botones solo están habilitados si soloLocal está marcado
function actualizarBotones() {
    BOTONES.forEach((id) => { campo(id).disabled = !campo('soloLocal').checked; });
}

// Al elegir un sensor se muestran su descripción y su periodicidad
function mostrarSensor() {
    const opcion = campo('sensor_id').selectedOptions[0].dataset;
    campo('descripcion').value = opcion.serie ? opcion.serie + ' (' + opcion.tipo + ')' : '';
    campo('periodicidad').value = opcion.periodicidad || '';
}

function validar() {
    if (!campo('sensor_id').value || !campo('fecha').value || !campo('hora').value || campo('valor').value === '') {
        alert('Error: rellena sensor_id, fecha, hora y valor.');
        return false;
    }
    return true;
}

// URL de la repetición i: el valor sube i * incremento y la hora avanza i periodos del sensor
function crearUrl(i, incremento) {
    const momento = new Date(campo('fecha').value + 'T' + campo('hora').value);
    momento.setSeconds(momento.getSeconds() + i * SEGUNDOS[campo('periodicidad').value]);
    const fechaHora = momento.toLocaleString('sv').replace(' ', '%20'); // AAAA-MM-DD HH:MM:SS
    const valor = (Number(campo('valor').value) + i * incremento).toFixed(2);
    return location.origin + '/api/sensores/' + campo('sensor_id').value + '/lecturas?valor=' + valor + '&fecha_hora=' + fechaHora;
}

// En el bloque 2 las URL solo se escriben (el bloque 3 redefine esta función para enviarlas)
function procesarUrls(urls) {
    urls.forEach((url) => escribir('POST ' + url));
}

function anadir1vez() {
    if (validar()) procesarUrls([crearUrl(0, 0)]);
}

function anadirNveces() {
    if (!validar()) return;
    const urls = [];
    for (let i = 0; i < Number(campo('repetirNveces').value); i++) {
        urls.push(crearUrl(i, Number(campo('incrementoValor').value)));
    }
    procesarUrls(urls);
}

function borrar() {
    campo('textarea').value = '';
}

// Necesitan el servidor: se implementan en el bloque 3
function cargarSensores() { }
function cargarDatosSensor() { }

// Cada botón llama a la función que tiene su mismo nombre. Se busca en window al hacer clic,
// así se ejecuta la versión redefinida por el bloque 3 si está cargado
campo('sensor_id').addEventListener('change', () => mostrarSensor());
campo('soloLocal').addEventListener('change', () => actualizarBotones());
BOTONES.forEach((id) => campo(id).addEventListener('click', () => window[id]()));

actualizarBotones();