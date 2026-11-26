<?php
/**
 * Página: detalle de noticia.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$noticias = require __DIR__ . '/data/noticias.php';
$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$noticia = null;

foreach ($noticias as $item) {
    if ($item['slug'] === $slug) {
        $noticia = $item;
        break;
    }
}

if ($noticia === null) {
    http_response_code(404);

    $page = [
        'title' => 'Noticia no encontrada',
        'description' => 'La noticia que buscas no está disponible.',
        'slug' => 'noticia',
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
                    ['label' => 'Noticias', 'href' => 'noticias.php'],
                    ['label' => 'No encontrada'],
                ]) ?>
                <h1>Noticia no encontrada</h1>
                <p class="page-hero__lead">La nota que buscas pudo haberse movido o ya no está disponible.</p>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <p>Consulta todas las noticias publicadas o vuelve al inicio del sitio.</p>
            <div class="hero__actions" style="margin-top: 22px;">
                <?= button('Ver todas las noticias', 'noticias.php', 'primary') ?>
                <?= button('Ir al inicio', 'index.php', 'outline') ?>
            </div>
        </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$texto = $noticia['cuerpo_texto'] ?? strip_tags((string) ($noticia['cuerpo_html'] ?? ''));
$minutos = reading_time($texto);
$canonicalPath = STATIC_BUILD
    ? 'noticia-' . $noticia['slug'] . '.html'
    : 'noticia.php?slug=' . rawurlencode($noticia['slug']);
$shareUrl = url($canonicalPath);
$shareText = $noticia['titulo'];

$page = [
    'title' => $noticia['titulo'],
    'description' => $noticia['resumen'],
    'slug' => 'noticia',
    'canonical' => $canonicalPath,
    'body' => 'page-noticia',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $noticia['titulo'],
        'description' => $noticia['resumen'],
        'datePublished' => $noticia['fecha'] . 'T09:00:00-06:00',
        'dateModified' => $noticia['fecha'] . 'T09:00:00-06:00',
        'author' => ['@type' => 'Organization', 'name' => SITE_NAME],
        'publisher' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'logo' => ['@type' => 'ImageObject', 'url' => image_url('logo.png')],
        ],
        'image' => [image_url('logo.png')],
        'mainEntityOfPage' => $shareUrl,
    ],
];

$relacionadas = array_values(array_filter($noticias, static fn (array $item): bool => $item['slug'] !== $noticia['slug']));
$relacionadas = array_slice($relacionadas, 0, 3);

require __DIR__ . '/includes/header.php';
?>

<article>
    <header class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <?= breadcrumbs([
                    ['label' => 'Inicio', 'href' => 'index.php'],
                    ['label' => 'Noticias', 'href' => 'noticias.php'],
                    ['label' => $noticia['categoria']],
                ]) ?>
                <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span><?= e($noticia['categoria']) ?></p>
                <h1><?= e($noticia['titulo']) ?></h1>
                <div class="article__meta" style="color:#b9b9c4; margin: 22px 0 0;">
                    <time datetime="<?= e($noticia['fecha']) ?>"><?= e(fecha_es($noticia['fecha'])) ?></time>
                    <span aria-hidden="true">·</span>
                    <span><?= e($noticia['lugar']) ?></span>
                    <span aria-hidden="true">·</span>
                    <span><?= e((string) $minutos) ?> min de lectura</span>
                </div>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container article">
            <div class="article__body prose">
                <p class="lead"><?= e($noticia['resumen']) ?></p>

                <?php if (!empty($noticia['imagen'])) : ?>
                    <figure class="article__image">
                        <img src="<?= e((string) $noticia['imagen']) ?>" alt="" loading="lazy">
                    </figure>
                <?php endif; ?>

                <?= $noticia['cuerpo_html'] ?>

                <?php if (($noticia['fuente']['nombre'] ?? '') !== '' || ($noticia['fuente']['url'] ?? '') !== '') : ?>
                    <p class="article__source">
                        <?php if (($noticia['fuente']['url'] ?? '') !== '') : ?>
                            Fuente:
                            <a href="<?= e((string) $noticia['fuente']['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e((string) ($noticia['fuente']['nombre'] ?: 'Ver fuente')) ?></a>
                            ·
                        <?php elseif (($noticia['fuente']['nombre'] ?? '') !== '') : ?>
                            Fuente: <?= e((string) $noticia['fuente']['nombre']) ?> ·
                        <?php endif; ?>
                        Publicado por la AMJB el <?= e(fecha_es($noticia['fecha'])) ?>.
                    </p>
                <?php endif; ?>

                <div class="article__share">
                    <span>Compartir</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($shareUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartir en Facebook"><?= icon('facebook') ?></a>
                    <a href="https://twitter.com/intent/tweet?url=<?= rawurlencode($shareUrl) ?>&text=<?= rawurlencode($shareText) ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartir en X"><?= icon('x') ?></a>
                    <a href="https://api.whatsapp.com/send?text=<?= rawurlencode($shareText . ' ' . $shareUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartir en WhatsApp"><?= icon('whatsapp') ?></a>
                </div>
            </div>

            <aside class="article__aside">
                <div class="aside-box">
                    <h2>Más noticias</h2>
                    <ul class="aside-list">
                        <?php foreach ($relacionadas as $relacionada) : ?>
                            <li>
                                <a href="noticia.php?slug=<?= e($relacionada['slug']) ?>">
                                    <time datetime="<?= e($relacionada['fecha']) ?>"><?= e(fecha_es($relacionada['fecha'], 'short')) ?></time>
                                    <?= e($relacionada['titulo']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="aside-box" style="margin-top: 18px;">
                    <h2>Hagamos equipo</h2>
                    <p>¿Tu cuerpo de bomberos quiere sumarse a la red nacional de la AMJB?</p>
                    <?= button('Ver membresía', 'membresia.php', 'primary', 'arrow-right') ?>
                </div>
            </aside>
        </div>
    </section>
</article>

<?php
require __DIR__ . '/includes/footer.php';
