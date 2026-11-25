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

$page['footer_cta'] = false;
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Membresía'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Hagamos equipo</p>
            <h1>Suma tu cuerpo de bomberos a la red</h1>
            <p class="page-hero__lead">
                La AMJB es tan fuerte como sus integrantes. Afiliarse significa compartir experiencias,
                acceder a capacitación y tener una voz común ante las autoridades.
            </p>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="dirigida-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'A quién está dirigida',
            'title' => 'Una red para quienes dirigen',
            'lead' => 'La membresía está pensada para jefes, mandos y directivos de cuerpos de bomberos de todo el país.',
        ]) ?>

        <div class="values">
            <article class="value" data-reveal>
                <span class="value__icon"><?= icon('shield') ?></span>
                <h3>Bomberos municipales</h3>
                <p>Corporaciones dependientes de ayuntamientos y gobiernos estatales.</p>
            </article>
            <article class="value" data-reveal>
                <span class="value__icon"><?= icon('heart') ?></span>
                <h3>Bomberos voluntarios</h3>
                <p>Asociaciones civiles y grupos voluntarios que protegen a sus comunidades.</p>
            </article>
            <article class="value" data-reveal>
                <span class="value__icon"><?= icon('building') ?></span>
                <h3>Bomberos industriales</h3>
                <p>Brigadas y cuerpos internos de empresas e instalaciones estratégicas.</p>
            </article>
            <article class="value" data-reveal>
                <span class="value__icon"><?= icon('globe') ?></span>
                <h3>Bomberos aeronáuticos</h3>
                <p>Servicios de salvamento y extinción de incendios en aeródromos y aeropuertos.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--hueso" aria-labelledby="beneficios-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Beneficios',
            'title' => 'Qué obtienes al afiliarte',
            'lead' => 'Formar parte de la AMJB abre la puerta a capacitación, convenios y una comunidad de pares.',
        ]) ?>

        <div class="programs-grid">
            <article class="program-card" data-reveal>
                <span class="program-card__icon"><?= icon('graduation') ?></span>
                <h3 class="program-card__title">Capacitación</h3>
                <p class="program-card__text">Acceso a talleres, conferencias y programas de actualización técnica durante todo el año.</p>
            </article>
            <article class="program-card" data-reveal>
                <span class="program-card__icon"><?= icon('users') ?></span>
                <h3 class="program-card__title">Convención Nacional</h3>
                <p class="program-card__text">Participación en el encuentro anual del gremio, con delegaciones nacionales e internacionales.</p>
            </article>
            <article class="program-card" data-reveal>
                <span class="program-card__icon"><?= icon('globe') ?></span>
                <h3 class="program-card__title">Vinculación</h3>
                <p class="program-card__text">Conexión con la OBA, la USFA y organismos de cooperación internacional.</p>
            </article>
            <article class="program-card" data-reveal>
                <span class="program-card__icon"><?= icon('megaphone') ?></span>
                <h3 class="program-card__title">Representación</h3>
                <p class="program-card__text">Una voz común ante autoridades federales, estatales y municipales.</p>
            </article>
            <article class="program-card" data-reveal>
                <span class="program-card__icon"><?= icon('award') ?></span>
                <h3 class="program-card__title">Profesionalización</h3>
                <p class="program-card__text">Convenios de homologación y evaluación con asociaciones y centros especializados.</p>
            </article>
            <article class="program-card" data-reveal>
                <span class="program-card__icon"><?= icon('heart') ?></span>
                <h3 class="program-card__title">Comunidad</h3>
                <p class="program-card__text">Una red de jefes y mandos dispuestos a compartir experiencias y apoyarse.</p>
            </article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="proceso-title">
    <div class="container">
        <?= section_head([
            'eyebrow' => 'Proceso',
            'title' => 'Cómo afiliarse en cuatro pasos',
            'lead' => 'Cada solicitud es revisada por el Consejo Directivo para cuidar la calidad y el compromiso de la red.',
        ]) ?>

        <div class="steps">
            <article class="step" data-reveal>
                <h3>Solicitud</h3>
                <p>Envía el formato de solicitud con los datos de tu institución y de la persona que representará al cuerpo de bomberos.</p>
            </article>
            <article class="step" data-reveal>
                <h3>Validación</h3>
                <p>El Consejo Directivo revisa la documentación y confirma que la corporación cumpla con los requisitos.</p>
            </article>
            <article class="step" data-reveal>
                <h3>Aprobación</h3>
                <p>La afiliación se aprueba en sesión del Consejo y se notifica a la institución solicitante.</p>
            </article>
            <article class="step" data-reveal>
                <h3>Bienvenida</h3>
                <p>La corporación se integra a la red, recibe sus credenciales y accede a los beneficios vigentes.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--dark" aria-labelledby="requisitos-title">
    <div class="container split">
        <div data-reveal>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Requisitos</p>
            <h2 id="requisitos-title" style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 18px;">Qué necesitas para iniciar</h2>
            <ul class="split__list" style="margin-top:0;">
                <li><?= icon('check') ?><span>Ser jefe, mando o directivo en activo de un cuerpo de bomberos.</span></li>
                <li><?= icon('check') ?><span>Presentar carta de la institución que respalde la solicitud.</span></li>
                <li><?= icon('check') ?><span>Compartir los datos de contacto oficiales de la corporación.</span></li>
                <li><?= icon('check') ?><span>Aceptar los estatutos y el código de conducta de la AMJB.</span></li>
                <li><?= icon('check') ?><span>Cubrir la cuota anual vigente determinada por el Consejo.</span></li>
            </ul>
            <p style="margin-top:24px; color:#b9b9c4; font-size:.9rem;">
                ¿Tienes dudas sobre tu caso? Escríbenos y te orientamos sin compromiso.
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
            'title' => 'Lo que más nos preguntan',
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
