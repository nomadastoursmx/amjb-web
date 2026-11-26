# Noticias y fotos con Pages CMS

El sitio incluye un panel de edición gratuito para publicar noticias y subir fotos
sin tocar código. Se llama **Pages CMS** y trabaja directamente sobre el repositorio
de GitHub: cada cambio queda como un commit y GitHub Pages se reconstruye solo.

- Panel: <https://app.pagescms.org>
- Configuración: [`.pages.yml`](../.pages.yml)
- Contenido: [`content/noticias.json`](../content/noticias.json)
- Fotos: `assets/img/noticias/`

---

## 1. Conectar el panel (solo la primera vez)

1. Entra a <https://app.pagescms.org>.
2. Inicia sesión con GitHub (cuenta `nomadastoursmx`).
3. Instala la **GitHub App de Pages CMS** en la cuenta y dale acceso al repositorio
   `amjb-web` (puedes limitarlo solo a ese repositorio).
4. Vuelve al panel y abre `amjb-web`.
5. En el menú lateral debe aparecer **Noticias**.

No hace falta configurar nada más: el archivo `.pages.yml` ya define los campos,
la carpeta de imágenes y el formato.

---

## 2. Publicar una noticia

1. Abre **Noticias** en el panel.
2. Pulsa **Add** o **New entry**.
3. Llena los campos:

| Campo | Qué poner |
| --- | --- |
| **Título** | El titular de la nota. |
| **Identificador de la URL** | Sin acentos ni espacios. Ejemplo: `convencion-san-luis-2026`. |
| **Fecha** | Fecha de publicación. |
| **Categoría** | Convención, Vinculación, Gremio, Alianzas o Historia. |
| **Lugar** | Ciudad y estado. |
| **Resumen para la tarjeta** | Dos o tres líneas; es lo que se ve en la portada. |
| **Contenido de la nota** | Texto completo, con formato e imágenes si quieres. |
| **Fotografía de portada** | Imagen principal (opcional pero recomendada). |
| **Destacar en portada** | Actívalo solo para la noticia principal. |
| **Fuente (nombre)** | Medio o institución de donde proviene el dato. |
| **Fuente (enlace)** | URL de la nota original. |

4. Pulsa **Save**.
5. Pages CMS hace un commit en GitHub y el workflow **Publicar en GitHub Pages**
   reconstruye el sitio en uno o dos minutos.

La noticia queda en:

```
https://nomadastoursmx.github.io/amjb-web/noticia-TU-IDENTIFICADOR.html
```

Si no aparece de inmediato, espera un minuto y recarga con `Ctrl + F5`.

---

## 3. Subir fotos

### Foto de portada

1. En el campo **Fotografía de portada**, pulsa el botón de subir.
2. Arrastra la imagen o selecciónala.
3. Pages CMS la guarda en `assets/img/noticias/` y escribe la ruta en la noticia.

### Fotos dentro del contenido

1. En el editor de **Contenido**, coloca el cursor donde quieras la imagen.
2. Usa el botón de imagen del editor.
3. Sube la foto; se guarda en la misma carpeta.

### Recomendaciones

- Formato: JPG o WebP para fotos; PNG solo para logos.
- Tamaño: 1600 px de ancho como máximo.
- Peso: menos de 500 KB por imagen (comprímela en <https://squoosh.app> si es necesario).
- Orientación: horizontal, proporción 16:10 o 3:2 para la portada.
- Usa fotos propias o con autorización; no publiques personas lesionadas sin justificación.

---

## 4. Editar o borrar

- **Editar:** abre la noticia en **Noticias**, cambia lo necesario y guarda.
- **Borrar:** abre la noticia y usa **Delete**.
- **Reordenar:** el sitio ordena por fecha, de la más reciente a la más antigua.
- **Destacar:** solo una noticia debería tener “Destacar en portada” activo.

Cada cambio conserva el historial en GitHub: si algo sale mal, se puede revertir
desde la pestaña **Commits**.

---

## 5. Si el panel no está disponible

Puedes editar el archivo [`content/noticias.json`](../content/noticias.json) desde
GitHub:

1. Abre el archivo en GitHub.
2. Pulsa el lápiz (**Edit**).
3. Agrega o modifica el objeto de la noticia.
4. **Commit changes**.

Para las fotos:

1. Entra a `assets/img/noticias/`.
2. **Add file → Upload files**.
3. Sube la imagen y confirma.
4. Copia la ruta `assets/img/noticias/nombre.jpg` en el campo `"imagen"`.

El formato de cada noticia es:

```json
{
    "titulo": "Título de la noticia",
    "slug": "titulo-de-la-noticia",
    "fecha": "2026-11-26",
    "categoria": "Gremio",
    "lugar": "San Cristóbal de las Casas, Chis.",
    "resumen": "Dos o tres líneas de resumen.",
    "cuerpo": "Primer párrafo.\n\nSegundo párrafo.",
    "imagen": "assets/img/noticias/foto.jpg",
    "destacada": false,
    "fuente_nombre": "Nombre del medio",
    "fuente_url": "https://ejemplo.com/nota"
}
```

---

## 6. Preguntas frecuentes

**¿Tiene costo?**
No. Pages CMS es open source y gratuito; GitHub Pages y GitHub Actions también son
gratuitos para repositorios públicos.

**¿Necesito saber Git?**
No. El panel hace los commits por ti.

**¿Puedo dar acceso a otra persona?**
Sí. Puedes invitar colaboradores desde Pages CMS o darles acceso al repositorio en
GitHub; solo necesitan cuenta de GitHub.

**¿Dónde se guardan las fotos?**
En `assets/img/noticias/`, dentro del repositorio. No hay base de datos ni servicio
externo de imágenes.

**¿Qué pasa si el panel falla?**
El contenido sigue en GitHub. Puedes editar `content/noticias.json` a mano o restaurar
una versión anterior desde **Commits**.
