<?php
// ========================================
// BANGTANVERSE - GALERÍA MULTIMEDIA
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
        content="Explora la galería multimedia de BANGTANVERSE: fotografías grupales, integrantes, álbumes y presentaciones de BTS."
    >

    <title>Galería multimedia | <?= escaparHTML(NOMBRE_PROYECTO) ?></title>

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

                <a href="galeria.php" class="active" aria-current="page">
                    Galería multimedia
                </a>

                <a href="curiosidades.php">Curiosidades</a>

                <a href="acerca.php">Acerca de</a>

            </nav>

        </aside>


        <!-- ================================= -->
        <!-- CONTENIDO PRINCIPAL               -->
        <!-- ================================= -->

        <main class="content galeria-pagina">


            <!-- ================================= -->
            <!-- FICHA DE BIENVENIDA               -->
            <!-- ================================= -->

            <section class="galeria-portada">

                <div class="galeria-portada-contenido">

                    <span class="galeria-etiqueta">
                        MEMORIES IN PURPLE
                    </span>

                    <h2>Un universo de recuerdos</h2>

                    <p>
                        Bienvenido a nuestra colección visual dedicada a BTS.
                        Aquí podrás explorar fotografías grupales, imágenes
                        individuales de los integrantes, conceptos de sus
                        álbumes y momentos especiales de sus presentaciones.
                    </p>


                    <!-- INFORMACIÓN DE LA COLECCIÓN -->

                    <div class="galeria-portada-datos">

                        <div class="galeria-dato">

                            <strong>25</strong>

                            <span>Fotografías</span>

                        </div>


                        <div class="galeria-dato">

                            <strong>04</strong>

                            <span>Categorías</span>

                        </div>


                        <div class="galeria-dato">

                            <strong>7</strong>

                            <span>Integrantes</span>

                        </div>

                    </div>


                    <!-- CATEGORÍAS DISPONIBLES -->

                    <div class="galeria-portada-categorias">

                        <span>BTS GRUPAL</span>

                        <span>INTEGRANTES</span>

                        <span>ÁLBUMES</span>

                        <span>PRESENTACIONES</span>

                    </div>

                </div>


                <!-- DECORACIÓN DE LA FICHA -->

                <div class="galeria-portada-decoracion">

                    <span>♡</span>

                    <p>SEVEN TOGETHER, FOREVER</p>

                    <span>✦</span>

                </div>

            </section>


            <!-- ================================= -->
            <!-- COLECCIÓN DE FOTOGRAFÍAS           -->
            <!-- ================================= -->

            <section class="galeria-contenedor">

                <div class="galeria-encabezado">

                    <div>

                        <span class="galeria-etiqueta">
                            COLECCIÓN VISUAL
                        </span>

                        <h2>Momentos que permanecen</h2>

                    </div>

                    <p id="galeria-contador" aria-live="polite">
                        Preparando colección...
                    </p>

                </div>


                <!--
                    Las cuatro categorías y sus fotografías
                    se generan dinámicamente desde galeria.js.
                -->

                <div class="galeria-grid" id="galeria-grid">

                    <!-- Contenido generado con JavaScript -->

                </div>


                <!-- MENSAJE SI NO HAY IMÁGENES -->

                <div class="galeria-vacia" id="galeria-vacia">

                    <span>✦</span>

                    <h3>Preparando nuestra colección</h3>

                    <p>
                        Próximamente encontrarás aquí fotografías
                        y recuerdos de BTS.
                    </p>

                </div>

            </section>


            <!-- ================================= -->
            <!-- MENSAJE FINAL                     -->
            <!-- ================================= -->

            <section class="galeria-cierre">

                <span>♡</span>

                <h2>Seven together, forever</h2>

                <p>
                    Cada imagen representa un momento de una historia
                    compartida entre BTS y ARMY.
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
    <!-- MODAL PARA VISUALIZAR FOTOGRAFÍAS  -->
    <!-- ================================= -->

    <div
        class="galeria-modal"
        id="galeria-modal"
        role="dialog"
        aria-modal="true"
        aria-label="Visualización de fotografía"
    >

        <button
            class="modal-cerrar"
            id="modal-cerrar"
            aria-label="Cerrar"
            type="button"
        >

            &times;

        </button>


        <img
            src=""
            alt=""
            id="modal-imagen"
        >


        <p id="modal-descripcion"></p>

    </div>


    <!-- ================================= -->
    <!-- ARCHIVO JAVASCRIPT                 -->
    <!-- ================================= -->

    <script src="assets/js/galeria.js"></script>

</body>

</html>