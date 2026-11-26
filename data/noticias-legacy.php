<?php
/**
 * Noticias y comunicados.
 *
 * Para publicar una noticia nueva, copia un bloque y ajusta los campos.
 * El campo "slug" es la dirección: noticia.php?slug=mi-noticia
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
        'slug' => 'cierre-lxx-convencion-san-luis-potosi',
        'titulo' => 'San Luis Potosí cerró la LXX Convención Nacional e Internacional de Jefes de Bomberos',
        'categoria' => 'Convención',
        'fecha' => '2026-11-13',
        'lugar' => 'San Luis Potosí, S.L.P.',
        'resumen' => 'Alrededor de 250 bomberos de todo el país participaron en cuatro días de capacitación, exposición de proveedores y actividades de confraternidad. La convención reafirmó la unidad del gremio y la agenda de profesionalización.',
        'cuerpo' => [
            'La LXX Convención Nacional e Internacional de Jefes de Bomberos se celebró del 10 al 13 de noviembre de 2026 en San Luis Potosí, con sede principal en el Hotel María Dolores y talleres en el Colegio de Bomberos Comandante Víctor M. Benavente Zarzosa.',
            'El programa incluyó capacitación técnica, la Expo Bomberos 2026 con más de veinte marcas del sector y el Desafío de Bomberos. Participaron corporaciones desde Chiapas y Tabasco hasta Tijuana y Tamaulipas.',
            'Durante el encuentro se reconoció la trayectoria del comandante Adolfo Benavente Duque, expresidente de la asociación, y se ratificó al Consejo Directivo 2026–2028 encabezado por Marco Antonio Sánchez Guerrero.',
            'La próxima edición, la 71ª, se celebrará en 2027. La sede será anunciada por el Consejo Directivo; el H. Cuerpo de Bomberos de Córdoba, Veracruz, manifestó su interés en recibirla.',
        ],
        'fuente' => [
            'nombre' => 'Canal 7 San Luis Potosí',
            'url' => 'https://canal7slp.tv/2026/inicia-70a-convencion-nacional-e-internacional-de-jefes-bomberos-en-slp/',
        ],
        'destacada' => true,
        'portada' => 'convencion',
    ],
    [
        'slug' => 'mexico-world-fire-congress-2026',
        'titulo' => 'México participó en el Congreso Mundial de Bomberos 2026 en Londres',
        'categoria' => 'Vinculación',
        'fecha' => '2026-09-22',
        'lugar' => 'Londres, Reino Unido',
        'resumen' => 'El comandante René Moisés Martínez Bustamante, delegado estatal de la AMJB en Chihuahua, representó a México en el 2.º Congreso Mundial de Bomberos, con la participación de 70 países.',
        'cuerpo' => [
            'El 2.º Congreso Mundial de Bomberos (World Fire Congress 2026) se celebró los días 8 y 9 de septiembre de 2026 en el QEII Conference Centre de Westminster, Londres, con la participación de organismos como NFPA, CTIF, OBA, AFAC y Metropolitan Fire Chiefs.',
            'En representación de México asistió el comandante René Moisés Martínez Bustamante, comandante de Bomberos de Cuauhtémoc y delegado estatal de la AMJB en Chihuahua.',
            'La asociación destacó que estos foros permiten crear comunidades internacionales de práctica y generar alianzas que fortalezcan la capacitación y las condiciones de los bomberos mexicanos.',
        ],
        'fuente' => [
            'nombre' => 'Rednoroeste',
            'url' => 'http://www.rednoroeste.com.mx/local/comandante-de-bomberos-de-cuauhtemoc-representa-a-mexico-en-congreso-mundial/',
        ],
        'destacada' => false,
        'portada' => 'vinculacion',
    ],
    [
        'slug' => 'registro-nacional-de-bomberos',
        'titulo' => 'México aún carece de un registro nacional de bomberos',
        'categoria' => 'Gremio',
        'fecha' => '2026-08-14',
        'lugar' => 'México',
        'resumen' => 'Un instructor de la AMJB advirtió que no existe un registro preciso de cuántos bomberos hay en el país ni de cuántos cuerpos son municipales, estatales, voluntarios o industriales.',
        'cuerpo' => [
            'En el marco del Día Nacional del Bombero, un instructor de la Asociación Mexicana de Jefes de Bomberos advirtió que México no cuenta con un registro nacional preciso que permita saber cuántos bomberos hay en el país, ni cuántos cuerpos son municipales, estatales, voluntarios o industriales.',
            'La falta de información dificulta el diseño de políticas públicas, la asignación de presupuesto y la homologación de perfiles y procedimientos de capacitación.',
            'La AMJB ha planteado la necesidad de que los municipios etiqueten recursos para los cuerpos de bomberos y de que se reconozca su labor como un servicio público fundamental.',
        ],
        'fuente' => [
            'nombre' => 'Meganoticias Veracruz',
            'url' => 'https://www.meganoticias.mx/veracruz/noticia/bomberos-en-mexico-enfrentan-rezago-por-falta-de-politicas-publicas-denuncian/760320',
        ],
        'destacada' => false,
        'portada' => 'gremio',
    ],
    [
        'slug' => 'convenio-amraci-bomberos-chiapas',
        'titulo' => 'AMRACI y Bomberos de Chiapas firman convenio histórico para fortalecer la prevención',
        'categoria' => 'Alianzas',
        'fecha' => '2026-04-17',
        'lugar' => 'San Cristóbal de las Casas, Chis.',
        'resumen' => 'El convenio, suscrito por el presidente de la AMJB, busca homologar estándares, profesionalizar al personal y ampliar el programa de educación pública "¡Aprende a Mantenerse Seguro!".',
        'cuerpo' => [
            'La Asociación Mexicana de Rociadores Automáticos Contra Incendios (AMRACI), el Consejo Nacional de Protección Contra Incendios (CONAPCI) y el Instituto de Bomberos del Estado de Chiapas firmaron un convenio de colaboración en el Centro de Evaluación para Bomberos de San Cristóbal de las Casas.',
            'El documento fue suscrito por Marco Antonio Sánchez Guerrero, presidente de la AMJB; David Morales Reinosa, presidente de AMRACI; y Víctor Daniel Espínola Llaguno, director general de AMRACI y CONAPCI.',
            'Los ejes del acuerdo son la profesionalización, la estandarización de procesos, la educación pública en prevención de incendios y el impacto social, con la participación de ENAPROC Campus Chiapas.',
        ],
        'fuente' => [
            'nombre' => 'AMRACI',
            'url' => 'https://amraci.org/amraci-y-bomberos-de-chiapas-firman-convenio-historico-para-fortalecer-la-prevencion-de-incendios/',
        ],
        'destacada' => false,
        'portada' => 'alianzas',
    ],
    [
        'slug' => 'lxix-convencion-ciudad-juarez',
        'titulo' => 'Ciudad Juárez recibió la 69ª Convención Internacional de Bomberos',
        'categoria' => 'Convención',
        'fecha' => '2025-11-14',
        'lugar' => 'Ciudad Juárez, Chih.',
        'resumen' => 'Cerca de 300 bomberos de México, Ecuador, Chile, Argentina y Estados Unidos participaron en talleres de extracción vehicular, incendios estructurales y gestión de riesgo.',
        'cuerpo' => [
            'La 69ª Convención Nacional e Internacional de Jefes de Bomberos se realizó del 11 al 14 de noviembre de 2025 en el Centro de Convenciones Injectronic de Ciudad Juárez, Chihuahua, por primera vez en la historia de esa entidad.',
            'El programa incluyó talleres de extracción vehicular, incendios estructurales, investigación de incendios, RCP para bombero caído, gas LP, espuma, sismos y uso de drones con cámara térmica.',
            'En la inauguración participaron el alcalde Cruz Pérez Cuéllar, el presidente de la AMJB, Marco Antonio Sánchez Guerrero, y representantes de Fire Chiefs International, además de delegaciones de China, Ecuador, Chile y Estados Unidos.',
        ],
        'fuente' => [
            'nombre' => 'Tiempo.com.mx',
            'url' => 'https://www.tiempo.com.mx/noticia/celebran-en-juarez-la-69-convencion-internacional-de-bomberos-2025/',
        ],
        'destacada' => false,
        'portada' => 'convencion',
    ],
    [
        'slug' => 'convenio-usfa-150-anos',
        'titulo' => 'AMJB firmó un convenio histórico con la U.S. Fire Administration',
        'categoria' => 'Historia',
        'fecha' => '2023-11-08',
        'lugar' => 'San Cristóbal de las Casas, Chis.',
        'resumen' => 'En el marco de la 67ª Convención y de los 150 años del primer Cuerpo de Bomberos en México, la AMJB y la USFA acordaron intercambio técnico y atención a la salud del bombero.',
        'cuerpo' => [
            'El 8 de noviembre de 2023, durante la 67ª Convención Nacional celebrada en San Cristóbal de las Casas, la AMJB firmó un convenio de colaboración con la U.S. Fire Administration (USFA) de Estados Unidos.',
            'El acuerdo contempla el intercambio técnico, la prevención del cáncer ocupacional y la atención a la salud mental de los bomberos, así como la cooperación frente a los efectos de la crisis climática.',
            'La firma coincidió con la conmemoración de los 150 años del primer Cuerpo de Bomberos en México, fundado en 1873, y con la publicación del libro nacional de historias de bomberos mexicanos.',
        ],
        'fuente' => [
            'nombre' => 'Info7 / EFE',
            'url' => 'https://www.info7.mx/nacional/bomberos-de-america-latina-y-eua-se-reunen-en-mexico/1963641191',
        ],
        'destacada' => false,
        'portada' => 'historia',
    ],
];
