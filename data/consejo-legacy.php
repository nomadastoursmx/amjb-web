<?php
/**
 * Consejo Directivo 2026–2028.
 *
 * Fuente: membrete oficial de la AMJB (temporada 2026–2028).
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

return [
    'periodo' => '2026–2028',
    'nota' => 'Los cargos del Consejo Directivo son honoríficos. Sus integrantes son jefes y mandos en activo de cuerpos de bomberos públicos y privados de todo el país.',
    'miembros' => [
        [
            'nombre' => 'Marco Antonio Sánchez Guerrero',
            'cargo' => 'Presidente',
            'funcion' => 'Representa a la asociación, preside las sesiones del Consejo y coordina la relación con autoridades e instituciones internacionales.',
        ],
        [
            'nombre' => 'Efraín Araujo Zazueta',
            'cargo' => 'Vicepresidente',
            'funcion' => 'Apoya la presidencia, da seguimiento a las delegaciones estatales y asume la representación cuando corresponde.',
        ],
        [
            'nombre' => 'Arturo Sosa Muñoz',
            'cargo' => 'Secretario General',
            'funcion' => 'Custodia la documentación institucional, levanta las actas de las sesiones y da seguimiento a los acuerdos.',
        ],
        [
            'nombre' => 'Miguel Ángel Torres Aguillón',
            'cargo' => 'Tesorero',
            'funcion' => 'Administra los recursos de la asociación y presenta los informes financieros ante el Consejo.',
        ],
        [
            'nombre' => 'Vaitiare Paulina Basulto González',
            'cargo' => 'Comisaria',
            'funcion' => 'Vigila el cumplimiento de los estatutos y coadyuva en la transparencia de la gestión.',
        ],
        [
            'nombre' => 'Luis Fernando Ruaro Gutiérrez',
            'cargo' => 'Vocal',
            'funcion' => 'Impulsa la capacitación y la vinculación técnica entre los cuerpos de bomberos del país.',
        ],
        [
            'nombre' => 'Ricardo Meneses Aguilar',
            'cargo' => 'Vocal',
            'funcion' => 'Apoya la organización de la Convención Nacional y las actividades de profesionalización.',
        ],
        [
            'nombre' => 'Marcelo Loya Madrigal',
            'cargo' => 'Vocal',
            'funcion' => 'Fortalece la comunicación institucional y el trabajo con las delegaciones regionales.',
        ],
    ],
];
