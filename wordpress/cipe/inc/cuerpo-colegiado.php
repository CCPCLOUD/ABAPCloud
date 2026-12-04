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
