<?php
/**
 * ejecutarArchivo.php
 * Práctica 3 - Bloque 1.4. Recibe por POST la orden elegida en menuArchivos.php
 * y muestra el enlace para ejecutarla. Solo acepta las órdenes que genera el menú.
 * Grupo 2 - PescaLocal Canarias
 */

/**
 * Comprueba que la orden es una de las que ofrece menuArchivos.php
 * y que el archivo al que corresponde existe.
 */
function ordenPermitida(string $orden): bool
{
    $dirPublic   = dirname(__DIR__);                  // public
    $dirPractica = dirname(__DIR__, 2) . '/practica'; // raíz del proyecto/practica

    // /Nombre -> public/NombrePublico.html
    if (preg_match('#^/([A-Za-z]+)$#', $orden, $m)) {
        return is_file("$dirPublic/{$m[1]}Publico.html");
    }
    // /paginaPersonal/Nombre -> practica/NombrePrivado.html
    if (preg_match('#^/paginaPersonal/([A-Za-z]+)$#', $orden, $m)) {
        return is_file("$dirPractica/{$m[1]}Privado.html");
    }
    // /misPhp/script.php -> solo scripts del directorio misPhp
    if (preg_match('#^/misPhp/([A-Za-z0-9_]+\.php)$#', $orden, $m)) {
        return is_file(__DIR__ . '/' . $m[1]);
    }
    return false;
}

$orden = $_POST['orden'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejecutar archivo</title>
</head>
<body>
<?php if (is_string($orden) && ordenPermitida($orden)): ?>
    <?php $seguro = htmlspecialchars($orden); ?>
    <p>La orden a ejecutar es <a href="<?= $seguro ?>"><?= $seguro ?></a></p>
<?php else: ?>
    <p>No existe ninguna orden a ejecutar</p>
<?php endif; ?>
</body>
</html>