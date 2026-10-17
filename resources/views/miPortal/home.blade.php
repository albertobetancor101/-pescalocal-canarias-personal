@include('miPortal.partials.header')

<main>
    <!-- 1. HERO / PORTADA -->
    <section id="hero">
        <div class="contenido-seccion grid-hero">
            <div class="texto-hero">
                <h1>PescaLocal Canarias</h1>
                <p class="subtitulo">Del mar a tu mesa, sin intermediarios: pescado fresco de tu barrio, con el barco que lo trajo.</p>
                <a href="#solucion" class="btn">Descubre más</a>
            </div>
            <div class="imagen-hero">
                <img src="{{ asset('images/pescalocal-movil.jpeg') }}"
                     alt="Lotes de pescado del día en la app PescaLocal Canarias"
                     class="img-hero-movil">
            </div>
        </div>
    </section>

    <!-- 2. EL PROBLEMA (Fondo Fijo en CSS) -->
    <section id="problema">
        <div class="contenido-seccion tarj-translucida">
            <h2>El problema</h2>
            <p>
                El pescado que llega a los hogares suele pasar por varios intermediarios,
                y quien lo compra no sabe de qué barco viene ni si se ha mantenido en frío
                durante todo el recorrido. A la vez, los pescadores locales y las
                pescaderías de barrio tienen difícil dar a conocer su producto del día,
                y el pescado fresco que no se vende a tiempo puede acabar desperdiciándose.
            </p>
        </div>
    </section>

    <!-- 3. LA SOLUCIÓN (Fondo Scroll en CSS) -->
    <section id="solucion">
        <div class="contenido-seccion tarj-translucida">
            <h2>La solución</h2>
            <p>
                PescaLocal Canarias conecta a las pescaderías de tu barrio con los hogares.
                Cada pescadería publica el pescado que acaba de llegar, indicando la
                especie, el precio por kilo, la fecha de captura y el barco o cofradía que
                lo trajo. Tú ves los lotes del día, con los de tu código postal primero,
                los reservas por kilos y los recoges hoy mismo enseñando un código.
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/pescado-fresco.jpeg') }}"
                         alt="Lote de pescado fresco publicado por una pescadería"
                         class="img-redonda">
                    <figcaption>Lotes del día — con el barco que los trajo</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/reserva-codigo.jpeg') }}"
                         alt="Pantalla de reserva con el código de recogida"
                         class="img-redonda">
                    <figcaption>Reserva por kilos — recoge con tu código</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 4. CADENA DE FRÍO -->
    <section id="electrodomesticos">
        <div class="contenido-seccion">
            <h2>Cadena de frío bajo control</h2>
            <p>
                Los sensores IoT instalados en la cámara de frío de cada pescadería envían
                la temperatura al portal, que guarda el histórico de lecturas. Si la
                temperatura supera el límite, los hogares ven un aviso y las reservas de
                esa pescadería se pausan hasta que la cámara recupere el frío.
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/camara-frio.jpeg') }}"
                         alt="Cámara de frío de una pescadería con sensor de temperatura"
                         class="img-tarjeta">
                    <figcaption>Sensor en la cámara de frío — temperatura en tiempo real</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 5. CONSUMO RESPONSABLE (ODS 12) -->
    <section id="consumo-responsable">
        <div class="contenido-seccion">
            <h2>Consumo responsable</h2>
            <p>
                Comprar pescado de proximidad apoya a los pescadores de las islas, reduce
                intermediarios y transporte, y evita que el producto fresco se desperdicie
                al reservar solo los kilos que necesitas. Todo ello está alineado con el
                Objetivo de Desarrollo Sostenible 12 (Producción y Consumo Responsables).
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/puerto.jpeg') }}"
                         alt="Barcos de pesca en un puerto de Canarias"
                         class="img-redonda">
                    <figcaption>ODS 12: Producción y Consumo Responsables</figcaption>
                </figure>
            </div>
            <br>
            <a href="#hero" class="btn">Volver arriba</a>
        </div>
    </section>
</main>

@include('miPortal.partials.footer')