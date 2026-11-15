{{-- Plantilla común de los casos de uso: cabecera, mensajes, contenido de cada vista y pie --}}
@include('miPortal.partials.header')

<main class="caso">
    @include('miPortal.partials.mensajes')

    @yield('contenido')
</main>

@include('miPortal.partials.footer')
