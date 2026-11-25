<?php
/**
 * Página: error 404.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

http_response_code(404);

$page = [
    'title' => 'Página no encontrada',
    'description' => 'La página que buscas no existe o cambió de dirección.',
    'slug' => '404',
    'robots' => 'noindex, follow',
    'body' => 'page-404',
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Error 404'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Error 404</p>
            <h1>Esta página no existe</h1>
            <p class="page-hero__lead">
                Puede que el enlace esté roto o que la página haya cambiado de dirección.
                Prueba desde el inicio o consulta las secciones principales.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="hero__actions">
            <?= button('Volver al inicio', 'index.php', 'primary') ?>
            <?= button('Ver programas', 'programas.php', 'outline') ?>
            <?= button('Contacto', 'contacto.php', 'ghost') ?>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
