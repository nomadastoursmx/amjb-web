<?php
/**
 * Página: Noticias.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Noticias',
    'description' => 'Convenciones, convenios y la actualidad de la Asociación Mexicana de Jefes de Bomberos.',
    'slug' => 'noticias',
    'body' => 'page-noticias',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/noticias.php';
require __DIR__ . '/includes/footer.php';
