<?php
// ==========================================
// BANGTANVERSE - FICHAS INDIVIDUALES
// ==========================================

// Cargar configuración general
require_once __DIR__ . '/config/config.php';

// ==========================================
// CARGAR CATÁLOGO XML
// ==========================================

$archivoXML = RUTA_CATALOGO_XML;

if (!existeCatalogoXML()) {
    http_response_code(500);
    die("No se encontró el archivo del catálogo XML.");
}

// Evitar que se procesen entidades externas
libxml_use_internal_errors(true);

$catalogo = simplexml_load_file(
    $archivoXML,
    'SimpleXMLElement',
    LIBXML_NONET
);

if ($catalogo === false) {
    libxml_clear_errors();

    http_response_code(500);
    die("No fue posible leer el catálogo XML.");
}

libxml_clear_errors();

// ==========================================
// VALIDAR ID DE LA URL
// ==========================================

$id = null;

if (isset($_GET['id']) && is_string($_GET['id'])) {

    $id = filter_var(
        $_GET['id'],
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1
            ]
        ]
    );
}

if ($id === false || $id === null) {
    http_response_code(400);
    die("El identificador del registro no es válido.");
}

// ==========================================
// BUSCAR REGISTRO SOLICITADO
// ==========================================

$registroEncontrado = null;

foreach ($catalogo->registro as $registro) {

    if ((int) $registro['id'] === $id) {

        $registroEncontrado = $registro;
        break;

    }
}

if ($registroEncontrado === null) {

    http_response_code(404);
    die("No se encontró el registro solicitado.");

}

// ==========================================
// FUNCIONES AUXILIARES
// ==========================================

// Proteger contenido HTML
function limpiar($dato) {

    return escaparHTML($dato);

}

// Organizar textos en párrafos
function mostrarParrafos($texto) {

    $texto = trim((string) $texto);

    if ($texto === "") {
        return;
    }

    // Separar párrafos mediante líneas vacías
    $parrafos = preg_split('/\R\s*\R/u', $texto);

    if ($parrafos === false) {
        return;
    }

    foreach ($parrafos as $parrafo) {

        // Eliminar espacios y saltos innecesarios
        $parrafo = preg_replace(
            '/\s+/u',
            ' ',
            trim($parrafo)
        );

        if ($parrafo !== "") {

            echo "<p>" . limpiar($parrafo) . "</p>";

        }
    }
}

// ==========================================
// DATOS GENERALES
// ==========================================

$tipo = (string) $registroEncontrado->tipo;
$nombre = (string) $registroEncontrado->nombre;
$anio = (string) $registroEncontrado->anio;
$descripcion = (string) $registroEncontrado->descripcion;

// ==========================================
// IMÁGENES
// ==========================================

$imagenes = [

    // Integrantes
    "RM" => "integrantes/RM.jpg",
    "Jin" => "integrantes/Jin.jpg",
    "SUGA" => "integrantes/SUGA.jpg",
    "j-hope" => "integrantes/j-hope.jpg",
    "Jimin" => "integrantes/Jimin.jpg",
    "V" => "integrantes/V.jpg",
    "Jung Kook" => "integrantes/Jung Kook.jpg",

    // Álbumes
    "2 COOL 4 SKOOL" => "albumes/2 Cool 4 Skool.jpg",
    "O!RUL8,2?" => "albumes/O!RUL8,2.jpg",
    "Skool Luv Affair" => "albumes/Skool Luv Affair.jpg",
    "Dark & Wild" => "albumes/Dark & Wild.jpg",
    "The Most Beautiful Moment in Life: Young Forever" => "albumes/The Most Beautiful Moment in Life Young Forever.jpg",
    "Wings" => "albumes/Wings.jpg",
    "Love Yourself: Tear" => "albumes/Love Yourself Tear.jpg",
    "Love Yourself: Answer" => "albumes/Love Yourself Answer.jpg",
    "Love Yourself: Her" => "albumes/Love Yourself Her.jpg",
    "Map of the Soul: Persona" => "albumes/Map of the Soul Persona.jpg",
    "Map of the Soul: 7" => "albumes/Map of the Soul 7.jpg",
    "BE" => "albumes/BE.jpg",
    "Proof" => "albumes/Proof.jpg",
    "ARIRANG" => "albumes/ARIRANG.jpg"

];

$rutaImagen = isset($imagenes[$nombre])
    ? "assets/img/" . $imagenes[$nombre]
    : null;

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Consulta la ficha informativa de <?php echo limpiar($nombre); ?> en BANGTANVERSE."
    >

    <title>
        <?php echo limpiar($nombre); ?> |
        <?= escaparHTML(NOMBRE_PROYECTO) ?>
    </title>

    <link rel="stylesheet" href="assets/css/style.css?v=4">

</head>

<body>

<main class="detail-container">

    <!-- ================================= -->
    <!-- REGRESAR AL CATÁLOGO              -->
    <!-- ================================= -->

    <a href="catalogo.php" class="detail-back">
        ← Volver al catálogo
    </a>


    <!-- ================================= -->
    <!-- ENCABEZADO DE LA FICHA            -->
    <!-- ================================= -->

    <section class="detail-card">

        <?php if ($rutaImagen !== null): ?>

            <div class="detail-image-container">

                <img
                    src="<?php echo limpiar($rutaImagen); ?>"
                    alt="<?php echo limpiar($nombre); ?>"
                    class="detail-image"
                >

            </div>

        <?php endif; ?>


        <div class="detail-information">

            <span class="detail-type">
                <?php echo limpiar($tipo); ?>
            </span>

            <h1>
                <?php echo limpiar($nombre); ?>
            </h1>

            <p class="detail-year">
                Año de lanzamiento o debut:
                <?php echo limpiar($anio); ?>
            </p>

            <div class="detail-description">

                <h2>Descripción</h2>

                <p>
                    <?php echo limpiar($descripcion); ?>
                </p>

            </div>

        </div>

    </section>


    <!-- ================================= -->
    <!-- INFORMACIÓN DE LOS INTEGRANTES    -->
    <!-- ================================= -->

    <?php if (isset($registroEncontrado->datosIntegrante)): ?>

        <?php $datos = $registroEncontrado->datosIntegrante; ?>


        <!-- DATOS PERSONALES -->

        <section class="detail-section">

            <h2>Perfil personal</h2>

            <div class="detail-data-grid">

                <div class="detail-data-item">

                    <strong>Nombre real</strong>

                    <p>
                        <?php echo limpiar($datos->nombreReal); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Fecha de nacimiento</strong>

                    <p>
                        <?php echo limpiar($datos->fechaNacimiento); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Lugar de nacimiento</strong>

                    <p>
                        <?php echo limpiar($datos->lugarNacimiento); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Nacionalidad</strong>

                    <p>
                        <?php echo limpiar($datos->nacionalidad); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Ocupación</strong>

                    <p>
                        <?php echo limpiar($datos->ocupacion); ?>
                    </p>

                </div>

            </div>

        </section>


        <!-- BIOGRAFÍA -->

        <section class="detail-section">

            <h2>Trayectoria y biografía</h2>

            <div class="detail-biography">

                <?php mostrarParrafos($datos->biografia); ?>

            </div>

        </section>


        <!-- DISCOGRAFÍA EN SOLITARIO -->

        <section class="detail-section">

            <h2>Discografía en solitario</h2>

            <?php if (
                isset($datos->discografiaSolista->lanzamiento) &&
                count($datos->discografiaSolista->lanzamiento) > 0
            ): ?>

                <div class="detail-list">

                    <?php foreach (
                        $datos->discografiaSolista->lanzamiento
                        as $lanzamiento
                    ): ?>

                        <article class="detail-list-item">

                            <h3>
                                <?php echo limpiar($lanzamiento->nombreLanzamiento); ?>
                            </h3>

                            <p>
                                <strong>Año de lanzamiento:</strong>
                                <?php echo limpiar($lanzamiento->anioLanzamiento); ?>
                            </p>

                            <p>
                                <strong>Tipo:</strong>
                                <?php echo limpiar($lanzamiento->tipoLanzamiento); ?>
                            </p>

                            <div class="detail-item-description">

                                <?php
                                mostrarParrafos(
                                    $lanzamiento->descripcionLanzamiento
                                );
                                ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>Sin lanzamientos individuales registrados.</p>

            <?php endif; ?>

        </section>


        <!-- COLABORACIONES MUSICALES -->

        <section class="detail-section">

            <h2>Colaboraciones musicales</h2>

            <?php if (
                isset($datos->colaboraciones->colaboracion) &&
                count($datos->colaboraciones->colaboracion) > 0
            ): ?>

                <div class="detail-list">

                    <?php foreach (
                        $datos->colaboraciones->colaboracion
                        as $colaboracion
                    ): ?>

                        <article class="detail-list-item">

                            <h3>
                                <?php echo limpiar($colaboracion->cancion); ?>
                            </h3>

                            <p>
                                <strong>Artista colaborador:</strong>
                                <?php echo limpiar($colaboracion->artista); ?>
                            </p>

                            <p>
                                <strong>Año:</strong>
                                <?php echo limpiar($colaboracion->anioColaboracion); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>Sin colaboraciones registradas.</p>

            <?php endif; ?>

        </section>

    <?php endif; ?>


    <!-- ================================= -->
    <!-- INFORMACIÓN DE LOS ÁLBUMES        -->
    <!-- ================================= -->

    <?php if (isset($registroEncontrado->datosAlbum)): ?>

        <?php $datosAlbum = $registroEncontrado->datosAlbum; ?>


        <!-- INFORMACIÓN DEL LANZAMIENTO -->

        <section class="detail-section">

            <h2>Información del lanzamiento</h2>

            <div class="detail-data-grid">

                <div class="detail-data-item">

                    <strong>Fecha de lanzamiento</strong>

                    <p>
                        <?php echo limpiar($datosAlbum->fechaLanzamiento); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Tipo de álbum</strong>

                    <p>
                        <?php echo limpiar($datosAlbum->tipoAlbum); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Artista</strong>

                    <p>
                        <?php echo limpiar($datosAlbum->artistaPrincipal); ?>
                    </p>

                </div>


                <div class="detail-data-item">

                    <strong>Número de canciones</strong>

                    <p>
                        <?php echo limpiar($datosAlbum->numeroCanciones); ?>
                    </p>

                </div>

            </div>

        </section>


        <!-- LISTA DE CANCIONES -->

        <section class="detail-section">

            <h2>Lista de canciones</h2>

            <?php if (
                isset($datosAlbum->canciones->cancionAlbum) &&
                count($datosAlbum->canciones->cancionAlbum) > 0
            ): ?>

                <div class="detail-tracklist">

                    <?php foreach (
                        $datosAlbum->canciones->cancionAlbum
                        as $cancion
                    ): ?>

                        <div class="detail-track">

                            <span class="track-number">
                                <?php echo limpiar($cancion->numero); ?>
                            </span>

                            <strong>
                                <?php echo limpiar($cancion->tituloCancion); ?>
                            </strong>

                            <?php if (
                                isset($cancion->duracion) &&
                                (string) $cancion->duracion !== ""
                            ): ?>

                                <span class="track-duration">
                                    <?php echo limpiar($cancion->duracion); ?>
                                </span>

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>No hay canciones registradas todavía.</p>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>

</body>
</html>