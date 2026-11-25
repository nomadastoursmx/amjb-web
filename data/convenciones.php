<?php
/**
 * Convenciones nacionales de la AMJB.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

return [
    'proxima' => [
        'numero' => 'LXXI',
        'edicion' => '71ª',
        'anio' => 2027,
        'sede' => 'Sede por confirmar',
        'ciudad' => 'México',
        'fecha_texto' => 'Fecha por anunciar',
        'nota' => 'El H. Cuerpo de Bomberos de Córdoba, Veracruz, manifestó su intención de ser sede de la 71ª Convención en 2027, en el marco de su centenario. La designación oficial está pendiente.',
    ],
    'ultima' => [
        'numero' => 'LXX',
        'edicion' => '70ª',
        'anio' => 2026,
        'sede' => 'San Luis Potosí, S.L.P.',
        'fechas' => '10 al 13 de noviembre de 2026',
        'resumen' => 'La LXX Convención Nacional e Internacional de Jefes de Bomberos reunió a alrededor de 250 participantes de todo el país en el Hotel María Dolores, con talleres en el Colegio de Bomberos, la Expo Bomberos 2026 y el Desafío de Bomberos. En el marco del encuentro se reconoció la trayectoria del comandante Adolfo Benavente Duque y se ratificó al Consejo Directivo 2026–2028.',
    ],
    'ediciones' => [
        [
            'numero' => 'I',
            'anio' => '1955',
            'sede' => 'Querétaro, Qro.',
            'fechas' => '22 de septiembre de 1955',
            'detalle' => 'Convención constituyente. Reunió a más de 75 bomberos y jefes de todo el país y dio origen a la asociación.',
        ],
        [
            'numero' => 'LXVI',
            'anio' => '2022',
            'sede' => 'Durango, Dgo.',
            'fechas' => '20 y 21 de octubre de 2022',
            'detalle' => 'Elección de la mesa directiva encabezada por Marco Antonio Sánchez Guerrero.',
        ],
        [
            'numero' => 'LXVII',
            'anio' => '2023',
            'sede' => 'San Cristóbal de las Casas, Chis.',
            'fechas' => '7 al 10 de noviembre de 2023',
            'detalle' => 'Más de 300 bomberos. Firma del convenio con la U.S. Fire Administration y conmemoración de los 150 años del primer Cuerpo de Bomberos en México.',
        ],
        [
            'numero' => 'LXVIII',
            'anio' => '2024',
            'sede' => 'Puebla, Pue.',
            'fechas' => '13 al 15 de noviembre de 2024',
            'detalle' => 'Expo Convención con cerca de 800 asistentes esperados. Ejes: psicología del bombero y riesgos de las baterías de litio.',
        ],
        [
            'numero' => 'LXIX',
            'anio' => '2025',
            'sede' => 'Ciudad Juárez, Chih.',
            'fechas' => '11 al 14 de noviembre de 2025',
            'detalle' => 'Primera convención en Chihuahua. Cerca de 300 participantes de México, Ecuador, Chile, Argentina y Estados Unidos.',
        ],
        [
            'numero' => 'LXX',
            'anio' => '2026',
            'sede' => 'San Luis Potosí, S.L.P.',
            'fechas' => '10 al 13 de noviembre de 2026',
            'detalle' => 'Expo Bomberos 2026, Desafío de Bomberos y ratificación del Consejo Directivo 2026–2028.',
        ],
    ],
];
