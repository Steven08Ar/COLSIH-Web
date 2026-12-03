# Cómo publicar contenido en el sitio

El contenido vive en archivos del repositorio. No hay panel ni base de datos.

| Qué | Archivo |
|---|---|
| Noticias | `resources/content/noticias.json` |
| Testimonios | `resources/content/testimonios.json` |
| Equipo | `resources/content/equipo_members.json` |
| Preguntas frecuentes | `resources/content/preguntas_frecuentes.json` |
| Recorrido 360 | `resources/content/tours.json`, `scenes.json`, `hotspots.json` |
| Deportes | `resources/content/deportes_carrusel.json`, `torneo_partidos.json` |

## Reglas generales

- Cada archivo es una lista `[ {...}, {...} ]`. Los elementos van separados por coma y **el último no lleva coma**.
- Cada elemento necesita un `id` que no se repita en ese archivo. Usa el mayor que exista más 1.
- Para ocultar algo sin borrarlo, pon `"activo": false` (sirve en noticias, testimonios, equipo, preguntas, banners y tour).
- Un archivo mal escrito hace que las páginas que lo usan muestren error. Pruébalo antes de desplegar.

## Imágenes

- Guárdalas en `public/contenido/<sección>/` y escribe la ruta así: `"/contenido/noticias/eventos/foto.jpg"`.
- También sirve una dirección completa de `https://media.colsih.edu.co/...`.
- Usa nombres sin espacios ni tildes y comprime las fotos antes (idealmente menos de 500 KB).

## Agregar una noticia

Añade un elemento en `noticias.json`:

```json
{
    "id": 8,
    "titulo": "Título de la noticia",
    "slug": "titulo-de-la-noticia",
    "resumen": "Una o dos frases que aparecen en la tarjeta.",
    "imagen": "/contenido/noticias/eventos/portada.jpg",
    "bloques": [
        { "tipo": "titulo", "level": "h3", "contenido": "Un subtítulo" },
        { "tipo": "texto", "contenido": "El texto de la noticia." },
        { "tipo": "imagen", "imagen": "/contenido/noticias/eventos/foto.jpg", "leyenda": "Pie de foto" }
    ],
    "categoria": "evento",
    "seccion": "general",
    "es_deporte": false,
    "activo": true,
    "publicado_en": "2026-12-02 00:00:00",
    "created_at": "2026-12-02 00:00:00"
}
```

- `slug` es la dirección de la noticia (`/noticias/titulo-de-la-noticia`): minúsculas, sin tildes, con guiones y sin repetir.
- La página de la noticia muestra lo que está en `bloques`. El campo `contenido` de las noticias antiguas no se muestra.
- `publicado_en` ordena las noticias. Con una fecha futura (hora UTC) no aparece en los listados hasta ese momento, pero se puede abrir por su dirección.
- `categoria` usadas hoy: `evento`, `noticia`, `comunicado`. Con `preescolar` aparece en la página de Preescolar.
- Para que salga en Deportes pon `"es_deporte": true`.
- Otros tipos de bloque: `hero`, `separador`, `video`, `cita`, `ficha`, `lista`, `boton`, `espaciador`. Para usarlos, copia uno de una noticia existente o revisa `resources/js/Pages/Noticias/Show.jsx`.

## Agregar un testimonio

En `testimonios.json`:

```json
{
    "id": 8,
    "nombre": "Nombre Apellido",
    "cargo": "Estudiante",
    "texto": "Lo que dijo.",
    "imagen": "/contenido/testimonios/nombre-apellido.webp",
    "foto_posicion": "50.00",
    "video_url": null,
    "video_activo": false,
    "avatar": null,
    "activo": true,
    "orden": 8
}
```

Para mostrar un video, pon el enlace de YouTube en `video_url` y `"video_activo": true`.

## Agregar un miembro del equipo

En `equipo_members.json`:

```json
{
    "id": 38,
    "nombre": "Nombre Apellido",
    "cargo": "Docente",
    "area": "Matemáticas",
    "tipo": "docente",
    "foto": "https://media.colsih.edu.co/nuestro_colegio/equipo/docentes/Nombre%20Apellido.JPG",
    "foto_posicion_x": 50,
    "foto_posicion_y": 20,
    "foto_posicion": 20,
    "foto_zoom": 100,
    "orden": 38,
    "activo": true
}
```

- `tipo` es `directivo` o `docente`.
- Escribe `area` igual que en los demás miembros de la misma área.
- La lista se ordena por `orden` y, si empatan, por nombre.

## Probar y publicar

1. `php artisan serve` y `npm run dev`, y revisa la página en el navegador.
2. Haz commit de los archivos JSON y de las imágenes nuevas.
3. Despliega como de costumbre.
