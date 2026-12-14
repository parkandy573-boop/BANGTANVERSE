<?php
// ==========================================
// BANGTANVERSE - AGREGAR REGISTROS
// ==========================================

// Cargar configuración general
require_once __DIR__ . '/../config/config.php';

// Ruta del catálogo XML
$archivoXML = RUTA_CATALOGO_XML;

// Variables
$mensaje = "";
$tipoMensaje = "";

// ==========================================
// FUNCIONES
// ==========================================

// Escapar texto para HTML
function limpiar($texto) {
    return escaparHTML($texto);
}

// Obtener valores seguros del formulario
function obtenerPost($nombre, $predeterminado = "") {

    $valor = $_POST[$nombre] ?? $predeterminado;

    if (!is_string($valor)) {
        return $predeterminado;
    }

    return trim($valor);
}

// Crear un elemento XML con texto seguro
function agregarElemento($documento, $padre, $nombre, $valor) {

    $elemento = $documento->createElement($nombre);

    $elemento->appendChild(
        $documento->createTextNode((string)$valor)
    );

    $padre->appendChild($elemento);

    return $elemento;
}

// Obtener valores para conservar el formulario
function valorFormulario($nombre, $predeterminado = "") {
    return limpiar(obtenerPost($nombre, $predeterminado));
}

// ==========================================
// PROCESAR FORMULARIO
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Obtener datos generales
    $tipo = obtenerPost("tipo");
    $nombre = obtenerPost("nombre");
    $anio = obtenerPost("anio");
    $descripcion = obtenerPost("descripcion");

    // Validar campos obligatorios
    if (
        !in_array($tipo, ["Integrante", "Álbum"], true) ||
        $nombre === "" ||
        $anio === "" ||
        $descripcion === ""
    ) {

        $mensaje = "Completa todos los campos obligatorios.";
        $tipoMensaje = "error";

    } elseif (
        !ctype_digit($anio) ||
        (int)$anio < 1900 ||
        (int)$anio > 2100
    ) {

        $mensaje = "Ingresa un año válido.";
        $tipoMensaje = "error";

    } else {

        // ======================================
        // VALIDAR ARCHIVO XML
        // ======================================

        libxml_use_internal_errors(true);

        $documento = new DOMDocument("1.0", "UTF-8");
        $documento->formatOutput = true;

        if (
            file_exists($archivoXML) &&
            $documento->load($archivoXML, LIBXML_NONET) &&
            $documento->documentElement !== null
        ) {

            $raiz = $documento->documentElement;

            // ==================================
            // GENERAR SIGUIENTE ID
            // ==================================

            $ids = [];

            foreach (
                $raiz->getElementsByTagName("registro")
                as $registroExistente
            ) {

                $idExistente = $registroExistente->getAttribute("id");

                if (ctype_digit($idExistente)) {
                    $ids[] = (int)$idExistente;
                }
            }

            $nuevoID = empty($ids) ? 1 : max($ids) + 1;

            // ==================================
            // COMPROBAR REGISTROS DUPLICADOS
            // ==================================

            $duplicado = false;

            foreach (
                $raiz->getElementsByTagName("registro")
                as $registroExistente
            ) {

                $nombres = $registroExistente->getElementsByTagName("nombre");

                if ($nombres->length > 0) {

                    $nombreExistente = trim(
                        $nombres->item(0)->textContent
                    );

                    $nombreComparar = function_exists("mb_strtolower")
                        ? mb_strtolower($nombre, "UTF-8")
                        : strtolower($nombre);

                    $existenteComparar = function_exists("mb_strtolower")
                        ? mb_strtolower($nombreExistente, "UTF-8")
                        : strtolower($nombreExistente);

                    if ($nombreComparar === $existenteComparar) {

                        $duplicado = true;
                        break;

                    }
                }
            }

            if ($duplicado) {

                $mensaje = "Ya existe un registro con ese nombre.";
                $tipoMensaje = "error";

            } else {

                // ==================================
                // CREAR NUEVO REGISTRO
                // ==================================

                $registro = $documento->createElement("registro");

                $registro->setAttribute("id", (string)$nuevoID);

                // Datos generales
                agregarElemento(
                    $documento,
                    $registro,
                    "tipo",
                    $tipo
                );

                agregarElemento(
                    $documento,
                    $registro,
                    "nombre",
                    $nombre
                );

                agregarElemento(
                    $documento,
                    $registro,
                    "anio",
                    $anio
                );

                agregarElemento(
                    $documento,
                    $registro,
                    "descripcion",
                    $descripcion
                );

                // ==================================
                // DATOS DE INTEGRANTE
                // ==================================

                if ($tipo === "Integrante") {

                    $datos = $documento->createElement("datosIntegrante");

                    agregarElemento(
                        $documento,
                        $datos,
                        "nombreReal",
                        obtenerPost("nombreReal")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "fechaNacimiento",
                        obtenerPost("fechaNacimiento")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "lugarNacimiento",
                        obtenerPost("lugarNacimiento")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "nacionalidad",
                        obtenerPost("nacionalidad")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "ocupacion",
                        obtenerPost("ocupacion")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "biografia",
                        obtenerPost("biografia")
                    );

                    // Discografía solista
                    $discografia = $documento->createElement(
                        "discografiaSolista"
                    );

                    $datos->appendChild($discografia);

                    // Colaboraciones
                    $colaboraciones = $documento->createElement(
                        "colaboraciones"
                    );

                    $datos->appendChild($colaboraciones);

                    $registro->appendChild($datos);
                }

                // ==================================
                // DATOS DE ÁLBUM
                // ==================================

                if ($tipo === "Álbum") {

                    $datos = $documento->createElement("datosAlbum");

                    agregarElemento(
                        $documento,
                        $datos,
                        "fechaLanzamiento",
                        obtenerPost("fechaLanzamiento")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "tipoAlbum",
                        obtenerPost("tipoAlbum")
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "artistaPrincipal",
                        obtenerPost("artistaPrincipal")
                    );

                    $numeroCanciones = obtenerPost(
                        "numeroCanciones",
                        "0"
                    );

                    agregarElemento(
                        $documento,
                        $datos,
                        "numeroCanciones",
                        $numeroCanciones
                    );

                    // Lista de canciones
                    $canciones = $documento->createElement("canciones");

                    $datos->appendChild($canciones);

                    $registro->appendChild($datos);
                }

                // ==================================
                // GUARDAR EN EL CATÁLOGO
                // ==================================

                $raiz->appendChild($registro);

                if ($documento->save($archivoXML) !== false) {

                    $mensaje = "El registro se agregó correctamente. ID asignado: " . $nuevoID;

                    $tipoMensaje = "exito";

                    // Limpiar errores XML
                    libxml_clear_errors();

                } else {

                    $mensaje = "No fue posible guardar los cambios en el archivo XML.";

                    $tipoMensaje = "error";

                }
            }

        } else {

            $mensaje = "No se pudo abrir catalogo.xml. Revisa que el archivo exista y sea válido.";

            $tipoMensaje = "error";

        }

        libxml_clear_errors();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agregar registro | BANGTANVERSE</title>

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
            max-width: 850px;
            margin: auto;
        }

        .encabezado {
            margin-bottom: 30px;
        }

        .encabezado h1 {
            color: #C7A8FF;
            margin-bottom: 10px;
        }

        .encabezado p {
            color: #B9AECF;
            line-height: 1.6;
        }

        .formulario {
            background: #1C1730;
            border: 1px solid #40345F;
            border-radius: 16px;
            padding: 30px;
        }

        .grupo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #E6D9FF;
            font-weight: bold;
        }

        input,
        select,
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
            min-height: 110px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #B58AFF;
        }

        .seccion {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #40345F;
        }

        .seccion h2 {
            color: #C7A8FF;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .oculto {
            display: none;
        }

        .botones {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        button,
        .btn-volver {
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

        .btn-volver {
            background: #34294B;
            color: white;
        }

        button:hover,
        .btn-volver:hover {
            opacity: 0.85;
        }

        .mensaje {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.5;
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

        .nota {
            color: #A99DBD;
            font-size: 13px;
            margin-top: 7px;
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

    <header class="encabezado">

        <h1>Agregar registro</h1>

        <p>
            Incorpora nuevos integrantes o álbumes al catálogo
            de BANGTANVERSE.
        </p>

    </header>


    <?php if ($mensaje !== ""): ?>

        <div class="mensaje <?= limpiar($tipoMensaje) ?>">

            <?= limpiar($mensaje) ?>

        </div>

    <?php endif; ?>


    <form class="formulario" method="POST">

        <div class="grupo">

            <label for="tipo">Tipo de registro *</label>

            <select name="tipo" id="tipo" required>

                <option value="">Selecciona una opción</option>

                <option
                    value="Integrante"
                    <?= obtenerPost("tipo") === "Integrante" ? "selected" : "" ?>
                >
                    Integrante
                </option>

                <option
                    value="Álbum"
                    <?= obtenerPost("tipo") === "Álbum" ? "selected" : "" ?>
                >
                    Álbum
                </option>

            </select>

        </div>


        <div class="grupo">

            <label for="nombre">Nombre *</label>

            <input
                type="text"
                name="nombre"
                id="nombre"
                required
                placeholder="Nombre del integrante o álbum"
                value="<?= valorFormulario("nombre") ?>"
            >

        </div>


        <div class="grupo">

            <label for="anio">Año *</label>

            <input
                type="number"
                name="anio"
                id="anio"
                min="1900"
                max="2100"
                required
                placeholder="Ej. 2026"
                value="<?= valorFormulario("anio") ?>"
            >

        </div>


        <div class="grupo">

            <label for="descripcion">Descripción *</label>

            <textarea
                name="descripcion"
                id="descripcion"
                required
                placeholder="Escribe una descripción..."
            ><?= valorFormulario("descripcion") ?></textarea>

        </div>


        <!-- DATOS DE INTEGRANTE -->

        <section id="seccionIntegrante" class="seccion oculto">

            <h2>Información del integrante</h2>

            <div class="grupo">

                <label>Nombre real</label>

                <input
                    type="text"
                    name="nombreReal"
                    value="<?= valorFormulario("nombreReal") ?>"
                >

            </div>

            <div class="grupo">

                <label>Fecha de nacimiento</label>

                <input
                    type="text"
                    name="fechaNacimiento"
                    value="<?= valorFormulario("fechaNacimiento") ?>"
                >

            </div>

            <div class="grupo">

                <label>Lugar de nacimiento</label>

                <input
                    type="text"
                    name="lugarNacimiento"
                    value="<?= valorFormulario("lugarNacimiento") ?>"
                >

            </div>

            <div class="grupo">

                <label>Nacionalidad</label>

                <input
                    type="text"
                    name="nacionalidad"
                    value="<?= valorFormulario("nacionalidad") ?>"
                >

            </div>

            <div class="grupo">

                <label>Ocupación</label>

                <input
                    type="text"
                    name="ocupacion"
                    value="<?= valorFormulario("ocupacion") ?>"
                >

            </div>

            <div class="grupo">

                <label>Biografía</label>

                <textarea name="biografia"><?= valorFormulario("biografia") ?></textarea>

            </div>

        </section>


        <!-- DATOS DE ÁLBUM -->

        <section id="seccionAlbum" class="seccion oculto">

            <h2>Información del álbum</h2>

            <div class="grupo">

                <label>Fecha de lanzamiento</label>

                <input
                    type="text"
                    name="fechaLanzamiento"
                    value="<?= valorFormulario("fechaLanzamiento") ?>"
                >

            </div>

            <div class="grupo">

                <label>Tipo de álbum</label>

                <input
                    type="text"
                    name="tipoAlbum"
                    value="<?= valorFormulario("tipoAlbum") ?>"
                >

            </div>

            <div class="grupo">

                <label>Artista principal</label>

                <input
                    type="text"
                    name="artistaPrincipal"
                    value="<?= valorFormulario("artistaPrincipal") ?>"
                >

            </div>

            <div class="grupo">

                <label>Número de canciones</label>

                <input
                    type="number"
                    name="numeroCanciones"
                    min="0"
                    value="<?= valorFormulario("numeroCanciones", "0") ?>"
                >

            </div>

            <p class="nota">

                Las canciones podrán incorporarse posteriormente
                desde la función de edición.

            </p>

        </section>


        <div class="botones">

            <button type="submit">
                Guardar registro
            </button>

            <a href="catalogo.php" class="btn-volver">
                Volver al catálogo
            </a>

        </div>

    </form>

</div>


<script>

    const tipo = document.getElementById("tipo");

    const seccionIntegrante = document.getElementById("seccionIntegrante");

    const seccionAlbum = document.getElementById("seccionAlbum");


    function actualizarFormulario() {

        seccionIntegrante.classList.add("oculto");

        seccionAlbum.classList.add("oculto");


        if (tipo.value === "Integrante") {

            seccionIntegrante.classList.remove("oculto");

        }


        if (tipo.value === "Álbum") {

            seccionAlbum.classList.remove("oculto");

        }

    }


    tipo.addEventListener("change", actualizarFormulario);

    actualizarFormulario();

</script>

</body>

</html>