<?php
/**
 * Componentes reutilizables de la interfaz.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

/**
 * Encabezado de sección.
 *
 * @param array{eyebrow?:string,title:string,lead?:string,link?:array{label:string,href:string},align?:string} $args
 */
function section_head(array $args): string
{
    $eyebrow = trim((string) ($args['eyebrow'] ?? ''));
    $title = (string) ($args['title'] ?? '');
    $lead = trim((string) ($args['lead'] ?? ''));
    $link = $args['link'] ?? null;
    $align = (string) ($args['align'] ?? '');
    $tone = (string) ($args['tone'] ?? '');

    $html = '<div class="section-head ' . ($align === 'center' ? 'section-head--center ' : '') . ($tone === 'light' ? 'section-head--light' : '') . '" data-reveal>';
    $html .= '<div class="section-head__main">';

    if ($eyebrow !== '') {
        $html .= '<p class="eyebrow"><span class="eyebrow__bar" aria-hidden="true"></span>' . e($eyebrow) . '</p>';
    }

    $html .= '<h2 class="section-head__title">' . $title . '</h2>';

    if ($lead !== '') {
        $html .= '<p class="section-head__lead">' . e($lead) . '</p>';
    }

    $html .= '</div>';

    if (is_array($link) && !empty($link['href'])) {
        $html .= '<a class="link-arrow section-head__link" href="' . e((string) $link['href']) . '">'
            . e((string) ($link['label'] ?? 'Ver más'))
            . icon('arrow-right')
            . '</a>';
    }

    $html .= '</div>';

    return $html;
}

/**
 * Botón o enlace con estilo de botón.
 */
function button(string $label, string $href, string $variant = 'primary', string $iconName = 'arrow-right', bool $external = false): string
{
    $class = 'btn btn--' . $variant;
    $target = $external ? ' target="_blank" rel="noopener noreferrer"' : '';

    return '<a class="' . e($class) . '" href="' . e($href) . '"' . $target . '>'
        . '<span>' . e($label) . '</span>'
        . icon($iconName)
        . '</a>';
}

/**
 * Tarjeta de programa.
 *
 * @param array<string, mixed> $programa
 */
function program_card(array $programa): string
{
    $slug = (string) ($programa['slug'] ?? '');

    $html = '<article class="program-card" id="' . e($slug) . '" data-reveal>';
    $html .= '<span class="program-card__num" aria-hidden="true">' . e((string) ($programa['numero'] ?? '')) . '</span>';
    $html .= '<span class="program-card__icon">' . icon((string) ($programa['icono'] ?? 'flame')) . '</span>';
    $html .= '<h3 class="program-card__title">' . e((string) ($programa['titulo'] ?? '')) . '</h3>';
    $html .= '<p class="program-card__text">' . e((string) ($programa['resumen'] ?? '')) . '</p>';
    $html .= '<a class="link-arrow" href="programas.php#' . e($slug) . '">Conocer el programa' . icon('arrow-right') . '</a>';
    $html .= '</article>';

    return $html;
}

/**
 * Tarjeta de noticia.
 *
 * @param array<string, mixed> $noticia
 */
function news_card(array $noticia, bool $featured = false): string
{
    $slug = (string) ($noticia['slug'] ?? '');
    $url = 'noticia.php?slug=' . rawurlencode($slug);
    $cover = (string) ($noticia['portada'] ?? 'gremio');

    $html = '<article class="news-card' . ($featured ? ' news-card--featured' : '') . '" data-category="' . e((string) ($noticia['categoria'] ?? 'Noticia')) . '" data-reveal>';
    $html .= '<a class="news-card__cover cover--' . e($cover) . '" href="' . e($url) . '" aria-hidden="true" tabindex="-1">';
    if (!empty($noticia['imagen'])) {
        $html .= '<img class="news-card__photo" src="' . e((string) $noticia['imagen']) . '" alt="" loading="lazy">';
    } else {
        $html .= '<span class="cover__mark">AMJB</span>';
    }
    $html .= '<span class="news-card__cat">' . e((string) ($noticia['categoria'] ?? 'Noticia')) . '</span>';
    $html .= '</a>';
    $html .= '<div class="news-card__body">';
    $html .= '<p class="news-card__meta"><time datetime="' . e((string) ($noticia['fecha'] ?? '')) . '">' . e(fecha_es((string) ($noticia['fecha'] ?? ''))) . '</time>';
    if (!empty($noticia['lugar'])) {
        $html .= '<span aria-hidden="true">·</span><span>' . e((string) $noticia['lugar']) . '</span>';
    }
    $html .= '</p>';
    $html .= '<h3 class="news-card__title"><a href="' . e($url) . '">' . e((string) ($noticia['titulo'] ?? '')) . '</a></h3>';
    $html .= '<p class="news-card__text">' . e(str_limit((string) ($noticia['resumen'] ?? ''), 165)) . '</p>';
    $html .= '<a class="link-arrow" href="' . e($url) . '">Leer nota' . icon('arrow-right') . '</a>';
    $html .= '</div></article>';

    return $html;
}

/**
 * Tarjeta de integrante del Consejo Directivo.
 *
 * @param array<string, mixed> $persona
 */
function person_card(array $persona): string
{
    $nombre = (string) ($persona['nombre'] ?? '');

    $html = '<article class="person" data-reveal>';
    $foto = amjb_img((string) ($persona['foto'] ?? ''));
    if ($foto !== '') {
        $html .= '<img class="person__photo" src="' . e($foto) . '" alt="" width="52" height="52" loading="lazy">';
    } else {
        $html .= '<span class="person__monogram" aria-hidden="true">' . e(initials($nombre)) . '</span>';
    }
    $html .= '<div class="person__info">';
    $html .= '<p class="person__role">' . e((string) ($persona['cargo'] ?? '')) . '</p>';
    $html .= '<h3 class="person__name">' . e($nombre) . '</h3>';
    $html .= '<p class="person__func">' . e((string) ($persona['funcion'] ?? '')) . '</p>';
    $html .= '</div></article>';

    return $html;
}

/**
 * Bloque de cifra.
 *
 * @param array{value:string,suffix?:string,label:string} $stat
 */
function stat_block(array $stat): string
{
    $raw = (string) ($stat['value'] ?? '');
    $numeric = (int) preg_replace('/[^\d]/', '', $raw);
    $suffix = (string) ($stat['suffix'] ?? '');

    return '<div class="stat" data-reveal>'
        . '<p class="stat__value"><span data-count="' . $numeric . '">' . e($raw) . '</span>' . e($suffix) . '</p>'
        . '<p class="stat__label">' . e((string) ($stat['label'] ?? '')) . '</p>'
        . '</div>';
}

/**
 * Migas de pan.
 *
 * @param list<array{label:string,href?:string}> $items
 */
function breadcrumbs(array $items): string
{
    $html = '<nav class="breadcrumbs" aria-label="Ruta de navegación"><ol>';

    foreach ($items as $index => $item) {
        $isLast = $index === count($items) - 1;
        $html .= '<li>';
        if (!$isLast && !empty($item['href'])) {
            $html .= '<a href="' . e((string) $item['href']) . '">' . e((string) $item['label']) . '</a>';
        } else {
            $html .= '<span aria-current="page">' . e((string) $item['label']) . '</span>';
        }
        $html .= '</li>';
    }

    $html .= '</ol></nav>';

    return $html;
}

/**
 * Acordeón de preguntas frecuentes.
 *
 * @param list<array{pregunta:string,respuesta:string}> $items
 */
function accordion(array $items): string
{
    $html = '<div class="accordion">';

    foreach ($items as $item) {
        $html .= '<details class="accordion__item">';
        $html .= '<summary class="accordion__summary"><span>' . e((string) $item['pregunta']) . '</span>' . icon('chevron-down') . '</summary>';
        $html .= '<div class="accordion__content"><p>' . e((string) $item['respuesta']) . '</p></div>';
        $html .= '</details>';
    }

    $html .= '</div>';

    return $html;
}

/**
 * Banda de llamada a la acción.
 */
function cta_band(string $eyebrow, string $title, string $text, string $label, string $href): string
{
    $html = '<section class="cta-band" aria-labelledby="cta-title">';
    $html .= '<div class="container cta-band__inner">';
    $html .= '<div class="cta-band__copy" data-reveal>';
    $html .= '<p class="eyebrow eyebrow--light"><span class="eyebrow__bar" aria-hidden="true"></span>' . e($eyebrow) . '</p>';
    $html .= '<h2 id="cta-title" class="cta-band__title">' . e($title) . '</h2>';
    $html .= '<p class="cta-band__text">' . e($text) . '</p>';
    $html .= '</div>';
    $html .= '<div class="cta-band__action" data-reveal>' . button($label, $href, 'light') . '</div>';
    $html .= '</div></section>';

    return $html;
}
