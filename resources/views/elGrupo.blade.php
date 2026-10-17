<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupo 2</title>
    <link rel="stylesheet" href="/css/grupo2.css">
    <style>
        /* Solo lo necesario para la cuadrícula de tarjetas, reutilizando
           colores y sombras ya definidas en grupo2.css (negro/blanco/sombra dura) */
        .grid-equipo {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 40px;
            max-width: 1000px;
            margin: 40px auto 0;
        }

        .tarjeta-miembro {
            border: 4px solid #000000;
            background: #ffffff;
            box-shadow: 12px 12px 0px #000000;
            padding: 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .tarjeta-miembro h3 {
            margin: 15px 0 6px;
            text-transform: uppercase;
        }

        .tarjeta-miembro p {
            color: #444444;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    @include('partials.header')

    <section class="seccion-blanca">
        <div class="contenedor-bryan">
            <h2>Nuestro equipo</h2>
            <h3 style="font-weight: 400; text-transform: none; font-size: 1.1em; color: #555;">Grupo 2</h3>
            <p style="margin-top: 20px;">Miembros del equipo de desarrollo del portal de Programación Web:</p>
        </div>

        <div class="grid-equipo">
            <div class="tarjeta-miembro">
                <img src="/images/Bryan.jpeg" alt="Bryan" class="img-cuadrada" style="width: 140px; height: 140px;">
                <h3>Bryan</h3>
                <p>Desarrollador del portal.</p>
                <a href="/paginaPersonal/Bryan" class="btn">Ver página →</a>
            </div>

            <div class="tarjeta-miembro">
                <img src="/images/reinaldo.jpeg" alt="Reinaldo" class="img-cuadrada" style="width: 140px; height: 140px;">
                <h3>Reinaldo</h3>
                <p>Desarrollador del portal.</p>
                <a href="/paginaPersonal/Reinaldo" class="btn">Ver página →</a>
            </div>

            <div class="tarjeta-miembro">
                <img src="/images/alberto.jpeg" alt="Alberto" class="img-cuadrada" style="width: 140px; height: 140px;">
                <h3>Alberto</h3>
                <p>Desarrollador del portal.</p>
                <a href="/paginaPersonal/Alberto" class="btn">Ver página →</a>
            </div>
        </div>
    </section>

    @include('partials.footer')
</body>

</html>