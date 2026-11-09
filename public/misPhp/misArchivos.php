<?php
function listarDirectorio($rutaDirectorio)
{
    $rutaReal = $rutaDirectorio;
    if ($rutaReal && is_dir($rutaReal)) {
        $elementos = scandir($rutaReal);
        foreach ($elementos as $elemento) {
            if ($elemento !== '.' && $elemento !== '..') {
                $rutaCompleta = $rutaReal . DIRECTORY_SEPARATOR . $elemento;
                if (is_dir($rutaCompleta)) {
                    echo "<li>" . $elemento . " (dir)</li>";
                } else {
                    echo "<li>" . $elemento . "</li>";
                }
            }
        }
    }
}

echo "<h2>Contenido de la carpeta <i>public</i>:</h2>";
listarDirectorio('..');
echo "<h2>Contenido de la carpeta <i>practica</i>:</h2>";
listarDirectorio('../../practica');
echo "<h2>Contenido de la carpeta <i>misPhp</i>:</h2>";
listarDirectorio('.');