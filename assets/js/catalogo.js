document.addEventListener("DOMContentLoaded", cargarCatalogo);

// =====================================================
// BANGTANVERSE - CATÁLOGO
// =====================================================


// =====================================================
// MAPEO DE IMÁGENES
// Relaciona los nombres del XML con los archivos reales.
// =====================================================

const imagenesCatalogo = {

    // INTEGRANTES
    "RM": "integrantes/RM.jpg",
    "Jin": "integrantes/Jin.jpg",
    "SUGA": "integrantes/SUGA.jpg",
    "j-hope": "integrantes/j-hope.jpg",
    "Jimin": "integrantes/Jimin.jpg",
    "V": "integrantes/V.jpg",
    "Jung Kook": "integrantes/Jung Kook.jpg",

    // ÁLBUMES
    "2 Cool 4 Skool": "albumes/2 Cool 4 Skool.jpg",
    "O!RUL8,2?": "albumes/O!RUL8,2.jpg",
    "Skool Luv Affair": "albumes/Skool Luv Affair.jpg",
    "Dark & Wild": "albumes/Dark & Wild.jpg",

    "The Most Beautiful Moment in Life: Young Forever":
        "albumes/The Most Beautiful Moment in Life Young Forever.jpg",

    "Wings": "albumes/Wings.jpg",

    "Love Yourself: Tear":
        "albumes/Love Yourself Tear.jpg",

    "Map of the Soul: 7":
        "albumes/Map of the Soul 7.jpg",

    "Love Yourself: Her":
        "albumes/Love Yourself Her.jpg",

    "Love Yourself: Answer":
        "albumes/Love Yourself Answer.jpg",

    "Map of the Soul: Persona":
        "albumes/Map of the Soul Persona.jpg",

    "BE": "albumes/BE.jpg",

    "Proof": "albumes/Proof.jpg",

    "ARIRANG": "albumes/ARIRANG.jpg"

};


// =====================================================
// NORMALIZACIÓN DE TEXTO
// Evita diferencias por mayúsculas, espacios y acentos.
// =====================================================

function normalizarNombre(nombre) {

    return String(nombre)
        .trim()
        .toLocaleLowerCase("es")
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/\s+/g, " ");

}


// =====================================================
// OBTENER TEXTO DE UN ELEMENTO XML
// =====================================================

function obtenerTexto(registro, selector) {

    const elemento = registro.querySelector(selector);

    return elemento
        ? elemento.textContent.trim()
        : "";

}


// =====================================================
// CREAR ELEMENTO DE TEXTO
// =====================================================

function crearTexto(etiqueta, texto, etiquetaFuerte = "") {

    const elemento = document.createElement(etiqueta);

    if (etiquetaFuerte) {

        const fuerte = document.createElement("strong");

        fuerte.textContent = etiquetaFuerte;

        elemento.appendChild(fuerte);

        elemento.appendChild(
            document.createTextNode(" " + texto)
        );

    } else {

        elemento.textContent = texto;

    }

    return elemento;

}


// =====================================================
// OBTENER IMAGEN DEL REGISTRO
// =====================================================

function obtenerImagen(nombre) {

    const claveImagen = Object.keys(imagenesCatalogo).find(clave => {

        return normalizarNombre(clave) === normalizarNombre(nombre);

    });

    return claveImagen
        ? imagenesCatalogo[claveImagen]
        : null;

}


// =====================================================
// FUNCIÓN PRINCIPAL DEL CATÁLOGO
// =====================================================

async function cargarCatalogo() {

    const contenedor = document.getElementById("catalogGrid");

    const mensaje = document.getElementById("catalogMessage");

    if (!contenedor || !mensaje) {

        console.error(
            "No se encontraron los elementos del catálogo."
        );

        return;

    }

    try {

        // ==========================================
        // CARGAR ARCHIVO XML
        // ==========================================

        const respuesta = await fetch("data/catalogo.xml");

        if (!respuesta.ok) {

            throw new Error(
                "No se pudo cargar el XML. Código: " +
                respuesta.status
            );

        }

        const contenidoXML = await respuesta.text();

        // ==========================================
        // INTERPRETAR XML
        // ==========================================

        const parser = new DOMParser();

        const xml = parser.parseFromString(
            contenidoXML,
            "application/xml"
        );

        const errorXML = xml.querySelector("parsererror");

        if (errorXML) {

            throw new Error(
                "El archivo XML contiene errores."
            );

        }

        // ==========================================
        // OBTENER REGISTROS
        // ==========================================

        const registros = Array.from(
            xml.querySelectorAll("catalogo > registro")
        );

        if (registros.length === 0) {

            throw new Error(
                "No se encontraron registros en el XML."
            );

        }

        // ==========================================
        // SEPARAR INTEGRANTES Y ÁLBUMES
        // ==========================================

        const integrantes = [];

        const albumes = [];

        registros.forEach(registro => {

            const tipo = normalizarNombre(
                obtenerTexto(registro, "tipo")
            );

            if (tipo === "integrante") {

                integrantes.push(registro);

            } else if (tipo === "album") {

                albumes.push(registro);

            }

        });

        // ==========================================
        // ORDENAR ÁLBUMES POR AÑO
        // ==========================================

        albumes.sort((a, b) => {

            const anioA = parseInt(
                obtenerTexto(a, "anio") || "0",
                10
            );

            const anioB = parseInt(
                obtenerTexto(b, "anio") || "0",
                10
            );

            return anioA - anioB;

        });

        // ==========================================
        // UNIR REGISTROS
        // ==========================================

        const registrosOrdenados = [
            ...integrantes,
            ...albumes
        ];

        // ==========================================
        // LIMPIAR CATÁLOGO
        // ==========================================

        contenedor.innerHTML = "";

        // Ruta base de las imágenes.
        const rutaBaseImagen = new URL(
            "assets/img/",
            document.baseURI
        );

        // Contadores.
        let imagenesAsignadas = 0;

        let imagenesSinMapeo = 0;

        let registrosSinImagen = [];

        // ==========================================
        // CREAR TARJETAS
        // ==========================================

        registrosOrdenados.forEach(registro => {

            // ======================================
            // OBTENER INFORMACIÓN DEL XML
            // ======================================

            const id = registro.getAttribute("id");

            const tipo = obtenerTexto(registro, "tipo");

            const nombre = obtenerTexto(registro, "nombre");

            const anio = obtenerTexto(registro, "anio");

            const descripcion = obtenerTexto(
                registro,
                "descripcion"
            );

            // Evitar registros incompletos.
            if (!id || !nombre) {

                console.warn(
                    "Se omitió un registro incompleto:",
                    registro
                );

                return;

            }

            // ======================================
            // CREAR TARJETA
            // ======================================

            const tarjeta = document.createElement("article");

            tarjeta.classList.add("featured-card");

            // ======================================
            // AGREGAR IMAGEN
            // ======================================

            const rutaImagen = obtenerImagen(nombre);

            if (rutaImagen) {

                const imagen = document.createElement("img");

                imagen.src = new URL(
                    rutaImagen,
                    rutaBaseImagen
                ).href;

                imagen.alt = nombre;

                imagen.classList.add("catalog-image");

                imagen.loading = "lazy";

                imagen.addEventListener("error", () => {

                    imagen.classList.add("image-error");

                    console.error(
                        "No se pudo cargar la imagen:",
                        nombre,
                        imagen.src
                    );

                });

                tarjeta.appendChild(imagen);

                imagenesAsignadas++;

            } else {

                imagenesSinMapeo++;

                registrosSinImagen.push(nombre);

                console.warn(
                    "No existe una imagen asignada para:",
                    nombre
                );

            }

            // ======================================
            // IDENTIFICADOR
            // ======================================

            const identificador = document.createElement("p");

            identificador.textContent = "ID: " + id;

            // ======================================
            // NOMBRE
            // ======================================

            const titulo = document.createElement("h3");

            titulo.textContent = nombre;

            // ======================================
            // CATEGORÍA
            // ======================================

            const categoria = crearTexto(
                "p",
                tipo,
                "Categoría:"
            );

            // ======================================
            // AÑO
            // ======================================

            const fecha = crearTexto(
                "p",
                anio,
                "Año:"
            );

            // ======================================
            // DESCRIPCIÓN
            // ======================================

            const detalle = document.createElement("p");

            detalle.textContent = descripcion;

            // ======================================
            // AGREGAR CONTENIDO
            // ======================================

            tarjeta.appendChild(identificador);

            tarjeta.appendChild(titulo);

            tarjeta.appendChild(categoria);

            tarjeta.appendChild(fecha);

            tarjeta.appendChild(detalle);

            // ======================================
            // ENLACE A LA FICHA INDIVIDUAL
            // ======================================

            const enlace = document.createElement("a");

            enlace.href =
                `detalle.php?id=${encodeURIComponent(id)}`;

            enlace.classList.add("catalog-card-link");

            enlace.setAttribute(
                "aria-label",
                `Consultar ficha de ${nombre}`
            );

            enlace.appendChild(tarjeta);

            contenedor.appendChild(enlace);

        });

        // ==========================================
        // MENSAJE FINAL
        // ==========================================

        mensaje.textContent =
            `Se encontraron ${registrosOrdenados.length} registros en BANGTANVERSE.`;

        // ==========================================
        // INFORMACIÓN DE CONTROL
        // ==========================================

        console.log(
            "BANGTANVERSE: catálogo cargado correctamente."
        );

        console.log(
            "Registros encontrados:",
            registrosOrdenados.length
        );

        console.log(
            "Integrantes:",
            integrantes.length
        );

        console.log(
            "Álbumes:",
            albumes.length
        );

        console.log(
            "Imágenes asignadas:",
            imagenesAsignadas
        );

        console.log(
            "Registros sin imagen:",
            imagenesSinMapeo
        );

        console.log(
            "Registros sin imagen asignada:",
            registrosSinImagen
        );

        console.log(
            "Tarjetas creadas:",
            contenedor.querySelectorAll(".catalog-card-link").length
        );

    } catch (error) {

        mensaje.textContent =
            "Error: " + error.message;

        console.error(
            "Error al cargar el catálogo:",
            error
        );

    }

}