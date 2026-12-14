<?php
// ========================================
// BANGTANVERSE - CURIOSIDADES
// ========================================

// Cargar configuración general
require_once __DIR__ . '/config/config.php';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Descubre curiosidades sobre BTS, su música, integrantes, proyectos, reconocimientos y conexión con ARMY."
    >

    <title>Curiosidades | <?= escaparHTML(NOMBRE_PROYECTO) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- ================================= -->
    <!-- ENCABEZADO                        -->
    <!-- ================================= -->

    <header class="header">

        <div class="logo">

            <h1><?= escaparHTML(NOMBRE_PROYECTO) ?></h1>

            <p>THE BTS DIGITAL ENCYCLOPEDIA</p>

        </div>

    </header>


    <!-- ================================= -->
    <!-- CONTENEDOR PRINCIPAL              -->
    <!-- ================================= -->

    <div class="main-container">


        <!-- MENÚ LATERAL -->

        <aside class="sidebar">

            <h2>Explorar</h2>

            <nav aria-label="Navegación principal">

                <a href="index.php">Inicio</a>

                <a href="historia.php">Historia</a>

                <a href="catalogo.php">Catálogo</a>

                <a href="fichas.php">Fichas informativas</a>

                <a href="linea-tiempo.php">Línea del tiempo</a>

                <a href="galeria.php">Galería multimedia</a>

                <a href="curiosidades.php" class="active" aria-current="page">
                    Curiosidades
                </a>

                <a href="acerca.php">Acerca de</a>

            </nav>

        </aside>


        <!-- ================================= -->
        <!-- CONTENIDO PRINCIPAL               -->
        <!-- ================================= -->

        <main class="content">


            <!-- ================================= -->
            <!-- PRESENTACIÓN                      -->
            <!-- ================================= -->

            <section class="curiosidades-portada">

                <div class="curiosidades-portada-texto">

                    <span class="curiosidades-etiqueta">
                        DID YOU KNOW?
                    </span>

                    <h2>Pequeños detalles, grandes historias</h2>

                    <p>
                        BTS está lleno de detalles, referencias y momentos
                        que forman parte de su identidad. En esta sección
                        descubrirás datos interesantes sobre su música,
                        trayectoria, proyectos y conexión con ARMY.
                    </p>

                </div>


                <div class="curiosidades-portada-decoracion">

                    <span>✦</span>

                    <strong>7</strong>

                    <span>♡</span>

                    <p>ONE TEAM, ONE STORY</p>

                </div>

            </section>


            <!-- ================================= -->
            <!-- INTRODUCCIÓN                      -->
            <!-- ================================= -->

            <section class="curiosidades-introduccion">

                <span class="curiosidades-etiqueta">
                    EXPLORE BTS
                </span>

                <h2>Descubre algo nuevo</h2>

                <p>
                    Desde el significado de sus canciones hasta los detalles
                    de sus proyectos, cada curiosidad permite conocer un poco
                    más el universo de BTS.
                </p>

            </section>


            <!-- ================================= -->
            <!-- TARJETAS DE CURIOSIDADES          -->
            <!-- ================================= -->

            <section class="curiosidades-grid">


                <!-- CURIOSIDAD 1 -->

                <article class="curiosidad-card">

                    <span class="curiosidad-numero">01</span>

                    <div class="curiosidad-icono">♫</div>

                    <span class="curiosidad-categoria">
                        MÚSICA
                    </span>

                    <h3>Una identidad musical en evolución</h3>

                    <p>
                        BTS ha explorado diferentes estilos musicales
                        a lo largo de su trayectoria, incorporando
                        elementos de hip-hop, pop, R&B, rock y música
                        electrónica.
                    </p>

                    <button
                        class="curiosidad-boton"
                        data-curiosidad="1"
                        type="button"
                    >
                        Leer más <span>→</span>
                    </button>

                </article>


                <!-- CURIOSIDAD 2 -->

                <article class="curiosidad-card">

                    <span class="curiosidad-numero">02</span>

                    <div class="curiosidad-icono">✎</div>

                    <span class="curiosidad-categoria">
                        COMPOSICIÓN
                    </span>

                    <h3>Participación en su propia música</h3>

                    <p>
                        Los integrantes han participado en distintos
                        procesos creativos de sus canciones, incluyendo
                        composición, escritura de letras y producción.
                    </p>

                    <button
                        class="curiosidad-boton"
                        data-curiosidad="2"
                        type="button"
                    >
                        Leer más <span>→</span>
                    </button>

                </article>


                <!-- CURIOSIDAD 3 -->

                <article class="curiosidad-card">

                    <span class="curiosidad-numero">03</span>

                    <div class="curiosidad-icono">♡</div>

                    <span class="curiosidad-categoria">
                        ARMY
                    </span>

                    <h3>Una conexión especial con sus fans</h3>

                    <p>
                        El nombre ARMY corresponde a Adorable
                        Representative M.C. for Youth. Es el nombre
                        oficial del fandom de BTS.
                    </p>

                    <button
                        class="curiosidad-boton"
                        data-curiosidad="3"
                        type="button"
                    >
                        Leer más <span>→</span>
                    </button>

                </article>


                <!-- CURIOSIDAD 4 -->

                <article class="curiosidad-card">

                    <span class="curiosidad-numero">04</span>

                    <div class="curiosidad-icono">🌍</div>

                    <span class="curiosidad-categoria">
                        RECONOCIMIENTOS
                    </span>

                    <h3>Presencia internacional</h3>

                    <p>
                        BTS ha llevado su música a escenarios
                        internacionales y ha recibido reconocimientos
                        en distintas ceremonias musicales.
                    </p>

                    <button
                        class="curiosidad-boton"
                        data-curiosidad="4"
                        type="button"
                    >
                        Leer más <span>→</span>
                    </button>

                </article>


                <!-- CURIOSIDAD 5 -->

                <article class="curiosidad-card">

                    <span class="curiosidad-numero">05</span>

                    <div class="curiosidad-icono">🎬</div>

                    <span class="curiosidad-categoria">
                        CONTENIDO
                    </span>

                    <h3>Más allá de los escenarios</h3>

                    <p>
                        El grupo también ha desarrollado contenido
                        audiovisual, programas, documentales y
                        proyectos que permiten conocer diferentes
                        aspectos de su trayectoria.
                    </p>

                    <button
                        class="curiosidad-boton"
                        data-curiosidad="5"
                        type="button"
                    >
                        Leer más <span>→</span>
                    </button>

                </article>


                <!-- CURIOSIDAD 6 -->

                <article class="curiosidad-card">

                    <span class="curiosidad-numero">06</span>

                    <div class="curiosidad-icono">✦</div>

                    <span class="curiosidad-categoria">
                        IDENTIDAD
                    </span>

                    <h3>El significado de BTS</h3>

                    <p>
                        BTS es la abreviatura de Bangtan Sonyeondan,
                        expresión coreana que se traduce como
                        Boy Scouts a prueba de balas.
                    </p>

                    <button
                        class="curiosidad-boton"
                        data-curiosidad="6"
                        type="button"
                    >
                        Leer más <span>→</span>
                    </button>

                </article>

            </section>


            <!-- ================================= -->
            <!-- VENTANA DE INFORMACIÓN            -->
            <!-- ================================= -->

            <div
                class="curiosidad-modal"
                id="curiosidad-modal"
                role="dialog"
                aria-modal="true"
                aria-labelledby="modal-titulo"
                aria-hidden="true"
            >

                <div class="curiosidad-modal-contenido">

                    <button
                        class="curiosidad-modal-cerrar"
                        id="curiosidad-cerrar"
                        type="button"
                        aria-label="Cerrar ventana"
                    >

                        &times;

                    </button>


                    <span
                        class="curiosidades-etiqueta"
                        id="modal-categoria"
                    >
                        CURIOSIDAD
                    </span>


                    <h2 id="modal-titulo"></h2>


                    <div class="curiosidad-modal-linea"></div>


                    <p id="modal-texto"></p>


                    <div class="curiosidad-modal-pie">

                        <span>♡</span>

                        <p>
                            BANGTANVERSE · THE BTS DIGITAL ENCYCLOPEDIA
                        </p>

                    </div>

                </div>

            </div>


            <!-- ================================= -->
            <!-- MENSAJE FINAL                     -->
            <!-- ================================= -->

            <section class="curiosidades-cierre">

                <span>♡</span>

                <h2>There is always more to discover</h2>

                <p>
                    Cada canción, proyecto y recuerdo guarda una
                    historia que vale la pena conocer.
                </p>

            </section>

        </main>

    </div>


    <!-- ================================= -->
    <!-- PIE DE PÁGINA                     -->
    <!-- ================================= -->

    <footer class="footer">

        <p>
            <?= escaparHTML(NOMBRE_PROYECTO) ?>
            © <?= date("Y") ?> |
            Enciclopedia digital de BTS
        </p>

    </footer>


    <!-- ================================= -->
    <!-- JAVASCRIPT                        -->
    <!-- ================================= -->

    <script>

    document.addEventListener("DOMContentLoaded", () => {


        // ========================================
        // INFORMACIÓN DE LAS CURIOSIDADES
        // ========================================

        const curiosidades = {

            1: {
                categoria: "MÚSICA",

                titulo: "Una identidad musical en evolución",

                texto: `La música de BTS ha experimentado una evolución constante desde su debut en 2013.

A lo largo de su trayectoria, el grupo ha explorado géneros como el hip-hop, pop, R&B, rock y música electrónica.

Cada etapa musical ha presentado diferentes conceptos, sonidos y formas de expresión. Esta variedad les ha permitido construir una identidad artística que continúa desarrollándose.

Sus álbumes también suelen abordar temas como el crecimiento personal, los sueños, la identidad y las emociones.`
            },


            2: {
                categoria: "COMPOSICIÓN",

                titulo: "Participación en su propia música",

                texto: `Los integrantes de BTS han participado activamente en distintos procesos creativos de su música.

RM, SUGA y j-hope han destacado especialmente por su trabajo en composición, escritura de letras y producción musical.

Jin, Jimin, V y Jung Kook también han participado en la creación de canciones y proyectos individuales.

Esta participación permite que muchas de sus canciones incorporen experiencias, ideas y perspectivas de los propios integrantes.`
            },


            3: {
                categoria: "ARMY",

                titulo: "Una conexión especial con sus fans",

                texto: `ARMY es el nombre oficial del fandom de BTS y corresponde a las palabras Adorable Representative M.C. for Youth.

El nombre fue anunciado en 2013 y representa la relación entre el grupo y las personas que acompañan su trayectoria.

BTS y ARMY han construido una comunidad internacional que comparte música, proyectos, actividades y experiencias.

El vínculo con sus seguidores se ha convertido en una parte importante de la identidad del grupo.`
            },


            4: {
                categoria: "RECONOCIMIENTOS",

                titulo: "Presencia internacional",

                texto: `BTS ha alcanzado una importante presencia en la industria musical internacional.

Su trayectoria incluye presentaciones en distintos países, participaciones en ceremonias internacionales y reconocimientos en importantes listas musicales.

El grupo también ha participado en iniciativas y discursos relacionados con temas sociales y culturales.

Su música ha llegado a públicos de diferentes idiomas y regiones del mundo.`
            },


            5: {
                categoria: "CONTENIDO",

                titulo: "Más allá de los escenarios",

                texto: `El universo de BTS no se limita a sus álbumes y conciertos.

A lo largo de los años, el grupo ha publicado programas, documentales, contenido detrás de cámaras y proyectos audiovisuales.

Entre sus contenidos más conocidos se encuentra RUN BTS!, un programa de entretenimiento en el que los integrantes participan en juegos, retos y diferentes actividades.

Estos proyectos permiten conocer otras facetas de sus personalidades y de su convivencia como grupo.`
            },


            6: {
                categoria: "IDENTIDAD",

                titulo: "El significado de BTS",

                texto: `BTS es la abreviatura de Bangtan Sonyeondan, expresión coreana que se traduce como Boy Scouts a prueba de balas.

En 2017, el grupo presentó también la interpretación internacional Beyond the Scene como parte de su identidad de marca.

Su nombre original representa la idea de enfrentar las críticas y los prejuicios que afectan a los jóvenes.

Con el paso del tiempo, BTS ha construido una identidad que conecta su nombre, su música y los mensajes que transmite.`
            }

        };


        // ========================================
        // ELEMENTOS DEL MODAL
        // ========================================

        const modal = document.getElementById("curiosidad-modal");

        const cerrar = document.getElementById("curiosidad-cerrar");

        const categoria = document.getElementById("modal-categoria");

        const titulo = document.getElementById("modal-titulo");

        const texto = document.getElementById("modal-texto");

        const botones = document.querySelectorAll(".curiosidad-boton");

        // Guardar el botón que abrió el modal
        let botonAnterior = null;


        // ========================================
        // ABRIR VENTANA
        // ========================================

        function abrirModal(id, boton) {

            const informacion = curiosidades[id];

            if (!informacion) {
                return;
            }

            botonAnterior = boton;

            categoria.textContent = informacion.categoria;

            titulo.textContent = informacion.titulo;

            texto.textContent = informacion.texto;

            modal.classList.add("activo");

            modal.setAttribute("aria-hidden", "false");

            document.body.style.overflow = "hidden";

            cerrar.focus();

        }


        // ========================================
        // EVENTOS DE LOS BOTONES
        // ========================================

        botones.forEach(boton => {

            boton.addEventListener("click", () => {

                const id = boton.dataset.curiosidad;

                abrirModal(id, boton);

            });

        });


        // ========================================
        // CERRAR VENTANA
        // ========================================

        function cerrarModal() {

            modal.classList.remove("activo");

            modal.setAttribute("aria-hidden", "true");

            document.body.style.overflow = "";


            // Regresar el enfoque al botón anterior

            if (botonAnterior) {

                botonAnterior.focus();

                botonAnterior = null;

            }

        }


        cerrar.addEventListener("click", cerrarModal);


        // ========================================
        // CERRAR AL HACER CLIC FUERA
        // ========================================

        modal.addEventListener("click", (evento) => {

            if (evento.target === modal) {

                cerrarModal();

            }

        });


        // ========================================
        // CERRAR CON LA TECLA ESCAPE
        // ========================================

        document.addEventListener("keydown", (evento) => {

            if (
                evento.key === "Escape" &&
                modal.classList.contains("activo")
            ) {

                cerrarModal();

            }

        });

    });

    </script>

</body>

</html>