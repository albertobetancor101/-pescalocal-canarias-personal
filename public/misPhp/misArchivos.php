<?php
/**
 * misArchivos.php
 * Práctica 3 - Bloque 1.2. Lista el contenido de las carpetas public, practica y misPhp.
 * Grupo 2 - PescaLocal Canarias
 */

/**
 * Muestra el contenido de un directorio como lista HTML.
 *
 * @param string $ruta   Ruta del directorio en el sistema de archivos.
 * @param string $titulo Nombre que se muestra en el encabezado.
 */
function listarDirectorio(string $ruta, string $titulo): void
{
    echo "<h2>Contenido de la carpeta <em>" . htmlspecialchars($titulo) . "</em>:</h2>\n";

    if (!is_dir($ruta)) {
        echo "<p>La carpeta no existe.</p>\n";
        return;
    }

    // Leemos el directorio y quitamos las entradas . y ..
    $entradas = array_diff(scandir($ruta), ['.', '..']);

    // Orden alfabético sin distinguir mayúsculas y minúsculas
    usort($entradas, 'strcasecmp');

    echo "<ul>\n";
    foreach ($entradas as $entrada) {
        $texto = htmlspecialchars($entrada);
        if (is_dir($ruta . DIRECTORY_SEPARATOR . $entrada)) {
            $texto .= " (dir)";
        }
        echo "  <li>$texto</li>\n";
    }
    echo "</ul>\n";
}

// Rutas calculadas a partir de la ubicación de este script (public/misPhp)
$dirMisPhp  = __DIR__;                  // public/misPhp
$dirPublic  = dirname(__DIR__);         // public
$dirProyecto = dirname($dirPublic);     // raíz del proyecto Laravel

// La carpeta practica puede estar en public o en la raíz del proyecto
$dirPractica = is_dir($dirPublic . DIRECTORY_SEPARATOR . 'practica')
    ? $dirPublic . DIRECTORY_SEPARATOR . 'practica'
    : $dirProyecto . DIRECTORY_SEPARATOR . 'practica';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis archivos</title>
</head>
<body>
<?php
listarDirectorio($dirPublic,   'public');
listarDirectorio($dirPractica, 'practica');
listarDirectorio($dirMisPhp,   'misPhp');
?>
</body>
</html>