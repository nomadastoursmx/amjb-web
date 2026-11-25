<?php
/**
 * Página: Programas.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Programas',
    'description' => 'Capacitación, profesionalización, convención nacional, vinculación internacional, prevención y representación: los programas de la AMJB.',
    'slug' => 'programas',
    'body' => 'page-programas',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/programas.php';
require __DIR__ . '/includes/footer.php';
