<?php
/**
 * Página: Convención Nacional.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Convención Nacional',
    'description' => 'La Convención Nacional de la AMJB reúne cada año a los jefes y mandos de los cuerpos de bomberos de México. Conoce la edición 2026 y la próxima sede.',
    'slug' => 'convencion',
    'body' => 'page-convencion',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/convencion.php';
require __DIR__ . '/includes/footer.php';
