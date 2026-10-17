@include('miPortal.partials.header')

<main>
    <section class="seccion-blanca">
        <div class="contenido-seccion">
            <h2>El equipo</h2>
            <p>
                Somos el Grupo 2 de Programación Web: tres estudiantes de 4º de Ingeniería
                en Tecnologías de la Telecomunicación (ULPGC) que desarrollamos PescaLocal
                Canarias, un portal para comprar pescado de proximidad.
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/Bryan.jpeg') }}" alt="Foto de Bryan" class="img-redonda">
                    <figcaption>Bryan</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/reinaldo.jpeg') }}" alt="Foto de Reinaldo" class="img-redonda">
                    <figcaption>Reinaldo</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/alberto.jpeg') }}" alt="Foto de Alberto" class="img-redonda">
                    <figcaption>Alberto</figcaption>
                </figure>
            </div>
            <br>
            <a href="{{ url('/elGrupo') }}" class="btn">Ver las páginas personales</a>
        </div>
    </section>
</main>

@include('miPortal.partials.footer')