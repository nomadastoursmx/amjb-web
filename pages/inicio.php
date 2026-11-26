<?php
/**
 * Contenido de la portada.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$programas = require __DIR__ . '/../data/programas.php';
$noticias = require __DIR__ . '/../data/noticias.php';
$convenciones = require __DIR__ . '/../data/convenciones.php';
$estados = require __DIR__ . '/../data/estados.php';
$aliados = require __DIR__ . '/../data/aliados.php';

require_once __DIR__ . '/../includes/content.php';
$inicio = amjb_content('inicio');

$hero = array_merge([
    'badge' => 'Consejo Directivo 2026–2028',
    'titulo' => 'Unidos somos',
    'enfasis' => 'más fuertes',
    'lead' => 'Somos la Asociación Mexicana de Jefes de Bomberos: la red nacional que representa, capacita y vincula a quienes dirigen los cuerpos de bomberos de México desde 1955.',
], is_array($inicio['hero'] ?? null) ? $inicio['hero'] : []);

$stats = !empty($inicio['stats']) && is_array($inicio['stats']) ? $inicio['stats'] : SITE_STATS;

$intro = array_merge([
    'eyebrow' => 'Quiénes somos',
    'titulo' => 'Una institución que une a los bomberos de México',
    'parrafos' => [],
    'bullets' => [],
    'enlace' => 'Conoce nuestra historia',
    'imagen_principal' => 'assets/img/operativos/incendio-3.jpg',
    'imagen_secundaria' => 'assets/img/operativos/incendio-2.jpg',
    'sello_numero' => '70',
    'sello_texto' => 'convenciones',
], is_array($inicio['intro'] ?? null) ? $inicio['intro'] : []);

$cita = array_merge([
    'texto' => 'Nuestro principal objetivo es la aprobación de la Ley General de Bomberos, para que el servicio sea reconocido y los cuerpos de bomberos tengan presupuesto, equipo y capacitación.',
    'autor' => 'Marco Antonio Sánchez Guerrero',
    'cargo' => 'Presidente de la AMJB · Consejo Directivo 2026–2028',
], is_array($inicio['cita'] ?? null) ? $inicio['cita'] : []);
?>

<section class="hero" aria-labelledby="hero-title">
    <div class="hero__media">
        <img src="<?= e(amjb_img((string) ($hero['imagen'] ?? 'assets/img/hero-operativo.jpg'))) ?>" alt="Unidad de bomberos durante un servicio nocturno en Chiapas" width="1920" height="1080" fetchpriority="high">
    </div>
    <div class="hero__grain" aria-hidden="true"></div>

    <div class="container hero__inner">
        <div class="hero__content">
            <p class="hero__badge"><?= icon('shield') ?> <?= e($hero['badge']) ?></p>
            <h1 class="hero__title" id="hero-title"><?= e($hero['titulo']) ?> <em><?= e($hero['enfasis']) ?></em></h1>
            <p class="hero__lead"><?= e($hero['lead']) ?></p>
            <div class="hero__actions">
                <a class="btn btn--primary" href="nosotros.php"><span>Conoce la AMJB</span><?= icon('arrow-right') ?></a>
                <a class="btn btn--ghost" href="membresia.php"><span>Quiero afiliarme</span><?= icon('arrow-up-right') ?></a>
            </div>
        </div>

        <div class="hero__stats" role="group" aria-label="Cifras de la asociación">
            <?php foreach ($stats as $stat) : ?>
                <?= stat_block($stat) ?>
            <?php endforeach; ?>
        </div>
    </div>

    <span class="hero__side" aria-hidden="true">Est. 1955 · México</span>
</section>

<section class="section" aria-labelledby="quienes-title">
    <div class="container split">
        <div class="split__copy">
            <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span><?= e($intro['eyebrow']) ?></p>
            <h2 id="quienes-title" style="font-size: clamp(2.1rem, 4.4vw, 3.4rem); margin-bottom: 18px;"><?= e($intro['titulo']) ?></h2>
            <?php foreach ((array) $intro['parrafos'] as $parrafo) : ?>
                <p><?= e((string) $parrafo) ?></p>
            <?php endforeach; ?>

            <ul class="split__list">
                <?php foreach ((array) $intro['bullets'] as $bullet) : ?>
                    <li><?= icon('check-circle') ?><span><?= e((string) $bullet) ?></span></li>
                <?php endforeach; ?>
            </ul>

            <a class="link-arrow" href="nosotros.php"><?= e($intro['enlace']) ?><?= icon('arrow-right') ?></a>
        </div>

        <div class="collage" aria-hidden="true">
            <div class="collage__frame"></div>
            <div class="collage__main">
                <img src="<?= e(amjb_img((string) $intro['imagen_principal'])) ?>" alt="" width="1600" height="1200" loading="lazy">
            </div>
            <div class="collage__small">
                <img src="<?= e(amjb_img((string) $intro['imagen_secundaria'])) ?>" alt="" width="1600" height="1200" loading="lazy">
            </div>
            <p class="collage__tag"><?= e($intro['sello_numero']) ?><span><?= e($intro['sello_texto']) ?></span></p>
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="programas-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Qué hacemos',
            'title' => 'Programas que fortalecen al gremio',
            'lead' => 'Seis ejes de trabajo para profesionalizar, representar y unir a los cuerpos de bomberos de México.',
            'link' => ['label' => 'Ver todos los programas', 'href' => 'programas.php'],
        ]) ?>

        <div class="programs-grid">
            <?php foreach ($programas as $programa) : ?>
                <?= program_card($programa) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="convention" aria-labelledby="convencion-title">
    <div class="container convention__inner">
        <div data-reveal>
            <p class="convention__edition" aria-hidden="true"><?= e($convenciones['ultima']['numero']) ?></p>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Convención Nacional</p>
            <h2 class="convention__title" id="convencion-title">San Luis Potosí 2026</h2>
            <p class="convention__text"><?= e($convenciones['ultima']['resumen']) ?></p>
            <div class="convention__actions">
                <a class="btn btn--light" href="convencion.php"><span>Ver la convención</span><?= icon('arrow-right') ?></a>
                <a class="btn btn--ghost" href="contacto.php"><span>Proponer una sede</span><?= icon('arrow-up-right') ?></a>
            </div>
        </div>

        <div data-reveal>
            <ul class="convention__meta">
                <li>
                    <span>Edición</span>
                    <strong><?= e($convenciones['ultima']['edicion']) ?> · <?= e((string) $convenciones['ultima']['anio']) ?></strong>
                </li>
                <li>
                    <span>Sede</span>
                    <strong><?= e($convenciones['ultima']['sede']) ?></strong>
                </li>
                <li>
                    <span>Fechas</span>
                    <strong><?= e($convenciones['ultima']['fechas']) ?></strong>
                </li>
                <li>
                    <span>Próxima edición</span>
                    <strong><?= e($convenciones['proxima']['edicion']) ?> · <?= e((string) $convenciones['proxima']['anio']) ?></strong>
                </li>
            </ul>
            <p class="convention__text" style="margin-bottom:0; font-size:.92rem;">
                <?= icon('map-pin') ?> <?= e($convenciones['proxima']['nota']) ?>
            </p>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="noticias-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Actualidad',
            'title' => 'Noticias de la AMJB',
            'lead' => 'Convenciones, convenios y la agenda del gremio bomberil mexicano.',
            'link' => ['label' => 'Todas las noticias', 'href' => 'noticias.php'],
        ]) ?>

        <div class="news-grid">
            <?php foreach (array_slice($noticias, 0, 3) as $noticia) : ?>
                <?= news_card($noticia) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--dark" aria-labelledby="presidente-title">
    <div class="container split">
        <div class="split__copy" data-reveal>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>La voz de la AMJB</p>
            <blockquote class="quote"><?= e($cita['texto']) ?></blockquote>
            <p class="quote__author">
                <strong><?= e($cita['autor']) ?></strong>
                <span><?= e($cita['cargo']) ?></span>
            </p>
            <a class="link-arrow" href="nosotros.php#consejo" style="color:#fff;">Conoce al Consejo Directivo<?= icon('arrow-right') ?></a>
        </div>
        <div class="quote__media" data-reveal>
            <img src="<?= e(amjb_img((string) ($cita['imagen'] ?? 'assets/img/operativos/incendio-5.jpg'))) ?>" alt="Bombero durante la extinción de un incendio estructural" width="1600" height="1200" loading="lazy">
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="cobertura-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Presencia nacional',
            'title' => 'Una red que cubre todo México',
            'lead' => 'Cuerpos de bomberos de las 32 entidades federativas forman parte de la red AMJB. La asociación convoca, representa y capacita a sus jefes y mandos.',
        ]) ?>

        <ul class="states" role="list" aria-label="Entidades federativas con presencia de la AMJB">
            <?php foreach ($estados as $estado) : ?>
                <li><?= e($estado) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="section section--tight" aria-labelledby="aliados-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Colaboración',
            'title' => 'Organismos con los que trabajamos',
            'lead' => 'La AMJB forma parte de redes de cooperación que conectan a México con la comunidad bomberil internacional.',
        ]) ?>

        <div class="allies">
            <?php foreach ($aliados as $aliado) : ?>
                <?php $logo = amjb_img((string) ($aliado['logo'] ?? '')); ?>
                <a class="ally" href="<?= e($aliado['url']) ?>" target="_blank" rel="noopener noreferrer" data-reveal>
                    <?php if ($logo !== '') : ?>
                        <img class="ally__logo" src="<?= e($logo) ?>" alt="<?= e($aliado['nombre']) ?>" loading="lazy">
                    <?php else : ?>
                        <span class="ally__siglas"><?= e($aliado['siglas']) ?></span>
                    <?php endif; ?>
                    <span class="ally__nombre"><?= e($aliado['nombre']) ?></span>
                    <span class="ally__relacion"><?= e($aliado['relacion']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
