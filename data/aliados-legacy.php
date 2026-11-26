<?php
/**
 * Aliados y organismos de colaboración.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

return [
    [
        'siglas' => 'OBA',
        'nombre' => 'Organización de Bomberos Americanos',
        'pais' => 'América Latina y el Caribe',
        'relacion' => 'Miembro activo desde 2011',
        'url' => 'https://bomberosamericanos.org/',
    ],
    [
        'siglas' => 'USFA',
        'nombre' => 'U.S. Fire Administration',
        'pais' => 'Estados Unidos',
        'relacion' => 'Convenio de colaboración 2023',
        'url' => 'https://www.usfa.fema.gov/',
    ],
    [
        'siglas' => 'AMRACI',
        'nombre' => 'Asociación Mexicana de Rociadores Automáticos Contra Incendios',
        'pais' => 'México',
        'relacion' => 'Convenio de colaboración',
        'url' => 'https://amraci.org/',
    ],
    [
        'siglas' => 'CONAPCI',
        'nombre' => 'Consejo Nacional de Protección Contra Incendios',
        'pais' => 'México',
        'relacion' => 'Convenio de colaboración 2026',
        'url' => 'https://amraci.org/',
    ],
    [
        'siglas' => 'WFC',
        'nombre' => 'World Fire Congress',
        'pais' => 'Internacional',
        'relacion' => 'Participación 2026',
        'url' => 'https://www.worldfirecongress.org/',
    ],
    [
        'siglas' => 'IAFC',
        'nombre' => 'International Association of Fire Chiefs',
        'pais' => 'Estados Unidos',
        'relacion' => 'Intercambio institucional',
        'url' => 'https://www.iafc.org/',
    ],
];
