<?php
/**
 * Configuración general del sitio web de la AMJB.
 *
 * Este es el único archivo que deberías editar para cambiar datos
 * institucionales, contacto, redes sociales y estadísticas.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    define('AMJB', true);
}

/* -------------------------------------------------------------------------
 * Identidad del sitio
 * ---------------------------------------------------------------------- */

define('AMJB_VERSION', '1.0.0');

define('SITE_NAME', 'Asociación Mexicana de Jefes de Bomberos');
define('SITE_SHORT', 'AMJB');
define('SITE_TAGLINE', 'Uniendo fortalezas para crecer y transformarnos');
define('SITE_FOUNDED', '1955');
define('SITE_DESCRIPTION', 'La Asociación Mexicana de Jefes de Bomberos (AMJB) representa, capacita y vincula a los jefes y mandos de los cuerpos de bomberos de México.');
define('SITE_KEYWORDS', 'AMJB, bomberos de México, Asociación Mexicana de Jefes de Bomberos, jefes de bomberos, convención de bomberos, capacitación bomberos');

/**
 * URL pública del sitio, sin barra final.
 * Puedes sobreescribirla con la variable de entorno AMJB_SITE_URL.
 */
define('SITE_URL', rtrim((string) (getenv('AMJB_SITE_URL') ?: 'https://www.bomberosdemexico.org.mx'), '/'));

/**
 * Entorno: "production" o "local". En local se muestran más detalles de error.
 */
define('SITE_ENV', (string) (getenv('AMJB_ENV') ?: 'production'));
define('SITE_DEBUG', SITE_ENV === 'local');

/* -------------------------------------------------------------------------
 * Datos de contacto
 * ---------------------------------------------------------------------- */

define('SITE_EMAIL', 'presidenteamjb@gmail.com');
define('SITE_PHONE', '+52 967 678 1989');
define('SITE_PHONE_RAW', '+529676781989');
define('SITE_WHATSAPP', '529676781989');

define('SITE_ADDRESS', 'Av. Ignacio Allende #61, Col. Altéjar');
define('SITE_CITY', 'San Cristóbal de las Casas, Chiapas');
define('SITE_STATE', 'Chiapas');
define('SITE_CP', '29278');
define('SITE_COUNTRY', 'México');

define('SITE_HOURS', 'Lunes a viernes, 9:00 a 18:00 h');

/* Correo que recibe el formulario de contacto. */
define('MAIL_TO', (string) (getenv('AMJB_MAIL_TO') ?: SITE_EMAIL));
define('MAIL_FROM', (string) (getenv('AMJB_MAIL_FROM') ?: 'no-reply@bomberosdemexico.org.mx'));
define('MAIL_SUBJECT_PREFIX', '[Sitio AMJB] ');

/* -------------------------------------------------------------------------
 * Publicación estática (GitHub Pages)
 * ---------------------------------------------------------------------- */

/**
 * Modo de compilación estática: lo activa `tools/crawl.php` al generar el HTML.
 * En ese modo el formulario se envía a Web3Forms y no se usa el manejador PHP.
 */
define('STATIC_BUILD', getenv('AMJB_STATIC') === '1');

/**
 * Clave pública de Web3Forms (https://web3forms.com) para el formulario
 * cuando el sitio se publica como estático en GitHub Pages.
 *
 * Configúrala como secreto de GitHub: WEB3FORMS_KEY, o en la variable de
 * entorno AMJB_WEB3FORMS_KEY. Si está vacía, el formulario muestra un aviso
 * y no permite enviar hasta conectar el servicio.
 */
define('WEB3FORMS_KEY', trim((string) (getenv('AMJB_WEB3FORMS_KEY') ?: '')));

/* -------------------------------------------------------------------------
 * Redes sociales
 * ---------------------------------------------------------------------- */

const SOCIAL_LINKS = [
    'facebook' => [
        'label' => 'Facebook',
        'url'   => 'https://www.facebook.com/BomberosMexico1',
        'handle'=> '@BomberosMexico1',
    ],
    'instagram' => [
        'label' => 'Instagram',
        'url'   => 'https://www.instagram.com/bomberosmexico1/',
        'handle'=> '@bomberosmexico1',
    ],
    'x' => [
        'label' => 'X (Twitter)',
        'url'   => 'https://x.com/BomberosMexico1',
        'handle'=> '@BomberosMexico1',
    ],
];

/* -------------------------------------------------------------------------
 * Navegación principal
 * ---------------------------------------------------------------------- */

const NAV_ITEMS = [
    [
        'label' => 'Inicio',
        'slug'  => 'inicio',
        'href'  => 'index.php',
    ],
    [
        'label' => 'Nosotros',
        'slug'  => 'nosotros',
        'href'  => 'nosotros.php',
        'children' => [
            ['label' => 'Quiénes somos', 'href' => 'nosotros.php'],
            ['label' => 'Consejo Directivo', 'href' => 'nosotros.php#consejo'],
            ['label' => 'Nuestra historia', 'href' => 'nosotros.php#historia'],
            ['label' => 'Transparencia', 'href' => 'nosotros.php#transparencia'],
        ],
    ],
    [
        'label' => 'Programas',
        'slug'  => 'programas',
        'href'  => 'programas.php',
        'children' => [
            ['label' => 'Capacitación', 'href' => 'programas.php#capacitacion'],
            ['label' => 'Profesionalización', 'href' => 'programas.php#profesionalizacion'],
            ['label' => 'Convención Nacional', 'href' => 'programas.php#convencion'],
            ['label' => 'Vinculación internacional', 'href' => 'programas.php#vinculacion'],
            ['label' => 'Prevención y comunidad', 'href' => 'programas.php#prevencion'],
            ['label' => 'Representación y bienestar', 'href' => 'programas.php#representacion'],
        ],
    ],
    [
        'label' => 'Convención',
        'slug'  => 'convencion',
        'href'  => 'convencion.php',
    ],
    [
        'label' => 'Membresía',
        'slug'  => 'membresia',
        'href'  => 'membresia.php',
    ],
    [
        'label' => 'Noticias',
        'slug'  => 'noticias',
        'href'  => 'noticias.php',
    ],
    [
        'label' => 'Contacto',
        'slug'  => 'contacto',
        'href'  => 'contacto.php',
    ],
];

/* -------------------------------------------------------------------------
 * Cifras institucionales (editables)
 * ---------------------------------------------------------------------- */

const SITE_STATS = [
    [
        'value' => '121',
        'suffix' => '',
        'label' => 'Cuerpos de bomberos afiliados',
    ],
    [
        'value' => '5,900',
        'suffix' => '',
        'label' => 'Bomberos y bomberas en la red AMJB',
    ],
    [
        'value' => '32',
        'suffix' => '',
        'label' => 'Entidades federativas con presencia',
    ],
    [
        'value' => '70',
        'suffix' => '',
        'label' => 'Convenciones nacionales realizadas',
    ],
];

/* -------------------------------------------------------------------------
 * Correo y formularios
 * ---------------------------------------------------------------------- */

/* Segundos mínimos entre envíos del formulario de contacto (anti-spam). */
define('CONTACT_MIN_SECONDS', 45);
define('CONTACT_MAX_PER_HOUR', 5);

/* Ruta del archivo de respaldo de mensajes (fuera del acceso público). */
define('CONTACT_LOG', dirname(__DIR__) . '/storage/contactos.log');

/* -------------------------------------------------------------------------
 * Zona horaria y errores
 * ---------------------------------------------------------------------- */

date_default_timezone_set('America/Mexico_City');
setlocale(LC_TIME, 'es_MX.UTF-8', 'es_MX', 'Spanish_Mexico');

if (SITE_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
