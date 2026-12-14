<?php
// ==========================================
// BANGTANVERSE - EDITAR REGISTROS
// ==========================================

require_once __DIR__ . '/../config/config.php';

$archivoXML = RUTA_CATALOGO_XML;

$mensaje = "";
$tipoMensaje = "";
$registro = null;

$nombre = "";
$anio = "";
$descripcion = "";
$tipo = "";

// ==========================================
// OBTENER ID
// ==========================================

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}

// ==========================================
// FUNCIONES AUXILIARES
// ==========================================

// Escapar contenido HTML
function limpiar($texto) {
    return escaparHTML($texto);
}

// Normalizar texto para comparar nombres
function normalizarTexto($texto) {

    $texto = trim($texto);

    if (function_exists("mb_strtolower")) {
        return mb_strtolower($texto, "UTF-8");
    }

    return strtolower($texto);
}

// Buscar un registro por ID
function buscarRegistro($documento, $id) {

    foreach ($documento->getElementsByTagName("registro") as $elemento) {

        if ((int)$elemento->getAttribute("id") === (int)$id) {
            return $elemento;
        }
    }

    return null;
}

// Obtener el contenido de un elemento XML
function obtenerValorXML($registro, $nombre) {

    $elementos = $registro->getElementsByTagName($nombre);

    if ($elementos->length > 0) {
        return $elementos->item(0)->textContent;
    }

    return "";
}

// Modificar el contenido de un elemento XML
function actualizarElemento($registro, $nombre, $valor) {

    $elementos = $registro->getElementsByTagName($nombre);

    if ($elementos->length > 0) {

        $elementos->item(0)->textContent = $valor;

        return true;
    }

    return false;
}

// ==========================================
// ABRIR XML
// ==========================================

$documento = new DOMDocument("1.0", "UTF-8");

$documento->preserveWhiteSpace = false;
$documento->formatOutput = true;

if (
    !$id ||
    !existeCatalogoXML() ||
    !$documento->load($archivoXML, LIBXML_NONET)
) {

    $mensaje = "No se pudo localizar el registro o abrir el catálogo.";
    $tipoMensaje = "error";

} else {

    // Buscar el registro solicitado
    $registro = buscarRegistro($documento, $id);

    if (!$registro) {

        $mensaje = "El registro solicitado no existe.";
        $tipoMensaje = "error";

    } else {

        // Obtener información actual del registro
        $tipo = obtenerValorXML($registro, "tipo");
        $nombre = obtenerValorXML($registro, "nombre");
        $anio = obtenerValorXML($registro, "anio");
        $descripcion = obtenerValorXML($registro, "descripcion");

        // ==========================================
        // PROCESAR FORMULARIO
        // ==========================================

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            // Obtener datos enviados
            $nombreRecibido = $_POST["nombre"] ?? "";
            $anioRecibido = $_POST["anio"] ?? "";
            $descripcionRecibida = $_POST["descripcion"] ?? "";

            // Comprobar que sean textos
            if (
                !is_string($nombreRecibido) ||
                !is_string($anioRecibido) ||
                !is_string($descripcionRecibida)
            ) {

                $mensaje = "Los datos enviados no son válidos.";
                $tipoMensaje = "error";

            } else {

                $nombre = trim($nombreRecibido);
                $anio = trim($anioRecibido);
                $descripcion = trim($descripcionRecibida);

                // Validar campos obligatorios
                if (
                    $nombre === "" ||
                    $anio === "" ||
                    $descripcion === ""
                ) {

                    $mensaje = "Todos los campos son obligatorios.";
                    $tipoMensaje = "error";

                } elseif (
                    !ctype_digit($anio) ||
                    (int)$anio < 1900 ||
                    (int)$anio > 2100
                ) {

                    $mensaje = "Ingresa un año válido entre 1900 y 2100.";
                    $tipoMensaje = "error";

                } else {

                    // ==========================================
                    // COMPROBAR NOMBRES DUPLICADOS
                    // ==========================================

                    $duplicado = false;

                    foreach (
                        $documento->getElementsByTagName("registro")
                        as $otroRegistro
                    ) {

                        // Ignorar el registro que estamos editando
                        if ($otroRegistro->isSameNode($registro)) {
                            continue;
                        }

                        $nombreExistente = obtenerValorXML(
                            $otroRegistro,
                            "nombre"
                        );

                        if (
                            normalizarTexto($nombreExistente) ===
                            normalizarTexto($nombre)
                        ) {

                            $duplicado = true;
                            break;
                        }
                    }

                    // ==========================================
                    // ACTUALIZAR REGISTRO
                    // ==========================================

                    if ($duplicado) {

                        $mensaje = "Ya existe otro registro con ese nombre.";
                        $tipoMensaje = "error";

                    } else {

                        // Comprobar que existan los elementos
                        $elementosCompletos =
                            $registro->getElementsByTagName("nombre")->length > 0 &&
                            $registro->getElementsByTagName("anio")->length > 0 &&
                            $registro->getElementsByTagName("descripcion")->length > 0;

                        if (!$elementosCompletos) {

                            $mensaje = "El registro no tiene la estructura XML esperada.";
                            $tipoMensaje = "error";

                        } else {

                            actualizarElemento(
                                $registro,
                                "nombre",
                                $nombre
                            );

                            actualizarElemento(
                                $registro,
                                "anio",
                                $anio
                            );

                            actualizarElemento(
                                $registro,
                                "descripcion",
                                $descripcion
                            );

                            // Guardar cambios en XML
                            if ($documento->save($archivoXML) !== false) {

                                $mensaje = "El registro se actualizó correctamente.";
                                $tipoMensaje = "exito";

                                // Volver a cargar el XML actualizado
                                $documento = new DOMDocument("1.0", "UTF-8");

                                $documento->preserveWhiteSpace = false;
                                $documento->formatOutput = true;

                                if ($documento->load($archivoXML, LIBXML_NONET)) {

                                    $registro = buscarRegistro($documento, $id);

                                    if ($registro) {

                                        $tipo = obtenerValorXML($registro, "tipo");
                                        $nombre = obtenerValorXML($registro, "nombre");
                                        $anio = obtenerValorXML($registro, "anio");
                                        $descripcion = obtenerValorXML($registro, "descripcion");
                                    }

                                } else {

                                    $mensaje = "Los cambios se guardaron, pero no fue posible recargar el catálogo.";
                                    $tipoMensaje = "error";
                                }

                            } else {

                                $mensaje = "No fue posible guardar los cambios.";
                                $tipoMensaje = "error";
                            }
                        }
                    }
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar registro | BANGTANVERSE</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #100D1D;
            color: #F5F0FF;
            padding: 35px;
        }

        .contenedor {
            max-width: 800px;
            margin: auto;
        }

        h1 {
            color: #C7A8FF;
            margin-bottom: 12px;
        }

        .descripcion {
            color: #B9AECF;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .formulario {
            background: #1C1730;
            border: 1px solid #40345F;
            border-radius: 16px;
            padding: 30px;
        }

        .grupo {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #E6D9FF;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px;
            background: #100D1D;
            border: 1px solid #51436F;
            border-radius: 8px;
            color: white;
            font-size: 14px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .dato-fijo {
            padding: 13px;
            background: #29213D;
            border-radius: 8px;
            color: #C7A8FF;
        }

        .botones {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        button,
        .volver {
            padding: 13px 20px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: linear-gradient(135deg, #8156D9, #A77BFF);
            color: white;
        }

        .volver {
            background: #34294B;
            color: white;
        }

        .mensaje {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .exito {
            background: #173E32;
            border: 1px solid #3B9B72;
            color: #A9F0CE;
        }

        .error {
            background: #481F32;
            border: 1px solid #B94C75;
            color: #FFC1D4;
        }

        @media (max-width: 600px) {

            body {
                padding: 18px;
            }

            .formulario {
                padding: 20px;
            }

        }

    </style>

</head>

<body>

<div class="contenedor">

    <h1>Editar registro</h1>

    <p class="descripcion">
        Modifica la información general del registro seleccionado.
        Los datos adicionales se conservarán.
    </p>

    <?php if ($mensaje !== ""): ?>

        <div class="mensaje <?= limpiar($tipoMensaje) ?>">
            <?= limpiar($mensaje) ?>
        </div>

    <?php endif; ?>

    <?php if ($registro): ?>

        <form class="formulario" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= (int)$id ?>"
            >

            <div class="grupo">

                <label>Identificador</label>

                <div class="dato-fijo">
                    <?= (int)$id ?>
                </div>

            </div>

            <div class="grupo">

                <label>Tipo de registro</label>

                <div class="dato-fijo">
                    <?= limpiar($tipo) ?>
                </div>

            </div>

            <div class="grupo">

                <label for="nombre">Nombre</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="<?= limpiar($nombre) ?>"
                    required
                >

            </div>

            <div class="grupo">

                <label for="anio">Año</label>

                <input
                    type="number"
                    id="anio"
                    name="anio"
                    min="1900"
                    max="2100"
                    value="<?= limpiar($anio) ?>"
                    required
                >

            </div>

            <div class="grupo">

                <label for="descripcion">Descripción</label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    required
                ><?= limpiar($descripcion) ?></textarea>

            </div>

            <div class="botones">

                <button type="submit">
                    Guardar cambios
                </button>

                <a href="catalogo.php" class="volver">
                    Volver al catálogo
                </a>

            </div>

        </form>

    <?php endif; ?>

</div>

</body>
</html>