<?php
/**
 * Página: Contacto.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/contact-handler.php';

$resultado = amjb_contact_form();
$errors = $resultado['errors'];
$old = $resultado['old'];

$asuntoPrevio = isset($_GET['asunto']) ? trim((string) $_GET['asunto']) : '';
$asuntosValidos = ['Membresía', 'Capacitación', 'Convención', 'Prensa', 'Patrocinio', 'Otro'];
if ($old['asunto'] === '' && in_array($asuntoPrevio, $asuntosValidos, true)) {
    $old['asunto'] = $asuntoPrevio;
}

$page = [
    'title' => 'Contacto',
    'description' => 'Comunícate con la Asociación Mexicana de Jefes de Bomberos: información, membresía, prensa y colaboración.',
    'slug' => 'contacto',
    'body' => 'page-contacto',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/contacto.php';
require __DIR__ . '/includes/footer.php';
