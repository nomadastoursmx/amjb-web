# Panel de contenido con Pages CMS

El sitio incluye un panel de edición gratuito para cambiar textos, agregar programas,
integrantes del Consejo, ediciones de la convención, aliados y noticias, además de
subir fotos. Se llama **Pages CMS** y trabaja directamente sobre el repositorio de
GitHub: cada cambio queda como un commit y GitHub Pages se reconstruye solo.

- Panel: <https://app.pagescms.org>
- Configuración: [`.pages.yml`](../.pages.yml)
- Contenido: carpeta [`content/`](../content/)
- Fotos de noticias: `assets/img/noticias/`

---

## 1. Conectar el panel (solo la primera vez)

1. Entra a <https://app.pagescms.org>.
2. Inicia sesión con GitHub (cuenta `nomadastoursmx`).
3. Instala la **GitHub App de Pages CMS** y dale acceso al repositorio `amjb-web`.
4. Abre `amjb-web`, rama `main`.
5. En el menú lateral deben aparecer las secciones de contenido.

No hace falta configurar nada más: `.pages.yml` define los campos y la carpeta de
imágenes.

---

## 2. Qué puedes editar

| Sección del panel | Qué contiene | Archivo |
| --- | --- | --- |
| **Noticias** | Notas, fotos de portada, fuentes y destacadas | `content/noticias.json` |
| **Inicio** | Portada, cifras, bloque “Quiénes somos” y cita del presidente | `content/inicio.json` |
| **Nosotros** | Encabezado, presentación, misión, visión, valores, historia y preguntas frecuentes | `content/institucional.json` |
| **Consejo Directivo** | Periodo, nota e integrantes con nombre, cargo y función | `content/consejo.json` |
| **Programas** | Encabezado y lista de programas con descripción y puntos clave | `content/programas.json` |
| **Convención** | Encabezado, última edición, próxima edición e historial | `content/convencion.json` |
| **Membresía** | Encabezado, tipos de bomberos, beneficios, pasos, requisitos y FAQ | `content/membresia.json` |
| **Aliados** | Organismos, país, relación y enlace | `content/aliados.json` |

Cada sección funciona igual: abrir, editar los campos y guardar. No se necesita
tocar código.

---

## 3. Publicar una noticia

1. Abre **Noticias** en el panel.
2. Pulsa **Add**.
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
5. Pages CMS hace un commit y el workflow **Publicar en GitHub Pages** reconstruye
   el sitio en uno o dos minutos.

La noticia queda en:

```
https://nomadastoursmx.github.io/amjb-web/noticia-TU-IDENTIFICADOR.html
```

La noticia marcada como **destacada** aparece primero en la portada y en Noticias.

---

## 4. Editar otras páginas

1. Elige la sección en el panel (Inicio, Nosotros, Consejo Directivo, Programas,
   Convención, Membresía o Aliados).
2. Edita los campos.
3. Para agregar elementos (un programa, un integrante, una edición, un aliado),
   usa el botón **Add** dentro de la lista correspondiente.
4. Para quitar un elemento, ábrelo y pulsa **Delete**.
5. Guarda.

El orden de algunos listados se controla con el número o la fecha; por ejemplo,
las convenciones se ordenan por año y los programas por número.

---

## 5. Subir fotos

### Foto de portada de una noticia

1. En **Noticias**, abre o crea una nota.
2. En **Fotografía de portada**, pulsa el botón de subir.
3. Arrastra la imagen o selecciónala.
4. Pages CMS la guarda en `assets/img/noticias/` y escribe la ruta.

### Fotos dentro del contenido

1. En el editor de **Contenido**, coloca el cursor donde quieras la imagen.
2. Usa el botón de imagen del editor.
3. La foto se guarda en la misma carpeta.

### Recomendaciones

- Formato: JPG o WebP para fotos; PNG solo para logos.
- Tamaño: 1600 px de ancho como máximo.
- Peso: menos de 500 KB por imagen (comprímela en <https://squoosh.app> si es necesario).
- Orientación: horizontal, proporción 16:10 o 3:2 para la portada.
- Usa fotos propias o con autorización.

Las imágenes de las demás secciones (por ejemplo, la foto principal de Inicio) se
indican con una ruta como `assets/img/operativos/incendio-3.jpg`; si quieres cambiarla,
sube la nueva imagen a `assets/img/` desde GitHub y actualiza la ruta en el panel.

---

## 6. Editar o borrar

- **Editar:** abre la sección o entrada, cambia lo necesario y guarda.
- **Borrar:** abre la entrada y usa **Delete**.
- **Historial:** cada cambio queda en GitHub; puedes revertirlo desde **Commits**.
- **Destacar:** solo una noticia debería tener “Destacar en portada” activo.

---

## 7. Si el panel no está disponible

Puedes editar los archivos JSON directamente en GitHub:

1. Abre el archivo en `content/`.
2. Pulsa el lápiz (**Edit**).
3. Modifica el contenido.
4. **Commit changes**.

El formato de cada archivo se puede consultar en el propio JSON. Para las noticias,
cada elemento tiene esta forma:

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

## 8. Preguntas frecuentes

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
El contenido sigue en GitHub. Puedes editar los JSON a mano o restaurar una versión
anterior desde **Commits**.
