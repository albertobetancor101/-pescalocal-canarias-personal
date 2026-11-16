// Práctica 4, bloque 1 (RH): manejo básico del DOM.

// Guarda el timer en marcha para poder pararlo (null = no hay ninguno)
var timer = null;

// Añade el texto de text-1 al final del textarea
function anadirTexto() {
    var texto = document.getElementById('text-1').value;
    var area = document.getElementById('textarea');
    area.value = area.value + texto + '\n';
}

// Para el timer si hay uno en marcha
function pararTimer() {
    if (timer !== null) {
        clearInterval(timer);
        timer = null;
    }
}

// boton2: valida text-2 (entero de 1 a 60) y repite anadirTexto cada segundo
function lanzarTimer() {
    var segundos = Number(document.getElementById('text-2').value);

    // Number('') da 0, así que el vacío también cae en el rango erróneo
    if (!Number.isInteger(segundos) || segundos < 1 || segundos > 60) {
        alert('Error: text-2 debe contener un número entero entre 1 y 60.');
        return;
    }

    // Si ya había un timer, se para antes de crear otro
    pararTimer();

    var veces = 0;
    timer = setInterval(function () {
        anadirTexto();
        veces = veces + 1;
        // Al llegar a text-2 segundos se detiene
        if (veces >= segundos) {
            pararTimer();
        }
    }, 1000);
}

// boton3: cambia el color de fondo del textarea al valor de text-1
function cambiarEstilo() {
    var color = document.getElementById('text-1').value;
    document.getElementById('textarea').style.backgroundColor = color;
}

// Asocia cada botón con su función
document.getElementById('boton1').onclick = anadirTexto;
document.getElementById('boton2').onclick = lanzarTimer;
document.getElementById('boton3').onclick = cambiarEstilo;
