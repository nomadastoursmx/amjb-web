<?php
/**
 * Enrutador para el servidor de desarrollo de PHP.
 *
 * Uso:
 *   php -S localhost:8000 server.php
 *
 * @package AMJB
 */

declare(strict_types=1);

// Solo funciona con el servidor integrado de PHP.
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = is_string($uri) && $uri !== '' ? $uri : '/';

// Carpetas internas y archivos ocultos.
if (preg_match('#^/(?:includes|data|storage|docs|tools|dist|\.tools)(?:/|$)#', $uri) === 1
    || preg_match('#/\.#', $uri) === 1) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    return true;
}

// Archivos estáticos.
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}

// Ruta raíz.
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

// Rutas sin extensión: /nosotros -> nosotros.php
$clean = rtrim($uri, '/');
$candidate = __DIR__ . $clean;

if (is_file($candidate . '.php')) {
    require $candidate . '.php';
    return true;
}

if (is_dir($candidate) && is_file($candidate . '/index.php')) {
    require $candidate . '/index.php';
    return true;
}

http_response_code(404);
require __DIR__ . '/404.php';

return true;
