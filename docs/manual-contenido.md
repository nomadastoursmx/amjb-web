> **Nota:** este archivo es el manual para desarrolladores y editores del sitio.
> No se publica en el servidor: la carpeta `/docs` está bloqueada por `.htaccess`.

# Manual de contenido — Sitio web AMJB

## 1. Dónde se edita cada cosa

| Qué quieres cambiar | Archivo |
| --- | --- |
| Nombre, lema, correo, teléfono, dirección, redes sociales | `includes/config.php` |
| Cifras de la portada | `includes/config.php` → `SITE_STATS` |
| Noticias | Pages CMS o `content/noticias.json` |
| Inicio (portada, cifras, cita) | Pages CMS o `content/inicio.json` |
| Nosotros (misión, visión, valores, historia, FAQ) | Pages CMS o `content/institucional.json` |
| Consejo Directivo | Pages CMS o `content/consejo.json` |
| Programas | Pages CMS o `content/programas.json` |
| Convención | Pages CMS o `content/convencion.json` |
| Membresía | Pages CMS o `content/membresia.json` |
| Aliados | Pages CMS o `content/aliados.json` |
| Programas (versión anterior) | `data/programas.php` |
| Consejo Directivo | `data/consejo.php` |
| Historia, misión, visión, valores y preguntas frecuentes | `data/institucional.php` |
| Convenciones (ediciones y próxima sede) | `data/convenciones.php` |
| Aliados | `data/aliados.php` |
| Colores, tipografía y estilos | `assets/css/styles.css` |
| Textos de cada página | `pages/*.php` |

## 2. Publicar una noticia (Pages CMS)

La forma recomendada es el panel **Pages CMS**:

1. Entra a <https://app.pagescms.org> e inicia sesión con GitHub.
2. Abre el repositorio `amjb-web` y elige **Noticias**.
3. Pulsa **Add** y llena los campos: título, identificador, fecha, categoría, lugar,
   resumen, contenido, fotografía y fuente.
4. Guarda. Pages CMS hace el commit y GitHub Pages reconstruye el sitio.

La guía detallada, con tamaños de foto y permisos, está en
[`noticias-cms.md`](noticias-cms.md).

El resto de las secciones funciona igual: **Inicio**, **Nosotros**, **Consejo
Directivo**, **Programas**, **Convención**, **Membresía** y **Aliados** tienen su
propia entrada en el panel. Para agregar un programa, integrante, edición o aliado,
usa **Add** dentro de la lista correspondiente y guarda.

Si necesitas editar sin el panel, el contenido vive en `content/noticias.json`.
Cada noticia es un objeto con esta forma:

```json
{
    "titulo": "Título de la noticia",
    "slug": "mi-noticia",
    "fecha": "2026-11-26",
    "categoria": "Convención",
    "lugar": "San Cristóbal de las Casas, Chis.",
    "resumen": "Dos o tres líneas que expliquen la noticia.",
    "cuerpo": "Primer párrafo.\n\nSegundo párrafo.",
    "imagen": "assets/img/noticias/foto.jpg",
    "destacada": true,
    "fuente_nombre": "Nombre del medio",
    "fuente_url": "https://ejemplo.com/nota"
}
```

El `sitemap.xml` y las páginas de noticias se generan solos en la compilación; no
hay que agregarlos a mano.

## 3. Cambiar imágenes

- Las fotos de noticias se suben desde Pages CMS y quedan en `assets/img/noticias/`.
- Las demás imágenes del sitio van en `assets/img/` o `assets/img/operativos/`.
- Usa JPG o WebP para fotografías y PNG para logotipos.
- Ancho recomendado: 1600 px para fotos, 1200 × 630 px para la imagen de Open Graph.
- Comprime las imágenes antes de subirlas (por ejemplo, con Squoosh o TinyPNG).
- El escudo oficial está en `assets/img/logo.png` (color) y `logo-blanco.png` (blanco).

## 4. Cambiar el escudo o los colores

1. Sustituye `assets/img/logo.png` conservando el nombre.
2. Para fondos oscuros, genera la versión sobre disco blanco como `logo-blanco.png`
   (se usa en el pie de página y en la imagen para redes sociales).
3. Los colores están definidos al inicio de `assets/css/styles.css`:
   `--rojo`, `--rojo-oscuro`, `--tinta`, `--hueso`.
4. Si cambias el color principal, actualiza también `theme-color` en
   `includes/header.php` y en `site.webmanifest`.

## 5. Editar el Consejo Directivo

En `data/consejo.php` cada integrante tiene `nombre`, `cargo` y `funcion`.
Las iniciales del monograma se calculan automáticamente. Para cambiar el periodo,
edita `periodo` y el texto de la página en `pages/nosotros.php`.

## 6. Consejos de redacción

- Escribe en tercera persona y en presente.
- Evita adjetivos grandilocuentes; usa datos verificables.
- No publiques cifras sin fuente. Si no hay dato oficial, dilo.
- Mantén los párrafos por debajo de 5 líneas.
- Revisa acentos y nombres propios antes de publicar.

## 7. Verificar el sitio antes de publicar

1. Abre cada página y revisa que no haya errores.
2. Envía el formulario de contacto y confirma que llega el correo y que se crea
   `storage/contactos.log`.
3. Revisa el sitio en el celular.
4. Comprueba los enlaces del pie de página y de las redes sociales.

## 8. Créditos de las fotografías

Las fotografías de operativos incluidas en `assets/img/operativos/` provienen del
archivo de trabajo de la AMJB (Chiapas, noviembre de 2026). Antes de publicar nuevas
imágenes, verifica que tengas autorización de las personas que aparecen en ellas.
No publiques fotografías de personas lesionadas o fallecidas sin autorización expresa
y sin un fin informativo justificado.

## 9. Sesiones y formulario

- Las sesiones de PHP se guardan en `storage/sessions/` (fuera del acceso público).
- El formulario escribe una copia de cada mensaje en `storage/contactos.log`.
- Ambos directorios deben tener permisos de escritura para el usuario del servidor web.
- No borres `storage/.htaccess`: impide que esos archivos se descarguen desde el navegador.

## 10. Publicación estática en GitHub Pages

Si el sitio se publica en GitHub Pages, el contenido se regenera en cada push:
`tools/crawl.php` recorre las páginas PHP y las convierte en HTML. El formulario
usa **Web3Forms** en lugar de `mail()`; la clave se guarda como secreto
`WEB3FORMS_KEY`. Los cambios en `data/` y `pages/` se publican automáticamente
al hacer push a `main`. Guía completa: [`github-pages.md`](github-pages.md).
