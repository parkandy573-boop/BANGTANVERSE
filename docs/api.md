# BANGTANVERSE
## Documentación de la API

**Versión:** 1.0.0

### 1. Descripción

La API de BANGTANVERSE permite consultar los registros almacenados en el archivo XML del proyecto y obtenerlos en formato JSON.

Su implementación utiliza PHP y SimpleXML para procesar la información.

### 2. Ubicación

El archivo encargado de proporcionar este servicio es:

`api/catalogo.php`

### 3. Método de solicitud

La API acepta solicitudes mediante el método:

**GET**

Las solicitudes permiten consultar los registros sin modificar la información almacenada.

### 4. Consultar todos los registros

Para obtener todos los registros del catálogo:

`http://localhost/BANGTANVERSE/api/catalogo.php`

La respuesta incluye:
- Estado de la solicitud.
- Nombre del proyecto.
- Versión de la API.
- Cantidad total de registros.
- Información de cada registro.

### 5. Buscar por identificador

Se puede consultar un registro específico utilizando el parámetro `id`.

Ejemplo:

`http://localhost/BANGTANVERSE/api/catalogo.php?id=1`

Esta solicitud devuelve únicamente el registro cuyo identificador sea 1.

### 6. Filtrar por categoría

La API permite filtrar los registros mediante el parámetro `tipo`.

**Consultar integrantes:**

`http://localhost/BANGTANVERSE/api/catalogo.php?tipo=Integrante`

**Consultar álbumes:**

`http://localhost/BANGTANVERSE/api/catalogo.php?tipo=Álbum`

### 7. Formato de respuesta

La API devuelve información en formato JSON.

Su estructura general contiene los siguientes elementos:

| Elemento | Descripción |
|---|---|
| correcto | Indica si la solicitud se procesó correctamente. |
| proyecto | Nombre del proyecto. |
| version | Versión de la API. |
| total | Cantidad de registros encontrados. |
| registros | Información de los registros consultados. |

### 8. Pruebas de funcionamiento

Se realizaron tres pruebas:

| Solicitud | Resultado |
|---|---|
| `?id=1` | Se obtuvo el registro de RM. |
| `?tipo=Integrante` | Se obtuvieron 7 integrantes. |
| `?tipo=Álbum` | Se obtuvieron 14 álbumes. |

Las pruebas confirmaron que la API puede recuperar información del catálogo XML, aplicar filtros y entregar respuestas en formato JSON.

### 9. Consideraciones

- La información se obtiene del archivo `data/catalogo.xml`.
- La API no utiliza una base de datos SQL.
- Los filtros permiten consultar información específica.
- Las respuestas se generan dinámicamente a partir del contenido del catálogo.