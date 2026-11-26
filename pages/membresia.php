<?php
/**
 * Contenido: Membresía.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$institucional = require __DIR__ . '/../data/institucional.php';

require_once __DIR__ . '/../includes/content.php';
$m = amjb_content('membresia');
$mIntro = is_array($m['intro'] ?? null) ? $m['intro'] : [];
$mDir = is_array($m['dirigida'] ?? null) ? $m['dirigida'] : [];
$mBen = is_array($m['beneficios'] ?? null) ? $m['beneficios'] : [];
$mPro = is_array($m['proceso'] ?? null) ? $m['proceso'] : [];
$mReq = is_array($m['requisitos'] ?? null) ? $m['requisitos'] : [];

$page['footer_cta'] = false;
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Membresía'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span><?= e((string) ($mIntro['eyebrow'] ?? 'Hagamos equipo')) ?></p>
            <h1><?= e((string) ($mIntro['titulo'] ?? 'Suma tu cuerpo de bomberos a la red')) ?></h1>
            <p class="page-hero__lead"><?= e((string) ($mIntro['lead'] ?? '')) ?></p>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="dirigida-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => (string) ($mDir['eyebrow'] ?? 'A quién está dirigida'),
            'title' => (string) ($mDir['titulo'] ?? 'Una red para quienes dirigen'),
            'lead' => (string) ($mDir['lead'] ?? ''),
        ]) ?>

        <div class="values">
            <?php foreach ((array) ($mDir['tipos'] ?? []) as $tipo) : ?>
                <article class="value" data-reveal>
                    <span class="value__icon"><?= icon((string) ($tipo['icono'] ?? 'shield')) ?></span>
                    <h3><?= e((string) ($tipo['titulo'] ?? '')) ?></h3>
                    <p><?= e((string) ($tipo['texto'] ?? '')) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="beneficios-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => (string) ($mBen['eyebrow'] ?? 'Beneficios'),
            'title' => (string) ($mBen['titulo'] ?? 'Qué obtienes al afiliarte'),
            'lead' => (string) ($mBen['lead'] ?? ''),
        ]) ?>

        <div class="programs-grid">
            <?php foreach ((array) ($mBen['items'] ?? []) as $beneficio) : ?>
                <article class="program-card" data-reveal>
                    <span class="program-card__icon"><?= icon((string) ($beneficio['icono'] ?? 'award')) ?></span>
                    <h3 class="program-card__title"><?= e((string) ($beneficio['titulo'] ?? '')) ?></h3>
                    <p class="program-card__text"><?= e((string) ($beneficio['texto'] ?? '')) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="proceso-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => (string) ($mPro['eyebrow'] ?? 'Proceso'),
            'title' => (string) ($mPro['titulo'] ?? 'Cómo afiliarse en cuatro pasos'),
            'lead' => (string) ($mPro['lead'] ?? ''),
        ]) ?>

        <div class="steps">
            <?php foreach ((array) ($mPro['pasos'] ?? []) as $paso) : ?>
                <article class="step" data-reveal>
                    <h3><?= e((string) ($paso['titulo'] ?? '')) ?></h3>
                    <p><?= e((string) ($paso['texto'] ?? '')) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--dark" aria-labelledby="requisitos-title">
    <div class="container split">
        <div data-reveal>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span><?= e((string) ($mReq['eyebrow'] ?? 'Requisitos')) ?></p>
            <h2 id="requisitos-title" style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 18px;"><?= e((string) ($mReq['titulo'] ?? 'Qué necesitas para iniciar')) ?></h2>
            <ul class="split__list" style="margin-top:0;">
                <?php foreach ((array) ($mReq['items'] ?? []) as $requisito) : ?>
                    <li><?= icon('check') ?><span><?= e((string) $requisito) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <p style="margin-top:24px; color:#b9b9c4; font-size:.9rem;">
                <?= e((string) ($mReq['nota'] ?? '')) ?>
            </p>
        </div>

        <div class="form-card" data-reveal>
            <h3 style="font-size:1.6rem; margin-bottom:10px;">Solicita informes de afiliación</h3>
            <p style="font-size:.9rem; color:var(--acero);">
                Envíanos un mensaje con el nombre de tu institución y te compartimos el formato, los
                requisitos y las cuotas vigentes.
            </p>
            <div class="hero__actions" style="margin-top:22px;">
                <?= button('Escribir a la AMJB', 'contacto.php?asunto=Membres%C3%ADa', 'primary') ?>
            </div>
            <p class="form-note" style="margin-top:18px;">
                También puedes llamar al <a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a>
                o escribir a <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>.
            </p>
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="faq-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Preguntas frecuentes',
            'title' => (string) ($m['faq_titulo'] ?? 'Lo que más nos preguntan'),
            'align' => 'center',
        ]) ?>

        <div style="max-width: 860px; margin-inline: auto;">
            <?= accordion($institucional['faq']) ?>
        </div>
    </div>
</section>

<?= cta_band(
    'Da el siguiente paso',
    'Tu experiencia fortalece a todo el gremio',
    'Afiliarte es sumarte a una red que trabaja por mejores condiciones, más capacitación y mayor reconocimiento para los bomberos de México.',
    'Iniciar mi solicitud',
    'contacto.php?asunto=Membres%C3%ADa'
) ?>
