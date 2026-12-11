<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PescaLocal Canarias - Grupo 2</title>
    <link rel="stylesheet" href="{{ asset('css/grupo2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/casos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/p4.css') }}">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="{{ url('/miPortal/home') }}">Home</a></li>
                <li><a href="{{ url('/miPortal/elEquipo') }}">El equipo</a></li>
                <li><a href="{{ url('/miPortal/acercaDe') }}">Acerca de</a></li>
                <li><a href="{{ route('catalogo.index') }}">Pescaderías</a></li>

                {{-- Sin sesión: acceso y registro --}}
                @guest
                    <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
                    <li><a href="{{ route('registro') }}">Registrarse</a></li>
                @endguest

                {{-- Con sesión: entradas según el rol del usuario --}}
                @auth
                    @if (auth()->user()->rol == 'productor')
                        <li><a href="{{ route('facturas.index') }}">Facturas</a></li>
                        <li><a href="{{ route('productos.index') }}">Mis productos</a></li>
                    @elseif (auth()->user()->rol == 'pescaderia')
                        <li><a href="{{ route('ventas.create') }}">Nueva venta</a></li>
                        <li><a href="{{ route('ventas.index') }}">Mis ventas</a></li>
                        <li><a href="{{ route('recibidas.index') }}">Facturas recibidas</a></li>
                    @else
                        <li><a href="{{ route('compras.index') }}">Mis compras</a></li>
                        <li><a href="{{ route('carrito.index') }}">Carrito</a></li>
                    @endif
                    <li><a href="{{ route('muro.index') }}">Muro</a></li>
                    <li class="sesion">{{ auth()->user()->name }} ({{ auth()->user()->rol }})</li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-salir">Cerrar sesión</button>
                        </form>
                    </li>
                @endauth

                <li class="desplegable">
                    <a href="#">Práctica4</a>
                    <ul class="submenu">
                        <li><a href="{{ route('practica4.basico_rh') }}">Básico RH</a></li>
                        <li><a href="{{ route('practica4.sensores_rh') }}">Sensores RH</a></li>
                        <li><a href="{{ route('practica4.graficos_rh') }}">Gráficos RH</a></li>
                        <li><a href="{{ route('practica4.basico_ab') }}">Básico AB</a></li>
                        <li><a href="{{ route('practica4.sensores_ab') }}">Sensores AB</a></li>
                        <li><a href="{{ route('practica4.graficos_ab') }}">Gráficos AB</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>