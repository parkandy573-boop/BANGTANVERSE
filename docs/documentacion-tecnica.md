# BANGTANVERSE
## Documentación técnica

**Versión:** 1.0.0  
**Tipo de proyecto:** Enciclopedia digital de BTS.

### 1. Descripción general

BANGTANVERSE es una enciclopedia digital dedicada a BTS. Su propósito es organizar y presentar información relacionada con la historia del grupo, sus integrantes, álbumes, discografía, acontecimientos importantes y contenido multimedia.

El proyecto utiliza tecnologías web y archivos XML para almacenar y consultar información de manera estructurada.

### 2. Objetivo

Desarrollar una plataforma web que permita consultar información de BTS mediante una interfaz organizada, incorporando tecnologías como PHP, JavaScript y XML para el procesamiento y presentación de los datos.

### 3. Tecnologías utilizadas

- **HTML5:** estructura de las páginas.
- **CSS3:** diseño y presentación visual.
- **JavaScript:** interacción y manipulación del contenido.
- **PHP:** procesamiento del servidor.
- **XML:** almacenamiento estructurado de la información.
- **DTD:** definición de la estructura y validación del documento XML.
- **JSON:** formato de respuesta de la API.
- **XAMPP:** entorno de desarrollo local.

### 4. Organización del proyecto

El proyecto está organizado en las siguientes carpetas:

- **admin:** contiene el panel de administración y las operaciones para agregar, consultar, editar y eliminar registros.
- **api:** contiene los servicios que permiten consultar la información del catálogo.
- **assets:** almacena los archivos CSS, JavaScript e imágenes.
- **config:** contiene la configuración general del proyecto.
- **data:** almacena el catálogo XML y su definición DTD.
- **docs:** contiene la documentación técnica del proyecto.

### 5. Almacenamiento de información

La información principal se encuentra en el archivo `data/catalogo.xml`.

Este documento contiene registros de dos categorías:

- Integrantes: información de los siete miembros de BTS.
- Álbumes: información de los álbumes registrados en el catálogo.

El archivo `catalogo.dtd` define la estructura que deben seguir los registros XML.

### 6. API del proyecto

La API se encuentra en:

`api/catalogo.php`

Su función es consultar la información almacenada en el catálogo XML y devolverla en formato JSON.

Actualmente permite:

- Consultar todos los registros.
- Buscar un registro mediante su ID.
- Filtrar los registros por tipo.
- Obtener la información organizada en una respuesta JSON.

### 7. Pruebas realizadas

Se realizaron las siguientes pruebas para comprobar el funcionamiento de la API:

| Prueba | Resultado |
|---|---|
| Consulta por ID | Correcta |
| Filtro de integrantes | Correcto: 7 registros |
| Filtro de álbumes | Correcto: 14 registros |

Las tres pruebas devolvieron respuestas JSON válidas y confirmaron el funcionamiento de los filtros implementados.

### 8. Entorno de ejecución

El proyecto se ejecuta localmente mediante XAMPP, utilizando Apache como servidor web.

La dirección local del proyecto es:

`http://localhost/BANGTANVERSE/`

### 9. Versión del proyecto

**BANGTANVERSE 1.0.0**