<?php
// ========================================
// BANGTANVERSE - ACERCA DE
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
        content="Conoce BANGTANVERSE, una enciclopedia digital dedicada a BTS, sus objetivos, secciones y tecnologías de desarrollo."
    >

    <title>Acerca de | <?= escaparHTML(NOMBRE_PROYECTO) ?></title>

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

                <a href="curiosidades.php">Curiosidades</a>

                <a href="acerca.php" class="active" aria-current="page">
                    Acerca de
                </a>

            </nav>

        </aside>


        <!-- ================================= -->
        <!-- CONTENIDO PRINCIPAL               -->
        <!-- ================================= -->

        <main class="content">


            <!-- ================================= -->
            <!-- PRESENTACIÓN DEL PROYECTO         -->
            <!-- ================================= -->

            <section class="acerca-portada">

                <div class="acerca-portada-texto">

                    <span class="acerca-etiqueta">
                        THE BTS DIGITAL ENCYCLOPEDIA
                    </span>

                    <h2>Un universo dedicado a BTS</h2>

                    <p>
                        BANGTANVERSE es una enciclopedia digital dedicada
                        a recopilar, organizar y presentar información
                        sobre BTS, su trayectoria musical, sus integrantes,
                        sus álbumes y los diferentes momentos que forman
                        parte de su historia.
                    </p>

                    <p>
                        Su propósito es ofrecer un espacio digital donde
                        los visitantes puedan explorar información de
                        manera organizada, visual e interactiva.
                    </p>

                </div>


                <div class="acerca-portada-decoracion">

                    <span>♡</span>

                    <strong>BTS</strong>

                    <span>✦</span>

                    <p>SEVEN MEMBERS, ONE UNIVERSE</p>

                </div>

            </section>


            <!-- ================================= -->
            <!-- PROPÓSITO DEL PROYECTO            -->
            <!-- ================================= -->

            <section class="acerca-seccion">

                <div class="acerca-titulo">

                    <span class="acerca-etiqueta">
                        OUR PURPOSE
                    </span>

                    <h2>¿Por qué BANGTANVERSE?</h2>

                </div>


                <div class="acerca-proposito">

                    <div class="acerca-proposito-icono">
                        ✧
                    </div>


                    <div>

                        <h3>Un espacio para descubrir y conocer</h3>

                        <p>
                            El proyecto surge del interés por crear
                            una plataforma temática que reúna información
                            relacionada con BTS en un solo lugar.

                            A través de diferentes secciones, se busca
                            facilitar la consulta de datos sobre el grupo,
                            presentar su evolución artística y destacar
                            los elementos que forman parte de su identidad.
                        </p>

                    </div>

                </div>

            </section>


            <!-- ================================= -->
            <!-- OBJETIVOS                         -->
            <!-- ================================= -->

            <section class="acerca-seccion">

                <div class="acerca-titulo">

                    <span class="acerca-etiqueta">
                        OUR GOALS
                    </span>

                    <h2>Objetivos del proyecto</h2>

                    <p>
                        Los principales propósitos que orientan
                        el desarrollo de BANGTANVERSE.
                    </p>

                </div>


                <div class="acerca-objetivos-grid">


                    <article class="acerca-objetivo-card">

                        <span>01</span>

                        <h3>Organizar información</h3>

                        <p>
                            Reunir información sobre BTS en diferentes
                            apartados para facilitar su consulta.
                        </p>

                    </article>


                    <article class="acerca-objetivo-card">

                        <span>02</span>

                        <h3>Preservar su trayectoria</h3>

                        <p>
                            Presentar acontecimientos, lanzamientos
                            y etapas importantes de su historia musical.
                        </p>

                    </article>


                    <article class="acerca-objetivo-card">

                        <span>03</span>

                        <h3>Facilitar la exploración</h3>

                        <p>
                            Ofrecer una navegación sencilla mediante
                            secciones y elementos interactivos.
                        </p>

                    </article>


                    <article class="acerca-objetivo-card">

                        <span>04</span>

                        <h3>Crear una experiencia visual</h3>

                        <p>
                            Complementar la información con recursos
                            gráficos y una presentación organizada.
                        </p>

                    </article>

                </div>

            </section>


            <!-- ================================= -->
            <!-- SECCIONES DEL SITIO               -->
            <!-- ================================= -->

            <section class="acerca-seccion">

                <div class="acerca-titulo">

                    <span class="acerca-etiqueta">
                        EXPLORE THE UNIVERSE
                    </span>

                    <h2>¿Qué puedes encontrar?</h2>

                    <p>
                        BANGTANVERSE está organizado en diferentes
                        secciones para explorar distintos aspectos
                        de BTS.
                    </p>

                </div>


                <div class="acerca-secciones-lista">


                    <div class="acerca-seccion-item">

                        <span>01</span>

                        <div>

                            <h3>Inicio</h3>

                            <p>Presentación general de la enciclopedia.</p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>02</span>

                        <div>

                            <h3>Historia</h3>

                            <p>Recorrido por la trayectoria de BTS.</p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>03</span>

                        <div>

                            <h3>Catálogo</h3>

                            <p>Consulta de integrantes y álbumes.</p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>04</span>

                        <div>

                            <h3>Fichas informativas</h3>

                            <p>Información temática sobre el universo BTS.</p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>05</span>

                        <div>

                            <h3>Línea del tiempo</h3>

                            <p>
                                Acontecimientos importantes organizados
                                cronológicamente.
                            </p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>06</span>

                        <div>

                            <h3>Galería multimedia</h3>

                            <p>
                                Colección visual de fotografías y
                                presentaciones.
                            </p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>07</span>

                        <div>

                            <h3>Curiosidades</h3>

                            <p>Datos interesantes y detalles sobre BTS.</p>

                        </div>

                    </div>


                    <div class="acerca-seccion-item">

                        <span>08</span>

                        <div>

                            <h3>Acerca de</h3>

                            <p>
                                Información sobre el propósito y
                                desarrollo del proyecto.
                            </p>

                        </div>

                    </div>

                </div>

            </section>


            <!-- ================================= -->
            <!-- TECNOLOGÍAS                       -->
            <!-- ================================= -->

            <section class="acerca-seccion">

                <div class="acerca-titulo">

                    <span class="acerca-etiqueta">
                        DEVELOPMENT
                    </span>

                    <h2>Tecnologías utilizadas</h2>

                    <p>
                        Herramientas y tecnologías empleadas
                        en el desarrollo de la plataforma.
                    </p>

                </div>


                <div class="acerca-tecnologias-grid">


                    <article class="acerca-tecnologia-card">

                        <strong>HTML5</strong>

                        <p>
                            Estructura y organización del contenido
                            de las páginas.
                        </p>

                    </article>


                    <article class="acerca-tecnologia-card">

                        <strong>CSS3</strong>

                        <p>
                            Diseño visual, estilos, distribución
                            y adaptación de la interfaz.
                        </p>

                    </article>


                    <article class="acerca-tecnologia-card">

                        <strong>JavaScript</strong>

                        <p>
                            Interactividad y manipulación dinámica
                            de los elementos de la página.
                        </p>

                    </article>


                    <article class="acerca-tecnologia-card">

                        <strong>PHP</strong>

                        <p>
                            Integración y procesamiento de las
                            páginas del proyecto en el servidor.
                        </p>

                    </article>


                    <article class="acerca-tecnologia-card">

                        <strong>XML</strong>

                        <p>
                            Organización y almacenamiento estructurado
                            de la información del catálogo.
                        </p>

                    </article>


                    <article class="acerca-tecnologia-card">

                        <strong>DTD</strong>

                        <p>
                            Definición de la estructura y validación
                            del documento XML.
                        </p>

                    </article>

                </div>

            </section>


            <!-- ================================= -->
            <!-- CRÉDITOS                          -->
            <!-- ================================= -->

            <section class="acerca-creditos">

                <span class="acerca-creditos-icono">♡</span>

                <span class="acerca-etiqueta">
                    SPECIAL THANKS
                </span>

                <h2>Una historia que continúa</h2>

                <p>
                    BANGTANVERSE es un proyecto temático inspirado
                    en la trayectoria artística de BTS y en la
                    conexión que han construido con ARMY.
                </p>

                <p>
                    Este espacio busca reconocer su música,
                    creatividad y evolución a través de una
                    experiencia digital dedicada a su universo.
                </p>


                <div class="acerca-creditos-final">

                    <strong>방탄소년단</strong>

                    <span>SEVEN TOGETHER, FOREVER</span>

                </div>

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

</body>

</html>