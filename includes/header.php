<?php
/**
 * Cabecera común del sitio.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

$page = array_merge([
    'title' => '',
    'description' => '',
    'slug' => '',
    'canonical' => '',
    'robots' => 'index, follow',
    'body' => '',
    'image' => 'assets/img/og-image.jpg',
    'schema' => [],
], $page ?? []);

$ogType = ($page['slug'] ?? '') === 'noticia' ? 'article' : 'website';

$organizationSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'NGO',
    'name' => SITE_NAME,
    'alternateName' => SITE_SHORT,
    'url' => SITE_URL . '/',
    'logo' => image_url('logo.png'),
    'foundingDate' => '1955-09-22',
    'description' => SITE_DESCRIPTION,
    'email' => SITE_EMAIL,
    'telephone' => SITE_PHONE_RAW,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => SITE_ADDRESS,
        'addressLocality' => 'San Cristóbal de las Casas',
        'addressRegion' => SITE_STATE,
        'postalCode' => SITE_CP,
        'addressCountry' => 'MX',
    ],
    'sameAs' => array_values(array_map(static fn (array $social): string => $social['url'], SOCIAL_LINKS)),
];
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(full_title()) ?></title>
    <meta name="description" content="<?= e(meta_description()) ?>">
    <meta name="keywords" content="<?= e(SITE_KEYWORDS) ?>">
    <meta name="author" content="<?= e(SITE_NAME) ?>">
    <meta name="robots" content="<?= e((string) $page['robots']) ?>">
    <link rel="canonical" href="<?= e(canonical_url()) ?>">
    <meta name="theme-color" content="#BE1522">

    <!-- Open Graph -->
    <meta property="og:locale" content="es_MX">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e(SITE_SHORT) ?>">
    <meta property="og:title" content="<?= e(full_title()) ?>">
    <meta property="og:description" content="<?= e(meta_description()) ?>">
    <meta property="og:url" content="<?= e(canonical_url()) ?>">
    <meta property="og:image" content="<?= e(meta_image()) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@BomberosMexico1">
    <meta name="twitter:title" content="<?= e(full_title()) ?>">
    <meta name="twitter:description" content="<?= e(meta_description()) ?>">
    <meta name="twitter:image" content="<?= e(meta_image()) ?>">

    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
    <link rel="manifest" href="site.webmanifest">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if (($page['slug'] ?? '') === 'inicio') : ?>
        <link rel="preload" as="image" href="assets/img/hero-operativo.jpg">
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
    <noscript><style>[data-reveal]{opacity:1!important;transform:none!important}[data-count]{font-variant-numeric:tabular-nums}</style></noscript>
    <script>document.documentElement.classList.add('js');</script>

    <?= json_ld($organizationSchema) ?>
    <?php if (!empty($page['schema'])) : ?>
        <?= json_ld((array) $page['schema']) ?>
    <?php endif; ?>
</head>
<body class="<?= e((string) $page['body']) ?>">
<a class="skip-link" href="#contenido">Saltar al contenido principal</a>

<div class="topbar">
    <div class="container topbar__inner">
        <p class="topbar__claim">
            <span class="topbar__dot" aria-hidden="true"></span>
            Desde <?= e(SITE_FOUNDED) ?> · <?= e(SITE_TAGLINE) ?>
        </p>
        <div class="topbar__links">
            <a class="topbar__link" href="tel:<?= e(SITE_PHONE_RAW) ?>">
                <?= icon('phone') ?><span><?= e(SITE_PHONE) ?></span>
            </a>
            <a class="topbar__link" href="mailto:<?= e(SITE_EMAIL) ?>">
                <?= icon('mail') ?><span><?= e(SITE_EMAIL) ?></span>
            </a>
            <span class="topbar__social">
                <?php foreach (SOCIAL_LINKS as $network => $social) : ?>
                    <a class="topbar__social-link" href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($social['label']) ?>">
                        <?= icon($network) ?>
                    </a>
                <?php endforeach; ?>
            </span>
        </div>
    </div>
</div>

<header class="site-header" id="site-header">
    <div class="container header__inner">
        <a class="brand" href="index.php" aria-label="<?= e(SITE_NAME) ?>, ir al inicio">
            <img class="brand__logo" src="assets/img/logo.png" alt="" width="58" height="58">
            <span class="brand__text">
                <span class="brand__name">Asociación Mexicana</span>
                <span class="brand__sub">de Jefes de Bomberos</span>
            </span>
        </a>

        <nav class="nav" id="primary-nav" aria-label="Navegación principal">
            <ul class="nav__list">
                <?php foreach (NAV_ITEMS as $item) : ?>
                    <?php $hasChildren = !empty($item['children']); $subId = 'sub-' . $item['slug']; ?>
                    <li class="nav__item<?= $hasChildren ? ' has-sub' : '' ?>">
                        <a class="<?= e(nav_class($item['slug'])) ?>" href="<?= e($item['href']) ?>"<?= is_active($item['slug']) ? ' aria-current="page"' : '' ?>>
                            <?= e($item['label']) ?>
                        </a>
                        <?php if ($hasChildren) : ?>
                            <button class="nav__sub-toggle" type="button" aria-expanded="false" aria-controls="<?= e($subId) ?>" aria-haspopup="true" aria-label="Mostrar opciones de <?= e($item['label']) ?>">
                                <?= icon('chevron-down') ?>
                            </button>
                            <div class="nav__sub" id="<?= e($subId) ?>">
                                <ul>
                                    <?php foreach ($item['children'] as $child) : ?>
                                        <li><a href="<?= e($child['href']) ?>"><?= e($child['label']) ?><?= icon('arrow-right') ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="nav__mobile-extra">
                <a class="btn btn--primary btn--block" href="membresia.php">Quiero afiliarme <?= icon('arrow-right') ?></a>
                <a class="nav__mobile-contact" href="tel:<?= e(SITE_PHONE_RAW) ?>"><?= icon('phone') ?> <?= e(SITE_PHONE) ?></a>
                <a class="nav__mobile-contact" href="mailto:<?= e(SITE_EMAIL) ?>"><?= icon('mail') ?> <?= e(SITE_EMAIL) ?></a>
            </div>
        </nav>

        <div class="header__actions">
            <a class="btn btn--primary btn--sm header__cta" href="membresia.php">
                <span>Afíliate</span><?= icon('arrow-right') ?>
            </a>
            <button class="nav-toggle" id="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Abrir menú">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
            </button>
        </div>
    </div>
    <div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>
</header>

<main id="contenido">
