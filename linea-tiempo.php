<?php
// ==============================================
// BANGTANVERSE - LÍNEA DEL TIEMPO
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
// ACONTECIMIENTOS IMPORTANTES DE BTS
// ==============================================

$acontecimientos = [

    [
        "fecha" => "13 DE JUNIO DE 2013",
        "anio" => "2013",
        "categoria" => "DEBUT",
        "titulo" => "El comienzo de BTS",
        "descripcion" => "BTS debuta oficialmente con siete integrantes bajo Big Hit Entertainment. Su primer álbum sencillo, 2 COOL 4 SKOOL, presenta al grupo al público con No More Dream.",
        "detalle" => "El inicio de una trayectoria musical que crecería hasta alcanzar escenarios internacionales.",
        "color" => "debut"
    ],

    [
        "fecha" => "2015",
        "anio" => "2015",
        "categoria" => "CRECIMIENTO ARTÍSTICO",
        "titulo" => "The Most Beautiful Moment in Life",
        "descripcion" => "BTS inicia una etapa musical centrada en la juventud, los sueños, las dificultades y los cambios personales. Se publican The Most Beautiful Moment in Life, Pt. 1 y Pt. 2.",
        "detalle" => "I NEED U se convierte en un momento importante para el crecimiento del grupo.",
        "color" => "musica"
    ],

    [
        "fecha" => "10 DE OCTUBRE DE 2016",
        "anio" => "2016",
        "categoria" => "NUEVA ETAPA",
        "titulo" => "El lanzamiento de WINGS",
        "descripcion" => "BTS publica WINGS, su segundo álbum de estudio. Su propuesta artística explora temas como la tentación, las decisiones y el crecimiento personal.",
        "detalle" => "Blood Sweat & Tears se convierte en uno de los lanzamientos representativos de esta etapa.",
        "color" => "musica"
    ],

    [
        "fecha" => "MAYO - NOVIEMBRE DE 2017",
        "anio" => "2017",
        "categoria" => "RECONOCIMIENTO INTERNACIONAL",
        "titulo" => "BTS llega a nuevos escenarios",
        "descripcion" => "El grupo recibe el premio Top Social Artist en los Billboard Music Awards y realiza su primera presentación en los American Music Awards.",
        "detalle" => "La era LOVE YOURSELF comienza con el lanzamiento de LOVE YOURSELF: Her.",
        "color" => "logro"
    ],

    [
        "fecha" => "2018",
        "anio" => "2018",
        "categoria" => "IMPACTO GLOBAL",
        "titulo" => "LOVE YOURSELF y un mensaje para el mundo",
        "descripcion" => "LOVE YOURSELF: Tear se convierte en el primer álbum de un artista coreano en alcanzar el primer lugar del Billboard 200. Posteriormente se publica LOVE YOURSELF: Answer.",
        "detalle" => "En septiembre, RM comparte un mensaje sobre la importancia de aceptarse y expresar la propia voz durante un evento de Naciones Unidas.",
        "color" => "logro"
    ],

    [
        "fecha" => "2019",
        "anio" => "2019",
        "categoria" => "EXPANSIÓN INTERNACIONAL",
        "titulo" => "MAP OF THE SOUL: PERSONA",
        "descripcion" => "BTS publica MAP OF THE SOUL: PERSONA, con Boy With Luv como sencillo principal. El grupo continúa su expansión internacional con la gira LOVE YOURSELF: SPEAK YOURSELF.",
        "detalle" => "BTS realiza presentaciones en grandes recintos internacionales, incluido el estadio Wembley de Londres.",
        "color" => "musica"
    ],

    [
        "fecha" => "2020",
        "anio" => "2020",
        "categoria" => "ÉXITO MUNDIAL",
        "titulo" => "Dynamite y BE",
        "descripcion" => "BTS publica Dynamite, su primer sencillo completamente en inglés, que debuta en el primer lugar del Billboard Hot 100. Más adelante presenta el álbum BE, que incluye Life Goes On.",
        "detalle" => "La música del grupo acompaña a millones de personas durante un periodo de grandes cambios en el mundo.",
        "color" => "logro"
    ],

    [
        "fecha" => "2021",
        "anio" => "2021",
        "categoria" => "NUEVOS RÉCORDS",
        "titulo" => "Butter y Permission to Dance",
        "descripcion" => "BTS lanza Butter y Permission to Dance, dos sencillos que alcanzan gran popularidad internacional. También publica My Universe junto a Coldplay.",
        "detalle" => "El grupo recibe el reconocimiento Artist of the Year en los American Music Awards.",
        "color" => "logro"
    ],

    [
        "fecha" => "10 DE JUNIO DE 2022",
        "anio" => "2022",
        "categoria" => "CIERRE DE UNA ETAPA",
        "titulo" => "El álbum PROOF",
        "descripcion" => "BTS publica PROOF, un álbum antológico que reúne diferentes momentos de su trayectoria musical e incluye canciones nuevas.",
        "detalle" => "El grupo anuncia una nueva etapa en la que sus integrantes también se concentrarán en proyectos individuales.",
        "color" => "musica"
    ],

    [
        "fecha" => "2022 - 2025",
        "anio" => "2022–2025",
        "categoria" => "CHAPTER 2",
        "titulo" => "Proyectos individuales y servicio militar",
        "descripcion" => "Los siete integrantes desarrollan proyectos musicales individuales y cumplen progresivamente con el servicio militar obligatorio de Corea del Sur.",
        "detalle" => "Durante este periodo se publican trabajos solistas que permiten conocer diferentes facetas artísticas de cada integrante. En junio de 2025, los siete habían completado su servicio.",
        "color" => "etapa"
    ],

    [
        "fecha" => "20 DE MARZO DE 2026",
        "anio" => "2026",
        "categoria" => "REGRESO MUSICAL",
        "titulo" => "ARIRANG",
        "descripcion" => "BTS publica ARIRANG, su quinto álbum de estudio como grupo, marcando una nueva etapa musical después de varios años de proyectos individuales.",
        "detalle" => "El álbum contiene 14 canciones y explora la identidad, las raíces y la conexión del grupo con Corea.",
        "color" => "regreso"
    ],

    [
        "fecha" => "21 DE MARZO DE 2026",
        "anio" => "2026",
        "categoria" => "REGRESO COMO GRUPO",
        "titulo" => "BTS THE COMEBACK LIVE | ARIRANG",
        "descripcion" => "BTS realiza un concierto especial en la plaza Gwanghwamun de Seúl para celebrar su regreso como grupo.",
        "detalle" => "El evento se transmite internacionalmente y representa el comienzo de una nueva etapa para BTS y ARMY.",
        "color" => "regreso"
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
        content="Recorre cronológicamente los acontecimientos más importantes de BTS desde su debut en 2013 hasta 2026."
    >

    <title>Línea del tiempo | <?= escaparHTML(NOMBRE_PROYECTO) ?></title>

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

                <a href="fichas.php">Fichas informativas</a>

                <a href="linea-tiempo.php" aria-current="page">
                    Línea del tiempo
                </a>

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

                <span>THE JOURNEY OF BTS</span>

                <h1>Línea del tiempo</h1>

                <p>
                    Desde su debut en 2013 hasta su regreso en 2026,
                    descubre los acontecimientos que han marcado
                    la trayectoria musical y artística de BTS.
                </p>

            </section>


            <!-- ================================= -->
            <!-- RESUMEN                           -->
            <!-- ================================= -->

            <section class="timeline-intro">

                <div class="timeline-stat">

                    <strong>2013</strong>

                    <span>Inicio del recorrido</span>

                </div>


                <div class="timeline-stat">

                    <strong>7</strong>

                    <span>Integrantes</span>

                </div>


                <div class="timeline-stat">

                    <strong>2026</strong>

                    <span>Nueva etapa musical</span>

                </div>

            </section>


            <!-- ================================= -->
            <!-- LÍNEA DEL TIEMPO                  -->
            <!-- ================================= -->

            <section class="timeline-section">

                <div class="timeline-heading">

                    <span>2013 — 2026</span>

                    <h2>Los momentos que hicieron historia</h2>

                    <p>
                        Recorre cronológicamente algunos de los
                        acontecimientos más importantes de BTS.
                    </p>

                </div>


                <div class="timeline">

                    <?php foreach ($acontecimientos as $indice => $evento): ?>

                        <article class="timeline-item">

                            <div class="timeline-marker">

                                <span>
                                    <?php echo escapar($indice + 1); ?>
                                </span>

                            </div>


                            <div class="timeline-card">

                                <div class="timeline-card-top">

                                    <span class="timeline-category <?php echo escapar($evento["color"]); ?>">

                                        <?php echo escapar($evento["categoria"]); ?>

                                    </span>


                                    <span class="timeline-year">

                                        <?php echo escapar($evento["anio"]); ?>

                                    </span>

                                </div>


                                <p class="timeline-date">

                                    <?php echo escapar($evento["fecha"]); ?>

                                </p>


                                <h3>

                                    <?php echo escapar($evento["titulo"]); ?>

                                </h3>


                                <p class="timeline-description">

                                    <?php echo escapar($evento["descripcion"]); ?>

                                </p>


                                <div class="timeline-detail">

                                    <strong>¿Por qué es importante?</strong>

                                    <p>

                                        <?php echo escapar($evento["detalle"]); ?>

                                    </p>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- ================================= -->
            <!-- CIERRE                             -->
            <!-- ================================= -->

            <section class="welcome timeline-closing">

                <span>ONE UNIVERSE, SEVEN MEMBERS</span>

                <h2>La historia continúa</h2>

                <p>
                    Cada etapa representa una parte del camino de BTS.
                    Sus proyectos, experiencias y música siguen formando
                    parte de una historia compartida con ARMY.
                </p>

                <a href="historia.php" class="timeline-link">

                    Volver a la historia de BTS →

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