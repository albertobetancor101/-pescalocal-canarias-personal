<?php
/**
 * menuArchivos.php
 * Práctica 3 - Bloque 1.3 y 1.4. Parte de misArchivos.php y añade:
 *  - enlaces a las páginas de la práctica 1 (XPublico.html -> /X, XPrivado.html -> /paginaPersonal/X)
 *  - enlaces para ejecutar los scripts .php, solo del directorio misPhp
 *  - un formulario POST con un select con todos los enlaces, que invoca a ejecutarArchivo.php
 * Grupo 2 - PescaLocal Canarias
 */

/**
 * Muestra el contenido de un directorio y añade a $enlaces las URL que genera.
 *
 * @param string $ruta    Ruta del directorio en el sistema de archivos.
 * @param string $nombre  Nombre de la carpeta (public, practica o misPhp).
 * @param array  $enlaces Lista de URL, por referencia, para el formulario.
 */
function listarDirectorio(string $ruta, string $nombre, array &$enlaces): void
{
    echo "<h2>Contenido de la carpeta <em>" . htmlspecialchars($nombre) . "</em>:</h2>\n";

    if (!is_dir($ruta)) {
        echo "<p>La carpeta no existe.</p>\n";
        return;
    }

    $entradas = array_diff(scandir($ruta), ['.', '..']);
    usort($entradas, 'strcasecmp');   // orden alfabético sin distinguir mayúsculas

    echo "<ul>\n";
    foreach ($entradas as $item) {
        $esDir  = is_dir($ruta . DIRECTORY_SEPARATOR . $item);
        $sufijo = $esDir ? ' (dir)' : '';
        $url    = null;

        // Solo los archivos pueden tener enlace, nunca los directorios
        if (!$esDir) {
            if ($nombre === 'public' && preg_match('/^(.+)Publico\.html$/', $item, $m)) {
                $url = '/' . $m[1];                    // ReinaldoPublico.html -> /Reinaldo
            } elseif ($nombre === 'practica' && preg_match('/^(.+)Privado\.html$/', $item, $m)) {
                $url = '/paginaPersonal/' . $m[1];     // ReinaldoPrivado.html -> /paginaPersonal/Reinaldo
            } elseif ($nombre === 'misPhp' && preg_match('/\.php$/', $item)) {
                $url = '/misPhp/' . $item;             // solo se ejecutan scripts de misPhp
            }
        }

        if ($url !== null) {
            $enlaces[] = $url;
            echo '  <li><a href="' . htmlspecialchars($url) . '">'
               . htmlspecialchars($item) . "</a></li>\n";
        } else {
            echo '  <li>' . htmlspecialchars($item) . $sufijo . "</li>\n";
        }
    }
    echo "</ul>\n";
}

$enlaces = [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú de archivos</title>
</head>
<body>
<?php
listarDirectorio(dirname(__DIR__), 'public', $enlaces);                    // public
listarDirectorio(dirname(__DIR__, 2) . '/practica', 'practica', $enlaces); // raíz del proyecto/practica
listarDirectorio(__DIR__, 'misPhp', $enlaces);                             // public/misPhp
?>

<h2>Selecciona que archivo quieres ejecutar</h2>
<form method="post" action="/misPhp/ejecutarArchivo.php">
    <select name="orden">
        <?php foreach ($enlaces as $enlace): ?>
            <option value="<?= htmlspecialchars($enlace) ?>">'<?= htmlspecialchars($enlace) ?>'</option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Ejecutar</button>
</form>
</body>
</html>