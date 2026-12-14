<?php
// ==========================================
// BANGTANVERSE - PÁGINA PRINCIPAL
// ==========================================

require_once __DIR__ . '/config/config.php';

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="BANGTANVERSE, enciclopedia digital dedicada a BTS. Explora su historia, integrantes, discografía y momentos importantes."
    >

    <title><?= escaparHTML(NOMBRE_PROYECTO) ?> | BTS Digital Encyclopedia</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- ==========================================
         ENCABEZADO
    =========================================== -->

    <header class="header">

        <div class="logo">

            <h1>BANGTANVERSE</h1>

            <p>THE BTS DIGITAL ENCYCLOPEDIA</p>

        </div>

        <!-- Buscador -->

        <div class="search-container">

            <input
                type="search"
                id="searchInput"
                placeholder="Buscar en el universo de Bangtan..."
                autocomplete="off"
                aria-label="Buscar contenido en BANGTANVERSE"
            >

            <button type="button" id="searchButton">
                Buscar
            </button>

        </div>

    </header>

    <!-- ==========================================
         RESULTADOS DEL BUSCADOR
    =========================================== -->

    <section
        id="searchResults"
        class="search-results"
        aria-live="polite"
        hidden
    >

        <div class="search-results-header">

            <h2>Resultados de búsqueda</h2>

            <button type="button" id="closeSearch">
                Cerrar
            </button>

        </div>

        <div id="searchResultsList"></div>

    </section>

    <!-- ==========================================
         CONTENIDO PRINCIPAL
    =========================================== -->

    <div class="main-container">

        <!-- MENÚ LATERAL -->

        <aside class="sidebar">

            <h2>Explorar</h2>

            <nav aria-label="Navegación principal">

                <a href="index.php" aria-current="page">Inicio</a>

                <a href="historia.php">Historia</a>

                <a href="catalogo.php">Catálogo</a>

                <a href="fichas.php">Fichas informativas</a>

                <a href="linea-tiempo.php">Línea del tiempo</a>

                <a href="galeria.php">Galería multimedia</a>

                <a href="curiosidades.php">Curiosidades</a>

                <a href="acerca.php">Acerca de</a>

            </nav>

        </aside>

        <!-- CONTENIDO -->

        <main class="content">

            <!-- BIENVENIDA -->

            <section class="welcome">

                <p class="welcome-label">
                    WELCOME TO BANGTANVERSE
                </p>

                <h2>Explora el universo de BTS</h2>

                <p>
                    Descubre la historia, música, integrantes, proyectos
                    y momentos que forman parte del universo musical de Bangtan.
                </p>

            </section>

            <!-- SECCIONES DESTACADAS -->

            <section class="featured">

                <h2>Explora nuestro universo</h2>

                <div class="featured-grid">

                    <article class="featured-card">

                        <h3>Integrantes</h3>

                        <p>
                            Conoce a los siete miembros de BTS.
                        </p>

                    </article>

                    <article class="featured-card">

                        <h3>Discografía</h3>

                        <p>
                            Explora sus álbumes y lanzamientos.
                        </p>

                    </article>

                    <article class="featured-card">

                        <h3>Historia</h3>

                        <p>
                            Conoce su trayectoria musical.
                        </p>

                    </article>

                </div>

            </section>

        </main>

    </div>

    <!-- ==========================================
         PIE DE PÁGINA
    =========================================== -->

    <footer class="footer">

        <p>
            <?= escaparHTML(NOMBRE_PROYECTO) ?>
            © <?= date("Y") ?> |
            Enciclopedia digital de BTS
        </p>

    </footer>

    <!-- ==========================================
         JAVASCRIPT
    =========================================== -->

    <script src="assets/js/buscador.js"></script>

</body>

</html>