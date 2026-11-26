<?php
/**
 * Noticias del sitio.
 *
 * El contenido se edita desde Pages CMS en `content/noticias.json`.
 * El respaldo `data/noticias-legacy.php` solo se usa si ese archivo no existe.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../includes/news.php';

return amjb_news_load();
