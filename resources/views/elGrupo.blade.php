<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El equipo - Grupo 2</title>
    <link rel="stylesheet" href="/css/grupo2.css">
    <style>
        /* Estilos propios de la pagina del equipo, con la paleta del portal */
        .cabecera-equipo {
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }

        .cabecera-equipo p {
            color: #475569;
            font-size: 1.1rem;
        }

        .grid-equipo {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 2.5rem auto 0;
        }

        .tarjeta-miembro {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 6px solid #2b7a9e;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            padding: 2rem 1.5rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        /* Efecto visual al pasar el raton */
        .tarjeta-miembro:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
        }

        .tarjeta-miembro img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #ffffff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .tarjeta-miembro h3 {
            margin: 1rem 0 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .rol {
            display: inline-block;
            background: #e0f2fe;
            color: #0c4a6e;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.2rem 0.8rem;
            border-radius: 999px;
            margin-bottom: 0.8rem;
        }

        .tarjeta-miembro p {
            color: #475569;
            margin-bottom: 1.2rem;
        }
    </style>
</head>

<body>
    @include('partials.header')

    <section class="seccion-blanca">
        <div class="cabecera-equipo">
            <h2>Nuestro equipo</h2>
            <h3>Grupo 2 · PescaLocal Canarias</h3>
            <p>Miembros del equipo de desarrollo del portal de Programación Web.</p>
        </div>

        <div class="grid-equipo">
            <div class="tarjeta-miembro">
                <img src="/images/Bryan.jpeg" alt="Foto de Bryan">
                <h3>Bryan</h3>
                <span class="rol">Desarrollador del portal</span>
                <p>Estudiante de 4º de Ingeniería en Tecnologías de la Telecomunicación (ULPGC).</p>
                <a href="/paginaPersonal/Bryan" class="btn">Ver página →</a>
            </div>

            <div class="tarjeta-miembro">
                <img src="/images/reinaldo.jpeg" alt="Foto de Reinaldo">
                <h3>Reinaldo</h3>
                <span class="rol">Desarrollador del portal</span>
                <p>Estudiante de 4º de Ingeniería en Tecnologías de la Telecomunicación (ULPGC).</p>
                <a href="/paginaPersonal/Reinaldo" class="btn">Ver página →</a>
            </div>

            <div class="tarjeta-miembro">
                <img src="/images/alberto.jpeg" alt="Foto de Alberto">
                <h3>Alberto</h3>
                <span class="rol">Desarrollador del portal</span>
                <p>Estudiante de 4º de Ingeniería en Tecnologías de la Telecomunicación (ULPGC).</p>
                <a href="/paginaPersonal/Alberto" class="btn">Ver página →</a>
            </div>
        </div>
    </section>

    @include('partials.footer')
</body>

</html>