<?php
// ==========================================
// BANGTANVERSE - CONFIGURACIÓN GENERAL
// ==========================================

// Evitar acceso directo al archivo.
if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    exit('Acceso no permitido.');
}

// ==========================================
// CONFIGURACIÓN DEL PROYECTO
// ==========================================

// Nombre del proyecto.
define('NOMBRE_PROYECTO', 'BANGTANVERSE');

// Versión actual.
define('VERSION_PROYECTO', '1.0.0');

// Zona horaria.
date_default_timezone_set('America/Mexico_City');

// ==========================================
// RUTAS PRINCIPALES
// ==========================================

// Directorio principal del proyecto.
define('RUTA_PROYECTO', dirname(__DIR__));

// Ruta del catálogo XML.
define('RUTA_CATALOGO_XML', RUTA_PROYECTO . '/data/catalogo.xml');

// Ruta de la definición DTD.
define('RUTA_CATALOGO_DTD', RUTA_PROYECTO . '/data/catalogo.dtd');

// ==========================================
// FUNCIONES GENERALES
// ==========================================

// Preparar texto para mostrarlo de forma segura en HTML.
function escaparHTML($texto) {
    return htmlspecialchars(
        (string) $texto,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Verificar que el catálogo XML exista.
function existeCatalogoXML() {
    return file_exists(RUTA_CATALOGO_XML);
}
?>
