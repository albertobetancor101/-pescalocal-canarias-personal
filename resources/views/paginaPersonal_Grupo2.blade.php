<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $nombre }} - Página privada</title>
    <link rel="stylesheet" href="/css/grupo2.css">
</head>

<body>
    @include('partials.header', ['nombre' => $nombre])
    <main>
        {!! $contenido !!}
    </main>
    @include('partials.footer')
</body>

</html>
