<?php
/**
 * Página: confirmación de contacto.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$mensaje = flash_get('contacto_ok') ?: 'Tu mensaje fue recibido.';

$page = [
    'title' => 'Gracias por escribirnos',
    'description' => 'Confirmación de envío del formulario de contacto de la AMJB.',
    'slug' => 'gracias',
    'robots' => 'noindex, follow',
    'body' => 'page-gracias',
];

require __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: clamp(80px, 12vw, 150px);">
    <div class="container" style="max-width: 760px; text-align: center;">
        <span style="display:inline-grid; place-items:center; width:72px; height:72px; margin-bottom:26px; color:var(--blanco); background:var(--rojo); border-radius:50%;">
            <?= icon('check', 'icon') ?>
        </span>
        <p class="eyebrow" style="justify-content:center;"><span class="eyebrow__bar" aria-hidden="true"></span>Mensaje enviado</p>
        <h1 style="font-size: clamp(2.4rem, 5vw, 4rem); margin-bottom: 18px;">Gracias por escribirnos</h1>
        <p style="font-size:1.08rem; color:var(--acero); max-width: 58ch; margin: 0 auto 14px;"><?= e($mensaje) ?></p>
        <p style="font-size:.92rem; color:var(--acero); max-width: 58ch; margin: 0 auto 32px;">
            Nuestro equipo dará seguimiento a tu mensaje en un plazo de 24 a 48 horas hábiles. Si tu asunto es urgente,
            puedes llamarnos al <a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a>.
        </p>
        <div class="hero__actions" style="justify-content:center;">
            <?= button('Volver al inicio', 'index.php', 'primary') ?>
            <?= button('Ver noticias', 'noticias.php', 'outline') ?>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
