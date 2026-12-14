<?php
// ==========================================
// BANGTANVERSE - API DEL CATÁLOGO
// ==========================================

// Cargar configuración general.
require_once __DIR__ . '/../config/config.php';

// ==========================================
// CONFIGURACIÓN DE RESPUESTA
// ==========================================

// Indicar que la respuesta será JSON.
header('Content-Type: application/json; charset=utf-8');

// Evitar la interpretación incorrecta del tipo de contenido.
header('X-Content-Type-Options: nosniff');

// ==========================================
// FUNCIÓN: CONVERTIR XML A ARRAY
// ==========================================

function convertirXMLaArray($elemento) {

    $resultado = [];

    // Obtener atributos del elemento.
    foreach ($elemento->attributes() as $nombre => $valor) {
        $resultado['@attributes'][$nombre] = (string) $valor;
    }

    // Obtener elementos hijos.
    foreach ($elemento->children() as $nombre => $hijo) {

        $valor = convertirXMLaArray($hijo);

        if (isset($resultado[$nombre])) {

            if (!isset($resultado[$nombre][0])) {
                $resultado[$nombre] = [$resultado[$nombre]];
            }

            $resultado[$nombre][] = $valor;

        } else {

            $resultado[$nombre] = $valor;
        }
    }

    // Obtener el texto del elemento.
    $texto = trim((string) $elemento);

    if ($texto !== '') {

        if (empty($resultado)) {
            return $texto;
        }

        $resultado['@text'] = $texto;
    }

    return $resultado;
}

// ==========================================
// VALIDAR MÉTODO HTTP
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {

    http_response_code(405);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'Método no permitido. Utiliza GET.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// ==========================================
// VERIFICAR CATÁLOGO XML
// ==========================================

if (!existeCatalogoXML()) {

    http_response_code(500);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'No se encontró el catálogo XML.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// ==========================================
// LEER CATÁLOGO XML
// ==========================================

libxml_use_internal_errors(true);

$catalogo = simplexml_load_file(
    RUTA_CATALOGO_XML,
    'SimpleXMLElement',
    LIBXML_NONET
);

if ($catalogo === false) {

    http_response_code(500);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'No fue posible leer el catálogo XML.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// ==========================================
// OBTENER REGISTROS
// ==========================================

$registros = [];

foreach ($catalogo->children() as $registro) {

    // Convertir los datos del registro.
    $datos = convertirXMLaArray($registro);

    // Obtener atributos.
    $atributos = $registro->attributes();

    // Obtener identificador.
    $id = isset($atributos['id'])
        ? (string) $atributos['id']
        : null;

    // Obtener tipo de registro.
    $tipo = (string) $registro->tipo;

    // Agregar registro al arreglo.
    $registros[] = [
        'id' => $id,
        'tipo' => $tipo,
        'datos' => $datos
    ];
}

// ==========================================
// APLICAR FILTROS
// ==========================================

// ------------------------------------------
// BUSCAR POR ID
// ------------------------------------------

if (isset($_GET['id'])) {

    $idBuscado = $_GET['id'];

    // Validar que el ID sea una cadena numérica.
    if (!is_string($idBuscado) || !ctype_digit($idBuscado)) {

        http_response_code(400);

        echo json_encode([
            'correcto' => false,
            'mensaje' => 'El ID debe ser numérico.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Filtrar registros por identificador.
    $registros = array_values(array_filter(
        $registros,
        function ($registro) use ($idBuscado) {

            return $registro['id'] === $idBuscado;
        }
    ));
}

// ------------------------------------------
// FILTRAR POR TIPO
// ------------------------------------------

if (isset($_GET['tipo'])) {

    // Validar que el tipo sea una cadena.
    if (!is_string($_GET['tipo'])) {

        http_response_code(400);

        echo json_encode([
            'correcto' => false,
            'mensaje' => 'El tipo de registro debe ser un texto válido.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Normalizar el texto para comparar.
    $tipoBuscado = strtolower(trim($_GET['tipo']));

    // Filtrar registros por categoría.
    $registros = array_values(array_filter(
        $registros,
        function ($registro) use ($tipoBuscado) {

            return strtolower($registro['tipo']) === $tipoBuscado;
        }
    ));
}

// ==========================================
// RESPUESTA FINAL
// ==========================================

http_response_code(200);

echo json_encode([

    'correcto' => true,

    'proyecto' => NOMBRE_PROYECTO,

    'version' => VERSION_PROYECTO,

    'total' => count($registros),

    'registros' => $registros

], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

?>