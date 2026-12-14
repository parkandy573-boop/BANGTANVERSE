document.addEventListener("DOMContentLoaded", () => {

    // ==========================================
    // BANGTANVERSE - GALERÍA MULTIMEDIA
    // ==========================================

    const rutaImagenes = "assets/img/galeria/";

    // ==========================================
    // REGISTRO DE IMÁGENES
    // Se conserva el orden original para mantener
    // la correspondencia con galeria-detalle.php.
    // ==========================================

    const imagenes = [

        // ======================================
        // BTS GRUPAL
        // ======================================

        {
            archivo: "Arirang photo .jpg",
            titulo: "BTS - ARIRANG",
            categoria: "BTS grupal",
            descripcion: "Fotografía grupal relacionada con ARIRANG."
        },
        {
            archivo: "BTS – ARIRANG.jpg",
            titulo: "BTS - ARIRANG",
            categoria: "BTS grupal",
            descripcion: "Una imagen de los siete integrantes."
        },
        {
            archivo: "BTS – LOVE YOURSELF.jpg",
            titulo: "BTS - LOVE YOURSELF",
            categoria: "BTS grupal",
            descripcion: "Una fotografía de la era LOVE YOURSELF."
        },
        {
            archivo: "BTS – Proof.jpg",
            titulo: "BTS - PROOF",
            categoria: "BTS grupal",
            descripcion: "BTS durante la etapa de PROOF."
        },
        {
            archivo: "BTS fotografía promocional.jpg",
            titulo: "Fotografía promocional",
            categoria: "BTS grupal",
            descripcion: "Fotografía promocional de BTS."
        },
        {
            archivo: "BTS grupal.jpg",
            titulo: "BTS",
            categoria: "BTS grupal",
            descripcion: "Los siete integrantes de BTS."
        },

        // ======================================
        // INTEGRANTES
        // ======================================

        {
            archivo: "Hoseok.jpg",
            titulo: "j-hope",
            categoria: "Integrantes",
            descripcion: "Jung Hoseok, integrante de BTS."
        },
        {
            archivo: "Jk.jpg",
            titulo: "Jung Kook",
            categoria: "Integrantes",
            descripcion: "Jeon Jung Kook, integrante de BTS."
        },
        {
            archivo: "Nam.jpg",
            titulo: "RM",
            categoria: "Integrantes",
            descripcion: "Kim Namjoon, líder de BTS."
        },
        {
            archivo: "PARK .jpg",
            titulo: "PARK",
            categoria: "Integrantes",
            descripcion: "Fotografía individual de un integrante."
        },
        {
            archivo: "Seok jin.jpg",
            titulo: "Jin",
            categoria: "Integrantes",
            descripcion: "Kim Seokjin, integrante de BTS."
        },
        {
            archivo: "TAE .jpg",
            titulo: "V",
            categoria: "Integrantes",
            descripcion: "Kim Taehyung, integrante de BTS."
        },
        {
            archivo: "Yoongi.jpg",
            titulo: "SUGA",
            categoria: "Integrantes",
            descripcion: "Min Yoongi, integrante de BTS."
        },

        // ======================================
        // ÁLBUMES Y ERAS MUSICALES
        // ======================================

        {
            archivo: "BE era.jpg",
            titulo: "BE",
            categoria: "Álbumes",
            descripcion: "Concepto visual de la era BE."
        },
        {
            archivo: "Danger.jpg",
            titulo: "DARK & WILD",
            categoria: "Álbumes",
            descripcion: "Imagen relacionada con Danger."
        },
        {
            archivo: "Map Of the Soul 7 era.jpg",
            titulo: "MAP OF THE SOUL: 7",
            categoria: "Álbumes",
            descripcion: "Concepto visual de MAP OF THE SOUL: 7."
        },
        {
            archivo: "Proof era.jpg",
            titulo: "PROOF",
            categoria: "Álbumes",
            descripcion: "Concepto visual de PROOF."
        },
        {
            archivo: "Tear era.jpg",
            titulo: "LOVE YOURSELF: TEAR",
            categoria: "Álbumes",
            descripcion: "Concepto visual de LOVE YOURSELF: TEAR."
        },
        {
            archivo: "Wings era.jpg",
            titulo: "WINGS",
            categoria: "Álbumes",
            descripcion: "Concepto visual de WINGS."
        },
        {
            archivo: "Young Forever.jpg",
            titulo: "THE MOST BEAUTIFUL MOMENT IN LIFE: YOUNG FOREVER",
            categoria: "Álbumes",
            descripcion: "Concepto visual de Young Forever."
        },

        // ======================================
        // PRESENTACIONES Y CONCIERTOS
        // ======================================

        {
            archivo: "ARIRANG Comeback Live concierto.jpg",
            titulo: "ARIRANG Comeback Live",
            categoria: "Presentaciones",
            descripcion: "Presentación relacionada con el regreso de BTS."
        },
        {
            archivo: "LOVE YOURSELF SPEAK YOURSELF concierto.jpg",
            titulo: "LOVE YOURSELF: SPEAK YOURSELF",
            categoria: "Presentaciones",
            descripcion: "Presentación de la gira LOVE YOURSELF."
        },
        {
            archivo: "Permission to Dance On Stage concierto.jpg",
            titulo: "PERMISSION TO DANCE ON STAGE",
            categoria: "Presentaciones",
            descripcion: "Presentación de Permission to Dance On Stage."
        },
        {
            archivo: "The Wings Tour .jpg",
            titulo: "THE WINGS TOUR",
            categoria: "Presentaciones",
            descripcion: "Recuerdo de la gira The Wings Tour."
        },
        {
            archivo: "Yet to Come in Busan concierto.jpg",
            titulo: "YET TO COME IN BUSAN",
            categoria: "Presentaciones",
            descripcion: "Presentación de Yet to Come in Busan."
        }

    ];

    // ==========================================
    // ELEMENTOS HTML
    // ==========================================

    const galeriaGrid = document.getElementById("galeria-grid");

    const contador = document.getElementById("galeria-contador");

    const mensajeVacio = document.getElementById("galeria-vacia");

    // ==========================================
    // COMPROBAR ELEMENTOS
    // ==========================================

    if (!galeriaGrid || !contador || !mensajeVacio) {

        console.error(
            "No se encontraron los elementos de la galería."
        );

        return;

    }

    // ==========================================
    // ASIGNAR IDENTIFICADORES
    // ==========================================

    const imagenesRegistradas = imagenes.map((imagen, indice) => ({

        ...imagen,

        id: indice + 1

    }));

    // ==========================================
    // DEFINIR LAS CUATRO SECCIONES
    // ==========================================

    const secciones = [

        {
            nombre: "BTS GRUPAL",
            categoria: "BTS grupal",
            descripcion: "Los siete integrantes en diferentes etapas."
        },

        {
            nombre: "INTEGRANTES",
            categoria: "Integrantes",
            descripcion: "Fotografías individuales de los miembros de BTS."
        },

        {
            nombre: "ÁLBUMES Y ERAS MUSICALES",
            categoria: "Álbumes",
            descripcion: "Un recorrido visual por sus distintas eras."
        },

        {
            nombre: "PRESENTACIONES Y CONCIERTOS",
            categoria: "Presentaciones",
            descripcion: "Momentos especiales sobre el escenario."
        }

    ];

    // ==========================================
    // CONSTRUIR RUTA DE IMAGEN
    // ==========================================

    function obtenerRutaImagen(archivo) {

        const ruta = new URL(
            rutaImagenes + encodeURIComponent(archivo),
            document.baseURI
        );

        // Mantener la versión utilizada para actualizar caché.
        ruta.searchParams.set("v", "2");

        return ruta.href;

    }

    // ==========================================
    // MOSTRAR GALERÍA
    // ==========================================

    function mostrarImagenes() {

        galeriaGrid.innerHTML = "";

        // ======================================
        // RECORRER SECCIONES
        // ======================================

        secciones.forEach((seccion, indiceSeccion) => {

            const imagenesSeccion = imagenesRegistradas.filter(
                imagen => imagen.categoria === seccion.categoria
            );

            // Crear sección.
            const contenedorSeccion = document.createElement("section");

            contenedorSeccion.className = "galeria-seccion";

            contenedorSeccion.setAttribute(
                "aria-labelledby",
                "galeria-seccion-" + indiceSeccion
            );

            // ==================================
            // ENCABEZADO
            // ==================================

            const encabezado = document.createElement("div");

            encabezado.className = "galeria-seccion-encabezado";

            const tituloSeccion = document.createElement("h2");

            tituloSeccion.id =
                "galeria-seccion-" + indiceSeccion;

            tituloSeccion.textContent = seccion.nombre;

            const descripcionSeccion = document.createElement("p");

            descripcionSeccion.textContent = seccion.descripcion;

            encabezado.appendChild(tituloSeccion);

            encabezado.appendChild(descripcionSeccion);

            // ==================================
            // CONTENEDOR DE FOTOGRAFÍAS
            // ==================================

            const cuadrícula = document.createElement("div");

            cuadrícula.className = "galeria-grid-seccion";

            // ==================================
            // CREAR TARJETAS
            // ==================================

            imagenesSeccion.forEach(imagen => {

                // Enlace.
                const tarjeta = document.createElement("a");

                tarjeta.className = "galeria-card";

                tarjeta.href =
                    "galeria-detalle.php?id=" +
                    encodeURIComponent(imagen.id);

                tarjeta.setAttribute(
                    "aria-label",
                    "Ver fotografía: " + imagen.titulo
                );

                // Imagen.
                const imagenElemento = document.createElement("img");

                imagenElemento.src = obtenerRutaImagen(
                    imagen.archivo
                );

                imagenElemento.alt = imagen.titulo;

                imagenElemento.loading = "lazy";

                imagenElemento.decoding = "async";

                // ==================================
                // ERROR DE CARGA
                // ==================================

                imagenElemento.addEventListener("error", () => {

                    console.error(
                        "No se pudo cargar la imagen:",
                        imagen.archivo,
                        imagenElemento.src
                    );

                    imagenElemento.classList.add("imagen-error");

                });

                // ==================================
                // INFORMACIÓN
                // ==================================

                const informacion = document.createElement("div");

                informacion.className = "galeria-card-info";

                const titulo = document.createElement("h3");

                titulo.textContent = imagen.titulo;

                const descripcion = document.createElement("p");

                descripcion.textContent = imagen.descripcion;

                // ==================================
                // CONSTRUIR TARJETA
                // ==================================

                informacion.appendChild(titulo);

                informacion.appendChild(descripcion);

                tarjeta.appendChild(imagenElemento);

                tarjeta.appendChild(informacion);

                cuadrícula.appendChild(tarjeta);

            });

            // ==================================
            // AGREGAR SECCIÓN A LA GALERÍA
            // ==================================

            contenedorSeccion.appendChild(encabezado);

            contenedorSeccion.appendChild(cuadrícula);

            galeriaGrid.appendChild(contenedorSeccion);

        });

        // ======================================
        // ACTUALIZAR CONTADOR
        // ======================================

        contador.textContent =
            imagenesRegistradas.length + " Fotografías";

        // ======================================
        // MENSAJE DE GALERÍA VACÍA
        // ======================================

        mensajeVacio.style.display =
            imagenesRegistradas.length === 0
                ? "block"
                : "none";

    }

    // ==========================================
    // INICIAR GALERÍA
    // ==========================================

    mostrarImagenes();

    // ==========================================
    // INFORMACIÓN DE CONTROL
    // ==========================================

    console.log(
        "BANGTANVERSE: galería iniciada correctamente."
    );

    console.log(
        "Total de imágenes registradas:",
        imagenesRegistradas.length
    );

    console.log(
        "Total de secciones:",
        secciones.length
    );

});