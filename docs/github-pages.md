# Publicar en GitHub Pages (sitio estático, gratis)

GitHub Pages no ejecuta PHP, pero el proyecto incluye un compilador que genera
una copia estática del sitio y la publica automáticamente. El repositorio conserva
el código PHP; lo que se sirve al público es HTML ya renderizado.

## Cómo funciona

1. GitHub Actions levanta el sitio PHP en un servidor local (`php -S`).
2. `tools/crawl.php` recorre las páginas y guarda el HTML resultante en `dist/`.
3. Convierte los enlaces `.php` en `.html` y las notas en `noticia-<slug>.html`.
4. Copia `assets/`, genera `sitemap.xml`, `robots.txt`, `.nojekyll` y sube `dist/`
   como artefacto de Pages.
5. `actions/deploy-pages` publica el resultado.

El flujo está en [`.github/workflows/pages.yml`](../.github/workflows/pages.yml).

## Puesta en marcha (una sola vez)

> **Requisito:** el repositorio debe ser **público** para usar GitHub Pages gratis.
> En repositorios privados, Pages requiere un plan de pago. GitHub Actions es gratuito
> para repositorios públicos.

### 1. Sube el proyecto a GitHub

```bash
cd web-amjb
git init
git add .
git commit -m "Sitio web AMJB"
git branch -M main
git remote add origin https://github.com/TU-USUARIO/amjb-web.git
git push -u origin main
```

### 2. Activa Pages

En el repositorio: **Settings → Pages → Build and deployment → Source: GitHub Actions**.

No elijas "Deploy from a branch": el sitio necesita compilarse con PHP primero.

### 3. Conecta el formulario (recomendado)

En GitHub Pages no hay PHP, así que el formulario se envía a **Web3Forms**
(gratis, 250 mensajes al mes):

1. Entra a <https://web3forms.com> y crea una clave con el correo que recibirá los mensajes.
2. En GitHub: **Settings → Secrets and variables → Actions → New repository secret**.
3. Nombre: `WEB3FORMS_KEY`. Valor: la clave que te dio Web3Forms.

Si no configuras la clave, el sitio funciona, pero el formulario muestra un aviso
y no permite enviar mensajes.

### 4. Publica

Haz push a `main` o ejecuta **Actions → Publicar en GitHub Pages → Run workflow**.
La primera compilación tarda un par de minutos. La URL aparece en
**Settings → Pages** y en el resumen del workflow:

- `https://TU-USUARIO.github.io/amjb-web/` (sitio de proyecto)
- `https://TU-USUARIO.github.io/` (si el repositorio se llama `TU-USUARIO.github.io`)

La URL base se detecta automáticamente y se usa para las etiquetas canónicas,
Open Graph y el sitemap. No hace falta editar `SITE_URL` a mano.

## Dominio propio

1. En **Settings → Pages → Custom domain**, escribe `www.tudominio.com` y guarda.
2. En tu proveedor de DNS crea un `CNAME` para `www` apuntando a
   `TU-USUARIO.github.io`.
3. Activa **Enforce HTTPS** cuando GitHub emita el certificado.
4. Opcional: crea la variable `CUSTOM_DOMAIN` en **Settings → Secrets and variables →
   Actions → Variables** con el mismo dominio, para que el workflow incluya el archivo
   `CNAME` en cada compilación.
5. Vuelve a ejecutar el workflow para que las URLs canónicas usen el dominio nuevo.

Para el dominio raíz (`tudominio.com`) configura los registros `A` que GitHub
indica en su documentación.

## Editar contenido

El sitio estático se regenera en cada push. Para cambiar textos o noticias:

1. Edita `data/noticias.php`, `data/programas.php`, etc.
2. Haz commit y push a `main`.
3. GitHub Actions recompila y publica en uno o dos minutos.

No se puede editar desde el navegador porque no hay un panel ni base de datos;
los cambios se hacen en el repositorio.

## Probar la compilación en local

Necesitas PHP 8 con `curl` y `mbstring`.

**Linux / macOS / Git Bash:**

```bash
export AMJB_STATIC=1
export AMJB_SITE_URL="http://127.0.0.1:8100"
export AMJB_WEB3FORMS_KEY="tu-clave"

php -S 127.0.0.1:8099 server.php &
SERVER_PID=$!
sleep 2
php tools/crawl.php dist
kill $SERVER_PID
```

**Windows PowerShell:**

```powershell
$env:AMJB_STATIC="1"
$env:AMJB_SITE_URL="http://127.0.0.1:8100"
$env:AMJB_WEB3FORMS_KEY="tu-clave"

$server = Start-Process php -ArgumentList "-S","127.0.0.1:8099","server.php" -PassThru
Start-Sleep -Seconds 2
php tools\crawl.php dist
Stop-Process -Id $server.Id
```

Abre `dist/index.html` o sirve la carpeta:

```bash
php -S localhost:8100 -t dist
```

## Limitaciones

- No hay PHP en producción: nada de sesiones, base de datos ni envío con `mail()`.
- El formulario depende de Web3Forms (o de otro servicio externo).
- Los mensajes no se guardan en `storage/contactos.log` en la versión publicada;
  Web3Forms los envía al correo configurado.
- Cada cambio requiere un push; no hay edición en caliente.
- GitHub Pages tiene un límite recomendado de 1 GB de sitio y 100 GB de tráfico
  al mes, más que suficiente para este proyecto.

## Solución de problemas

| Síntoma | Causa | Solución |
| --- | --- | --- |
| El workflow falla en "Get Pages site" | Pages no está activado | Settings → Pages → Source: GitHub Actions |
| 404 en todas las rutas | Se publicó el código fuente en vez de `dist` | Revisa que el workflow use `upload-pages-artifact` con `path: dist` |
| Imágenes o CSS rotos | El sitio se publicó en una subcarpeta sin compilar | Ejecuta el workflow de Pages, no subas la carpeta manualmente |
| El formulario no envía | Falta `WEB3FORMS_KEY` | Agrega el secreto y vuelve a ejecutar el workflow |
| Las URLs canónicas apuntan a otro dominio | Pages conserva la URL anterior | Revisa el dominio en Settings → Pages y recompila |
| Cambios no aparecen | Caché del navegador o del CDN | Espera un minuto, recarga con Ctrl+F5 |
