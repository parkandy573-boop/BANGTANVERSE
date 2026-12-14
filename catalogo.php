<?php
// ==========================================
// BANGTANVERSE - CATÁLOGO
// ==========================================

require_once __DIR__ . '/config/config.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Explora el catálogo digital de integrantes y álbumes de BTS en BANGTANVERSE.">

    <title>Catálogo | <?= escaparHTML(NOMBRE_PROYECTO) ?></title>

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

        <!-- ================================= -->
        <!-- MENÚ LATERAL                      -->
        <!-- ================================= -->

        <aside class="sidebar">

            <h2>Explorar</h2>

            <nav aria-label="Navegación principal">

                <a href="index.php">Inicio</a>

                <a href="historia.php">Historia</a>

                <a href="catalogo.php" aria-current="page">Catálogo</a>

                <a href="fichas.php">Fichas informativas</a>

                <a href="linea-tiempo.php">Línea del tiempo</a>

                <a href="galeria.php">Galería multimedia</a>

                <a href="curiosidades.php">Curiosidades</a>

                <a href="acerca.php">Acerca de</a>

            </nav>

        </aside>


        <!-- ================================= -->
        <!-- CONTENIDO PRINCIPAL               -->
        <!-- ================================= -->

        <main class="content">

            <!-- PRESENTACIÓN -->

            <section class="welcome">

                <p class="welcome-label">EXPLORE THE BANGTANVERSE</p>

                <h2>Catálogo de BTS</h2>

                <p>
                    Explora los integrantes y los lanzamientos musicales
                    que forman parte de la trayectoria de BTS.
                </p>

            </section>


            <!-- CATÁLOGO DINÁMICO -->

            <section class="featured">

                <h2>Explorar catálogo</h2>

                <p id="catalogMessage">
                    Próximamente encontrarás aquí los registros
                    informativos de BANGTANVERSE.
                </p>

                <div id="catalogGrid" class="featured-grid">
                    <!-- Aquí aparecerán los registros del catálogo -->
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


    <!-- ================================= -->
    <!-- ARCHIVO JAVASCRIPT                 -->
    <!-- ================================= -->

    <script src="assets/js/catalogo.js"></script>

</body>

</html>