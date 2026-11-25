<?php
/**
 * Programas y ejes de trabajo de la AMJB.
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
        'slug' => 'capacitacion',
        'numero' => '01',
        'icono' => 'graduation',
        'titulo' => 'Capacitación y profesionalización',
        'resumen' => 'Formación continua para jefes, mandos e instructores, con contenidos que responden a los riesgos reales de México.',
        'descripcion' => [
            'La AMJB articula talleres, conferencias y ejercicios prácticos para que los cuerpos de bomberos del país compartan procedimientos y eleve su nivel técnico. La Convención Nacional es el principal espacio de actualización, pero el trabajo de capacitación se extiende durante todo el año.',
            'Los contenidos se definen con base en las necesidades de las corporaciones: extracción vehicular, incendios estructurales y forestales, materiales peligrosos, gas LP, rescate con cuerdas, atención prehospitalaria y uso de tecnología para la búsqueda y la evaluación de riesgos.',
        ],
        'puntos' => [
            'Talleres y conferencias en el marco de la Convención Nacional.',
            'Intercambio de procedimientos entre corporaciones voluntarias, municipales, industriales y aeronáuticas.',
            'Formación de instructores y multiplicadores dentro de cada cuerpo de bomberos.',
            'Acceso a programas de actualización de organismos nacionales e internacionales.',
        ],
    ],
    [
        'slug' => 'profesionalizacion',
        'numero' => '02',
        'icono' => 'award',
        'titulo' => 'Profesionalización y estándares',
        'resumen' => 'Convenios y alianzas para homologar competencias, evaluar y certificar a los bomberos de México.',
        'descripcion' => [
            'La profesionalización es una de las demandas históricas del gremio. A través de convenios con asociaciones especializadas y centros de evaluación, la AMJB impulsa que los bomberos cuenten con formación reconocida y parámetros comunes de desempeño.',
            'En abril de 2026, la asociación firmó junto con AMRACI y CONAPCI un convenio con el Instituto de Bomberos del Estado de Chiapas para homologar estándares, profesionalizar al personal y fortalecer la educación pública en prevención de incendios.',
        ],
        'puntos' => [
            'Convenios de colaboración con AMRACI y CONAPCI.',
            'Vinculación con centros de evaluación y programas de capacitación.',
            'Impulso a perfiles y procedimientos homologados en todo el país.',
            'Promoción de la formación continua como condición para el desarrollo profesional.',
        ],
    ],
    [
        'slug' => 'convencion',
        'numero' => '03',
        'icono' => 'users',
        'titulo' => 'Convención Nacional',
        'resumen' => 'El encuentro anual que reúne a los jefes de bomberos de México y a delegaciones internacionales.',
        'descripcion' => [
            'Desde 1955, la Convención Nacional es el corazón de la vida institucional de la AMJB. Cada edición reúne a cientos de bomberos y bomberas, permite elegir y renovar a la mesa directiva, y funciona como plataforma para la capacitación y el intercambio de experiencias.',
            'La sede rota por el país: Querétaro, Durango, San Cristóbal de las Casas, Puebla, Ciudad Juárez y San Luis Potosí son algunas de las ciudades que han recibido este encuentro.',
        ],
        'puntos' => [
            'Más de 70 ediciones ininterrumpidas desde 1955.',
            'Capacitación técnica, expo de proveedores y actividades de confraternidad.',
            'Participación de delegaciones de América Latina y Estados Unidos.',
            'Asamblea y renovación del Consejo Directivo.',
        ],
    ],
    [
        'slug' => 'vinculacion',
        'numero' => '04',
        'icono' => 'globe',
        'titulo' => 'Vinculación internacional',
        'resumen' => 'La AMJB conecta a los bomberos mexicanos con las redes y organismos de cooperación del continente y del mundo.',
        'descripcion' => [
            'México participa en los principales foros internacionales del sector. La AMJB es miembro activo de la Organización de Bomberos Americanos (OBA) desde 2011 y mantiene relación con la U.S. Fire Administration, el cuerpo de bomberos de Estados Unidos y organismos como CTIF y NFPA.',
            'En 2023 se firmó un convenio histórico con la USFA para el intercambio técnico y la atención de la salud del bombero. En 2026, una delegación mexicana participó en el 2.º Congreso Mundial de Bomberos, celebrado en Londres.',
        ],
        'puntos' => [
            'Miembro activo de la OBA desde junio de 2011.',
            'Convenio bilateral con la U.S. Fire Administration (2023).',
            'Participación en el World Fire Congress 2026 (Londres).',
            'Intercambio con cuerpos de bomberos de América Latina, Estados Unidos y Europa.',
        ],
    ],
    [
        'slug' => 'prevencion',
        'numero' => '05',
        'icono' => 'shield',
        'titulo' => 'Prevención y comunidad',
        'resumen' => 'Campañas y alianzas para llevar la cultura de la prevención a escuelas, empresas y familias.',
        'descripcion' => [
            'La mejor emergencia es la que no ocurre. La AMJB promueve la prevención de incendios y accidentes mediante alianzas con asociaciones especializadas, autoridades y cuerpos de bomberos locales.',
            'Junto con AMRACI y CONAPCI se impulsa el programa de educación pública "¡Aprende a Mantenerse Seguro!", orientado a que la ciudadanía identifique riesgos y sepa cómo actuar antes, durante y después de una emergencia.',
        ],
        'puntos' => [
            'Programa de educación pública "¡Aprende a Mantenerse Seguro!".',
            'Campañas de prevención de incendios en el hogar y la industria.',
            'Colaboración con autoridades de protección civil.',
            'Difusión de la cultura de autoprotección en comunidades y escuelas.',
        ],
    ],
    [
        'slug' => 'representacion',
        'numero' => '06',
        'icono' => 'megaphone',
        'titulo' => 'Representación y bienestar',
        'resumen' => 'La voz del gremio ante autoridades, por mejores condiciones laborales, equipo y reconocimiento.',
        'descripcion' => [
            'La AMJB representa los intereses de los jefes y mandos de bomberos ante los tres órdenes de gobierno. Su agenda histórica incluye el reconocimiento del servicio de bomberos como una responsabilidad municipal, con presupuesto, equipo y prestaciones dignas.',
            'La asociación también promueve la salud y el bienestar del bombero: prevención del cáncer ocupacional, atención a la salud mental y mejores condiciones para quienes dedican su vida a proteger a los demás.',
        ],
        'puntos' => [
            'Impulso a la Ley General de Bomberos y a la reforma al artículo 115 constitucional.',
            'Gestión de capacitación, equipo y prestaciones ante autoridades.',
            'Promoción de la salud física y mental del personal bomberil.',
            'Reconocimiento público a la trayectoria y al servicio de los bomberos de México.',
        ],
    ],
];
