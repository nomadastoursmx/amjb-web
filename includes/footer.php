<?php
/**
 * Pie de página común.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}
?>
</main>

<?php if (($page['footer_cta'] ?? true) !== false) : ?>
<section class="footer-cta" aria-labelledby="footer-cta-title">
    <div class="footer-cta__pattern" aria-hidden="true"></div>
    <div class="container footer-cta__inner">
        <div class="footer-cta__copy" data-reveal>
            <p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>Hagamos equipo</p>
            <h2 id="footer-cta-title" class="footer-cta__title">Tu institución también puede ser parte</h2>
            <p class="footer-cta__text">Súmate a la red nacional de jefes y mandos de bomberos. Comparte experiencias, accede a capacitación y representa a tu corporación.</p>
        </div>
        <div class="footer-cta__actions" data-reveal>
            <a class="btn btn--light" href="membresia.php"><span>Quiero afiliarme</span><?= icon('arrow-right') ?></a>
            <a class="btn btn--ghost" href="contacto.php"><span>Hablar con la AMJB</span><?= icon('phone') ?></a>
        </div>
    </div>
</section>
<?php endif; ?>

<footer class="site-footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a class="footer__logo" href="index.php" aria-label="AMJB, ir al inicio">
                <img src="assets/img/logo-blanco.png" alt="Escudo de la Asociación Mexicana de Jefes de Bomberos" width="72" height="72" loading="lazy">
                <span>
                    <strong>Asociación Mexicana</strong>
                    <span>de Jefes de Bomberos</span>
                </span>
            </a>
            <p class="footer__about">Representamos, capacitamos y vinculamos a los jefes y mandos de los cuerpos de bomberos de México desde <?= e(SITE_FOUNDED) ?>.</p>
            <p class="footer__lema">«<?= e(SITE_TAGLINE) ?>»</p>
            <div class="footer__social">
                <?php foreach (SOCIAL_LINKS as $network => $social) : ?>
                    <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($social['label']) ?>">
                        <?= icon($network) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <nav class="footer__col" aria-label="Explora el sitio">
            <h2 class="footer__heading">Explora</h2>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="nosotros.php">Quiénes somos</a></li>
                <li><a href="nosotros.php#consejo">Consejo Directivo</a></li>
                <li><a href="programas.php">Programas</a></li>
                <li><a href="convencion.php">Convención Nacional</a></li>
            </ul>
        </nav>

        <nav class="footer__col" aria-label="Participa">
            <h2 class="footer__heading">Participa</h2>
            <ul>
                <li><a href="membresia.php">Membresía</a></li>
                <li><a href="noticias.php">Noticias</a></li>
                <li><a href="contacto.php">Contacto</a></li>
                <li><a href="aviso-privacidad.php">Aviso de privacidad</a></li>
                <li><a href="<?= e(SOCIAL_LINKS['facebook']['url']) ?>" target="_blank" rel="noopener noreferrer">Facebook oficial</a></li>
            </ul>
        </nav>

        <div class="footer__col footer__contact">
            <h2 class="footer__heading">Contacto</h2>
            <ul>
                <li>
                    <?= icon('map-pin') ?>
                    <span><?= e(SITE_ADDRESS) ?><br><?= e(SITE_CITY) ?>, C.P. <?= e(SITE_CP) ?></span>
                </li>
                <li>
                    <?= icon('phone') ?>
                    <a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a>
                </li>
                <li>
                    <?= icon('mail') ?>
                    <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
                </li>
                <li>
                    <?= icon('clock') ?>
                    <span><?= e(SITE_HOURS) ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="container footer__bottom">
        <p>© <?= date('Y') ?> <?= e(SITE_NAME) ?>. Todos los derechos reservados.</p>
        <p class="footer__credits">Sitio institucional · Hecho en México <?= icon('flame') ?></p>
    </div>
</footer>

<button class="to-top" id="to-top" type="button" aria-label="Volver arriba">
    <?= icon('arrow-up') ?>
</button>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
