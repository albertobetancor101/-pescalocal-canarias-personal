<?php
$enlaces = [];

function listarDirectorio(string $ruta, string $nombre, array &$enlaces): void {
    echo "<h3>Contenido de la carpeta <i>$nombre</i>:</h3><ul>";
    foreach (scandir($ruta) as $item) {
        if ($item === '.' || $item === '..') continue;
        $dir = is_dir("$ruta/$item") ? ' (dir)' : '';
        $url = null;

        if ($nombre === 'public' && preg_match('/^(.+)Publico\.html$/', $item, $m)) {
            $url = '/' . $m[1];
        } elseif ($nombre === 'practica' && preg_match('/^(.+)Privado\.html$/', $item, $m)) {
            $url = '/paginaPersonal/' . $m[1];
        } elseif ($nombre === 'misPhp' && preg_match('/\.php$/', $item)) {
            $url = '/misPhp/' . $item;
        }

        if ($url !== null) {
            $enlaces[] = $url;
            echo '<li><a href="' . htmlspecialchars($url) . '">'
                 . htmlspecialchars($item) . '</a>' . $dir . '</li>';
        } else {
            echo '<li>' . htmlspecialchars($item) . $dir . '</li>';
        }
    }
    echo '</ul>';
}

listarDirectorio(dirname(__DIR__), 'public', $enlaces);
listarDirectorio(dirname(__DIR__, 2) . '/practica', 'practica', $enlaces);
listarDirectorio(__DIR__, 'misPhp', $enlaces);
?>

<form method="post" action="/misPhp/ejecutarArchivo.php">
    <select name="orden">
        <?php foreach ($enlaces as $enlace): ?>
            <option value="<?= htmlspecialchars($enlace) ?>">
                <?= htmlspecialchars($enlace) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Ejecutar</button>
</form>