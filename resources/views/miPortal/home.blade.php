@include('miPortal.partials.header')

<main>
    <!-- 1. HERO / PORTADA -->
<section id="hero">
    <div class="contenido-seccion grid-hero">
        <div class="texto-hero">
            <h1>AquaAlert</h1>
            <p class="subtitulo">Protege tu salud y tu hogar: conoce lo que hay en tu agua.</p>
            <a href="#solucion" class="btn">Descubre más</a>
        </div>
        <div class="imagen-hero">
            <img src="{{ asset('images/aqualert.jpeg') }}" 
                    alt="Alerta de calidad de agua en la app AquaAlert" 
                    class="img-hero-movil">
        </div>
    </div>
</section>

    <!-- 2. EL PROBLEMA (Fondo Fijo en CSS) -->
    <section id="problema">
        <div class="contenido-seccion tarj-translucida">
            <h2>El problema</h2>
            <p>
                El agua doméstica puede contener impurezas invisibles cloro, sodio,
                metales pesados que afectan a la salud a largo plazo. Además, en
                Canarias el agua dura y la cal son un problema muy extendido que
                deteriora tuberías y electrodomésticos.
            </p>
        </div>
    </section>

    <!-- 3. LA SOLUCIÓN (Fondo Scroll en CSS) -->
    <section id="solucion">
        <div class="contenido-seccion tarj-translucida">
            <h2>La solución</h2>
            <p>
                Sensores IoT instalados en distintos puntos del hogar monitorizan de
                forma continua la calidad del agua. Cuando se detecta un riesgo —ya
                sea para la salud o para la instalación de la vivienda— AquaAlert
                genera una alerta y recomienda el producto o vendedor más adecuado y
                cercano para resolverlo.
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/sensor grifo.jpeg') }}" 
                         alt="Sensor AquaAlert instalado en el grifo de la cocina" 
                         class="img-redonda">
                    <figcaption>Sensor en el grifo — agua de consumo</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/sensor ducha.jpeg') }}" 
                         alt="Sensor AquaAlert instalado en la ducha" 
                         class="img-redonda">
                    <figcaption>Sensor en la ducha — exposición directa</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 4. PROTECCIÓN DE ELECTRODOMÉSTICOS -->
    <section id="electrodomesticos">
        <div class="contenido-seccion">
            <h2>Protege también tus electrodomésticos</h2>
            <p>
                La cal no solo afecta a la salud y a las tuberías: reduce la vida útil
                de lavadoras, lavavajillas y calentadores. AquaAlert también recomienda
                filtros anti-cal específicos cuando detecta niveles de dureza elevados
                y sostenidos en el tiempo.
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/electro.jpeg') }}" 
                         alt="Instalación de hogar protegida de termo, lavadora y lavavajillas" 
                         class="img-tarjeta">
                    <figcaption>Protección integral en electrodomésticos del hogar</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 5. CONSUMO RESPONSABLE (ODS 12) -->
    <section id="consumo-responsable">
        <div class="contenido-seccion">
            <h2>Consumo responsable</h2>
            <p>
                En lugar de comprar un purificador o cambiar tuberías "por si acaso",
                el usuario actúa solo cuando los datos confirman que es necesario:
                ahorro de recursos, dinero, y alineación con el Objetivo de Desarrollo
                Sostenible 12 (Producción y Consumo Responsables).
            </p>
            <div class="galeria-sensores">
                <figure>
                    <img src="{{ asset('images/eco.jpeg') }}" 
                         alt="Gota de agua cayendo sobre un estanque, símbolo de sostenibilidad" 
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