<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PescaLocal Canarias - Grupo 2</title>
    <link rel="stylesheet" href="{{ asset('css/grupo2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/casos.css') }}">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="{{ url('/miPortal/home') }}">Home</a></li>
                <li><a href="{{ url('/miPortal/elEquipo') }}">El equipo</a></li>
                <li><a href="{{ url('/miPortal/acercaDe') }}">Acerca de</a></li>
                <li><a href="{{ route('facturas.index') }}">Facturas</a></li>
                <li><a href="{{ route('catalogo.index') }}">Pescaderías</a></li>
                <li><a href="{{ route('compras.index') }}">Mis compras</a></li>
            </ul>
        </nav>
    </header>