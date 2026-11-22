// Práctica 4, bloque 2 (RH): formulario de sensores.
// El textarea simula la llamada al API que guarda lecturas (no se invoca).

// Ids de los 5 botones del formulario
var botones = ['anadir1vez', 'anadirNveces', 'cargarSensores', 'cargarDatosSensor', 'borrar'];

// Habilita los botones solo si soloLocal está marcado
function actualizarBotones() {
    var activo = document.getElementById('soloLocal').checked;
    for (var i = 0; i < botones.length; i++) {
        document.getElementById(botones[i]).disabled = !activo;
    }
}

// Rellena descripcion y periodicidad con los datos del sensor elegido
function mostrarSensor() {
    var select = document.getElementById('sensor_id');
    var descripcion = document.getElementById('descripcion');
    var periodicidad = document.getElementById('periodicidad');

    if (select.value === '') {
        descripcion.value = '';
        periodicidad.value = '';
        return;
    }
    var opcion = select.options[select.selectedIndex];
    descripcion.value = opcion.getAttribute('data-descripcion');
    periodicidad.value = opcion.getAttribute('data-periodicidad');
}

// Devuelve un número con dos cifras (5 -> '05')
function dosCifras(numero) {
    return String(numero).padStart(2, '0');
}

// Segundos que dura cada periodo de muestreo del sensor
function segundosPeriodo(periodicidad) {
    if (periodicidad === 'minuto') {
        return 60;
    }
    if (periodicidad === 'hora') {
        return 3600;
    }
    return 86400; // dia
}

// Convierte una fecha a texto AAAA-MM-DD%20HH:MM:SS (el espacio va codificado en la URL)
function formatearFechaHora(fecha) {
    var dia = fecha.getFullYear() + '-' + dosCifras(fecha.getMonth() + 1) + '-' + dosCifras(fecha.getDate());
    var hora = dosCifras(fecha.getHours()) + ':' + dosCifras(fecha.getMinutes()) + ':' + dosCifras(fecha.getSeconds());
    return dia + '%20' + hora;
}

// Comprueba sensor, fecha, hora y valor. Devuelve true si todo es correcto
function datosValidos() {
    if (document.getElementById('sensor_id').value === '') {
        alert('Error: elige un sensor.');
        return false;
    }
    if (document.getElementById('fecha').value === '') {
        alert('Error: rellena la fecha.');
        return false;
    }
    if (document.getElementById('hora').value === '') {
        alert('Error: rellena la hora.');
        return false;
    }
    var valor = document.getElementById('valor').value;
    if (valor === '' || isNaN(Number(valor))) {
        alert('Error: el valor debe ser un número.');
        return false;
    }
    return true;
}

// Crea la línea i: URL completa del API con el valor y la fecha_hora de la repetición i
function crearLinea(i, incremento) {
    var id = document.getElementById('sensor_id').value;
    var periodicidad = document.getElementById('periodicidad').value;
    var hora = document.getElementById('hora').value;

    // Si el navegador no da los segundos (10:30), se añaden
    if (hora.length === 5) {
        hora = hora + ':00';
    }

    var valor = Number(document.getElementById('valor').value) + i * incremento;
    var inicio = new Date(document.getElementById('fecha').value + 'T' + hora);
    var fechaHora = new Date(inicio.getTime() + i * segundosPeriodo(periodicidad) * 1000);

    return 'POST ' + location.origin + '/api/sensores/' + id + '/lecturas?valor=' + valor.toFixed(2) +
        '&fecha_hora=' + formatearFechaHora(fechaHora);
}

// añadir1vez: añade una línea al textarea
function anadir1vez() {
    if (!datosValidos()) {
        return;
    }
    var area = document.getElementById('textarea');
    area.value = area.value + crearLinea(0, 0) + '\n';
}

// añadirNveces: añade repetirNveces líneas, sumando incrementoValor y un periodo en cada una
function anadirNveces() {
    if (!datosValidos()) {
        return;
    }

    var veces = Number(document.getElementById('repetirNveces').value);
    if (!Number.isInteger(veces) || veces < 1 || veces > 100) {
        alert('Error: repetirNveces debe ser un entero entre 1 y 100.');
        return;
    }

    // Si incrementoValor está vacío se toma 0
    var texto = document.getElementById('incrementoValor').value;
    var incremento = 0;
    if (texto !== '') {
        incremento = Number(texto);
    }
    if (isNaN(incremento)) {
        alert('Error: incrementoValor debe ser un número.');
        return;
    }

    var area = document.getElementById('textarea');
    for (var i = 0; i < veces; i++) {
        area.value = area.value + crearLinea(i, incremento) + '\n';
    }
}

// borrar: vacía el textarea
function borrar() {
    document.getElementById('textarea').value = '';
}

// Asocia cada elemento con su función
document.getElementById('sensor_id').onchange = mostrarSensor;
document.getElementById('soloLocal').onchange = actualizarBotones;
document.getElementById('anadir1vez').onclick = anadir1vez;
document.getElementById('anadirNveces').onclick = anadirNveces;
document.getElementById('borrar').onclick = borrar;

// Estado inicial: soloLocal desmarcado, botones deshabilitados
actualizarBotones();
