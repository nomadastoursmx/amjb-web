<?php
/**
 * Contenido: Nosotros.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$institucional = require __DIR__ . '/../data/institucional.php';
$consejo = require __DIR__ . '/../data/consejo.php';

require_once __DIR__ . '/../includes/content.php';
$nosotrosContent = amjb_content('institucional');
$nIntro = is_array($nosotrosContent['intro'] ?? null) ? $nosotrosContent['intro'] : [];
$nHero = is_array($nIntro['hero'] ?? null) ? $nIntro['hero'] : [];
$nAbout = is_array($nIntro['about'] ?? null) ? $nIntro['about'] : [];

// Esta página ya incluye su propia banda de llamada a la acción.
$page['footer_cta'] = false;
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Nosotros'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span><?= e((string) ($nHero['eyebrow'] ?? 'Desde 1955')) ?></p>
            <h1><?= e((string) ($nHero['titulo'] ?? 'Una historia de unión y servicio')) ?></h1>
            <p class="page-hero__lead"><?= e((string) ($nHero['lead'] ?? '')) ?></p>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="quienes-title">
    <div class="container split">
        <div class="split__copy" data-reveal>
            <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span><?= e((string) ($nAbout['eyebrow'] ?? 'Quiénes somos')) ?></p>
            <h2 id="quienes-title" style="font-size: clamp(2.1rem, 4.4vw, 3.4rem); margin-bottom: 20px;"><?= e((string) ($nAbout['titulo'] ?? 'La AMJB en pocas palabras')) ?></h2>
            <p class="lead"><?= e((string) ($nAbout['lead'] ?? '')) ?></p>
            <?php foreach ((array) ($nAbout['parrafos'] ?? []) as $parrafo) : ?>
                <p><?= e((string) $parrafo) ?></p>
            <?php endforeach; ?>

            <ul class="split__list">
                <?php foreach ($institucional['ejes'] as $eje) : ?>
                    <li><?= icon('check-circle') ?><span><?= e($eje) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="collage" aria-hidden="true">
            <div class="collage__frame"></div>
            <div class="collage__main">
                <img src="<?= e(amjb_img((string) ($nAbout['imagen_principal'] ?? 'assets/img/operativos/incendio-6.jpg'))) ?>" alt="" width="1600" height="1200" loading="lazy">
            </div>
            <div class="collage__small">
                <img src="<?= e(amjb_img((string) ($nAbout['imagen_secundaria'] ?? 'assets/img/operativos/rescate-fauna-1.jpg'))) ?>" alt="" width="1600" height="1198" loading="lazy">
            </div>
            <p class="collage__tag">1955<span>año de fundación</span></p>
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="mision-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Nuestro rumbo',
            'title' => 'Misión, visión y valores',
            'lead' => 'Lo que nos mueve y hacia dónde caminamos como organización.',
        ]) ?>

        <div class="mv-grid">
            <article class="mv-card" data-reveal>
                <span class="mv-card__icon"><?= icon('flame') ?></span>
                <h3 id="mision-title">Misión</h3>
                <p><?= e($institucional['mision']) ?></p>
            </article>
            <article class="mv-card" data-reveal>
                <span class="mv-card__icon"><?= icon('globe') ?></span>
                <h3>Visión</h3>
                <p><?= e($institucional['vision']) ?></p>
            </article>
        </div>

        <div class="values">
            <?php foreach ($institucional['valores'] as $valor) : ?>
                <article class="value" data-reveal>
                    <span class="value__icon"><?= icon($valor['icono']) ?></span>
                    <h3><?= e($valor['titulo']) ?></h3>
                    <p><?= e($valor['texto']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="historia" aria-labelledby="historia-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Nuestra historia',
            'title' => 'Más de siete décadas uniendo fortalezas',
            'lead' => 'Estos son los hitos que han marcado el camino de la asociación y del gremio bomberil mexicano.',
            'align' => 'center',
        ]) ?>

        <div class="timeline">
            <?php foreach ($institucional['historia'] as $hito) : ?>
                <article class="timeline__item" data-reveal>
                    <span class="timeline__year"><?= e($hito['anio']) ?></span>
                    <h3 class="timeline__title"><?= e($hito['titulo']) ?></h3>
                    <p class="timeline__text"><?= e($hito['texto']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--hueso" id="consejo" aria-labelledby="consejo-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Consejo Directivo ' . $consejo['periodo'],
            'title' => 'Quiénes dirigen la asociación',
            'lead' => 'Ocho jefes y mandos en activo, electos para representar a los cuerpos de bomberos de México durante el periodo ' . $consejo['periodo'] . '.',
        ]) ?>

        <div class="people-grid">
            <?php foreach ($consejo['miembros'] as $miembro) : ?>
                <?= person_card($miembro) ?>
            <?php endforeach; ?>
        </div>

        <p class="people-note"><?= e($consejo['nota']) ?></p>
    </div>
</section>

<section class="section" id="transparencia" aria-labelledby="transparencia-title">
    <div class="container contact-grid">
        <div data-reveal>
            <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span>Transparencia</p>
            <h2 id="transparencia-title" style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 18px;">Una asociación que rinde cuentas</h2>
            <p>
                La AMJB se conduce por sus estatutos y por los acuerdos de su Consejo Directivo. Los
                integrantes de la asociación pueden solicitar el acta constitutiva, los estatutos vigentes
                y los informes de la Tesorería.
            </p>
            <p>
                Si representas a un cuerpo de bomberos, a un medio de comunicación o a una institución
                interesada en colaborar, con gusto te compartimos la información que necesites.
            </p>
            <div class="hero__actions" style="margin-top: 26px;">
                <?= button('Solicitar información', 'contacto.php', 'primary') ?>
                <?= button('Aviso de privacidad', 'aviso-privacidad.php', 'outline') ?>
            </div>
        </div>

        <div class="contact-cards" data-reveal>
            <div class="contact-card">
                <span class="contact-card__icon"><?= icon('building') ?></span>
                <div>
                    <h3>Domicilio</h3>
                    <p><?= e(SITE_ADDRESS) ?><br><?= e(SITE_CITY) ?>, C.P. <?= e(SITE_CP) ?></p>
                </div>
            </div>
            <div class="contact-card">
                <span class="contact-card__icon"><?= icon('mail') ?></span>
                <div>
                    <h3>Correo institucional</h3>
                    <p><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
                </div>
            </div>
            <div class="contact-card">
                <span class="contact-card__icon"><?= icon('phone') ?></span>
                <div>
                    <h3>Teléfono</h3>
                    <p><a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="galeria-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'En el terreno',
            'title' => 'El trabajo que nos une',
            'lead' => 'Registro de operativos de cuerpos de bomberos de Chiapas durante 2026.',
        ]) ?>

        <div class="gallery">
            <?php
            $galeria = (array) ($nosotrosContent['galeria'] ?? []);
            if ($galeria === []) {
                $galeria = [
                    ['imagen' => 'assets/img/operativos/incendio-3.jpg', 'caption' => 'Incendio estructural · Tuxtla Chico, Chiapas · 23 de noviembre de 2026'],
                    ['imagen' => 'assets/img/operativos/incendio-2.jpg', 'caption' => 'Combate de incendio con línea de ataque · Tuxtla Chico, Chiapas · 2026'],
                    ['imagen' => 'assets/img/operativos/incendio-5.jpg', 'caption' => 'Enfriamiento y remoción de escombros · Tuxtla Chico, Chiapas · 2026'],
                    ['imagen' => 'assets/img/operativos/incendio-6.jpg', 'caption' => 'Revisión de la zona afectada · Tuxtla Chico, Chiapas · 2026'],
                    ['imagen' => 'assets/img/operativos/incendio-1.jpg', 'caption' => 'Unidad de bomberos en servicio nocturno · Tuxtla Chico, Chiapas · 2026'],
                    ['imagen' => 'assets/img/operativos/rescate-fauna-1.jpg', 'caption' => 'Rescate de fauna · Tuxtla Gutiérrez, Chiapas · 23 de noviembre de 2026'],
                ];
            }

            foreach ($galeria as $foto) :
                $src = amjb_img((string) ($foto['imagen'] ?? ''));
                if ($src === '') {
                    continue;
                }
                $caption = (string) ($foto['caption'] ?? '');
            ?>
                <a class="gallery__item" href="<?= e($src) ?>" data-lightbox data-caption="<?= e($caption) ?>">
                    <img src="<?= e($src) ?>" alt="<?= e($caption) ?>" loading="lazy" width="1600" height="1200">
                    <span class="gallery__caption"><?= e($caption) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= cta_band(
    'Hagamos equipo',
    'Tu institución tiene un lugar en la AMJB',
    'Comparte experiencias, accede a capacitación y participa en la convención nacional más importante del gremio.',
    'Conoce la membresía',
    'membresia.php'
) ?>
