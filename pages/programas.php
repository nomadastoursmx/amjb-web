<?php
/**
 * Contenido: Programas.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$programas = require __DIR__ . '/../data/programas.php';
require_once __DIR__ . '/../includes/content.php';
$programasContent = amjb_content('programas');
$pIntro = is_array($programasContent['intro'] ?? null) ? $programasContent['intro'] : [];

$page['footer_cta'] = false;
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Programas'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span><?= e((string) ($pIntro['eyebrow'] ?? 'Qué hacemos')) ?></p>
            <h1><?= e((string) ($pIntro['titulo'] ?? 'Programas que fortalecen al gremio')) ?></h1>
            <p class="page-hero__lead"><?= e((string) ($pIntro['lead'] ?? '')) ?></p>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <nav class="program-nav" aria-label="Programas">
            <?php foreach ($programas as $programa) : ?>
                <a href="#<?= e($programa['slug']) ?>"><?= e($programa['numero']) ?> · <?= e($programa['titulo']) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php foreach ($programas as $programa) : ?>
            <article class="program-detail" id="<?= e($programa['slug']) ?>" aria-labelledby="titulo-<?= e($programa['slug']) ?>">
                <div class="program-detail__aside" data-reveal>
                    <span class="program-detail__num" aria-hidden="true"><?= e($programa['numero']) ?></span>
                    <span class="program-detail__icon"><?= icon($programa['icono']) ?></span>
                </div>
                <div data-reveal>
                    <h2 id="titulo-<?= e($programa['slug']) ?>"><?= e($programa['titulo']) ?></h2>
                    <?php foreach ($programa['descripcion'] as $parrafo) : ?>
                        <p><?= e($parrafo) ?></p>
                    <?php endforeach; ?>

                    <ul class="program-points">
                        <?php foreach ($programa['puntos'] as $punto) : ?>
                            <li><?= icon('check-circle') ?><span><?= e($punto) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--hueso">
    <div class="container">
        <div class="split">
            <div data-reveal>
                <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span>Participa</p>
                <h2 style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 18px;">¿Tienes algo que aportar?</h2>
                <p>
                    Buscamos instructores, instituciones aliadas y cuerpos de bomberos dispuestos a compartir
                    sus procedimientos y experiencias. Si tu corporación desarrolló una buena práctica, la
                    convención y los talleres son el lugar para darla a conocer.
                </p>
                <p>
                    También puedes proponer una sede para la Convención Nacional o sumarte como patrocinador
                    de nuestras actividades de capacitación.
                </p>
                <div class="hero__actions" style="margin-top: 24px;">
                    <?= button('Proponer una colaboración', 'contacto.php', 'primary') ?>
                    <?= button('Ver la convención', 'convencion.php', 'outline') ?>
                </div>
            </div>
            <div class="contact-cards" data-reveal>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('graduation') ?></span>
                    <div>
                        <h3>Capacitación</h3>
                        <p>Cursos, talleres y conferencias para jefes, mandos e instructores.</p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('users') ?></span>
                    <div>
                        <h3>Convención</h3>
                        <p>El encuentro anual que reúne a los cuerpos de bomberos del país.</p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('globe') ?></span>
                    <div>
                        <h3>Vinculación</h3>
                        <p>Alianzas con organismos nacionales e internacionales del sector.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= cta_band(
    'Membresía',
    'Suma a tu cuerpo de bomberos a la red',
    'La fuerza de la AMJB está en sus integrantes. Conoce los requisitos y el proceso de afiliación.',
    'Quiero afiliarme',
    'membresia.php'
) ?>
