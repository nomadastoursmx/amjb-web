<?php
/**
 * Programas editables.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../includes/content.php';

$content = amjb_content('programas');

if (!empty($content['programas']) && is_array($content['programas'])) {
    return $content['programas'];
}

return require __DIR__ . '/programas-legacy.php';
