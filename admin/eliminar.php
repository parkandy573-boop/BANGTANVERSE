<?php
// ==========================================
// BANGTANVERSE - ELIMINAR REGISTRO
// ==========================================

require_once __DIR__ . '/../config/config.php';

// ==========================================
// VERIFICAR MÉTODO DE SOLICITUD
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: catalogo.php");
    exit;
}

// ==========================================
// OBTENER Y VALIDAR ID
// ==========================================

$id = $_POST["id"] ?? "";

if (
    !is_string($id) ||
    $id === "" ||
    !ctype_digit($id) ||
    (int)$id <= 0
) {
    header("Location: catalogo.php?estado=error");
    exit;
}

// ==========================================
// VERIFICAR ARCHIVO XML
// ==========================================

$rutaXML = RUTA_CATALOGO_XML;

if (!existeCatalogoXML() || !is_writable($rutaXML)) {
    header("Location: catalogo.php?estado=error");
    exit;
}

// ==========================================
// CONFIGURAR DOCUMENTO XML
// ==========================================

libxml_use_internal_errors(true);

$documento = new DOMDocument("1.0", "UTF-8");

$documento->preserveWhiteSpace = false;
$documento->formatOutput = true;

// ==========================================
// CARGAR XML
// ==========================================

if (!$documento->load($rutaXML, LIBXML_NONET)) {

    libxml_clear_errors();

    header("Location: catalogo.php?estado=error");
    exit;
}

libxml_clear_errors();

// ==========================================
// OBTENER ELEMENTO RAÍZ
// ==========================================

$raiz = $documento->documentElement;

if (!$raiz || $raiz->tagName !== "catalogo") {
    header("Location: catalogo.php?estado=error");
    exit;
}

// ==========================================
// BUSCAR REGISTRO
// ==========================================

$registroEncontrado = null;

foreach ($raiz->childNodes as $registro) {

    if (
        $registro instanceof DOMElement &&
        $registro->tagName === "registro" &&
        $registro->getAttribute("id") === $id
    ) {

        $registroEncontrado = $registro;
        break;
    }
}

// ==========================================
// COMPROBAR EXISTENCIA
// ==========================================

if (!$registroEncontrado) {
    header("Location: catalogo.php?estado=no_encontrado");
    exit;
}

// ==========================================
// ELIMINAR REGISTRO
// ==========================================

$raiz->removeChild($registroEncontrado);

// ==========================================
// GUARDAR CAMBIOS
// ==========================================

$resultado = $documento->save($rutaXML);

if ($resultado !== false) {

    header("Location: catalogo.php?estado=eliminado");
    exit;

} else {

    header("Location: catalogo.php?estado=error");
    exit;
}