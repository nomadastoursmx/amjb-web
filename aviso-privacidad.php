<?php
/**
 * Página: Aviso de privacidad.
 *
 * @package AMJB
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Aviso de privacidad',
    'description' => 'Aviso de privacidad de la Asociación Mexicana de Jefes de Bomberos sobre el tratamiento de datos personales.',
    'slug' => 'aviso-privacidad',
    'body' => 'page-privacidad',
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__inner">
            <?= breadcrumbs([
                ['label' => 'Inicio', 'href' => 'index.php'],
                ['label' => 'Aviso de privacidad'],
            ]) ?>
            <h1>Aviso de privacidad</h1>
            <p class="page-hero__lead">Información sobre el tratamiento de tus datos personales.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <p class="lead">
                <?= e(SITE_NAME) ?>, con domicilio en <?= e(SITE_ADDRESS) ?>, <?= e(SITE_CITY) ?>, C.P. <?= e(SITE_CP) ?>,
                es responsable del tratamiento de los datos personales que recaba a través de este sitio web.
            </p>

            <h2>1. Datos que recabamos</h2>
            <p>A través del formulario de contacto podemos recabar los siguientes datos:</p>
            <ul>
                <li>Nombre completo.</li>
                <li>Institución o cuerpo de bomberos al que perteneces.</li>
                <li>Entidad federativa.</li>
                <li>Correo electrónico y teléfono.</li>
                <li>El contenido del mensaje que nos envías.</li>
            </ul>
            <p>No recabamos datos personales sensibles a través de este sitio.</p>

            <h2>2. Finalidades del tratamiento</h2>
            <p>Los datos que nos proporcionas se utilizan para:</p>
            <ul>
                <li>Atender tu solicitud de información, aclaración o propuesta.</li>
                <li>Dar seguimiento a trámites de membresía, capacitación o colaboración.</li>
                <li>Mantener comunicación contigo en relación con la asociación y sus actividades.</li>
                <li>Atender requerimientos de autoridades competentes, cuando exista obligación legal.</li>
            </ul>

            <h2>3. Transferencia de datos</h2>
            <p>
                No compartimos tus datos personales con terceros sin tu consentimiento, salvo en los casos
                previstos por la Ley Federal de Protección de Datos Personales en Posesión de los Particulares
                o por requerimiento de autoridad competente.
            </p>
            <p>
                Cuando este sitio se publica como versión estática en GitHub Pages, el envío del formulario
                se apoya en el servicio <strong>Web3Forms</strong> (<a href="https://web3forms.com/privacy" target="_blank" rel="noopener noreferrer">política de privacidad</a>),
                que actúa como proveedor técnico para hacer llegar el mensaje al correo de la asociación.
            </p>

            <h2>4. Conservación</h2>
            <p>
                Los datos se conservan durante el tiempo necesario para atender tu solicitud y, posteriormente,
                durante el plazo que exijan las disposiciones legales aplicables. El correo de respaldo del
                formulario se resguarda en un directorio sin acceso público.
            </p>

            <h2>5. Derechos ARCO</h2>
            <p>
                Tienes derecho a acceder, rectificar y cancelar tus datos personales, así como a oponerte a su
                tratamiento. Para ejercer cualquiera de estos derechos envía una solicitud al correo
                <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> indicando tu nombre, el derecho que
                deseas ejercer y los datos que lo motivan. Responderemos en un plazo máximo de 20 días hábiles.
            </p>

            <h2>6. Cookies y tecnologías de rastreo</h2>
            <p>
                Este sitio no utiliza cookies publicitarias ni de perfilamiento. La sesión del sitio se emplea
                únicamente para proteger el formulario de contacto y no almacena información personal más allá
                de lo necesario para su funcionamiento. El mapa de ubicación se muestra mediante un servicio
                externo (OpenStreetMap), que puede aplicar sus propias políticas.
            </p>

            <h2>7. Seguridad</h2>
            <p>
                Implementamos medidas administrativas y técnicas razonables para proteger los datos personales
                contra daño, pérdida o acceso no autorizado. Sin embargo, ningún sistema es completamente
                invulnerable.
            </p>

            <h2>8. Cambios al aviso</h2>
            <p>
                Nos reservamos el derecho de modificar este aviso de privacidad. Cualquier cambio será publicado
                en esta misma página, indicando la fecha de actualización.
            </p>

            <h2>9. Contacto</h2>
            <p>
                Para cualquier duda sobre este aviso o sobre el tratamiento de tus datos personales, escríbenos a
                <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> o llámanos al
                <a href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= e(SITE_PHONE) ?></a>.
            </p>

            <p class="form-note">Última actualización: noviembre de 2026.</p>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
