// Práctica 4, bloque 1 (AB - Alberto Betancor): manejo básico del DOM.
const texto1 = document.getElementById('text-1');
const area = document.getElementById('textarea');

// boton1: añade el texto de text-1 como una línea nueva del textarea
function anadirLinea() {
    area.value += texto1.value + '\n';
}

// boton2: si text-2 es un entero entre 1 y 60, pulsa boton1 cada segundo durante esos segundos
function iniciarTimer() {
    const valor = document.getElementById('text-2').value.trim();
    if (!/^\d+$/.test(valor) || valor < 1 || valor > 60) {
        alert('Error: text-2 debe ser un número entero entre 1 y 60.');
        return;
    }
    let restantes = Number(valor);
    const timer = setInterval(() => {
        anadirLinea();
        if (--restantes === 0) clearInterval(timer);
    }, 1000);
}

// boton3: cambia el color de fondo del footer al valor de text-1
// (el footer se busca aquí porque el layout lo añade después de este script)
function cambiarFooter() {
    document.querySelector('footer').style.backgroundColor = texto1.value;
}

document.getElementById('boton1').addEventListener('click', anadirLinea);
document.getElementById('boton2').addEventListener('click', iniciarTimer);
document.getElementById('boton3').addEventListener('click', cambiarFooter);