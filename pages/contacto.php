<?php
/**
 * Contenido: Contacto.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$asuntos = ['Membresía', 'Capacitación', 'Convención', 'Prensa', 'Patrocinio', 'Otro'];
$estados = estados_mexico();
$error = static fn (string $campo): bool => isset($errors[$campo]);
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Contacto'],
            ]) ?>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Estamos para escucharte</p>
            <h1>Hablemos</h1>
            <p class="page-hero__lead">
                Escríbenos si necesitas información sobre membresía, capacitación, la convención o si
                quieres colaborar con la asociación.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div>
            <div class="contact-cards" data-reveal>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('map-pin') ?></span>
                    <div>
                        <h3>Domicilio</h3>
                        <p><?= e(SITE_ADDRESS) ?><br><?= e(SITE_CITY) ?>, C.P. <?= e(SITE_CP) ?><br><?= e(SITE_COUNTRY) ?></p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('phone') ?></span>
                    <div>
                        <h3>Teléfono</h3>
                        <p><a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('mail') ?></span>
                    <div>
                        <h3>Correo electrónico</h3>
                        <p><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card__icon"><?= icon('clock') ?></span>
                    <div>
                        <h3>Horario de atención</h3>
                        <p><?= e(SITE_HOURS) ?></p>
                    </div>
                </div>
            </div>

            <div style="margin-top: 26px;" data-reveal>
                <p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span>Síguenos</p>
                <div class="footer__social" style="filter: none;">
                    <?php foreach (SOCIAL_LINKS as $network => $social) : ?>
                        <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($social['label']) ?>" style="color: var(--tinta); border-color: var(--linea);">
                            <?= icon($network) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <p class="form-note" style="margin-top: 12px;">
                    Facebook oficial: <a href="<?= e(SOCIAL_LINKS['facebook']['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e(SOCIAL_LINKS['facebook']['handle']) ?></a>
                </p>
            </div>
        </div>

        <div class="form-card" data-reveal>
            <h2 style="font-size: clamp(1.8rem, 3.4vw, 2.4rem); margin-bottom: 8px;">Envíanos un mensaje</h2>
            <p class="form-note" style="margin-bottom: 24px;">Los campos marcados con <span style="color: var(--rojo);">*</span> son obligatorios.</p>

            <?php if (!empty($errors['general'])) : ?>
                <div class="alert alert--error" role="alert">
                    <?= icon('alert') ?>
                    <p style="margin: 0;"><?= e($errors['general']) ?></p>
                </div>
            <?php elseif (!empty($errors)) : ?>
                <div class="alert alert--error" role="alert">
                    <?= icon('alert') ?>
                    <p style="margin: 0;">Revisa los campos marcados en rojo e inténtalo de nuevo.</p>
                </div>
            <?php endif; ?>

            <?php if (STATIC_BUILD && WEB3FORMS_KEY === '') : ?>
                <div class="alert alert--info" id="static-form-alert">
                    <?= icon('alert') ?>
                    <p style="margin: 0;">
                        El formulario todavía no está conectado a un servicio de envío.
                        Mientras tanto, escríbenos a <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>.
                    </p>
                </div>
            <?php endif; ?>

            <?php if (STATIC_BUILD) : ?>
                <form action="https://api.web3forms.com/submit" method="post" data-static-form>
                    <input type="hidden" name="access_key" value="<?= e(WEB3FORMS_KEY) ?>">
                    <input type="hidden" name="subject" value="Nuevo mensaje desde el sitio web de la AMJB">
                    <input type="hidden" name="from_name" value="Sitio web AMJB">
                    <input type="hidden" name="redirect" value="<?= e(SITE_URL . '/gracias.html') ?>">
                    <input type="checkbox" name="botcheck" class="hp-field" tabindex="-1" autocomplete="off">
            <?php else : ?>
                <form action="contacto.php" method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_time" value="<?= e((string) form_timestamp()) ?>">

                    <div class="hp-field" aria-hidden="true">
                        <label for="website">No llenar este campo</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>
            <?php endif; ?>

                <div class="form-grid">
                    <div class="field">
                        <label for="nombre">Nombre completo <span class="req" aria-hidden="true">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="<?= e($old['nombre']) ?>" autocomplete="name" required
                            <?= $error('nombre') ? 'aria-invalid="true" aria-describedby="error-nombre"' : '' ?>>
                        <?php if ($error('nombre')) : ?>
                            <p class="field__error" id="error-nombre"><?= e($errors['nombre']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="institucion">Institución o cuerpo de bomberos</label>
                        <input type="text" id="institucion" name="institucion" value="<?= e($old['institucion']) ?>" autocomplete="organization">
                    </div>

                    <div class="field">
                        <label for="email">Correo electrónico <span class="req" aria-hidden="true">*</span></label>
                        <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" required
                            <?= $error('email') ? 'aria-invalid="true" aria-describedby="error-email"' : '' ?>>
                        <?php if ($error('email')) : ?>
                            <p class="field__error" id="error-email"><?= e($errors['email']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" value="<?= e($old['telefono']) ?>" autocomplete="tel">
                    </div>

                    <div class="field">
                        <label for="estado">Entidad federativa</label>
                        <select id="estado" name="estado"
                            <?= $error('estado') ? 'aria-invalid="true"' : '' ?>>
                            <option value="">Selecciona una opción</option>
                            <?php foreach ($estados as $estado) : ?>
                                <option value="<?= e($estado) ?>"<?= $old['estado'] === $estado ? ' selected' : '' ?>><?= e($estado) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($error('estado')) : ?>
                            <p class="field__error"><?= e($errors['estado']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="asunto">Motivo del mensaje <span class="req" aria-hidden="true">*</span></label>
                        <select id="asunto" name="asunto" required
                            <?= $error('asunto') ? 'aria-invalid="true" aria-describedby="error-asunto"' : '' ?>>
                            <option value="">Selecciona una opción</option>
                            <?php foreach ($asuntos as $asunto) : ?>
                                <option value="<?= e($asunto) ?>"<?= $old['asunto'] === $asunto ? ' selected' : '' ?>><?= e($asunto) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($error('asunto')) : ?>
                            <p class="field__error" id="error-asunto"><?= e($errors['asunto']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field field--full">
                        <label for="mensaje">Mensaje <span class="req" aria-hidden="true">*</span></label>
                        <textarea id="mensaje" name="mensaje" required
                            <?= $error('mensaje') ? 'aria-invalid="true" aria-describedby="error-mensaje"' : '' ?>><?= e($old['mensaje']) ?></textarea>
                        <?php if ($error('mensaje')) : ?>
                            <p class="field__error" id="error-mensaje"><?= e($errors['mensaje']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <label class="check" style="margin-top: 20px;">
                    <input type="checkbox" name="privacidad" value="1" <?= !empty($old['privacidad']) ? 'checked' : '' ?>>
                    <span>He leído y acepto el <a href="aviso-privacidad.php">aviso de privacidad</a> y el tratamiento de mis datos personales.</span>
                </label>
                <?php if ($error('privacidad')) : ?>
                    <p class="field__error" style="margin-top: 6px;"><?= e($errors['privacidad']) ?></p>
                <?php endif; ?>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">
                        <span>Enviar mensaje</span>
                        <?= icon('send') ?>
                    </button>
                    <p class="form-note">Respondemos en un plazo de 24 a 48 horas hábiles.</p>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="section section--tight" aria-labelledby="mapa-title">
    <div class="container">
        <h2 id="mapa-title" class="sr-only">Ubicación de la AMJB</h2>
        <div class="map">
            <iframe
                title="Mapa de la ubicación de la Asociación Mexicana de Jefes de Bomberos en San Cristóbal de las Casas, Chiapas"
                src="https://www.openstreetmap.org/export/embed.html?bbox=-92.6460%2C16.7310%2C-92.6280%2C16.7420&amp;layer=mapnik&amp;marker=16.7365%2C-92.6370"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <p class="form-note" style="margin-top: 12px;">
            Referencia: <?= e(SITE_ADDRESS) ?>, <?= e(SITE_CITY) ?>.
            <a href="https://www.openstreetmap.org/?mlat=16.7365&amp;mlon=-92.6370#map=16/16.7365/-92.6370" target="_blank" rel="noopener noreferrer">Ver mapa ampliado</a>
        </p>
    </div>
</section>
