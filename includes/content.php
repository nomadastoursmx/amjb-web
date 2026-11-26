<?php
/**
 * Carga de contenido editable desde archivos JSON de Pages CMS.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit('Acceso no permitido.');
}

/**
 * Devuelve el contenido de un archivo de `content/`.
 *
 * @return array<string, mixed>
 */
function amjb_content(string $name): array
{
    static $cache = [];

    if (isset($cache[$name])) {
        return $cache[$name];
    }

    $name = preg_replace('/[^a-z0-9_-]/', '', strtolower($name)) ?? '';
    $file = dirname(__DIR__) . '/content/' . $name . '.json';

    if ($name === '' || !is_file($file)) {
        return $cache[$name] = [];
    }

    $decoded = json_decode((string) file_get_contents($file), true);

    return $cache[$name] = is_array($decoded) ? $decoded : [];
}

/**
 * Normaliza la ruta de una imagen para que funcione en GitHub Pages.
 */
function amjb_img(string $path): string
{
    $path = trim($path);

    if ($path === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $path) === 1) {
        return $path;
    }

    return ltrim($path, '/');
}
