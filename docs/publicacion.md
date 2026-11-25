# Guía de publicación — GitHub Pages o hosting PHP

> **Dos caminos posibles:**
> - **GitHub Pages (gratis, recomendado):** el sitio se compila a HTML y se publica
>   automáticamente. No ejecuta PHP en producción, pero conserva el código PHP en el
>   repositorio. Guía: [`github-pages.md`](github-pages.md).
> - **Hosting PHP (si necesitas formulario con `mail()`, sesiones o base de datos):**
>   sigue esta guía y usa FTP o Docker.

## Opción A — GitHub Pages (gratis)

1. Sube el repositorio a GitHub.
2. **Settings → Pages → Source: GitHub Actions**.
3. Crea una clave en <https://web3forms.com> y guárdala como secreto `WEB3FORMS_KEY`.
4. Push a `main` o ejecuta **Actions → Publicar en GitHub Pages**.

La URL será `https://TU-USUARIO.github.io/TU-REPO/`. El resto del proceso está en
[`github-pages.md`](github-pages.md).

---

## Opción B — GitHub + hosting compartido con FTP

Funciona con InfinityFree, AwardSpace, Hostinger, Neubox, cPanel, Plesk y casi
cualquier hosting que incluya PHP 8 y acceso FTP.

### 1. Crear el repositorio

Desde la carpeta `web-amjb`:

```bash
git init
git add .
git commit -m "Sitio web AMJB"
git branch -M main
git remote add origin https://github.com/TU-USUARIO/amjb-web.git
git push -u origin main
```

### 2. Contratar el hosting y obtener los datos FTP

En el panel del hosting busca **FTP / Cuentas FTP** y anota:

- Servidor (host): `ftp.tudominio.com` o una IP.
- Usuario.
- Contraseña.
- Carpeta de destino: normalmente `htdocs`, `public_html` o `www`.

### 3. Configurar los secretos en GitHub

En el repositorio: **Settings → Secrets and variables → Actions → New repository secret**.

| Secreto | Ejemplo | Descripción |
| --- | --- | --- |
| `FTP_SERVER` | `ftp.tudominio.com` | Servidor FTP |
| `FTP_USERNAME` | `usuario@tudominio.com` | Usuario FTP |
| `FTP_PASSWORD` | `••••••••` | Contraseña FTP |
| `FTP_DIR` | `/htdocs/` | Carpeta destino (con barra final) |

### 4. Publicar

Cada `git push` a `main` dispara `.github/workflows/deploy.yml` y sube los archivos
por FTP. También puedes ejecutarlo a mano desde **Actions → Desplegar sitio → Run workflow**.

### 5. Activar HTTPS

En el hosting activa **SSL/TLS gratuito (Let's Encrypt)**. Cuando esté emitido,
descomenta el bloque de redirección HTTPS en `.htaccess`.

### 6. Ajustar la URL del sitio

Edita `includes/config.php`:

```php
define('SITE_URL', 'https://www.tudominio.com');
```

Actualiza también `robots.txt` y `sitemap.xml` con el dominio definitivo.

## Opción C — Docker en Render, Railway o VPS

El repositorio incluye `Dockerfile` y `docker-compose.yml`.

- **Render:** New → Web Service → conecta el repo → Runtime *Docker*.
  Render detecta el `Dockerfile`. Añade la variable `AMJB_SITE_URL` con tu URL.
- **Railway:** New Project → Deploy from GitHub → detecta el Dockerfile.
- **VPS con Docker:**

```bash
docker compose up -d --build
```

El sitio queda en `http://localhost:8080`.

> En estos servicios el sistema de archivos puede ser efímero: `storage/contactos.log`
> se pierde en cada despliegue. Configura un volumen o usa SMTP para el correo.

## Opción D — Hosting tradicional (sin GitHub Actions)

1. Comprime el proyecto (sin `.git`, `docs`, `.tools` ni `storage/*.log`).
2. Súbelo por FTP o por el administrador de archivos a `public_html`.
3. Verifica que la versión de PHP sea 8.0 o superior.
4. Da permisos de escritura a `storage/` y `storage/sessions/` (`755` o `775`).

## Dominio y DNS

Si el dominio actual (`bomberosdemexico.org.mx`) no está activo:

1. Registra o recupera el dominio en un registrador (Akky, Neubox, GoDaddy, Namecheap).
2. Apunta los registros DNS al hosting:
   - `A` para `@` → IP del hosting.
   - `CNAME` para `www` → `tudominio.com`.
3. Espera la propagación (de 1 a 24 horas).
4. Activa SSL y descomenta la redirección HTTPS en `.htaccess`.

## Correo del formulario

El formulario usa `mail()` de PHP y guarda una copia en `storage/contactos.log`.

- En hosting compartido, `mail()` suele funcionar, pero puede caer en spam.
- Crea el buzón `contacto@tudominio.com` y configura **SPF** y **DKIM** en el DNS.
- Si el hosting no permite `mail()`, cambia `MAIL_FROM` y `MAIL_TO` en `includes/config.php`
  o integra SMTP con PHPMailer.
- Verifica que `storage/` tenga permisos de escritura y que **no** sea accesible desde el navegador.

## Verificación posterior al despliegue

- [ ] La portada abre sin errores.
- [ ] El menú funciona en escritorio y celular.
- [ ] Las imágenes cargan.
- [ ] El formulario envía y llega el correo.
- [ ] `storage/contactos.log` se crea (y no es público).
- [ ] `storage/sessions/` tiene permisos de escritura.
- [ ] HTTPS activo y sin avisos del navegador.
- [ ] `https://tudominio.com/robots.txt` y `/sitemap.xml` responden.
- [ ] El aviso de privacidad es visible.
- [ ] Los enlaces a redes sociales apuntan a las cuentas oficiales.

## Solución de problemas

| Síntoma | Causa probable | Solución |
| --- | --- | --- |
| Error 500 al abrir | Versión de PHP antigua o `.htaccess` incompatible | Usa PHP 8+, comenta directivas no soportadas |
| Página en blanco | Error de PHP oculto | Activa `AMJB_ENV=local` temporalmente o revisa el log del hosting |
| El correo no llega | `mail()` deshabilitado o spam | Revisa SPF/DKIM; usa SMTP |
| No se guarda el log | Permisos de `storage/` | `chmod 775 storage` |
| El diseño se ve roto | Ruta de assets incorrecta | Sube la carpeta `assets/` completa |
| 404 en todas las páginas | `DirectoryIndex` o `.htaccess` | Verifica que `index.php` esté en la raíz |
