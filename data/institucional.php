<?php
/**
 * Contenido institucional editable.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../includes/content.php';

$content = amjb_content('institucional');

if ($content !== []) {
    return $content;
}

return require __DIR__ . '/institucional-legacy.php';
