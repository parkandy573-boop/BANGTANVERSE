<?php

// ==========================================
// BANGTANVERSE - PANEL DE ADMINISTRACIÓN
// ==========================================

// Cargar configuración general
require_once __DIR__ . '/../config/config.php';

// Obtener la ruta del catálogo XML
$rutaXML = RUTA_CATALOGO_XML;

// Inicializar contadores
$totalRegistros = 0;
$totalIntegrantes = 0;
$totalAlbumes = 0;

// Estado inicial del XML
$estadoXML = "No disponible";
$claseEstado = "estado-error";

// ==========================================
// VERIFICAR Y LEER EL CATÁLOGO XML
// ==========================================

if (existeCatalogoXML()) {

    // Evitar que se procesen entidades externas
    libxml_use_internal_errors(true);

    $catalogo = simplexml_load_file(
        $rutaXML,
        'SimpleXMLElement',
        LIBXML_NONET
    );

    if ($catalogo !== false) {

        $estadoXML = "Conectado";
        $claseEstado = "estado-correcto";

        // Contar registros
        $totalRegistros = count($catalogo->registro);

        // Clasificar registros
        foreach ($catalogo->registro as $registro) {

            $tipo = (string) $registro->tipo;

            if ($tipo === "Integrante") {
                $totalIntegrantes++;
            }

            if ($tipo === "Álbum") {
                $totalAlbumes++;
            }
        }

    } else {

        $estadoXML = "Error de lectura";
        $claseEstado = "estado-error";

    }

    // Limpiar errores de lectura XML
    libxml_clear_errors();
}

// ==========================================
// FECHA Y HORA ACTUAL
// ==========================================

// La zona horaria se configura desde config.php
$fechaActual = date("d/m/Y");
$horaActual = date("H:i");

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel administrativo | BANGTANVERSE</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        /* ==========================================
           PANEL ADMINISTRATIVO
        ========================================== */

        .admin-contenedor {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .admin-encabezado {
            text-align: center;
            margin-bottom: 35px;
        }

        .admin-encabezado h1 {
            color: #C4A1FF;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .admin-encabezado p {
            color: #D8CBEF;
        }

        /* TARJETAS DE ESTADÍSTICAS */

        .admin-estadisticas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .admin-tarjeta {
            background: #1D1730;
            border: 1px solid #49366B;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
        }

        .admin-tarjeta h3 {
            color: #C4A1FF;
            margin-bottom: 15px;
        }

        .admin-tarjeta .numero {
            color: #FFFFFF;
            font-size: 32px;
            font-weight: bold;
        }

        /* ESTADO DEL XML */

        .estado-correcto {
            color: #8BE9A8;
            font-weight: bold;
        }

        .estado-error {
            color: #FF8585;
            font-weight: bold;
        }

        /* OPCIONES ADMINISTRATIVAS */

        .admin-opciones {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .admin-opcion {
            background: #241B3B;
            border: 1px solid #60458D;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
        }

        .admin-opcion:hover {
            transform: translateY(-5px);
            background: #30234D;
        }

        .admin-opcion h3 {
            color: #C4A1FF;
            margin-bottom: 12px;
        }

        .admin-opcion p {
            color: #D8CBEF;
            margin-bottom: 18px;
        }

        .admin-opcion a {
            display: inline-block;
            background: #8B5CF6;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .admin-opcion a:hover {
            background: #A78BFA;
        }

        /* INFORMACIÓN DEL SISTEMA */

        .admin-informacion {
            background: #1D1730;
            border: 1px solid #49366B;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .admin-informacion h2 {
            color: #C4A1FF;
            margin-bottom: 18px;
        }

        .admin-informacion p {
            color: #D8CBEF;
            margin-bottom: 10px;
        }

        .admin-informacion strong {
            color: #FFFFFF;
        }

        /* PIE DEL PANEL */

        .admin-footer {
            text-align: center;
            color: #A99BBF;
            margin-top: 35px;
            padding: 20px;
            font-size: 14px;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {

            .admin-encabezado h1 {
                font-size: 25px;
            }

            .admin-contenedor {
                width: 94%;
            }

        }

    </style>

</head>

<body>

    <!-- ==========================================
         ENCABEZADO
    ========================================== -->

    <header class="header">

        <div class="logo">
            BANGTANVERSE
        </div>

        <nav class="nav">
            <a href="../index.php">Inicio</a>
            <a href="index.php">Administración</a>
        </nav>

    </header>


    <!-- ==========================================
         CONTENIDO PRINCIPAL
    ========================================== -->

    <main class="admin-contenedor">

        <section class="admin-encabezado">

            <h1>Panel de administración</h1>

            <p>
                Bienvenido al centro de gestión de BANGTANVERSE.
                Desde aquí puedes consultar y administrar la información
                del catálogo.
            </p>

        </section>


        <!-- ======================================
             ESTADÍSTICAS
        ======================================= -->

        <section class="admin-estadisticas">

            <article class="admin-tarjeta">

                <h3>Total de registros</h3>

                <div class="numero">
                    <?= $totalRegistros ?>
                </div>

            </article>


            <article class="admin-tarjeta">

                <h3>Integrantes</h3>

                <div class="numero">
                    <?= $totalIntegrantes ?>
                </div>

            </article>


            <article class="admin-tarjeta">

                <h3>Álbumes</h3>

                <div class="numero">
                    <?= $totalAlbumes ?>
                </div>

            </article>


            <article class="admin-tarjeta">

                <h3>Estado del catálogo XML</h3>

                <div class="<?= escaparHTML($claseEstado) ?>">
                    <?= escaparHTML($estadoXML) ?>
                </div>

            </article>

        </section>


        <!-- ======================================
             OPCIONES ADMINISTRATIVAS
        ======================================= -->

        <section class="admin-opciones">

            <article class="admin-opcion">

                <h3>Administrar catálogo</h3>

                <p>
                    Consulta, busca, edita y elimina
                    los registros existentes.
                </p>

                <a href="catalogo.php">
                    Administrar registros
                </a>

            </article>


            <article class="admin-opcion">

                <h3>Catálogo público</h3>

                <p>
                    Visualiza los integrantes y álbumes
                    disponibles para los visitantes.
                </p>

                <a href="../catalogo.php">
                    Ver catálogo
                </a>

            </article>


            <article class="admin-opcion">

                <h3>Página principal</h3>

                <p>
                    Regresa a la página principal
                    de BANGTANVERSE.
                </p>

                <a href="../index.php">
                    Ir al inicio
                </a>

            </article>

        </section>


        <!-- ======================================
             INFORMACIÓN DEL SISTEMA
        ======================================= -->

        <section class="admin-informacion">

            <h2>Información del sistema</h2>

            <p>
                <strong>Proyecto:</strong>
                <?= escaparHTML(NOMBRE_PROYECTO) ?>
            </p>

            <p>
                <strong>Versión:</strong>
                <?= escaparHTML(VERSION_PROYECTO) ?>
            </p>

            <p>
                <strong>Almacenamiento:</strong>
                Archivo XML
            </p>

            <p>
                <strong>Procesamiento:</strong>
                PHP y SimpleXML
            </p>

            <p>
                <strong>Fecha actual:</strong>
                <?= escaparHTML($fechaActual) ?>
            </p>

            <p>
                <strong>Hora actual:</strong>
                <?= escaparHTML($horaActual) ?>
            </p>

        </section>


        <!-- ======================================
             PIE DEL PANEL
        ======================================= -->

        <footer class="admin-footer">

            <p>
                BANGTANVERSE |
                PANEL ADMINISTRATIVO |
                VERSIÓN <?= escaparHTML(VERSION_PROYECTO) ?>
            </p>

        </footer>

    </main>

</body>

</html>