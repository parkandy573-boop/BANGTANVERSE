<?php
// ==========================================
// BANGTANVERSE - ADMINISTRACIÓN DEL CATÁLOGO
// ==========================================

// Cargar configuración general
require_once __DIR__ . '/../config/config.php';

// Ruta del catálogo XML
$rutaXML = RUTA_CATALOGO_XML;

// Inicializar variables
$registros = [];
$totalIntegrantes = 0;
$totalAlbumes = 0;
$mensajeError = "";

// ==========================================
// FUNCIONES
// ==========================================

function escapar($texto) {
    return escaparHTML($texto);
}

// ==========================================
// LEER ARCHIVO XML
// ==========================================

if (existeCatalogoXML()) {

    libxml_use_internal_errors(true);

    $xml = simplexml_load_file(
        $rutaXML,
        'SimpleXMLElement',
        LIBXML_NONET
    );

    if ($xml !== false) {

        foreach ($xml->registro as $registro) {

            $id = (string) $registro["id"];
            $tipo = trim((string) $registro->tipo);
            $nombre = trim((string) $registro->nombre);
            $anio = trim((string) $registro->anio);

            // Normalizar el tipo de registro
            if ($tipo === "Album") {
                $tipo = "Álbum";
            }

            $registros[] = [
                "id" => $id,
                "tipo" => $tipo,
                "nombre" => $nombre,
                "anio" => $anio
            ];

            // Contabilizar registros
            if ($tipo === "Integrante") {

                $totalIntegrantes++;

            } elseif ($tipo === "Álbum") {

                $totalAlbumes++;

            }
        }

    } else {

        $mensajeError = "No fue posible leer el archivo XML.";

    }

    // Limpiar errores de lectura
    libxml_clear_errors();

} else {

    $mensajeError = "No se encontró el archivo catalogo.xml.";

}

// ==========================================
// BÚSQUEDA Y FILTROS
// ==========================================

// Validar parámetros recibidos
$busqueda = $_GET["buscar"] ?? "";
$filtroTipo = $_GET["tipo"] ?? "";

if (!is_string($busqueda)) {
    $busqueda = "";
}

if (!is_string($filtroTipo)) {
    $filtroTipo = "";
}

$busqueda = trim($busqueda);
$filtroTipo = trim($filtroTipo);

// Normalizar filtro
if ($filtroTipo === "Album") {
    $filtroTipo = "Álbum";
}

// Inicializar resultados
$registrosFiltrados = [];

foreach ($registros as $registro) {

    $coincideBusqueda = true;
    $coincideTipo = true;

    // Buscar por nombre o año
    if ($busqueda !== "") {

        $coincideBusqueda =
            stripos($registro["nombre"], $busqueda) !== false ||
            stripos($registro["anio"], $busqueda) !== false;

    }

    // Filtrar por tipo
    if ($filtroTipo !== "") {

        $coincideTipo = (
            $registro["tipo"] === $filtroTipo
        );

    }

    // Agregar registros coincidentes
    if ($coincideBusqueda && $coincideTipo) {

        $registrosFiltrados[] = $registro;

    }
}

// ==========================================
// TOTALES
// ==========================================

$totalRegistros = count($registros);
$totalResultados = count($registrosFiltrados);

// ==========================================
// MENSAJES DEL SISTEMA
// ==========================================

$estado = $_GET["estado"] ?? "";

if (!is_string($estado)) {
    $estado = "";
}

$mensajes = [
    "eliminado" => "El registro se eliminó correctamente.",
    "error" => "No fue posible realizar la operación.",
    "no_encontrado" => "El registro que intentas eliminar no existe."
];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrar catálogo | BANGTANVERSE</title>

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
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        /* ENCABEZADO */

        .encabezado {
            background: #1B1530;
            padding: 25px 40px;
            border-bottom: 1px solid #35264F;
        }

        .encabezado h1 {
            color: #C9A7FF;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .encabezado p {
            color: #B9ADC9;
            font-size: 14px;
        }

        /* CONTENEDOR */

        .contenedor {
            width: 90%;
            max-width: 1250px;
            margin: 35px auto;
        }

        /* NAVEGACIÓN */

        .navegacion {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .boton {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }

        .boton-volver {
            background: #35264F;
        }

        .boton-agregar {
            background: #8156D9;
        }

        .boton:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        /* RESUMEN */

        .resumen {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .tarjeta {
            background: #1B1530;
            border: 1px solid #35264F;
            border-radius: 12px;
            padding: 22px;
        }

        .tarjeta h3 {
            color: #B9ADC9;
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .tarjeta p {
            color: #C9A7FF;
            font-size: 30px;
            font-weight: bold;
        }

        /* SECCIÓN */

        .seccion {
            background: #1B1530;
            border: 1px solid #35264F;
            border-radius: 12px;
            padding: 25px;
        }

        .seccion h2 {
            color: #C9A7FF;
            font-size: 21px;
            margin-bottom: 20px;
        }

        /* FILTROS */

        .filtros {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .filtros input,
        .filtros select {
            background: #100D1D;
            border: 1px solid #51416B;
            color: white;
            padding: 12px;
            border-radius: 7px;
            font-size: 14px;
        }

        .filtros input {
            flex: 1;
            min-width: 200px;
        }

        .filtros select {
            min-width: 150px;
        }

        .filtros button {
            background: #8156D9;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }

        .filtros button:hover {
            background: #9A72E8;
        }

        .limpiar {
            display: inline-flex;
            align-items: center;
            padding: 12px 16px;
            background: #35264F;
            color: white;
            border-radius: 7px;
            font-size: 14px;
        }

        /* TABLA */

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #302346;
        }

        th {
            color: #D7C4FF;
            font-size: 13px;
            text-align: left;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #35264F;
            font-size: 14px;
            color: #E8DFF5;
        }

        tbody tr:hover {
            background: #251C38;
        }

        /* ETIQUETAS */

        .etiqueta {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .integrante {
            background: #49316D;
            color: #E1C9FF;
        }

        .album {
            background: #263D67;
            color: #BBD7FF;
        }

        /* ACCIONES */

        .acciones {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .acciones form {
            margin: 0;
        }

        .boton-editar,
        .boton-detalle,
        .boton-eliminar {
            display: inline-block;
            padding: 8px 14px;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 13px;
            cursor: pointer;
            transition: 0.3s;
        }

        .boton-editar {
            background: #8156D9;
        }

        .boton-editar:hover {
            background: #9A72E8;
        }

        .boton-detalle {
            background: #35264F;
        }

        .boton-detalle:hover {
            background: #51416B;
        }

        .boton-eliminar {
            background: #8F354F;
        }

        .boton-eliminar:hover {
            background: #B94765;
        }

        /* MENSAJES */

        .mensaje {
            background: #35264F;
            color: #E8DFF5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .sin-resultados {
            text-align: center;
            padding: 35px;
            color: #B9ADC9;
        }

        /* PIE DE PÁGINA */

        footer {
            text-align: center;
            padding: 25px;
            color: #8F829F;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 750px) {

            .resumen {
                grid-template-columns: 1fr;
            }

            .encabezado {
                padding: 22px;
            }

            .contenedor {
                width: 94%;
            }

            .seccion {
                padding: 18px;
            }

        }

    </style>

</head>

<body>

    <header class="encabezado">

        <h1>Administración del catálogo</h1>

        <p>
            BANGTANVERSE | Gestión de integrantes y álbumes
        </p>

    </header>


    <main class="contenedor">

        <nav class="navegacion">

            <a href="index.php" class="boton boton-volver">
                ← Volver al panel
            </a>

            <a href="agregar.php" class="boton boton-agregar">
                + Agregar registro
            </a>

        </nav>


        <?php if ($mensajeError !== ""): ?>

            <div class="mensaje">
                <?= escapar($mensajeError) ?>
            </div>

        <?php endif; ?>


        <?php if (isset($mensajes[$estado])): ?>

            <div class="mensaje">
                <?= escapar($mensajes[$estado]) ?>
            </div>

        <?php endif; ?>


        <section class="resumen">

            <div class="tarjeta">

                <h3>Total de registros</h3>

                <p><?= $totalRegistros ?></p>

            </div>


            <div class="tarjeta">

                <h3>Integrantes</h3>

                <p><?= $totalIntegrantes ?></p>

            </div>


            <div class="tarjeta">

                <h3>Álbumes</h3>

                <p><?= $totalAlbumes ?></p>

            </div>

        </section>


        <section class="seccion">

            <h2>Registros del catálogo</h2>


            <form method="GET" class="filtros">

                <input
                    type="text"
                    name="buscar"
                    placeholder="Buscar por nombre o año..."
                    value="<?= escapar($busqueda) ?>"
                >


                <select name="tipo">

                    <option value="">Todos los registros</option>

                    <option
                        value="Integrante"
                        <?= $filtroTipo === "Integrante" ? "selected" : "" ?>
                    >
                        Integrantes
                    </option>

                    <option
                        value="Álbum"
                        <?= $filtroTipo === "Álbum" ? "selected" : "" ?>
                    >
                        Álbumes
                    </option>

                </select>


                <button type="submit">
                    Buscar
                </button>


                <a href="catalogo.php" class="limpiar">
                    Limpiar
                </a>

            </form>


            <p style="color: #B9ADC9; margin-bottom: 18px; font-size: 13px;">

                Mostrando <?= $totalResultados ?>
                de <?= $totalRegistros ?> registros.

            </p>


            <div class="tabla-contenedor">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Año</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (count($registrosFiltrados) > 0): ?>

                            <?php foreach ($registrosFiltrados as $registro): ?>

                                <tr>

                                    <td>
                                        <?= escapar($registro["id"]) ?>
                                    </td>


                                    <td>
                                        <?= escapar($registro["nombre"]) ?>
                                    </td>


                                    <td>

                                        <?php if ($registro["tipo"] === "Integrante"): ?>

                                            <span class="etiqueta integrante">
                                                Integrante
                                            </span>

                                        <?php else: ?>

                                            <span class="etiqueta album">
                                                Álbum
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td>
                                        <?= escapar($registro["anio"]) ?>
                                    </td>


                                    <td>

                                        <div class="acciones">

                                            <a
                                                href="editar.php?id=<?= urlencode($registro["id"]) ?>"
                                                class="boton-editar"
                                            >
                                                Editar
                                            </a>


                                            <a
                                                href="../detalle.php?id=<?= urlencode($registro["id"]) ?>"
                                                class="boton-detalle"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                Ver
                                            </a>


                                            <form
                                                action="eliminar.php"
                                                method="POST"
                                                onsubmit="return confirm('¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= escapar($registro["id"]) ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="boton-eliminar"
                                                >
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="5" class="sin-resultados">
                                    No se encontraron registros.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>


    <footer>

        BANGTANVERSE © <?= date("Y") ?>
        <br>
        Panel de administración

    </footer>

</body>

</html>