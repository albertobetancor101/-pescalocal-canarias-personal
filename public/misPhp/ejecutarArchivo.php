<?php
if (isset($_POST['orden'])) {
    $orden = $_POST['orden'];

    // Validación: empieza por '/' y no contiene '..'
    if (str_starts_with($orden, '/') && !str_contains($orden, '..')) {
        $seguro = htmlspecialchars($orden);
        echo "La orden a ejecutar es <a href='$seguro'>$seguro</a>";
    } else {
        echo 'Orden no permitida.';
    }
} else {
    echo 'No existe ninguna orden a ejecutar.';
}