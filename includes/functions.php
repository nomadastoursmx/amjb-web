<?php
/**
 * Funciones de apoyo del sitio.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit('Acceso no permitido.');
}

/* -------------------------------------------------------------------------
 * Sesión
 * ---------------------------------------------------------------------- */

if (session_status() === PHP_SESSION_NONE) {
    // Guarda las sesiones dentro del proyecto cuando el directorio es escribible.
    // Evita fallos en hostings con rutas temporales restringidas.
    $sessionPath = dirname(__DIR__) . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0775, true);
    }
    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        @session_save_path($sessionPath);
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('amjb_sesion');
    @session_start();

    if (!isset($_SESSION) || !is_array($_SESSION)) {
        $_SESSION = [];
    }
}

/* -------------------------------------------------------------------------
 * Salida y rutas
 * ---------------------------------------------------------------------- */

/**
 * Escapa texto para HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * URL absoluta a partir de una ruta interna.
 */
function url(string $path = ''): string
{
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Ruta a un recurso estático con control de versión.
 */
function asset(string $path): string
{
    return 'assets/' . ltrim($path, '/') . '?v=' . AMJB_VERSION;
}

/**
 * URL absoluta de una imagen del sitio.
 */
function image_url(string $path): string
{
    return url('assets/img/' . ltrim($path, '/'));
}

/**
 * Indica si la sección actual coincide con la del menú.
 */
function is_active(string $slug): bool
{
    global $page;

    $current = $page['slug'] ?? '';

    if ($slug === $current) {
        return true;
    }

    // "noticia" pertenece a la sección de noticias.
    return $slug === 'noticias' && $current === 'noticia';
}

/**
 * Clase CSS para el enlace activo del menú.
 */
function nav_class(string $slug, string $base = 'nav__link'): string
{
    return $base . (is_active($slug) ? ' is-active' : '');
}

/**
 * Devuelve el título completo de la página actual.
 */
function full_title(): string
{
    global $page;

    $title = trim((string) ($page['title'] ?? ''));
    if ($title === '') {
        return SITE_NAME . ' — ' . SITE_TAGLINE;
    }

    return $title . ' | ' . SITE_SHORT;
}

/**
 * Descripción para metaetiquetas.
 */
function meta_description(): string
{
    global $page;

    $description = trim((string) ($page['description'] ?? ''));

    return $description !== '' ? $description : SITE_DESCRIPTION;
}

/**
 * Imagen para Open Graph.
 */
function meta_image(): string
{
    global $page;

    $image = (string) ($page['image'] ?? 'assets/img/og-image.jpg');

    return preg_match('#^https?://#', $image) ? $image : url($image);
}

/**
 * URL canónica de la página actual.
 */
function canonical_url(): string
{
    global $page;

    $custom = trim((string) ($page['canonical'] ?? ''));

    if ($custom !== '') {
        return preg_match('#^https?://#', $custom) ? $custom : url($custom);
    }

    $slug = (string) ($page['slug'] ?? '');

    return $slug === '' || $slug === 'inicio' ? SITE_URL . '/' : url($slug . '.php');
}

/* -------------------------------------------------------------------------
 * Texto
 * ---------------------------------------------------------------------- */

/**
 * Recorta texto respetando palabras y sin romper acentos.
 */
function str_limit(string $text, int $limit = 160, string $end = '…'): string
{
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags($text)) ?? '');

    if ($text === '') {
        return '';
    }

    $length = function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);

    if ($length <= $limit) {
        return $text;
    }

    $cut = function_exists('mb_substr') ? mb_substr($text, 0, $limit, 'UTF-8') : substr($text, 0, $limit);
    $space = strrpos($cut, ' ');
    if ($space !== false) {
        $cut = substr($cut, 0, $space);
    }

    return rtrim($cut, " ,.;:") . $end;
}

/**
 * Fecha en español.
 *
 * @param string $date    Fecha en formato Y-m-d.
 * @param string $format  "long" (5 de mayo de 2026), "short" (5 may 2026) o "iso".
 */
function fecha_es(string $date, string $format = 'long'): string
{
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
    ];

    $mes = $meses[(int) date('n', $timestamp)];

    if ($format === 'iso') {
        return date('Y-m-d', $timestamp);
    }

    if ($format === 'short') {
        return date('j', $timestamp) . ' ' . substr($mes, 0, 3) . ' ' . date('Y', $timestamp);
    }

    return date('j', $timestamp) . ' de ' . $mes . ' de ' . date('Y', $timestamp);
}

/**
 * Tiempo estimado de lectura en minutos.
 */
function reading_time(string $text): int
{
    $words = preg_match_all('/[\p{L}\p{N}]+/u', strip_tags($text));
    if ($words === false || $words === 0) {
        $words = str_word_count(strip_tags($text));
    }

    return max(1, (int) ceil($words / 200));
}

/**
 * Convierte un texto en un identificador URL.
 */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = strtr($text, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ì' => 'i',
        'ò' => 'o', 'ù' => 'u', 'ç' => 'c',
    ]);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

    return trim($text, '-');
}

/* -------------------------------------------------------------------------
 * Seguridad
 * ---------------------------------------------------------------------- */

/**
 * Token CSRF de la sesión.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

/**
 * Campo oculto con el token CSRF.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Comprueba el token CSRF recibido.
 */
function verify_csrf(?string $token): bool
{
    return is_string($token)
        && $token !== ''
        && !empty($_SESSION['csrf_token'])
        && hash_equals((string) $_SESSION['csrf_token'], $token);
}

/**
 * Comprueba si la petición es POST.
 */
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Redirige y termina la ejecución.
 */
function redirect(string $path): void
{
    if (preg_match('#^https?://#', $path)) {
        header('Location: ' . $path, true, 302);
        exit;
    }

    header('Location: ' . ltrim($path, '/'), true, 302);
    exit;
}

/**
 * Guarda un mensaje flash.
 */
function flash_set(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

/**
 * Recupera y elimina un mensaje flash.
 */
function flash_get(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = (string) $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $message;
}

/**
 * Datos del formulario anterior (para repoblarlo tras un error).
 */
function old(string $key, array $source = []): string
{
    return (string) ($source[$key] ?? '');
}

/**
 * Marca de tiempo para el control anti-spam.
 */
function form_timestamp(): int
{
    return time();
}

/**
 * IP del visitante (para registros de contacto).
 */
function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $value = explode(',', (string) $_SERVER[$key])[0];

            return trim($value);
        }
    }

    return 'desconocida';
}

/* -------------------------------------------------------------------------
 * Correo
 * ---------------------------------------------------------------------- */

/**
 * Codifica cabeceras de correo en UTF-8.
 */
function mail_header_encode(string $value): string
{
    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

/**
 * Envía el formulario de contacto por correo y guarda una copia local.
 *
 * @param array<string, string> $data
 */
function send_contact_email(array $data): bool
{
    $subject = MAIL_SUBJECT_PREFIX . ($data['asunto'] ?? 'Mensaje') . ' — ' . ($data['nombre'] ?? '');

    $body = "Nuevo mensaje desde el sitio web de la AMJB\n";
    $body .= "=========================================\n\n";
    $body .= 'Nombre: ' . $data['nombre'] . "\n";
    $body .= 'Institución: ' . ($data['institucion'] ?: 'No indicada') . "\n";
    $body .= 'Entidad: ' . ($data['estado'] ?: 'No indicada') . "\n";
    $body .= 'Correo: ' . $data['email'] . "\n";
    $body .= 'Teléfono: ' . ($data['telefono'] ?: 'No indicado') . "\n";
    $body .= 'Asunto: ' . $data['asunto'] . "\n\n";
    $body .= "Mensaje:\n" . $data['mensaje'] . "\n\n";
    $body .= "-----------------------------------------\n";
    $body .= 'Fecha: ' . date('Y-m-d H:i:s') . "\n";
    $body .= 'IP: ' . client_ip() . "\n";
    $body .= 'Navegador: ' . ($_SERVER['HTTP_USER_AGENT'] ?? 'desconocido') . "\n";

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'From: ' . SITE_SHORT . ' <' . MAIL_FROM . '>',
        'Reply-To: ' . $data['nombre'] . ' <' . $data['email'] . '>',
        'X-Mailer: PHP/' . phpversion(),
    ];

    $sent = false;
    if (function_exists('mail')) {
        $sent = @mail(MAIL_TO, mail_header_encode($subject), $body, implode("\r\n", $headers));
    }

    // Copia de respaldo: nunca se pierde un mensaje aunque falle el correo.
    $line = str_repeat('-', 72) . "\n"
        . 'Fecha: ' . date('Y-m-d H:i:s') . ' | IP: ' . client_ip() . ' | Enviado: ' . ($sent ? 'sí' : 'no') . "\n"
        . $body . "\n";

    $dir = dirname(CONTACT_LOG);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    @file_put_contents(CONTACT_LOG, $line, FILE_APPEND | LOCK_EX);

    return $sent;
}

/* -------------------------------------------------------------------------
 * Iconos SVG
 * ---------------------------------------------------------------------- */

/**
 * Devuelve un icono SVG en línea.
 *
 * @param string $name  Nombre del icono.
 * @param string $class Clase CSS.
 */
function icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'arrow-right'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'arrow-up'     => '<path d="M12 19V5M6 11l6-6 6 6"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'chevron-right'=> '<path d="m9 6 6 6-6 6"/>',
        'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'map-pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'clock'        => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'calendar'     => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'check'        => '<path d="M20 6 9 17l-5-5"/>',
        'check-circle' => '<circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/>',
        'flame'        => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
        'shield'       => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
        'graduation'   => '<path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/><path d="M22 10v6"/>',
        'award'        => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"/>',
        'globe'        => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'heart'        => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z"/>',
        'megaphone'    => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'building'     => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01M12 6h.01M12 10h.01M12 14h.01"/>',
        'menu'         => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close'        => '<path d="M18 6 6 18M6 6l12 12"/>',
        'quote'        => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.76-2-2-2H4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2h3c0 3-1 5-4 5zM14 21c3 0 7-1 7-8V5c0-1.25-.76-2-2-2h-4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2h3c0 3-1 5-4 5z"/>',
        'download'     => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
        'external'     => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'send'         => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        'alert'        => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4M12 17h.01"/>',
        'search'       => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'facebook'     => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram'    => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'x'            => '<path d="M4 4l16 16M20 4 4 20"/>',
        'whatsapp'     => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
    ];

    $filled = ['facebook', 'instagram', 'whatsapp'];

    if (!isset($paths[$name])) {
        return '';
    }

    $fill = in_array($name, $filled, true) ? 'currentColor' : 'none';
    $stroke = in_array($name, $filled, true) ? 'none' : 'currentColor';

    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" width="24" height="24" fill="' . $fill . '" stroke="' . $stroke . '" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

/* -------------------------------------------------------------------------
 * Datos auxiliares
 * ---------------------------------------------------------------------- */

/**
 * Devuelve todos los estados de la República (para formularios).
 *
 * @return list<string>
 */
function estados_mexico(): array
{
    return [
        'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche',
        'Chiapas', 'Chihuahua', 'Ciudad de México', 'Coahuila', 'Colima',
        'Durango', 'Estado de México', 'Guanajuato', 'Guerrero', 'Hidalgo',
        'Jalisco', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León', 'Oaxaca',
        'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa',
        'Sonora', 'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz',
        'Yucatán', 'Zacatecas',
    ];
}

/**
 * Iniciales de un nombre.
 */
function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $skip = ['de', 'del', 'la', 'las', 'los', 'y', 'mc', 'van'];
    $letters = [];

    foreach ($parts as $part) {
        if ($part === '') {
            continue;
        }

        $lower = function_exists('mb_strtolower') ? mb_strtolower($part, 'UTF-8') : strtolower($part);
        if (in_array($lower, $skip, true)) {
            continue;
        }

        $first = function_exists('mb_substr') ? mb_substr($part, 0, 1, 'UTF-8') : substr($part, 0, 1);
        $letters[] = function_exists('mb_strtoupper') ? mb_strtoupper($first, 'UTF-8') : strtoupper($first);

        if (count($letters) === 2) {
            break;
        }
    }

    if ($letters !== []) {
        return implode('', $letters);
    }

    $fallback = function_exists('mb_substr') ? mb_substr($name, 0, 2, 'UTF-8') : substr($name, 0, 2);

    return function_exists('mb_strtoupper') ? mb_strtoupper($fallback, 'UTF-8') : strtoupper($fallback);
}

/**
 * Impresión segura de datos estructurados JSON-LD.
 *
 * @param array<string, mixed> $data
 */
function json_ld(array $data): string
{
    $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    return '<script type="application/ld+json">' . ($json ?: '{}') . '</script>';
}
