<?php
/**
 * Línea del tiempo, valores y datos institucionales.
 *
 * @package AMJB
 */

declare(strict_types=1);

if (!defined('AMJB')) {
    http_response_code(403);
    exit;
}

return [
    'historia' => [
        [
            'anio' => '1873',
            'titulo' => 'Nace el primer Cuerpo de Bomberos en México',
            'texto' => 'Se funda en Veracruz el primer cuerpo de bomberos del país, origen de una tradición de servicio que hoy se extiende por todo el territorio nacional.',
        ],
        [
            'anio' => '1955',
            'titulo' => 'Se celebra la Primera Convención Nacional',
            'texto' => 'El 22 de septiembre, en Querétaro, más de 75 bomberos y jefes de todo el país se reúnen para crear una organización que los represente. El 4 de octubre se protocoliza como Asociación de Jefes de Cuerpos de la República Mexicana, impulsada por el coronel Ebodio Alarcón y el comandante Manuel Pesquera García.',
        ],
        [
            'anio' => '1956',
            'titulo' => 'Se instituye el Día Nacional del Bombero',
            'texto' => 'La asociación logra que se reconozca el 22 de agosto como Día Nacional del Bombero, una de sus primeras victorias gremiales.',
        ],
        [
            'anio' => '1971',
            'titulo' => 'Se constituye la AMJB',
            'texto' => 'El 1 de noviembre, en San Luis Potosí, la asociación queda registrada con su nombre actual: Asociación Mexicana de Jefes de Bomberos.',
        ],
        [
            'anio' => '2011',
            'titulo' => 'Ingreso a la Organización de Bomberos Americanos',
            'texto' => 'El 13 de junio la AMJB se integra como miembro activo de la OBA, la red de cooperación bomberil más importante de América Latina y el Caribe.',
        ],
        [
            'anio' => '2023',
            'titulo' => 'Convenio con la USFA y 150 años de historia',
            'texto' => 'Durante la 67ª Convención en San Cristóbal de las Casas se firma un convenio histórico con la U.S. Fire Administration y se conmemoran los 150 años del primer Cuerpo de Bomberos en México.',
        ],
        [
            'anio' => '2025',
            'titulo' => 'La convención llega a Ciudad Juárez',
            'texto' => 'La 69ª Convención Nacional e Internacional reúne a cerca de 300 bomberos en Chihuahua, con delegaciones de América Latina y Estados Unidos.',
        ],
        [
            'anio' => '2026',
            'titulo' => 'San Luis Potosí recibe la LXX Convención',
            'texto' => 'Del 10 al 13 de noviembre se celebra la 70ª Convención, con Expo Bomberos, el Desafío de Bomberos y la ratificación del Consejo Directivo 2026–2028.',
        ],
    ],

    'valores' => [
        [
            'titulo' => 'Unión',
            'texto' => 'Sumamos fuerzas entre cuerpos voluntarios, municipales, industriales y aeronáuticos.',
            'icono' => 'users',
        ],
        [
            'titulo' => 'Servicio',
            'texto' => 'Cada decisión tiene un solo fin: proteger la vida y el patrimonio de las personas.',
            'icono' => 'heart',
        ],
        [
            'titulo' => 'Profesionalización',
            'texto' => 'Impulsamos la formación continua y la homologación de procedimientos.',
            'icono' => 'graduation',
        ],
        [
            'titulo' => 'Integridad',
            'texto' => 'Actuamos con transparencia, rendición de cuentas y respeto a nuestros estatutos.',
            'icono' => 'shield',
        ],
    ],

    'ejes' => [
        'Formación académica y capacitación continua.',
        'Protección y bienestar del bombero.',
        'Profesionalización y estándares homologados.',
        'Representación gremial e incidencia legislativa.',
    ],

    'mision' => 'Conformar un espacio nacional en el que los diferentes cuerpos de bomberos puedan compartir conocimientos y experiencias que se traduzcan en una mejor atención a la ciudadanía durante los siniestros que atienden, buscando de manera simultánea mayor reconocimiento a la labor bomberil y condiciones laborales más dignas para todos los homólogos del país y del mundo.',

    'vision' => 'Consolidar a los cuerpos de bomberos de México como expertos en la atención de siniestros a partir de la experiencia y los conocimientos de sus integrantes; de la formación continua, actualizada y homologada, pero flexible para su implementación con base en las diferentes condiciones del territorio nacional.',

    'faq' => [
        [
            'pregunta' => '¿Quién puede afiliarse a la AMJB?',
            'respuesta' => 'Los jefes, mandos y directivos de cuerpos de bomberos públicos y privados: voluntarios, municipales, estatales, industriales y aeronáuticos. La solicitud es revisada por el Consejo Directivo.',
        ],
        [
            'pregunta' => '¿La afiliación tiene algún costo?',
            'respuesta' => 'La asociación determina anualmente las cuotas de afiliación y las condiciones de participación en la Convención. Escríbenos para conocer el esquema vigente y los beneficios incluidos.',
        ],
        [
            'pregunta' => '¿La AMJB emite certificaciones?',
            'respuesta' => 'La AMJB articula procesos de profesionalización y evaluación a través de convenios con asociaciones especializadas como AMRACI y CONAPCI, y con centros de evaluación. No opera un esquema propio de certificación de personas.',
        ],
        [
            'pregunta' => '¿Cómo puedo ser sede de una convención?',
            'respuesta' => 'Los cuerpos de bomberos interesados presentan su propuesta al Consejo Directivo, que evalúa la capacidad de la sede, la logística y el respaldo local. La designación se anuncia durante la convención anterior.',
        ],
        [
            'pregunta' => '¿Cómo puedo colaborar o patrocinar?',
            'respuesta' => 'Empresas, instituciones y personas pueden sumarse como aliados o patrocinadores de la Convención y de los programas de capacitación. Contáctanos para conocer las opciones.',
        ],
    ],
];
