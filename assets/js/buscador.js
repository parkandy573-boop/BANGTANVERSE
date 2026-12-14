// ==========================================
// BANGTANVERSE - BUSCADOR GENERAL
// ==========================================

document.addEventListener("DOMContentLoaded", () => {

    const searchInput = document.getElementById("searchInput");
    const searchButton = document.getElementById("searchButton");
    const searchResults = document.getElementById("searchResults");
    const searchResultsList = document.getElementById("searchResultsList");
    const closeSearch = document.getElementById("closeSearch");

    // Verificar que existan los elementos del buscador.
    if (
        !searchInput ||
        !searchButton ||
        !searchResults ||
        !searchResultsList ||
        !closeSearch
    ) {
        return;
    }

    // ==========================================
    // PÁGINAS DEL PROYECTO
    // ==========================================

    const paginas = [
        { nombre: "Inicio", archivo: "index.php" },
        { nombre: "Historia", archivo: "historia.php" },
        { nombre: "Catálogo", archivo: "catalogo.php" },
        { nombre: "Fichas informativas", archivo: "fichas.php" },
        { nombre: "Línea del tiempo", archivo: "linea-tiempo.php" },
        { nombre: "Galería multimedia", archivo: "galeria.php" },
        { nombre: "Curiosidades", archivo: "curiosidades.php" },
        { nombre: "Acerca de", archivo: "acerca.php" }
    ];

    let indiceBusqueda = [];
    let indiceCargado = false;
    let cargandoIndice = null;

    // ==========================================
    // NORMALIZAR TEXTO
    // ==========================================

    function normalizar(texto) {

        return String(texto)
            .toLocaleLowerCase("es")
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/\s+/g, " ")
            .trim();

    }

    // ==========================================
    // OBTENER TEXTO DE LAS PÁGINAS
    // ==========================================

    async function cargarPagina(pagina) {

        try {

            const respuesta = await fetch(pagina.archivo);

            if (!respuesta.ok) {
                throw new Error(
                    "No se pudo cargar " + pagina.archivo
                );
            }

            const html = await respuesta.text();

            const documento = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            const contenido = documento.querySelector(
                "main, .content, .main-content"
            ) || documento.body;

            const copia = contenido.cloneNode(true);

            // Eliminar elementos que no aportan información.
            copia.querySelectorAll(
                "script, style, nav, header, footer, button, input"
            ).forEach(elemento => elemento.remove());

            const texto = copia.textContent
                .replace(/\s+/g, " ")
                .trim();

            indiceBusqueda.push({
                titulo: pagina.nombre,
                contenido: texto,
                url: pagina.archivo
            });

        } catch (error) {

            console.warn(
                "No se pudo indexar:",
                pagina.archivo,
                error
            );

        }

    }

    // ==========================================
    // OBTENER INFORMACIÓN DEL CATÁLOGO XML
    // ==========================================

    async function cargarCatalogo() {

        try {

            const respuesta = await fetch("data/catalogo.xml");

            if (!respuesta.ok) {
                throw new Error(
                    "No se pudo cargar catalogo.xml"
                );
            }

            const contenidoXML = await respuesta.text();

            const documentoXML = new DOMParser().parseFromString(
                contenidoXML,
                "application/xml"
            );

            // Comprobar errores de lectura del XML.
            if (documentoXML.querySelector("parsererror")) {
                throw new Error(
                    "El archivo XML contiene un error."
                );
            }

            const raiz = documentoXML.documentElement;

            // Obtener los registros directamente del catálogo.
            const registros = Array.from(
                raiz.children
            ).filter(registro => registro.tagName === "registro");

            registros.forEach(registro => {

                const id = registro.getAttribute("id") || "";

                const tipoElemento = registro.querySelector("tipo");
                const nombreElemento = registro.querySelector("nombre");

                const tipo = tipoElemento
                    ? tipoElemento.textContent.trim()
                    : "";

                const nombre = nombreElemento
                    ? nombreElemento.textContent.trim()
                    : "Registro sin nombre";

                const contenido = registro.textContent
                    .replace(/\s+/g, " ")
                    .trim();

                if (!id) {
                    return;
                }

                indiceBusqueda.push({

                    titulo: nombre,

                    contenido: tipo + " " + contenido,

                    url: "detalle.php?id=" +
                        encodeURIComponent(id)

                });

            });

        } catch (error) {

            console.warn(
                "No se pudo indexar el catálogo XML:",
                error
            );

        }

    }

    // ==========================================
    // CONSTRUIR EL ÍNDICE GENERAL
    // ==========================================

    async function prepararIndice() {

        if (indiceCargado) {
            return;
        }

        if (cargandoIndice) {
            return cargandoIndice;
        }

        cargandoIndice = (async () => {

            const tareas = paginas.map(
                pagina => cargarPagina(pagina)
            );

            tareas.push(cargarCatalogo());

            await Promise.all(tareas);

            indiceCargado = true;

        })();

        return cargandoIndice;

    }

    // ==========================================
    // MOSTRAR RESULTADOS
    // ==========================================

    function mostrarResultados(coincidencias, consulta) {

        searchResultsList.innerHTML = "";

        searchResults.hidden = false;

        // Cuando no existen coincidencias.
        if (coincidencias.length === 0) {

            const mensaje = document.createElement("p");

            mensaje.className = "search-empty";

            mensaje.textContent =
                `No encontramos resultados para "${consulta}".`;

            searchResultsList.appendChild(mensaje);

            return;

        }

        // Contador de resultados.
        const contador = document.createElement("p");

        contador.className = "search-count";

        contador.textContent =
            `Encontramos ${coincidencias.length} resultado(s).`;

        searchResultsList.appendChild(contador);

        // Mostrar un máximo de 15 resultados.
        coincidencias.slice(0, 15).forEach(resultado => {

            const tarjeta = document.createElement("a");

            tarjeta.className = "search-result-card";

            tarjeta.href = resultado.url;

            // Título.
            const titulo = document.createElement("h3");

            titulo.textContent = resultado.titulo;

            // Descripción.
            const descripcion = document.createElement("p");

            const texto = resultado.contenido;

            const textoNormalizado = normalizar(texto);

            const consultaNormalizada = normalizar(consulta);

            const posicion = textoNormalizado.indexOf(
                consultaNormalizada
            );

            let fragmento = texto;

            if (posicion >= 0) {

                const inicio = Math.max(0, posicion - 65);

                const final = Math.min(
                    texto.length,
                    posicion + consulta.length + 100
                );

                fragmento =
                    (inicio > 0 ? "..." : "") +
                    texto.substring(inicio, final) +
                    (final < texto.length ? "..." : "");

            }

            descripcion.textContent = fragmento;

            // Texto del enlace.
            const enlace = document.createElement("span");

            enlace.textContent = "Ver contenido →";

            tarjeta.appendChild(titulo);
            tarjeta.appendChild(descripcion);
            tarjeta.appendChild(enlace);

            searchResultsList.appendChild(tarjeta);

        });

    }

    // ==========================================
    // EJECUTAR BÚSQUEDA
    // ==========================================

    async function buscar() {

        const consulta = searchInput.value.trim();

        if (!consulta) {

            searchInput.focus();

            return;

        }

        searchResults.hidden = false;

        searchResultsList.textContent =
            "Buscando en BANGTANVERSE...";

        await prepararIndice();

        const palabras = normalizar(consulta)
            .split(" ")
            .filter(Boolean);

        const coincidencias = indiceBusqueda

            .map(elemento => {

                const textoCompleto = normalizar(
                    elemento.titulo + " " + elemento.contenido
                );

                const coincide = palabras.every(palabra =>
                    textoCompleto.includes(palabra)
                );

                return coincide ? elemento : null;

            })

            .filter(Boolean);

        mostrarResultados(coincidencias, consulta);

    }

    // ==========================================
    // EVENTOS DEL BUSCADOR
    // ==========================================

    // Buscar con el botón.
    searchButton.addEventListener("click", buscar);

    // Buscar al presionar Enter.
    searchInput.addEventListener("keydown", evento => {

        if (evento.key === "Enter") {

            evento.preventDefault();

            buscar();

        }

    });

    // Cerrar resultados.
    closeSearch.addEventListener("click", () => {

        searchResults.hidden = true;

    });

});