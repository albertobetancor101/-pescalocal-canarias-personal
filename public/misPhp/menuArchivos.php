<?php
$enlaces = [];

function listarDirectorio($rutaDirectorio)
{
    global $enlaces;

    $rutaReal = $rutaDirectorio;
    if ($rutaReal && is_dir($rutaReal)) {
        $elementos = scandir($rutaReal);
        foreach ($elementos as $elemento) {
            if ($elemento !== '.' && $elemento !== '..') {
                $rutaCompleta = $rutaReal . DIRECTORY_SEPARATOR . $elemento;
                $dir = is_dir($rutaCompleta) ? ' (dir)' : '';
                switch (basename($rutaDirectorio)) {
                    case 'public':
                        if (str_ends_with($elemento, '.html')) {
                            $enlace = "/$elemento";
                            $enlaces[] = $enlace;
                            echo "<li><a href='http://pweb26.test$enlace'>$elemento</a></li>";
                        } else {
                            echo "<li>$elemento$dir</li>";
                        }
                        break;
                    case 'practica':
                        if (str_ends_with($elemento, '.html')) {
                            $enlace = '/paginaPersonal/' . str_replace('Privado.html', '', $elemento);
                            $enlaces[] = $enlace;
                            echo "<li><a href='http://pweb26.test$enlace'>$elemento</a></li>";
                        } else {
                            echo "<li>$elemento$dir</li>";
                        }
                        break;
                    case 'misPhp':
                        if (str_ends_with($elemento, '.php')) {
                            $enlace = "/misPhp/$elemento";
                            $enlaces[] = $enlace;
                            echo "<li><a href='http://pweb26.test$enlace'>$elemento</a></li>";
                        } else {
                            echo "<li>$elemento$dir</li>";
                        }
                        break;
                }
            }
        }
    }
}

echo "<h2>Contenido de la carpeta <i>public</i>:</h2>";
listarDirectorio('../../public');
echo "<h2>Contenido de la carpeta <i>practica</i>:</h2>";
listarDirectorio('../../practica');
echo "<h2>Contenido de la carpeta <i>misPhp</i>:</h2>";
listarDirectorio('../misPhp');

echo "<h2>Selecciona que archivo quieres ejecutar</h2>";
echo "<form method='post' action='/misPhp/ejecutarArchivo.php'>";
echo "<select name='orden'>";
foreach ($enlaces as $enlace) {
    echo "<option value='$enlace'>'$enlace'</option>";
}
echo "</select>";
echo "<button type='submit'>Ejecutar</button>";
echo "</form>";