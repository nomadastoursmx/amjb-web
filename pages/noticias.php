<?php
/**
 * Contenido: listado de noticias.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$noticias = require __DIR__ . '/../data/noticias.php';
$destacada = $noticias[0];
$resto = array_slice($noticias, 1);

$page['footer_cta'] = false;

$categorias = [];
foreach ($noticias as $noticia) {
    $categorias[$noticia['categoria']] = true;
}
$categorias = array_keys($categorias);
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Noticias'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Actualidad</p>
            <h1>Noticias de la AMJB</h1>
            <p class="page-hero__lead">
                Convenciones, convenios, reconocimientos y la agenda del gremio bomberil mexicano.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <article class="featured-news" data-reveal>
            <a class="featured-news__cover cover--<?= e($destacada['portada']) ?>" href="noticia.php?slug=<?= e($destacada['slug']) ?>" aria-hidden="true" tabindex="-1">
                <?php if (!empty($destacada['imagen'])) : ?>
                    <img class="featured-news__photo" src="<?= e((string) $destacada['imagen']) ?>" alt="" loading="lazy">
                <?php else : ?>
                    <span class="cover__mark">AMJB</span>
                <?php endif; ?>
            </a>
            <div class="featured-news__body">
                <span class="featured-news__cat"><?= e($destacada['categoria']) ?></span>
                <h2><a href="noticia.php?slug=<?= e($destacada['slug']) ?>"><?= e($destacada['titulo']) ?></a></h2>
                <p class="news-card__meta">
                    <time datetime="<?= e($destacada['fecha']) ?>"><?= e(fecha_es($destacada['fecha'])) ?></time>
                    <span aria-hidden="true">·</span>
                    <span><?= e($destacada['lugar']) ?></span>
                </p>
                <p><?= e($destacada['resumen']) ?></p>
                <?= button('Leer la nota', 'noticia.php?slug=' . rawurlencode($destacada['slug']), 'primary') ?>
            </div>
        </article>
    </div>
</section>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="section-head">
            <div class="section-head__main">
                <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span>Archivo</p>
                <h2 class="section-head__title">Todas las noticias</h2>
            </div>
        </div>

        <div class="filters" role="group" aria-label="Filtrar noticias por categoría">
            <button type="button" class="is-active" data-filter="todas" aria-pressed="true">Todas</button>
            <?php foreach ($categorias as $categoria) : ?>
                <button type="button" data-filter="<?= e($categoria) ?>" aria-pressed="false"><?= e($categoria) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="news-grid">
            <?php foreach ($resto as $noticia) : ?>
                <?= news_card($noticia) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= cta_band(
    'Mantente en contacto',
    '¿Tienes una noticia para la AMJB?',
    'Si tu corporación tiene un logro, una capacitación o un llamado que compartir, escríbenos y evaluamos su publicación.',
    'Enviar información',
    'contacto.php?asunto=Prensa'
) ?>
