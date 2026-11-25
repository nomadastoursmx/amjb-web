<?php
/**
 * Procesamiento del formulario de contacto.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

/**
 * Valida y envía el formulario de contacto.
 *
 * @return array{errors:array<string,string>,old:array<string,string>,ok:bool}
 */
function amjb_contact_form(): array
{
    $asuntos = ['Membresía', 'Capacitación', 'Convención', 'Prensa', 'Patrocinio', 'Otro'];

    $old = [
        'nombre' => trim((string) ($_POST['nombre'] ?? '')),
        'institucion' => trim((string) ($_POST['institucion'] ?? '')),
        'estado' => trim((string) ($_POST['estado'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'telefono' => trim((string) ($_POST['telefono'] ?? '')),
        'asunto' => trim((string) ($_POST['asunto'] ?? '')),
        'mensaje' => trim((string) ($_POST['mensaje'] ?? '')),
        'privacidad' => !empty($_POST['privacidad']) ? '1' : '',
    ];

    $errors = [];

    if (!is_post()) {
        return ['errors' => [], 'old' => $old, 'ok' => false];
    }

    // Honeypot: si viene lleno, es un bot. Simulamos éxito sin enviar.
    if (!empty($_POST['website'])) {
        flash_set('contacto_ok', 'Mensaje recibido.');
        redirect('gracias.php');
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'La sesión del formulario expiró. Recarga la página e inténtalo de nuevo.';
    }

    $timestamp = (int) ($_POST['form_time'] ?? 0);
    if ($timestamp > 0 && (time() - $timestamp) < 3) {
        $errors['general'] = 'El envío fue demasiado rápido. Espera unos segundos e inténtalo de nuevo.';
    }

    $lastSent = (int) ($_SESSION['last_contact'] ?? 0);
    if ($lastSent > 0 && (time() - $lastSent) < CONTACT_MIN_SECONDS) {
        $errors['general'] = 'Ya recibimos un mensaje tuyo hace un momento. Espera un poco antes de enviar otro.';
    }

    // Validaciones.
    $nombre = str_replace(["\r", "\n"], ' ', $old['nombre']);
    if ($nombre === '' || strlen($nombre) < 3) {
        $errors['nombre'] = 'Escribe tu nombre completo.';
    }

    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Escribe un correo electrónico válido.';
    }

    if (!in_array($old['asunto'], $asuntos, true)) {
        $errors['asunto'] = 'Selecciona el motivo de tu mensaje.';
    }

    if ($old['mensaje'] === '' || strlen($old['mensaje']) < 20) {
        $errors['mensaje'] = 'Cuéntanos un poco más (mínimo 20 caracteres).';
    }

    if (strlen($old['mensaje']) > 5000) {
        $errors['mensaje'] = 'El mensaje es demasiado largo (máximo 5,000 caracteres).';
    }

    if (empty($_POST['privacidad'])) {
        $errors['privacidad'] = 'Debes aceptar el aviso de privacidad.';
    }

    if ($old['estado'] !== '' && !in_array($old['estado'], estados_mexico(), true)) {
        $errors['estado'] = 'Selecciona una entidad válida.';
    }

    if (!empty($errors)) {
        return ['errors' => $errors, 'old' => $old, 'ok' => false];
    }

    $datos = [
        'nombre' => $nombre,
        'institucion' => str_replace(["\r", "\n"], ' ', $old['institucion']),
        'estado' => $old['estado'],
        'email' => $old['email'],
        'telefono' => str_replace(["\r", "\n"], ' ', $old['telefono']),
        'asunto' => $old['asunto'],
        'mensaje' => $old['mensaje'],
    ];

    $sent = send_contact_email($datos);

    $_SESSION['last_contact'] = time();
    $_SESSION['contacto_ok'] = $sent
        ? 'Tu mensaje fue enviado correctamente.'
        : 'Tu mensaje quedó registrado. Si no recibes respuesta en 48 horas, escríbenos directamente al correo institucional.';

    redirect('gracias.php');
}
