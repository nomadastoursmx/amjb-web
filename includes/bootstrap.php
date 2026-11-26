<?php
/**
 * Arranque común de todas las páginas.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    define('AMJB', true);
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/components.php';
