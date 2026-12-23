<?php
/**
 * Botones de la sección «Solicitar aval» (versión 0.8.0 del tema):
 * «Bases y requisitos» antes del formulario y, después, «Descargue el formato
 * de aplicación aquí» y «Realice su pago aquí».
 *
 * Los enlaces se ponen desde el editor (bloque Botón → enlace). Mientras un
 * botón no tenga enlace, los visitantes no lo ven y quien edita la web lo ve
 * marcado como pendiente.
 *
 * @package cipe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Un botón con el estilo «Contorno con flecha».
 *
 * @param string $text Texto del botón.
 * @return string
 */
function cipe_aval_button( $text ) {
	return '<!-- wp:button {"className":"is-style-arrow-outline cipe-aval-btn"} -->
		<div class="wp-block-button is-style-arrow-outline cipe-aval-btn"><a class="wp-block-button__link wp-element-button">' . esc_html( $text ) . '</a></div>
		<!-- /wp:button -->';
}

/**
 * Bloques que van antes del formulario: texto + «Bases y requisitos».
 */
function cipe_aval_before_markup() {
	return '<!-- wp:group {"className":"cipe-aval-links","style":{"spacing":{"margin":{"top":"40px"},"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group cipe-aval-links" style="margin-top:40px">
		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size">Para conocer las bases y requisitos para avalar un proyecto o programa educativo, consulta el siguiente documento:</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"cipe-aval-buttons"} -->
		<div class="wp-block-buttons cipe-aval-buttons">
		' . cipe_aval_button( 'Bases y requisitos' ) . '
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->';
}

/**
 * Bloques que van después del formulario: formato de aplicación y pago.
 */
function cipe_aval_after_markup() {
	return '<!-- wp:group {"className":"cipe-aval-links","style":{"spacing":{"margin":{"top":"48px"},"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group cipe-aval-links" style="margin-top:48px">
		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size">Para completar tu solicitud, descarga el formato de aplicación y realiza el pago:</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"cipe-aval-buttons"} -->
		<div class="wp-block-buttons cipe-aval-buttons">
		' . cipe_aval_button( 'Descargue el formato de aplicación aquí' ) . '
		' . cipe_aval_button( 'Realice su pago aquí' ) . '
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->';
}

/**
 * Bloques «reales» (sin los huecos de texto) de un trozo de marcado.
 *
 * @param string $markup Marcado de bloques.
 * @return array
 */
function cipe_parse_real_blocks( $markup ) {
	return array_values(
		array_filter(
			parse_blocks( $markup ),
			function ( $b ) {
				return ! empty( $b['blockName'] );
			}
		)
	);
}

/**
 * Busca el formulario de solicitud dentro de una lista de bloques y coloca
 * los botones antes y después. Devuelve true si lo encontró.
 *
 * @param array $blocks Bloques (se modifican).
 * @return bool
 */
function cipe_aval_insert_around_form( &$blocks ) {
	foreach ( $blocks as $i => &$block ) {
		if ( 'iberoape/formulario-solicitud' === $block['blockName'] ) {
			return $i;
		}
	}
	unset( $block );
	foreach ( $blocks as &$block ) {
		if ( empty( $block['innerBlocks'] ) ) {
			continue;
		}
		$pos = cipe_aval_insert_around_form( $block['innerBlocks'] );
		if ( true === $pos ) {
			return true;
		}
		if ( false !== $pos ) {
			$inner = $block['innerBlocks'];
			array_splice( $inner, $pos + 1, 0, cipe_parse_real_blocks( cipe_aval_after_markup() ) );
			array_splice( $inner, $pos, 0, cipe_parse_real_blocks( cipe_aval_before_markup() ) );
			$block['innerBlocks'] = $inner;
			$block                = cipe_rebuild_inner_content( $block );
			return true;
		}
	}
	unset( $block );
	return false;
}

/**
 * Añade los botones a la sección Solicitar aval del Inicio, una sola vez.
 * Si los botones ya están (o no se encuentra el formulario), no toca nada.
 */
function cipe_upgrade_aval_080() {
	if ( get_option( 'cipe_aval_080' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;
	if ( ! $front || false === strpos( $front->post_content, 'id="solicitar-aval"' ) ) {
		return;
	}
	update_option( 'cipe_aval_080', 1 );
	if ( false !== strpos( $front->post_content, 'cipe-aval-btn' ) ) {
		return;
	}

	$blocks = parse_blocks( $front->post_content );
	$done   = false;
	foreach ( $blocks as &$block ) {
		if ( 'core/group' !== $block['blockName'] || ! isset( $block['attrs']['anchor'] ) || 'solicitar-aval' !== $block['attrs']['anchor'] ) {
			continue;
		}
		$list = array( &$block );
		$pos  = cipe_aval_insert_around_form( $list );
		$done = ( false !== $pos );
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
	set_transient( 'cipe_aval_080_notice', 1, DAY_IN_SECONDS );
}
add_action( 'admin_init', 'cipe_upgrade_aval_080', 32 );

/**
 * Aviso en el Escritorio después de añadir los botones.
 */
function cipe_aval_notice() {
	if ( ! get_transient( 'cipe_aval_080_notice' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'cipe_aval_080_notice' );
	$front_id = (int) get_option( 'page_on_front' );
	printf(
		'<div class="notice notice-info is-dismissible"><p><strong>Tema 0.8.0:</strong> se añadieron a la sección «Solicitar aval» los botones «Bases y requisitos», «Descargue el formato de aplicación aquí» y «Realice su pago aquí». Falta ponerles su enlace: hasta entonces los visitantes no los ven. <a href="%s">Editar el Inicio</a></p></div>',
		esc_url( get_edit_post_link( $front_id ) )
	);
}
add_action( 'admin_notices', 'cipe_aval_notice' );

/**
 * Botones sin enlace: ocultos para los visitantes y marcados como pendientes
 * para quien puede editar la web.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function cipe_aval_button_without_link( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'cipe-aval-btn' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( 'a' ) ) {
		return $html;
	}
	$href = trim( (string) $tags->get_attribute( 'href' ) );
	if ( '' !== $href && '#' !== $href ) {
		return $html;
	}
	if ( ! current_user_can( 'edit_pages' ) ) {
		return '';
	}
	$tags->add_class( 'cipe-link-missing' );
	$tags->set_attribute( 'title', 'Falta el enlace de este botón. Los visitantes no lo ven hasta que se lo pongas.' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/button', 'cipe_aval_button_without_link', 10, 2 );

/**
 * Si un grupo de enlaces se queda sin botones visibles, tampoco se muestra
 * su texto de introducción.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function cipe_aval_hide_empty_group( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'cipe-aval-links' ) ) {
		return $html;
	}
	return false === strpos( $html, 'wp-block-button__link' ) ? '' : $html;
}
add_filter( 'render_block_core/group', 'cipe_aval_hide_empty_group', 10, 2 );
