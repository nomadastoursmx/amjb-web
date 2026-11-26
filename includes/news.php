<?php
/**
 * Carga de noticias desde el archivo editable por Pages CMS.
 *
 * El contenido vive en `content/noticias.json` y se puede editar desde
 * https://app.pagescms.org sin tocar código. Si el archivo no existe, se usa
 * el respaldo `data/noticias-legacy.php`.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit('Acceso no permitido.');
}

require_once __DIR__ . '/vendor/Parsedown.php';

/**
 * Convierte un texto en identificador URL.
 */
function amjb_news_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = strtr($text, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ì' => 'i',
        'ò' => 'o', 'ù' => 'u', 'ç' => 'c', 'ª' => 'a', 'º' => 'o',
        '–' => '-', '—' => '-', '“' => '', '”' => '', '’' => '',
    ]);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

    return trim($text, '-');
}

/**
 * Normaliza la ruta de una imagen subida desde Pages CMS.
 */
function amjb_news_image(string $path): string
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

/**
 * Clase de portada gráfica según la categoría.
 */
function amjb_news_cover(string $category): string
{
    $key = strtolower(trim($category));
    $map = [
        'convención' => 'convencion',
        'convencion' => 'convencion',
        'vinculación' => 'vinculacion',
        'vinculacion' => 'vinculacion',
        'gremio' => 'gremio',
        'alianzas' => 'alianzas',
        'historia' => 'historia',
    ];

    return $map[$key] ?? 'gremio';
}

/**
 * Convierte Markdown en HTML seguro.
 */
function amjb_news_markdown(string $markdown): string
{
    if (trim($markdown) === '') {
        return '';
    }

    if (!class_exists('Parsedown')) {
        return '<p>' . nl2br(htmlspecialchars($markdown, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) . '</p>';
    }

    $parser = new Parsedown();
    $parser->setSafeMode(true);
    $parser->setBreaksEnabled(true);
    $html = $parser->text($markdown);

    // En GitHub Pages el sitio vive en un subdirectorio: hacemos relativas las
    // rutas absolutas que escribe el CMS (/assets/...).
    return str_replace(
        ['src="/assets/', 'href="/assets/'],
        ['src="assets/', 'href="assets/'],
        $html
    );
}

/**
 * Devuelve todas las noticias ordenadas por fecha descendente.
 *
 * @return list<array<string, mixed>>
 */
function amjb_news_load(): array
{
    $file = dirname(__DIR__) . '/content/noticias.json';
    $hasJson = is_file($file);
    $rows = [];

    if ($hasJson) {
        $decoded = json_decode((string) file_get_contents($file), true);
        $rows = is_array($decoded) ? $decoded : [];
    } else {
        $legacy = dirname(__DIR__) . '/data/noticias-legacy.php';
        return is_file($legacy) ? (array) require $legacy : [];
    }

    $items = [];

    foreach ($rows as $row) {
        if (!is_array($row)) {
            continue;
        }

        $title = trim((string) ($row['titulo'] ?? ''));
        if ($title === '') {
            continue;
        }

        $slug = amjb_news_slug((string) ($row['slug'] ?? ''));
        if ($slug === '') {
            $slug = amjb_news_slug($title);
        }
        if ($slug === '') {
            $slug = 'noticia-' . (count($items) + 1);
        }

        $category = trim((string) ($row['categoria'] ?? 'Gremio'));
        if ($category === '') {
            $category = 'Gremio';
        }

        $date = substr(trim((string) ($row['fecha'] ?? '')), 0, 10);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            $date = date('Y-m-d');
        }

        $html = amjb_news_markdown((string) ($row['cuerpo'] ?? ''));
        $text = trim(strip_tags($html));

        $summary = trim((string) ($row['resumen'] ?? ''));
        if ($summary === '') {
            $summary = $text;
        }
        if (strlen($summary) > 180) {
            $summary = rtrim(substr($summary, 0, 177)) . '…';
        }

        $sourceName = trim((string) ($row['fuente_nombre'] ?? ''));
        $sourceUrl = trim((string) ($row['fuente_url'] ?? ''));

        $image = $row['imagen'] ?? '';
        if (is_array($image)) {
            $image = $image['src'] ?? $image['path'] ?? $image['url'] ?? '';
        }

        $items[] = [
            'slug' => $slug,
            'titulo' => $title,
            'categoria' => $category,
            'fecha' => $date,
            'lugar' => trim((string) ($row['lugar'] ?? '')),
            'resumen' => $summary,
            'cuerpo_html' => $html,
            'cuerpo_texto' => $text,
            'imagen' => amjb_news_image((string) $image),
            'destacada' => !empty($row['destacada']),
            'fuente' => [
                'nombre' => $sourceName,
                'url' => $sourceUrl,
            ],
            'portada' => amjb_news_cover($category),
        ];
    }

    usort($items, static function (array $a, array $b): int {
        $byFeatured = (int) $b['destacada'] <=> (int) $a['destacada'];
        if ($byFeatured !== 0) {
            return $byFeatured;
        }

        return strcmp((string) $b['fecha'], (string) $a['fecha']);
    });

    return $items;
}
