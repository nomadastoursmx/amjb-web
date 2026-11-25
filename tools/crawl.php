<?php
/**
 * Genera la versión estática del sitio para GitHub Pages.
 *
 * Requiere que el sitio PHP esté corriendo (por defecto en 127.0.0.1:8099)
 * con las variables AMJB_STATIC=1 y AMJB_SITE_URL definidas.
 *
 * Uso:
 *   php -S 127.0.0.1:8099 server.php &
 *   AMJB_STATIC=1 AMJB_SITE_URL=https://usuario.github.io/repositorio php tools/crawl.php dist
 *
 * @package AMJB
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este script solo puede ejecutarse desde la línea de comandos.');
}

define('AMJB', true);

$root = dirname(__DIR__);
$dist = $argv[1] ?? $root . '/dist';

if (!preg_match('#^(?:[A-Za-z]:[\\\\/]|/)#', $dist)) {
    $dist = $root . '/' . $dist;
}
$dist = rtrim($dist, '/\\');

$base = rtrim((string) (getenv('AMJB_BUILD_URL') ?: 'http://127.0.0.1:8099'), '/');
$siteUrl = rtrim((string) (getenv('AMJB_SITE_URL') ?: 'https://example.github.io/amjb'), '/');
$cname = trim((string) (getenv('AMJB_CNAME') ?: ''));
$web3formsKey = trim((string) (getenv('AMJB_WEB3FORMS_KEY') ?: ''));

if (!extension_loaded('curl')) {
    fwrite(STDERR, "ERROR: se requiere la extensión curl de PHP.\n");
    exit(1);
}

$realRoot = realpath($root);
$realDistParent = realpath(dirname($dist));

if ($realRoot === false || $realDistParent === false || strpos($realDistParent, $realRoot) !== 0) {
    fwrite(STDERR, "ERROR: la carpeta de salida debe estar dentro del proyecto.\n");
    exit(1);
}

$existingDist = realpath($dist);
$normalize = static fn (string $path): string => rtrim(str_replace('\\', '/', $path), '/');

if ($existingDist !== false && $normalize($existingDist) === $normalize($realRoot)) {
    fwrite(STDERR, "ERROR: la carpeta de salida no puede ser la raíz del proyecto.\n");
    exit(1);
}

if (is_link($dist)) {
    fwrite(STDERR, "ERROR: la carpeta de salida no puede ser un enlace simbólico.\n");
    exit(1);
}

/**
 * Elimina un directorio de forma recursiva.
 */
function remove_tree(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }

    foreach (scandir($dir) ?: [] as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path) && !is_link($path)) {
            remove_tree($path);
        } else {
            @unlink($path);
        }
    }

    @rmdir($dir);
}

/**
 * Copia un árbol de archivos.
 */
function copy_tree(string $src, string $dst): void
{
    if (!is_dir($src)) {
        return;
    }

    if (!is_dir($dst) && !mkdir($dst, 0775, true) && !is_dir($dst)) {
        throw new RuntimeException('No se pudo crear ' . $dst);
    }

    foreach (scandir($src) ?: [] as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $from = $src . DIRECTORY_SEPARATOR . $item;
        $to = $dst . DIRECTORY_SEPARATOR . $item;

        if (is_dir($from)) {
            copy_tree($from, $to);
        } else {
            copy($from, $to);
        }
    }
}

/**
 * Descarga una URL y devuelve [código, cuerpo, error].
 *
 * @return array{0:int,1:string,2:string}
 */
function fetch_url(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 3,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_ENCODING       => '',
        CURLOPT_USERAGENT      => 'AMJB-static-builder/1.0',
    ]);

    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [$code, is_string($body) ? $body : '', $error];
}

/**
 * Convierte los enlaces PHP locales en enlaces HTML estáticos.
 *
 * Respeta los enlaces externos (por ejemplo, el sharer de Facebook), que también
 * pueden terminar en .php.
 */
function rewrite_html(string $html, string $siteUrl): string
{
    return preg_replace_callback(
        '/(href|src|action)="([^"]*)"/i',
        static function (array $match) use ($siteUrl): string {
            $attribute = $match[1];
            $url = $match[2];

            $isAbsolute = preg_match('#^https?://#i', $url) === 1;
            if ($isAbsolute && strpos($url, $siteUrl) !== 0) {
                return $match[0];
            }

            $url = preg_replace_callback(
                '/noticia\.php\?slug=([A-Za-z0-9_-]+)/',
                static fn (array $slug): string => 'noticia-' . $slug[1] . '.html',
                $url
            ) ?? $url;

            $url = preg_replace('/\.php(?=("|#|\?|$))/i', '.html', $url) ?? $url;

            return $attribute . '="' . $url . '"';
        },
        $html
    ) ?? $html;
}

/**
 * Comprueba si quedan enlaces PHP locales en el HTML.
 */
function has_local_php_links(string $html, string $siteUrl): bool
{
    if (preg_match_all('/(?:href|src|action)="([^"]*)"/i', $html, $matches) === false) {
        return false;
    }

    foreach ($matches[1] as $url) {
        if (preg_match('#^https?://#i', $url) === 1 && strpos($url, $siteUrl) !== 0) {
            continue;
        }

        if (stripos($url, '.php') !== false) {
            return true;
        }
    }

    return false;
}

$pages = [
    'index.html' => '/',
    'nosotros.html' => '/nosotros.php',
    'programas.html' => '/programas.php',
    'convencion.html' => '/convencion.php',
    'membresia.html' => '/membresia.php',
    'noticias.html' => '/noticias.php',
    'contacto.html' => '/contacto.php',
    'aviso-privacidad.html' => '/aviso-privacidad.php',
    'gracias.html' => '/gracias.php',
    '404.html' => '/404.php',
];

$noticias = require $root . '/data/noticias.php';
foreach ($noticias as $noticia) {
    $pages['noticia-' . $noticia['slug'] . '.html'] = '/noticia.php?slug=' . rawurlencode($noticia['slug']);
}

remove_tree($dist);
if (!mkdir($dist, 0775, true) && !is_dir($dist)) {
    fwrite(STDERR, "ERROR: no se pudo crear la carpeta de salida.\n");
    exit(1);
}

copy_tree($root . '/assets', $dist . '/assets');

$manifest = $root . '/site.webmanifest';
if (is_file($manifest)) {
    copy($manifest, $dist . '/site.webmanifest');
}

$total = 0;
foreach ($pages as $file => $path) {
    [$code, $body, $error] = fetch_url($base . $path);

    if ($body === '' || stripos($body, '</html>') === false) {
        fwrite(STDERR, sprintf("ERROR al generar %s (%s): %s\n", $file, $path, $error ?: 'respuesta vacía'));
        exit(1);
    }

    if ($code !== 200 && $file !== '404.html') {
        fwrite(STDERR, sprintf("ERROR: %s devolvió HTTP %d.\n", $path, $code));
        exit(1);
    }

    $html = rewrite_html($body, $siteUrl);
    file_put_contents($dist . '/' . $file, $html);
    $total++;
    echo '  · ' . $file . "\n";
}

// Comprobaciones de la compilación.
$phpLinks = [];
foreach (glob($dist . '/*.html') ?: [] as $file) {
    $content = (string) file_get_contents($file);
    if (has_local_php_links($content, $siteUrl)) {
        $phpLinks[] = basename($file);
    }
}

if ($phpLinks !== []) {
    fwrite(STDERR, 'ERROR: quedaron enlaces .php en: ' . implode(', ', $phpLinks) . "\n");
    exit(1);
}

$contactHtml = (string) file_get_contents($dist . '/contacto.html');
if (strpos($contactHtml, 'api.web3forms.com') === false) {
    fwrite(STDERR, "ERROR: el formulario no se generó en modo estático (Web3Forms).\n");
    exit(1);
}

// Sitemap.
$urls = [
    ['loc' => $siteUrl . '/', 'lastmod' => date('Y-m-d'), 'priority' => '1.0', 'changefreq' => 'weekly'],
];

$pageDates = [
    'nosotros.html' => date('Y-m-d'),
    'programas.html' => date('Y-m-d'),
    'convencion.html' => date('Y-m-d'),
    'membresia.html' => date('Y-m-d'),
    'noticias.html' => date('Y-m-d'),
    'contacto.html' => date('Y-m-d'),
    'aviso-privacidad.html' => date('Y-m-d'),
];

foreach ($pageDates as $file => $lastmod) {
    $urls[] = [
        'loc' => $siteUrl . '/' . $file,
        'lastmod' => $lastmod,
        'priority' => $file === 'nosotros.html' ? '0.9' : '0.8',
        'changefreq' => 'monthly',
    ];
}

foreach ($noticias as $noticia) {
    $urls[] = [
        'loc' => $siteUrl . '/noticia-' . $noticia['slug'] . '.html',
        'lastmod' => $noticia['fecha'],
        'priority' => '0.6',
        'changefreq' => 'yearly',
    ];
}

$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $url) {
    $xml .= "    <url>\n";
    $xml .= '        <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    $xml .= '        <lastmod>' . $url['lastmod'] . "</lastmod>\n";
    $xml .= '        <changefreq>' . $url['changefreq'] . "</changefreq>\n";
    $xml .= '        <priority>' . $url['priority'] . "</priority>\n";
    $xml .= "    </url>\n";
}
$xml .= "</urlset>\n";
file_put_contents($dist . '/sitemap.xml', $xml);

$robots = "User-agent: *\nAllow: /\n\nSitemap: " . $siteUrl . "/sitemap.xml\n";
file_put_contents($dist . '/robots.txt', $robots);

file_put_contents($dist . '/.nojekyll', '');

if ($cname !== '') {
    file_put_contents($dist . '/CNAME', $cname . "\n");
    echo '  · CNAME → ' . $cname . "\n";
}

echo "\nListo: {$total} páginas generadas en " . $dist . "\n";
echo 'URL base: ' . $siteUrl . "\n";

if ($web3formsKey === '') {
    echo "AVISO: AMJB_WEB3FORMS_KEY está vacía; el formulario mostrará el aviso y no enviará mensajes.\n";
}
