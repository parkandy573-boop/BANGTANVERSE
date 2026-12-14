<?php
// ==============================================
// BANGTANVERSE - FICHAS INFORMATIVAS
// ==============================================

// Cargar configuración general
require_once __DIR__ . '/config/config.php';


// ==============================================
// FUNCIÓN AUXILIAR
// ==============================================

function escapar($texto) {
    return escaparHTML($texto);
}


// ==============================================
// INFORMACIÓN GENERAL DEL GRUPO
// ==============================================

$informacionGrupo = [

    [
        "titulo" => "Nombre del grupo",
        "dato" => "BTS",
        "descripcion" => "Abreviatura de Bangtan Sonyeondan."
    ],

    [
        "titulo" => "Nombre en inglés",
        "dato" => "Beyond the Scene",
        "descripcion" => "Nombre utilizado internacionalmente desde 2017."
    ],

    [
        "titulo" => "Fecha de debut",
        "dato" => "13 de junio de 2013",
        "descripcion" => "Debut oficial con el sencillo No More Dream."
    ],

    [
        "titulo" => "Agencia de origen",
        "dato" => "Big Hit Entertainment",
        "descripcion" => "Actualmente conocida como Big Hit Music."
    ],

    [
        "titulo" => "Número de integrantes",
        "dato" => "7 integrantes",
        "descripcion" => "RM, Jin, SUGA, j-hope, Jimin, V y Jung Kook."
    ],

    [
        "titulo" => "Fandom oficial",
        "dato" => "ARMY",
        "descripcion" => "Nombre de la comunidad de seguidores de BTS."
    ]

];


// ==============================================
// ROLES Y HABILIDADES
// ==============================================

$roles = [

    [
        "titulo" => "Rap Line",
        "integrantes" => "RM, SUGA y j-hope",
        "descripcion" => "Participan en la interpretación de rap, composición y producción musical."
    ],

    [
        "titulo" => "Vocal Line",
        "integrantes" => "Jin, Jimin, V y Jung Kook",
        "descripcion" => "Se encargan principalmente de las interpretaciones vocales y aportan diferentes matices a las canciones."
    ],

    [
        "titulo" => "Performance",
        "integrantes" => "Los siete integrantes",
        "descripcion" => "BTS destaca por sus coreografías, expresividad escénica y presentaciones grupales."
    ],

    [
        "titulo" => "Composición y producción",
        "integrantes" => "Los siete integrantes",
        "descripcion" => "Diversos integrantes participan en la escritura, composición y producción de su música."
    ]

];


// ==============================================
// RECONOCIMIENTOS Y ACONTECIMIENTOS
// ==============================================

$reconocimientos = [

    [
        "anio" => "2017",
        "titulo" => "Billboard Music Awards",
        "descripcion" => "BTS ganó el premio Top Social Artist y comenzó a ampliar todavía más su reconocimiento internacional."
    ],

    [
        "anio" => "2017",
        "titulo" => "American Music Awards",
        "descripcion" => "Realizaron su debut televisivo estadounidense en esta ceremonia."
    ],

    [
        "anio" => "2018",
        "titulo" => "UNICEF y Generation Unlimited",
        "descripcion" => "Participaron en iniciativas relacionadas con la juventud y el mensaje de amor propio."
    ],

    [
        "anio" => "2020",
        "titulo" => "Primera nominación al GRAMMY",
        "descripcion" => "Dynamite obtuvo una nominación en la categoría Best Pop Duo/Group Performance."
    ],

    [
        "anio" => "2021",
        "titulo" => "Billboard Hot 100",
        "descripcion" => "Butter debutó en el primer lugar de la lista Billboard Hot 100."
    ],

    [
        "anio" => "2022",
        "titulo" => "Orden al Mérito Cultural",
        "descripcion" => "Los integrantes recibieron la Orden al Mérito Cultural de Corea del Sur."
    ]

];


// ==============================================
// ETAPAS MUSICALES
// ==============================================

$etapas = [

    [
        "periodo" => "2013 - 2014",
        "titulo" => "Etapa escolar",
        "albumes" => "2 COOL 4 SKOOL, O!RUL8,2? y SKOOL LUV AFFAIR",
        "descripcion" => "Sus primeros lanzamientos abordaron temas relacionados con la juventud, la escuela y las inquietudes de los adolescentes."
    ],

    [
        "periodo" => "2015 - 2016",
        "titulo" => "The Most Beautiful Moment in Life",
        "albumes" => "The Most Beautiful Moment in Life y WINGS",
        "descripcion" => "Exploraron temas como la juventud, los sueños, las dificultades y el crecimiento personal."
    ],

    [
        "periodo" => "2017 - 2018",
        "titulo" => "LOVE YOURSELF",
        "albumes" => "Her, Tear y Answer",
        "descripcion" => "Desarrollaron una narrativa musical relacionada con el amor, las relaciones y el autoconocimiento."
    ],

    [
        "periodo" => "2019 - 2020",
        "titulo" => "MAP OF THE SOUL",
        "albumes" => "PERSONA y 7",
        "descripcion" => "Abordaron la identidad, la personalidad, las emociones y las diferentes facetas de cada individuo."
    ],

    [
        "periodo" => "2020 - 2022",
        "titulo" => "Nuevas perspectivas",
        "albumes" => "BE, sencillos digitales y PROOF",
        "descripcion" => "Presentaron canciones relacionadas con la vida cotidiana, la esperanza, la incertidumbre y su trayectoria."
    ],

    [
        "periodo" => "2022 - 2025",
        "titulo" => "Chapter 2",
        "albumes" => "Proyectos individuales",
        "descripcion" => "Los integrantes desarrollaron sus carreras musicales individuales y diferentes proyectos personales."
    ],

    [
        "periodo" => "2026",
        "titulo" => "ARIRANG",
        "albumes" => "ARIRANG",
        "descripcion" => "BTS regresó como grupo con su quinto álbum de estudio, publicado el 20 de marzo de 2026."
    ]

];


// ==============================================
// INFORMACIÓN SOBRE ARMY
// ==============================================

$army = [

    [
        "titulo" => "Significado",
        "descripcion" => "ARMY significa Adorable Representative M.C. for Youth."
    ],

    [
        "titulo" => "Relación con BTS",
        "descripcion" => "El nombre también representa la conexión entre el grupo y sus seguidores."
    ],

    [
        "titulo" => "Colores representativos",
        "descripcion" => "El morado se convirtió en uno de los colores más asociados con BTS y ARMY."
    ],

    [
        "titulo" => "Símbolo",
        "descripcion" => "El logotipo de ARMY está diseñado para complementarse visualmente con el de BTS."
    ]

];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Conoce la identidad, trayectoria, reconocimientos y evolución musical de BTS en BANGTANVERSE."
    >

    <title>Fichas informativas | <?= escaparHTML(NOMBRE_PROYECTO) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- ================================= -->
    <!-- ENCABEZADO                        -->
    <!-- ================================= -->

    <header class="header">

        <div class="logo">

            <h2><?= escaparHTML(NOMBRE_PROYECTO) ?></h2>

            <p>THE BTS DIGITAL ENCYCLOPEDIA</p>

        </div>

    </header>


    <!-- ================================= -->
    <!-- CONTENEDOR PRINCIPAL              -->
    <!-- ================================= -->

    <div class="main-container">


        <!-- MENÚ LATERAL -->

        <aside class="sidebar">

            <nav aria-label="Navegación principal">

                <a href="index.php">Inicio</a>

                <a href="historia.php">Historia</a>

                <a href="catalogo.php">Catálogo</a>

                <a href="fichas.php" aria-current="page">
                    Fichas informativas
                </a>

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


            <!-- INTRODUCCIÓN -->

            <section class="welcome">

                <span>KNOW MORE ABOUT BTS</span>

                <h1>Fichas informativas</h1>

                <p>
                    BTS es mucho más que un grupo musical.
                    Explora su identidad, habilidades, reconocimientos,
                    evolución artística y la conexión que mantiene
                    con su comunidad de seguidores.
                </p>

            </section>


            <!-- ================================= -->
            <!-- 1. CONOCIENDO A BTS                -->
            <!-- ================================= -->

            <section class="featured ficha-seccion">

                <h2>01. Conociendo a BTS</h2>

                <p>
                    Información general sobre la identidad y los
                    principales datos del grupo.
                </p>

                <div class="featured-grid">

                    <?php foreach ($informacionGrupo as $dato): ?>

                        <article class="featured-card ficha-tematica">

                            <span class="ficha-numero">
                                INFORMACIÓN GENERAL
                            </span>

                            <h3>
                                <?php echo escapar($dato["titulo"]); ?>
                            </h3>

                            <h4>
                                <?php echo escapar($dato["dato"]); ?>
                            </h4>

                            <p>
                                <?php echo escapar($dato["descripcion"]); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ================================= -->
            <!-- 2. ROLES Y HABILIDADES             -->
            <!-- ================================= -->

            <section class="featured ficha-seccion">

                <h2>02. Roles y habilidades</h2>

                <p>
                    BTS reúne diferentes talentos musicales y artísticos
                    que se complementan en sus canciones y presentaciones.
                </p>

                <div class="featured-grid">

                    <?php foreach ($roles as $rol): ?>

                        <article class="featured-card ficha-tematica">

                            <span class="ficha-numero">
                                ÁREA ARTÍSTICA
                            </span>

                            <h3>
                                <?php echo escapar($rol["titulo"]); ?>
                            </h3>

                            <h4>
                                <?php echo escapar($rol["integrantes"]); ?>
                            </h4>

                            <p>
                                <?php echo escapar($rol["descripcion"]); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ================================= -->
            <!-- 3. RECONOCIMIENTOS                 -->
            <!-- ================================= -->

            <section class="featured ficha-seccion">

                <h2>03. Reconocimientos y logros</h2>

                <p>
                    Algunos acontecimientos que marcaron el crecimiento
                    y reconocimiento internacional de BTS.
                </p>

                <div class="featured-grid">

                    <?php foreach ($reconocimientos as $logro): ?>

                        <article class="featured-card ficha-tematica">

                            <span class="ficha-numero">
                                <?php echo escapar($logro["anio"]); ?>
                            </span>

                            <h3>
                                <?php echo escapar($logro["titulo"]); ?>
                            </h3>

                            <p>
                                <?php echo escapar($logro["descripcion"]); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ================================= -->
            <!-- 4. EVOLUCIÓN MUSICAL               -->
            <!-- ================================= -->

            <section class="featured ficha-seccion">

                <h2>04. Evolución musical</h2>

                <p>
                    A través de los años, BTS ha desarrollado diferentes
                    conceptos y narrativas que reflejan su crecimiento
                    artístico.
                </p>

                <div class="ficha-etapas">

                    <?php foreach ($etapas as $etapa): ?>

                        <article class="featured-card ficha-etapa">

                            <span class="ficha-periodo">
                                <?php echo escapar($etapa["periodo"]); ?>
                            </span>

                            <h3>
                                <?php echo escapar($etapa["titulo"]); ?>
                            </h3>

                            <p>
                                <strong>Lanzamientos:</strong>
                                <?php echo escapar($etapa["albumes"]); ?>
                            </p>

                            <p>
                                <?php echo escapar($etapa["descripcion"]); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ================================= -->
            <!-- 5. ARMY                            -->
            <!-- ================================= -->

            <section class="featured ficha-seccion">

                <h2>05. El universo ARMY</h2>

                <p>
                    ARMY es una parte importante de la historia de BTS.
                    Conoce algunos elementos que identifican a su fandom.
                </p>

                <div class="featured-grid">

                    <?php foreach ($army as $dato): ?>

                        <article class="featured-card ficha-tematica">

                            <span class="ficha-numero">
                                BTS & ARMY
                            </span>

                            <h3>
                                <?php echo escapar($dato["titulo"]); ?>
                            </h3>

                            <p>
                                <?php echo escapar($dato["descripcion"]); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ================================= -->
            <!-- CIERRE                             -->
            <!-- ================================= -->

            <section class="welcome ficha-cierre">

                <span>ONE UNIVERSE, SEVEN MEMBERS</span>

                <h2>Una historia que continúa</h2>

                <p>
                    La música, los mensajes y las experiencias compartidas
                    han convertido a BTS en un proyecto artístico con una
                    identidad propia y una comunidad internacional.
                </p>

                <a href="catalogo.php" class="ficha-boton">
                    Explorar el catálogo →
                </a>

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