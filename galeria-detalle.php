<?php
// ========================================
// BANGTANVERSE - DETALLE DE GALERÍA
// ========================================

$imagenes = [

    // BTS GRUPAL

    1 => [
        "archivo" => "Arirang photo .jpg",
        "titulo" => "BTS - ARIRANG",
        "categoria" => "BTS grupal",
        "descripcion" => "Fotografía grupal relacionada con ARIRANG."
    ],

    2 => [
        "archivo" => "BTS – ARIRANG.jpg",
        "titulo" => "BTS - ARIRANG",
        "categoria" => "BTS grupal",
        "descripcion" => "Una imagen de los siete integrantes."
    ],

    3 => [
        "archivo" => "BTS – LOVE YOURSELF.jpg",
        "titulo" => "BTS - LOVE YOURSELF",
        "categoria" => "BTS grupal",
        "descripcion" => "Una fotografía de la era LOVE YOURSELF."
    ],

    4 => [
        "archivo" => "BTS – Proof.jpg",
        "titulo" => "BTS - PROOF",
        "categoria" => "BTS grupal",
        "descripcion" => "BTS durante la etapa de PROOF."
    ],

    5 => [
        "archivo" => "BTS fotografía promocional.jpg",
        "titulo" => "Fotografía promocional",
        "categoria" => "BTS grupal",
        "descripcion" => "Fotografía promocional de BTS."
    ],

    6 => [
        "archivo" => "BTS grupal.jpg",
        "titulo" => "BTS",
        "categoria" => "BTS grupal",
        "descripcion" => "Los siete integrantes de BTS."
    ],

    // INTEGRANTES

    7 => [
        "archivo" => "Hoseok.jpg",
        "titulo" => "j-hope",
        "categoria" => "Integrantes",
        "descripcion" => "Jung Hoseok, integrante de BTS."
    ],

    8 => [
        "archivo" => "Jk.jpg",
        "titulo" => "Jung Kook",
        "categoria" => "Integrantes",
        "descripcion" => "Jeon Jung Kook, integrante de BTS."
    ],

    9 => [
        "archivo" => "Nam.jpg",
        "titulo" => "RM",
        "categoria" => "Integrantes",
        "descripcion" => "Kim Namjoon, líder de BTS."
    ],

    10 => [
        "archivo" => "PARK .jpg",
        "titulo" => "PARK",
        "categoria" => "Integrantes",
        "descripcion" => "Fotografía individual de un integrante."
    ],

    11 => [
        "archivo" => "Seok jin.jpg",
        "titulo" => "Jin",
        "categoria" => "Integrantes",
        "descripcion" => "Kim Seokjin, integrante de BTS."
    ],

    12 => [
        "archivo" => "TAE .jpg",
        "titulo" => "V",
        "categoria" => "Integrantes",
        "descripcion" => "Kim Taehyung, integrante de BTS."
    ],

    13 => [
        "archivo" => "Yoongi.jpg",
        "titulo" => "SUGA",
        "categoria" => "Integrantes",
        "descripcion" => "Min Yoongi, integrante de BTS."
    ],

    // ÁLBUMES

    14 => [
        "archivo" => "BE era.jpg",
        "titulo" => "BE",
        "categoria" => "Álbumes",
        "descripcion" => "Concepto visual de la era BE."
    ],

    15 => [
        "archivo" => "Danger.jpg",
        "titulo" => "DARK & WILD",
        "categoria" => "Álbumes",
        "descripcion" => "Imagen relacionada con Danger."
    ],

    16 => [
        "archivo" => "Map Of the Soul 7 era.jpg",
        "titulo" => "MAP OF THE SOUL: 7",
        "categoria" => "Álbumes",
        "descripcion" => "Concepto visual de MAP OF THE SOUL: 7."
    ],

    17 => [
        "archivo" => "Proof era.jpg",
        "titulo" => "PROOF",
        "categoria" => "Álbumes",
        "descripcion" => "Concepto visual de PROOF."
    ],

    18 => [
        "archivo" => "Tear era.jpg",
        "titulo" => "LOVE YOURSELF: TEAR",
        "categoria" => "Álbumes",
        "descripcion" => "Concepto visual de LOVE YOURSELF: TEAR."
    ],

    19 => [
        "archivo" => "Wings era.jpg",
        "titulo" => "WINGS",
        "categoria" => "Álbumes",
        "descripcion" => "Concepto visual de WINGS."
    ],

    20 => [
        "archivo" => "Young Forever.jpg",
        "titulo" => "THE MOST BEAUTIFUL MOMENT IN LIFE: YOUNG FOREVER",
        "categoria" => "Álbumes",
        "descripcion" => "Concepto visual de Young Forever."
    ],

    // PRESENTACIONES

    21 => [
        "archivo" => "ARIRANG Comeback Live concierto.jpg",
        "titulo" => "ARIRANG Comeback Live",
        "categoria" => "Presentaciones",
        "descripcion" => "Presentación relacionada con el regreso de BTS."
    ],

    22 => [
        "archivo" => "LOVE YOURSELF SPEAK YOURSELF concierto.jpg",
        "titulo" => "LOVE YOURSELF: SPEAK YOURSELF",
        "categoria" => "Presentaciones",
        "descripcion" => "Presentación de la gira LOVE YOURSELF."
    ],

    23 => [
        "archivo" => "Permission to Dance On Stage concierto.jpg",
        "titulo" => "PERMISSION TO DANCE ON STAGE",
        "categoria" => "Presentaciones",
        "descripcion" => "Presentación de Permission to Dance On Stage."
    ],

    24 => [
        "archivo" => "The Wings Tour .jpg",
        "titulo" => "THE WINGS TOUR",
        "categoria" => "Presentaciones",
        "descripcion" => "Recuerdo de la gira The Wings Tour."
    ],

    25 => [
        "archivo" => "Yet to Come in Busan concierto.jpg",
        "titulo" => "YET TO COME IN BUSAN",
        "categoria" => "Presentaciones",
        "descripcion" => "Presentación de Yet to Come in Busan."
    ]

];


// ========================================
// OBTENER IDENTIFICADOR
// ========================================

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);


// ========================================
// VALIDAR FOTOGRAFÍA
// ========================================

if (!$id || !isset($imagenes[$id])) {

    http_response_code(404);

    $imagen = null;

} else {

    $imagen = $imagenes[$id];

}


// ========================================
// FUNCIÓN PARA PROTEGER TEXTO
// ========================================

function limpiar($texto) {

    return htmlspecialchars(
        $texto,
        ENT_QUOTES,
        "UTF-8"
    );

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $imagen ? limpiar($imagen["titulo"]) : "Fotografía no encontrada" ?>
        | BANGTANVERSE
    </title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="dashboard">

    <!-- ================================= -->
    <!-- BARRA LATERAL                     -->
    <!-- ================================= -->

    <aside class="sidebar">

        <div class="sidebar-logo">

            <h2>BANGTANVERSE</h2>

            <p>THE BTS DIGITAL ENCYCLOPEDIA</p>

        </div>

        <nav class="sidebar-nav">

            <a href="index.php">Inicio</a>

            <a href="historia.php">Historia</a>

            <a href="catalogo.php">Catálogo</a>

            <a href="fichas.php">Fichas informativas</a>

            <a href="linea-tiempo.php">Línea del tiempo</a>

            <a href="galeria.php" class="active">Galería multimedia</a>

            <a href="curiosidades.php">Curiosidades</a>

            <a href="acerca.php">Acerca de</a>

        </nav>

    </aside>


    <!-- ================================= -->
    <!-- CONTENIDO PRINCIPAL               -->
    <!-- ================================= -->

    <main class="main-content">

        <header class="topbar">

            <div>

                <span class="topbar-label">
                    BANGTANVERSE / MULTIMEDIA / DETALLE
                </span>

                <h1>Detalle de fotografía</h1>

            </div>

        </header>


        <?php if ($imagen): ?>

            <section class="detail-container galeria-detalle-container">

                <!-- VOLVER A GALERÍA -->

                <a href="galeria.php" class="detail-back">
                    ← Volver a la galería
                </a>


                <!-- FICHA DE FOTOGRAFÍA -->

                <article class="detail-card galeria-detalle-card">

                    <div class="detail-image-container galeria-detalle-imagen-contenedor">

                        <img
                            src="assets/img/galeria/<?= rawurlencode($imagen["archivo"]) ?>"
                            alt="<?= limpiar($imagen["titulo"]) ?>"
                            class="detail-image galeria-detalle-imagen"
                        >

                    </div>


                    <div class="detail-information">

                        <span class="detail-type">
                            <?= limpiar($imagen["categoria"]) ?>
                        </span>

                        <h2>
                            <?= limpiar($imagen["titulo"]) ?>
                        </h2>

                        <p class="detail-description">
                            <?= limpiar($imagen["descripcion"]) ?>
                        </p>

                        <div class="galeria-detalle-nota">

                            <span>✦</span>

                            <p>
                                Cada fotografía conserva un momento
                                de la historia de BTS y ARMY.
                            </p>

                        </div>

                    </div>

                </article>

            </section>

        <?php else: ?>

            <section class="detail-container">

                <article class="detail-card">

                    <div class="detail-information">

                        <h2>Fotografía no encontrada</h2>

                        <p class="detail-description">
                            La fotografía que buscas no existe
                            o no está disponible.
                        </p>

                        <a href="galeria.php" class="detail-back">
                            ← Volver a la galería
                        </a>

                    </div>

                </article>

            </section>

        <?php endif; ?>

    </main>

</div>

</body>

</html>