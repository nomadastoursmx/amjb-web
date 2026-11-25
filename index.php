<?php
/**
 * Portada del sitio.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Inicio',
    'description' => 'La Asociación Mexicana de Jefes de Bomberos (AMJB) representa, capacita y vincula a los jefes y mandos de los cuerpos de bomberos de México desde 1955.',
    'slug' => 'inicio',
    'body' => 'page-inicio',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/inicio.php';
require __DIR__ . '/includes/footer.php';
