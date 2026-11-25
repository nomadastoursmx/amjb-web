<?php
/**
 * Página: Membresía.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Membresía',
    'description' => 'Conoce los beneficios, requisitos y el proceso para afiliar tu cuerpo de bomberos a la Asociación Mexicana de Jefes de Bomberos.',
    'slug' => 'membresia',
    'body' => 'page-membresia',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/membresia.php';
require __DIR__ . '/includes/footer.php';
