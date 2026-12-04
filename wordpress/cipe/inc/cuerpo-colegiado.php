<?php
/**
 * Cuerpo colegiado: ficha de la Directora General (desde la versión 0.7.0).
 *
 * @package cipe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bloques de la ficha de la Directora General.
 *
 * @param string $src URL de la foto.
 * @param int    $id  ID de la foto en la Biblioteca de medios (0 si no está).
 * @return string
 */
function cipe_director_markup( $src, $id = 0 ) {
	$id       = (int) $id;
	$img_attr = $id ? '"id":' . $id . ',' : '';
	$img_cls  = $id ? ' class="wp-image-' . $id . '"' : '';

	$degrees = array(
		'Doctora en Investigación Psicológica (Universidad Iberoamericana, México).',
		'Maestra en Psicodrama y Procesos Grupales (Universidad de La Habana).',
		'Maestra en Estudios de Arte (Universidad Iberoamericana, México).',
		'Licenciada en Psicología (Universidad Central Marta Abreu de Las Villas, UCLV).',
	);
	$items = '';
	foreach ( $degrees as $degree ) {
		$items .= "<!-- wp:list-item -->\n<li>" . esc_html( $degree ) . "</li>\n<!-- /wp:list-item -->\n";
	}

	$bio = 'Pianista, escritora y directora de televisión. Ejerció como docente e investigadora durante 9 años en la UCLV. Tiene más de 10 años de experiencia en el ámbito clínico con niños, adultos mayores y grupos terapéuticos. Ha sido conferencista, moderadora de paneles y ponente invitada en más de 20 congresos internacionales, así como en organizaciones e instituciones. Ha publicado varios artículos científicos, capítulos y un libro sobre el uso de la música en el psicodrama. Además, ha ganado numerosos concursos en el campo de la literatura y la música. Varios de sus cuentos aparecen publicados en antologías en Cuba, México, Argentina, Uruguay, España y Colombia. Colabora como terapeuta individual y de grupos en SORECE Asociación de Psicólogas Feministas.';

	return '<!-- wp:group {"className":"cipe-director","style":{"spacing":{"margin":{"top":"56px"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cipe-director" style="margin-top:56px"><!-- wp:columns {"className":"cipe-director-head","style":{"spacing":{"blockGap":{"left":"44px","top":"28px"}}}} -->
<div class="wp-block-columns cipe-director-head"><!-- wp:column {"width":"260px"} -->
<div class="wp-block-column" style="flex-basis:260px"><!-- wp:image {' . $img_attr . '"sizeSlug":"full","linkDestination":"none","className":"cipe-director-photo"} -->
<figure class="wp-block-image size-full cipe-director-photo"><img src="' . esc_url( $src ) . '" alt="Ariadna Arias, Directora General"' . $img_cls . '/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"cipe-director-role","fontSize":"small"} -->
<p class="cipe-director-role has-small-font-size">Directora General</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"cipe-director-name"} -->
<h3 class="wp-block-heading cipe-director-name">Ariadna Arias</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"cipe-director-degrees"} -->
<ul class="wp-block-list cipe-director-degrees">' . $items . '</ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"cipe-director-bio"} -->
<p class="cipe-director-bio">' . esc_html( $bio ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->';
}

/**
 * Copia la foto de la Directora a la Biblioteca de medios (una sola vez) para
 * que se pueda cambiar desde el editor como cualquier imagen.
 *
 * @return array{0:string,1:int} URL e ID de la imagen.
 */
function cipe_director_photo() {
	$fallback = array( get_theme_file_uri( 'assets/images/ariadna-arias.jpg' ), 0 );
	$existing = (int) get_option( 'cipe_director_photo_id' );
	if ( $existing && wp_get_attachment_url( $existing ) ) {
		return array( wp_get_attachment_url( $existing ), $existing );
	}
	$file = get_theme_file_path( 'assets/images/ariadna-arias.jpg' );
	if ( ! is_readable( $file ) ) {
		return $fallback;
	}
	$upload = wp_upload_bits( 'ariadna-arias.jpg', null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return $fallback;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => 'Ariadna Arias – Directora General',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return $fallback;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', 'Ariadna Arias, Directora General' );
	update_option( 'cipe_director_photo_id', $id );
	return array( $upload['url'], $id );
}

/**
 * Añade la ficha de la Directora a la sección Cuerpo colegiado del Inicio
 * (versión 0.7.0), justo antes de las tarjetas de los miembros.
 */
function cipe_upgrade_director_070() {
	if ( get_option( 'cipe_director_070' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;
	if ( ! $front || false === strpos( $front->post_content, 'id="cuerpo-colegiado"' ) ) {
		return; // Aún no es una web de una sola página.
	}
	update_option( 'cipe_director_070', 1 );
	if ( false !== strpos( $front->post_content, 'cipe-director' ) ) {
		return; // Ya está.
	}

	list( $src, $id ) = cipe_director_photo();
	$director         = parse_blocks( cipe_director_markup( $src, $id ) );
	$director         = $director[0];

	$blocks = parse_blocks( $front->post_content );
	$done   = false;
	foreach ( $blocks as &$block ) {
		if ( 'core/group' !== $block['blockName'] || ! isset( $block['attrs']['anchor'] ) || 'cuerpo-colegiado' !== $block['attrs']['anchor'] ) {
			continue;
		}
		// Posición: antes de las tarjetas de miembros; si no están, al final.
		$pos = count( $block['innerBlocks'] );
		foreach ( $block['innerBlocks'] as $i => $inner ) {
			if ( isset( $inner['attrs']['className'] ) && false !== strpos( $inner['attrs']['className'], 'cipe-members' ) ) {
				$pos = $i;
				break;
			}
		}
		array_splice( $block['innerBlocks'], $pos, 0, array( $director ) );

		// En innerContent cada bloque interior es un «null»: se añade uno en su sitio.
		$content = $block['innerContent'];
		if ( count( $block['innerBlocks'] ) - 1 === $pos ) {
			// Sin tarjetas: se añade antes del cierre del grupo.
			array_splice( $content, count( $content ) - 1, 0, array( "\n\n\t", null ) );
		} else {
			$seen = 0;
			foreach ( $content as $i => $chunk ) {
				if ( null !== $chunk ) {
					continue;
				}
				if ( $seen === $pos ) {
					array_splice( $content, $i, 0, array( null, "\n\n\t" ) );
					break;
				}
				++$seen;
			}
		}
		$block['innerContent'] = $content;
		$done                  = true;
		break;
	}
	unset( $block );

	if ( ! $done ) {
		return;
	}
	if ( function_exists( 'wp_save_post_revision' ) ) {
		wp_save_post_revision( $front->ID );
	}
	wp_update_post(
		array(
			'ID'           => $front->ID,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		)
	);
}
add_action( 'admin_init', 'cipe_upgrade_director_070', 30 );

/* =========================================================================
 * Embajadoras (desde la versión 0.7.1)
 * ========================================================================= */

/**
 * Datos de las embajadoras.
 *
 * @return array
 */
function cipe_ambassadors_data() {
	return array(
		array(
			'slug'    => 'pilar-marquez',
			'name'    => 'Pilar Márquez',
			'country' => 'Uruguay',
			'summary' => 'Psicóloga y maestra en Psicología Social de Grupos e Instituciones por la Universidad Autónoma Metropolitana. Fue docente de la Escuela Mexicana de Psicodrama y Sociometría.',
			'bio'     => 'Cuenta además con formación en Retos y Perspectivas de los Jóvenes en México (Diplomado UNAM) y en Coordinación de Talleres de Expresión Plástica, en el Taller Barradas. Se ha especializado en la coordinación de grupos, psicología social, psicodrama, arteterapia y teatro. Tiene más de 12 años de experiencia en docencia, facilitación grupal y trabajo comunitario, integrando equipos interdisciplinarios. Ha coordinado talleres e impartido cursos en Uruguay, Argentina, México y Cuba sobre temas vinculados con las juventudes, el psicodrama, la expresión plástica, las identidades comunitarias, los derechos humanos y las adicciones, entre otros. Fue integrante de Ekos Deus Compañía de Teatros de Transformación y fundadora de Rizoma: Colectivo de Acción Itinerante. Actualmente trabaja en el Centro Juvenil Las Redes (Uruguay), proyecto educativo comunitario gestionado por la Cooperativa de Trabajo Hincapié.',
		),
		array(
			'slug'    => 'yaima-aguilan',
			'name'    => 'Yaima Águilan',
			'country' => 'Cuba – Ecuador',
			'summary' => 'Licenciada en Psicología por la Universidad Central Marta Abreu de Las Villas (Cuba). Maestría en Psicología Médica (UCLV) y en Psicodrama (UH). Psicóloga clínica y terapeuta de grupo. Supervisora de Psicodrama en Ecuador.',
			'bio'     => 'Profesora de Psicología en la Universidad Politécnica Salesiana, donde además se desempeña como coordinadora del claustro docente de Bases Socioculturales del Comportamiento. Es Experta Universitaria en Educación Virtual por la Universidad de La Rioja (España, 2020) y Profesora Titular. Ha impartido cursos, materias y talleres sobre psicoterapia de grupo, psicoterapia infanto-juvenil, sexualidad y psicodrama. Se ha desempeñado como directora de tesis de grado y posgrado en Psicología. Además, ejerce como psicóloga clínica y terapeuta individual, de pareja, familiar y de grupos. Fue docente, investigadora y tutora durante 10 años en el Departamento de Psicología de la UCLV (Cuba).',
		),
		array(
			'slug'    => 'maria-jose-campos',
			'name'    => 'Mª José Campos Mota',
			'country' => 'México',
			'summary' => 'Psicóloga por la Universidad Autónoma de Yucatán (UADY, 2012), maestra en Terapia Familiar por la Universidad Anáhuac Mayab (2017) y doctora en Investigación Psicológica por la Universidad Iberoamericana de México (2021). Actualmente es docente e investigadora en la Universidad Autónoma de Yucatán.',
			'bio'     => 'Líneas de investigación: movilidad humana, procesos de aculturación e interculturalidad. Ha participado como responsable y colaboradora en proyectos de investigación en el área de Psicología Social sobre migración interna, bienestar psicológico en adolescentes y promoción de la salud psicosocial. Cuenta con ponencias en congresos nacionales e internacionales, así como artículos en revistas científicas y capítulos de libro. Es tutora y docente de maestría y licenciatura, principalmente en el área de medición, evaluación e intervención psicosocial, y ha dirigido tesis de maestría y licenciatura. Desde 2019 cuenta con el reconocimiento como Profesora de Tiempo Completo de la UADY con Perfil Deseable, otorgado por la Subsecretaría de Educación Superior.',
		),
		array(
			'slug'    => 'maria-gourley',
			'name'    => 'María Gourley',
			'country' => 'Chile',
			'summary' => 'Canadiense-chilena residente en México. Licenciada en composición y arreglos musicales y en ciencias de la educación, profesora de interpretación de la danza, diplomada en neuroendocrinología y neuropsicología, con posgrado en psicotraumatología. Actualmente cursa el doctorado en psicología clínica.',
			'bio'     => 'Se ha desempeñado en docencia, implementación de programas de desarrollo psicosocial y desarrollo humano, dirección de arte, gestión, prevención, promoción e intervención en salud mental y psicosocial, programas de abordaje del trauma y generación de recursos de rehabilitación y resiliencia, dirección general y editorial, y coordinación en Chile, Canadá, Estados Unidos, India, México, Cuba y Centroamérica. Ha trabajado y colaborado en proyectos privados, independientes y estatales, como el Vancouver International Film Festival (VLAFF), Vancouver Neighbourhood House, el periódico La Vanguardia de Vancouver, Spanish & Arts School, el Simposium de Arte, Cultura y Negocios, Alliance Française de Vancouver, México Social, Vancouver Association for Survivors of Torture (VAST), la agencia STOP: preventing trafficking and modern slavery, el Comité de Defensa del Cobre, Ciudad de las Mujeres y la Secretaría de la Mujer, desde ejes de acción informados en trauma, derechos humanos y equidad de género, integrando temas de reconstrucción comunitaria, violencia de género, migración e inclusión social.',
		),
		array(
			'slug'    => 'andrea-munoz',
			'name'    => 'Andrea Muñoz Yañez',
			'country' => 'Chile',
			'summary' => 'Licenciada en Psicología por la Universidad de Concepción (Chile) y maestra en Psicología Ambiental por la UNAM (México). Tiene formación y práctica en liderazgo participativo, sociocracia, diseño participativo y permacultura.',
			'bio'     => 'Se ha especializado en la coordinación y facilitación de grupos a partir de métodos y herramientas participativas orientadas al fortalecimiento de capacidades organizativas comunitarias. Ha colaborado con organizaciones de la sociedad civil y del gobierno en proyectos interdisciplinarios e intersectoriales orientados a la creación de redes de colaboración y a la mejora de entornos urbanos y naturales, vinculando la psicología, el arte y la sustentabilidad. Asimismo, ha participado en proyectos de investigación y docencia en la UNAM relacionados con la generación de espacios de confianza, el impacto de las acciones colectivas y las redes de apoyo en contextos de riesgo, y la importancia del diseño participativo sustentable del hábitat para la regeneración ecosocial. Actualmente forma parte de Sociocracy for All – Sociocracia Práctica, una organización que promueve herramientas para crear una cultura de escucha y colaboración, y es fundadora del proyecto curatorial Senti-pensar-nos, que fomenta la integración de prácticas artísticas y ambientales.',
		),
	);
}

/**
 * Copia una imagen del tema a la Biblioteca de medios (una sola vez).
 *
 * @param string $name Nombre del archivo en assets/images, sin extensión.
 * @param string $alt  Texto alternativo.
 * @return array{0:string,1:int} URL e ID.
 */
function cipe_theme_image_to_media( $name, $alt ) {
	$file     = get_theme_file_path( 'assets/images/' . $name . '.jpg' );
	$fallback = array( get_theme_file_uri( 'assets/images/' . $name . '.jpg' ), 0 );
	$ids      = (array) get_option( 'cipe_media_ids', array() );
	if ( ! empty( $ids[ $name ] ) && wp_get_attachment_url( $ids[ $name ] ) ) {
		return array( wp_get_attachment_url( $ids[ $name ] ), (int) $ids[ $name ] );
	}
	if ( ! is_readable( $file ) ) {
		return $fallback;
	}
	$upload = wp_upload_bits( $name . '.jpg', null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return $fallback;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return $fallback;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	$ids[ $name ] = $id;
	update_option( 'cipe_media_ids', $ids );
	return array( $upload['url'], (int) $id );
}

/**
 * Bloques del apartado Embajadoras: título y tarjetas.
 *
 * @param bool $to_media Copiar las fotos a la Biblioteca de medios.
 * @return string
 */
function cipe_ambassadors_markup( $to_media = false ) {
	$cards = '';
	foreach ( cipe_ambassadors_data() as $person ) {
		$alt = $person['name'] . ', embajadora (' . $person['country'] . ')';
		if ( $to_media ) {
			list( $src, $id ) = cipe_theme_image_to_media( $person['slug'], $alt );
		} else {
			$src = get_theme_file_uri( 'assets/images/' . $person['slug'] . '.jpg' );
			$id  = 0;
		}
		$img_attr = $id ? '"id":' . (int) $id . ',' : '';
		$img_cls  = $id ? ' class="wp-image-' . (int) $id . '"' : '';

		$cards .= '<!-- wp:group {"className":"cipe-member cipe-ambassador","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cipe-member cipe-ambassador"><!-- wp:image {' . $img_attr . '"sizeSlug":"full","linkDestination":"none","className":"cipe-member-photo"} -->
<figure class="wp-block-image size-full cipe-member-photo"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '"' . $img_cls . '/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"cipe-member-info","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group cipe-member-info"><!-- wp:paragraph {"className":"cipe-director-role","fontSize":"small"} -->
<p class="cipe-director-role has-small-font-size">Embajadora · ' . esc_html( $person['country'] ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"cipe-member-name"} -->
<h3 class="wp-block-heading cipe-member-name">' . esc_html( $person['name'] ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cipe-member-summary"} -->
<p class="cipe-member-summary">' . esc_html( $person['summary'] ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:details {"summary":"Ver trayectoria","className":"cipe-member-more"} -->
<details class="wp-block-details cipe-member-more"><summary>Ver trayectoria</summary><!-- wp:paragraph -->
<p>' . esc_html( $person['bio'] ) . '</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

';
	}

	return '<!-- wp:heading {"level":3,"className":"cipe-people-title","textColor":"muted","fontSize":"x-large","style":{"spacing":{"margin":{"top":"64px"}},"typography":{"fontWeight":"700"}}} -->
<h3 class="wp-block-heading cipe-people-title has-muted-color has-text-color has-x-large-font-size" style="margin-top:64px;font-weight:700">Embajadoras</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"cipe-ambassadors","style":{"spacing":{"margin":{"top":"28px"},"blockGap":"36px"}},"layout":{"type":"grid","minimumColumnWidth":"300px"}} -->
<div class="wp-block-group cipe-ambassadors" style="margin-top:28px">' . $cards . '</div>
<!-- /wp:group -->';
}

/**
 * Vuelve a montar el innerContent de un bloque contenedor a partir de sus
 * bloques interiores (conserva la apertura y el cierre).
 *
 * @param array $block Bloque analizado.
 * @return array
 */
function cipe_rebuild_inner_content( $block ) {
	$open    = is_string( $block['innerContent'][0] ) ? $block['innerContent'][0] : '';
	$close   = is_string( end( $block['innerContent'] ) ) ? end( $block['innerContent'] ) : '';
	$content = array( $open );
	foreach ( $block['innerBlocks'] as $i => $inner ) {
		$content[] = 0 === $i ? "\n\t" : "\n\n\t";
		$content[] = null;
	}
	$content[]             = "\n";
	$content[]             = $close;
	$block['innerContent'] = $content;
	return $block;
}

/**
 * Añade las embajadoras a la sección Cuerpo colegiado del Inicio (versión
 * 0.7.1). Sustituye las tres tarjetas de ejemplo «[Nombre por confirmar]»;
 * si ya las editaste, las conserva y añade las embajadoras al final.
 */
function cipe_upgrade_ambassadors_071() {
	if ( get_option( 'cipe_ambassadors_071' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;
	if ( ! $front || false === strpos( $front->post_content, 'id="cuerpo-colegiado"' ) ) {
		return;
	}
	update_option( 'cipe_ambassadors_071', 1 );
	if ( false !== strpos( $front->post_content, 'cipe-ambassadors' ) ) {
		return;
	}

	$new_blocks = array_values(
		array_filter(
			parse_blocks( cipe_ambassadors_markup( true ) ),
			function ( $b ) {
				return ! empty( $b['blockName'] );
			}
		)
	);

	$blocks = parse_blocks( $front->post_content );
	$done   = false;
	foreach ( $blocks as &$block ) {
		if ( 'core/group' !== $block['blockName'] || ! isset( $block['attrs']['anchor'] ) || 'cuerpo-colegiado' !== $block['attrs']['anchor'] ) {
			continue;
		}
		$inner = array();
		foreach ( $block['innerBlocks'] as $child ) {
			$is_placeholder = isset( $child['attrs']['className'] ) && false !== strpos( $child['attrs']['className'], 'cipe-members' )
				&& false !== strpos( serialize_block( $child ), '[Nombre por confirmar]' );
			if ( $is_placeholder ) {
				if ( ! $done ) {
					$inner = array_merge( $inner, $new_blocks );
					$done  = true;
				}
				continue;
			}
			$inner[] = $child;
		}
		if ( ! $done ) {
			$inner = array_merge( $inner, $new_blocks );
			$done  = true;
		}
		$block['innerBlocks'] = $inner;
		$block                = cipe_rebuild_inner_content( $block );
		break;
	}
	unset( $block );

	if ( ! $done ) {
		return;
	}
	if ( function_exists( 'wp_save_post_revision' ) ) {
		wp_save_post_revision( $front->ID );
	}
	wp_update_post(
		array(
			'ID'           => $front->ID,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		)
	);
}
add_action( 'admin_init', 'cipe_upgrade_ambassadors_071', 31 );
