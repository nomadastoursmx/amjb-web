<?php
/**
 * Página: Nosotros.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Nosotros',
    'description' => 'Conoce la historia, la misión, la visión y el Consejo Directivo 2026–2028 de la Asociación Mexicana de Jefes de Bomberos.',
    'slug' => 'nosotros',
    'body' => 'page-nosotros',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/nosotros.php';
require __DIR__ . '/includes/footer.php';
