<?php
// ==========================================
// BANGTANVERSE - FICHA INFORMATIVA
// ==========================================

// Cargar configuración general
require_once __DIR__ . '/config/config.php';


// ==========================================
// CARGAR CATÁLOGO XML
// ==========================================

$rutaXML = RUTA_CATALOGO_XML;

if (!existeCatalogoXML()) {

    http_response_code(500);
    die("No se encontró el catálogo XML.");

}

// Evitar la carga de recursos externos
libxml_use_internal_errors(true);

$xml = simplexml_load_file(
    $rutaXML,
    'SimpleXMLElement',
    LIBXML_NONET
);

if ($xml === false) {

    libxml_clear_errors();

    http_response_code(500);
    die("No fue posible leer el catálogo XML.");

}

libxml_clear_errors();


// ==========================================
// VALIDAR IDENTIFICADOR
// ==========================================

$id = null;

if (isset($_GET["id"]) && is_string($_GET["id"])) {

    $id = filter_var(
        $_GET["id"],
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 1
            ]
        ]
    );

}

if ($id === false || $id === null) {

    http_response_code(400);
    die("No se seleccionó un registro válido.");

}


// ==========================================
// BUSCAR REGISTRO
// ==========================================

$registroEncontrado = null;

foreach ($xml->registro as $registro) {

    if ((int) $registro["id"] === $id) {

        $registroEncontrado = $registro;
        break;

    }

}

if ($registroEncontrado === null) {

    http_response_code(404);
    die("No se encontró la ficha solicitada.");

}


// ==========================================
// DATOS DEL REGISTRO
// ==========================================

$tipo = (string) $registroEncontrado->tipo;
$nombre = (string) $registroEncontrado->nombre;
$anio = (string) $registroEncontrado->anio;
$descripcion = (string) $registroEncontrado->descripcion;


// ==========================================
// PREPARAR CATEGORÍA DE IMAGEN
// ==========================================

$tipoNormalizado = strtolower(trim($tipo));

$carpetaImagen = $tipoNormalizado === "integrante"
    ? "integrantes"
    : "albumes";


// ==========================================
// FUNCIÓN AUXILIAR
// ==========================================

function escapar($texto) {

    return escaparHTML($texto);

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Ficha informativa de <?php echo escapar($nombre); ?> en BANGTANVERSE."
    >

    <title>
        <?php echo escapar($nombre); ?> |
        <?= escaparHTML(NOMBRE_PROYECTO) ?>
    </title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- ================================= -->
    <!-- CONTENIDO PRINCIPAL               -->
    <!-- ================================= -->

    <main class="main-content">

        <section class="page-section">

            <!-- REGRESAR AL CATÁLOGO -->

            <a href="catalogo.php">
                ← Volver al catálogo
            </a>


            <!-- INFORMACIÓN DEL REGISTRO -->

            <h1>
                <?php echo escapar($nombre); ?>
            </h1>


            <p>
                <strong>Categoría:</strong>
                <?php echo escapar($tipo); ?>
            </p>


            <p>
                <strong>Año:</strong>
                <?php echo escapar($anio); ?>
            </p>


            <!-- DESCRIPCIÓN -->

            <div class="featured-card">

                <p>
                    Imagen de <?php echo escapar($nombre); ?>
                </p>

                <p>
                    <?php echo escapar($descripcion); ?>
                </p>

            </div>

        </section>

    </main>

</body>

</html>