<?php
/**
 * Contenido: Convención Nacional.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$convenciones = require __DIR__ . '/../data/convenciones.php';
$institucional = require __DIR__ . '/../data/institucional.php';
$convencionContent = amjb_content('convencion');
$cIntro = is_array($convencionContent['intro'] ?? null) ? $convencionContent['intro'] : [];
$ultima = $convenciones['ultima'];
$proxima = $convenciones['proxima'];

$page['footer_cta'] = false;
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Convención Nacional'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span><?= e((string) ($cIntro['eyebrow'] ?? 'Desde 1955')) ?></p>
            <h1><?= e((string) ($cIntro['titulo'] ?? 'La Convención Nacional de Bomberos')) ?></h1>
            <p class="page-hero__lead"><?= e((string) ($cIntro['lead'] ?? '')) ?></p>
        </div>
    </div>
</section>

<section class="convention">
    <div class="container convention__inner">
        <div data-reveal>
            <p class="convention__edition" aria-hidden="true"><?= e($ultima['numero']) ?></p>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Edición reciente</p>
            <h2 class="convention__title"><?= e($ultima['sede']) ?></h2>
            <p class="convention__text"><?= e($ultima['resumen']) ?></p>
            <div class="convention__actions">
                <?= button('Noticias de la convención', 'noticias.php', 'light') ?>
                <?= button('Proponer sede 2027', 'contacto.php', 'ghost') ?>
            </div>
        </div>

        <div data-reveal>
            <ul class="convention__meta">
                <li>
                    <span>Edición</span>
                    <strong><?= e($ultima['edicion']) ?> · <?= e((string) $ultima['anio']) ?></strong>
                </li>
                <li>
                    <span>Sede</span>
                    <strong><?= e($ultima['sede']) ?></strong>
                </li>
                <li>
                    <span>Fechas</span>
                    <strong><?= e($ultima['fechas']) ?></strong>
                </li>
                <li>
                    <span>Participantes</span>
                    <strong>Alrededor de 250 bomberos y bomberas</strong>
                </li>
            </ul>

            <div class="next-edition">
                <p class="next-edition__label">Próxima edición</p>
                <p class="next-edition__num"><?= e($proxima['numero']) ?> · <?= e((string) $proxima['anio']) ?></p>
                <p class="next-edition__sede"><?= e($proxima['sede']) ?></p>
                <p class="next-edition__nota"><?= e($proxima['nota']) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="ediciones-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Memoria',
            'title' => 'Ediciones que han hecho historia',
            'lead' => 'Un recorrido por las convenciones más recientes y por la convención constituyente de 1955.',
        ]) ?>

        <div class="editions">
            <?php foreach ($convenciones['ediciones'] as $edicion) : ?>
                <article class="edition" data-reveal>
                    <span class="edition__num"><?= e($edicion['numero']) ?></span>
                    <span class="edition__year"><?= e($edicion['anio']) ?></span>
                    <div class="edition__sede">
                        <h3><?= e($edicion['sede']) ?></h3>
                        <p><?= e($edicion['fechas']) ?></p>
                    </div>
                    <p class="edition__detalle"><?= e($edicion['detalle']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="form-note" style="margin-top: 20px;">
            Nota: la numeración oficial de las convenciones va un número por detrás de la cronología desde 1955,
            debido a que la edición de 2021 se pospuso por la pandemia. La edición de 2026 se celebró como LXX.
        </p>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="participa-title">
    <div class="container split">
        <div data-reveal>
            <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span>Participa</p>
            <h2 id="participa-title" style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 18px;">¿Quién puede asistir?</h2>
            <p>
                La convención está dirigida a jefes, mandos y directivos de cuerpos de bomberos, así como a
                instructores, personal técnico y representantes de instituciones aliadas. También participan
                delegaciones internacionales y empresas proveedoras del sector.
            </p>
            <p>
                Las y los bomberos interesados en asistir deben contactar a la directiva de su corporación o
                escribir a la AMJB para recibir informes sobre el programa, las cuotas y el registro.
            </p>
            <div class="hero__actions" style="margin-top: 24px;">
                <?= button('Solicitar informes', 'contacto.php', 'primary') ?>
                <?= button('Conocer la AMJB', 'nosotros.php', 'outline') ?>
            </div>
        </div>

        <div data-reveal>
            <?= accordion(array_slice($institucional['faq'], 0, 4)) ?>
        </div>
    </div>
</section>

<?= cta_band(
    'Sede 2027',
    '¿Tu ciudad quiere recibir la próxima convención?',
    'Los cuerpos de bomberos interesados pueden presentar su propuesta al Consejo Directivo. Escríbenos y conoce los requisitos.',
    'Enviar propuesta',
    'contacto.php'
) ?>
