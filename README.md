# Sitio web — Asociación Mexicana de Jefes de Bomberos (AMJB)

Sitio institucional en **PHP 8** para la AMJB, con diseño editorial inspirado en
organizaciones bomberiles internacionales. No requiere base de datos ni Composer:
todo el contenido vive en archivos PHP editables.

Incluye un **compilador estático** que genera el sitio en HTML y lo publica gratis
en **GitHub Pages**, conservando el código PHP en el repositorio.

> **Estado:** proyecto listo para publicar. Antes de hacerlo, revisa la sección
> [Pendientes antes de publicar](#pendientes-antes-de-publicar).

---

## Características

- PHP 8 puro, sin frameworks ni dependencias externas.
- Diseño responsive (escritorio, tablet y móvil).
- Portada con hero fotográfico, cifras animadas, programas, convención y noticias.
- Páginas: Inicio, Nosotros, Programas, Convención, Membresía, Noticias, Nota,
  Contacto, Aviso de privacidad, Gracias y 404.
- Consejo Directivo 2026–2028 con los ocho integrantes.
- Formulario de contacto con CSRF, honeypot, control de tiempo, límite de envíos,
  validación y respaldo en archivo. En GitHub Pages se envía por Web3Forms.
- **Publicación gratuita en GitHub Pages** con compilación automática a HTML.
- **Panel de contenido con Pages CMS** para editar Inicio, Nosotros, Consejo,
  Programas, Convención, Membresía, Aliados y Noticias sin tocar código.
- SEO: metadatos por página, Open Graph, Twitter Cards, JSON-LD (`NGO` y `NewsArticle`),
  `sitemap.xml` y `robots.txt`.
- Accesibilidad: navegación por teclado, `skip link`, foco visible, `aria-*`,
  respeto a `prefers-reduced-motion`.
- Galería con lightbox nativo (`<dialog>`).
- Despliegue automático por FTP con GitHub Actions y `Dockerfile` para Render/Railway.

---

## Requisitos

- PHP **8.0 o superior** con extensión `mbstring` recomendada. Para compilar el
  sitio estático también se necesita la extensión `curl`.
- Servidor Apache con `mod_rewrite` (para `.htaccess`) **o** Nginx configurado
  para servir los `.php`.
- Permisos de escritura en `storage/` para el respaldo del formulario.

---

## Ejecutar en local

```bash
cd web-amjb
php -S localhost:8000 server.php
```

Abre <http://localhost:8000>.

Si no tienes PHP instalado:

- **Windows:** descarga PHP 8 desde <https://windows.php.net/download/> y agrega la
  carpeta al `PATH`, o instala XAMPP/Laragon.
- **macOS:** `brew install php`.
- **Linux:** `sudo apt install php-cli`.

Para desarrollo con más detalle de errores:

```bash
AMJB_ENV=local php -S localhost:8000 server.php
```

En Windows PowerShell:

```powershell
$env:AMJB_ENV="local"; php -S localhost:8000 server.php
```

---

## Estructura

```
web-amjb/
├── index.php                 Portada
├── nosotros.php              Quiénes somos, historia y Consejo Directivo
├── programas.php             Programas y ejes de trabajo
├── convencion.php            Convención Nacional y ediciones
├── membresia.php             Beneficios, requisitos y proceso
├── noticias.php              Listado con filtros
├── noticia.php               Detalle de nota (?slug=...)
├── contacto.php              Formulario y datos de contacto
├── aviso-privacidad.php      Aviso de privacidad
├── gracias.php               Confirmación de envío
├── 404.php                   Página no encontrada
├── server.php                Enrutador para `php -S`
├── .pages.yml                Configuración de Pages CMS (noticias y fotos)
├── .htaccess                 Seguridad, caché y compresión (Apache)
├── robots.txt / sitemap.xml  SEO
├── site.webmanifest          Iconos y PWA básica
├── Dockerfile                Imagen PHP 8.3 + Apache
├── docker-compose.yml        Entorno local con Docker
├── includes/
│   ├── bootstrap.php         Arranque común
│   ├── config.php            ⚙️ Datos institucionales y contacto
│   ├── functions.php         Utilidades, iconos, correo
│   ├── components.php        Componentes de interfaz
│   ├── news.php              Carga de noticias y Markdown
│   ├── vendor/Parsedown.php  Render de Markdown (MIT)
│   ├── header.php / footer.php
│   └── contact-handler.php   Validación del formulario
├── content/
│   ├── noticias.json         📝 Noticias
│   ├── inicio.json           Portada, cifras y cita
│   ├── institucional.json    Nosotros, historia, valores y FAQ
│   ├── consejo.json          Consejo Directivo
│   ├── programas.json        Programas
│   ├── convencion.json       Convención y ediciones
│   ├── membresia.json        Membresía
│   └── aliados.json          Aliados
├── pages/                    Contenido de cada página
├── data/                     📝 Noticias, programas, consejo, convenciones
├── assets/
│   ├── css/styles.css        🎨 Sistema de diseño
│   ├── js/main.js            Interacciones
│   └── img/                  Escudo, fotos y favicons
├── storage/                  Respaldos y sesiones (no público)
│   ├── .htaccess             Bloquea el acceso web
│   ├── contactos.log         Copia de los mensajes (se crea solo)
│   └── sessions/             Sesiones de PHP
├── tools/
│   └── crawl.php             Compilador estático para GitHub Pages
├── docs/                     Manuales de contenido y publicación
└── .github/workflows/        CI, GitHub Pages y despliegue por FTP
```

---

## Personalización rápida

| Quiero cambiar… | Archivo |
| --- | --- |
| Correo, teléfono, dirección, redes | `includes/config.php` |
| Cifras de la portada | `includes/config.php` → `SITE_STATS` |
| Noticias | Pages CMS o `content/noticias.json` |
| Programas | `data/programas.php` |
| Consejo Directivo | `data/consejo.php` |
| Historia, misión, visión y valores | `data/institucional.php` |
| Convenciones | `data/convenciones.php` |
| Aliados | `data/aliados.php` |
| Colores y tipografía | `assets/css/styles.css` (`:root`) |
| Textos de cada página | `pages/*.php` |

La guía detallada está en [`docs/manual-contenido.md`](docs/manual-contenido.md).

---

## Despliegue

### GitHub Pages (recomendado, gratis)

El repositorio incluye un compilador que renderiza el sitio PHP a HTML y lo publica
en GitHub Pages. No hay que pagar hosting.

1. Sube el proyecto a un repositorio de GitHub.
2. En **Settings → Pages → Build and deployment**, elige **Source: GitHub Actions**.
3. Opcional pero recomendado: crea una clave gratuita en <https://web3forms.com> y
   guárdala como secreto `WEB3FORMS_KEY` en **Settings → Secrets and variables → Actions**.
4. Haz push a `main`. El workflow **Publicar en GitHub Pages** compila y publica.

El sitio queda en `https://TU-USUARIO.github.io/TU-REPO/`. El dominio propio se
configura en **Settings → Pages → Custom domain**.

Guía completa: [`docs/github-pages.md`](docs/github-pages.md).

### Hosting PHP por FTP (si quieres conservar PHP)

1. Contrata un hosting con PHP 8 (InfinityFree, cPanel, etc.).
2. En **Settings → Secrets and variables → Actions**, agrega `FTP_SERVER`,
   `FTP_USERNAME`, `FTP_PASSWORD` y `FTP_DIR`.
3. Ejecuta manualmente **Actions → Desplegar sitio → Run workflow**.

El paso a paso está en [`docs/publicacion.md`](docs/publicacion.md).

### Docker

```bash
docker compose up -d --build
# http://localhost:8080
```

---

## Formulario de contacto

- **En PHP:** valida nombre, correo, asunto y mensaje; incluye token CSRF, honeypot,
  control de tiempo y límite de envíos. Envía por `mail()` y guarda una copia en
  `storage/contactos.log`.
- **En GitHub Pages:** el formulario se envía a Web3Forms (gratis, 250 mensajes al
  mes). Sin la clave `WEB3FORMS_KEY`, el sitio muestra un aviso y no permite enviar.
- Para producción con PHP se recomienda crear un buzón del dominio y configurar
  SPF/DKIM.

---

## Contenido editable (Pages CMS)

El sitio incluye un panel gratuito para editar el contenido sin tocar código:

- **Inicio:** portada, cifras, presentación y cita.
- **Nosotros:** encabezado, misión, visión, valores, historia y FAQ.
- **Consejo Directivo:** integrantes y cargos.
- **Programas:** lista y descripciones.
- **Convención:** última edición, próxima e historial.
- **Membresía:** beneficios, pasos, requisitos y tipos de bomberos.
- **Aliados:** organismos y enlaces.
- **Noticias:** notas, fotos y destacadas.

1. Entra a <https://app.pagescms.org> e inicia sesión con GitHub.
2. Instala la GitHub App de Pages CMS y dale acceso al repositorio.
3. Elige la sección, edita o pulsa **Add** y guarda.
4. Pages CMS hace el commit y GitHub Pages reconstruye el sitio en uno o dos minutos.

Los datos se guardan en `content/` y las fotos de noticias en
`assets/img/noticias/`. La guía completa está en
[`docs/noticias-cms.md`](docs/noticias-cms.md).

Si el panel no está disponible, también puedes editar los archivos JSON
directamente en GitHub.

---

## Seguridad

- Las carpetas `includes/`, `data/`, `storage/`, `docs/` y `tools/` están bloqueadas por `.htaccess`.
- Los archivos `.log`, `.md`, `.ini`, `.yml` y `.env` no se sirven.
- Cabeceras: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`,
  `Permissions-Policy` y HSTS (cuando hay HTTPS).
- Los datos de entrada se escapan con `e()` antes de imprimirse.
- No hay credenciales en el repositorio.

Antes de publicar, cambia `AMJB_SITE_URL` si usas hosting PHP y verifica los permisos
de `storage/`. En GitHub Pages la URL se detecta automáticamente.

---

## Pendientes antes de publicar

Estos puntos requieren decisión de la AMJB:

1. **Correo de presidencia.** El membrete 2026–2028 usa `presidenteamjb@gmail.com`,
   pero un directorio sectorial registra `presidenteambj@gmail.com`. **Confirmar cuál
   es el correcto** y actualizarlo en `includes/config.php`.
2. **Dominio.** `www.bomberosdemexico.org.mx` no respondía al momento de armar el
   sitio. Confirmar si se recupera o si se usará otro dominio; actualizar `SITE_URL`,
   `robots.txt` y `sitemap.xml`.
3. **Cifras.** Las cifras de 121 cuerpos y 5,900 personas provienen de una ficha de
   la OBA de 2023. Actualizarlas con datos de la asociación.
4. **Fotografías.** Las imágenes de operativos son de Chiapas (noviembre de 2026);
   contar con autorización de las personas identificables.
5. **Aviso de privacidad.** Revisión legal según la LFPDPPP.
6. **Cuotas de membresía.** El sitio no publica montos; confirmar si deben mostrarse.
7. **Formulario.** Confirmar a qué correo llegan los mensajes de Web3Forms y probar
   un envío real; la clave ya está configurada en el repositorio.
8. **Pages CMS.** Verificar que el panel muestre todas las secciones y que los
   editores tengan acceso.
9. **Dominio propio.** Si se usa `www.bomberosdemexico.org.mx`, configurarlo en
   **Settings → Pages → Custom domain** y en el DNS.

---

## Créditos y licencia

Sitio desarrollado para la Asociación Mexicana de Jefes de Bomberos.
El escudo y la identidad gráfica son propiedad de la AMJB.
El código puede reutilizarse por la asociación y sus aliados; el contenido editorial
es responsabilidad de la AMJB.

Fotografías: archivo de la AMJB (Chiapas, 2026). Tipografías: Barlow Condensed e
Inter, disponibles en Google Fonts bajo SIL Open Font License.
