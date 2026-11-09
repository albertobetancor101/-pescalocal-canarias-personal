<?php
if (isset($_POST['orden'])) {
    $orden = $_POST['orden'];
    if (str_ends_with($orden, '.html')
        || str_starts_with($orden, '/paginaPersonal/')
        || (str_starts_with($orden, '/misPhp/') && str_ends_with($orden, '.php'))) {
        echo "La orden a ejecutar es <a href='http://pweb26.test$orden'>$orden</a>";
    } else {
        echo "No existe ninguna orden a ejecutar";
    }
} else {
    echo "No existe ninguna orden a ejecutar";
}