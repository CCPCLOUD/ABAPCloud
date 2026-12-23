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
 * Documentos de la sección (en assets/docs del tema).
 *
 * @return array clave => [archivo, título, tipo MIME, palabra que identifica su botón]
 */
function cipe_aval_docs() {
	return array(
		'bases'   => array( 'AVAL_DE_PROYECTOS_APE_2027.pdf', 'Aval de proyectos APE 2027 – Bases y requisitos', 'application/pdf', 'bases' ),
		'formato' => array( 'FORMATO_DE_AVAL_PROYECTOS.docx', 'Formato de aval de proyectos', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'formato' ),
	);
}

/**
 * Copia un documento del tema a la Biblioteca de medios (una sola vez) y
 * devuelve su dirección. Si no se puede copiar, devuelve la del tema.
 *
 * @param string $key      Clave de cipe_aval_docs().
 * @param bool   $to_media Copiarlo a la Biblioteca de medios.
 * @return string
 */
function cipe_aval_doc_url( $key, $to_media = true ) {
	$docs = cipe_aval_docs();
	if ( ! isset( $docs[ $key ] ) ) {
		return '';
	}
	list( $name, $title, $mime ) = $docs[ $key ];
	$file     = get_theme_file_path( 'assets/docs/' . $name );
	$fallback = get_theme_file_uri( 'assets/docs/' . $name );
	$ids      = (array) get_option( 'cipe_media_ids', array() );
	if ( ! empty( $ids[ $name ] ) && wp_get_attachment_url( $ids[ $name ] ) ) {
		return wp_get_attachment_url( $ids[ $name ] );
	}
	if ( ! $to_media || ! is_readable( $file ) || ! current_user_can( 'upload_files' ) ) {
		return $fallback;
	}
	$upload = wp_upload_bits( $name, null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return $fallback;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => $mime,
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return $fallback;
	}
	$ids[ $name ] = $id;
	update_option( 'cipe_media_ids', $ids );
	return $upload['url'];
}

/**
 * Un botón con el estilo «Contorno con flecha». Con enlace, se abre en una
 * pestaña nueva.
 *
 * @param string $text Texto del botón.
 * @param string $url  Enlace (vacío: pendiente).
 * @return string
 */
function cipe_aval_button( $text, $url = '' ) {
	if ( '' === $url ) {
		return '<!-- wp:button {"className":"is-style-arrow-outline cipe-aval-btn"} -->
		<div class="wp-block-button is-style-arrow-outline cipe-aval-btn"><a class="wp-block-button__link wp-element-button">' . esc_html( $text ) . '</a></div>
		<!-- /wp:button -->';
	}
	$attrs = array(
		'className'  => 'is-style-arrow-outline cipe-aval-btn',
		'url'        => $url,
		'linkTarget' => '_blank',
		'rel'        => 'noreferrer noopener',
	);
	return '<!-- wp:button ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->
		<div class="wp-block-button is-style-arrow-outline cipe-aval-btn"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '" target="_blank" rel="noreferrer noopener">' . esc_html( $text ) . '</a></div>
		<!-- /wp:button -->';
}

/**
 * Bloques que van antes del formulario: texto + «Bases y requisitos».
 */
function cipe_aval_before_markup( $to_media = true ) {
	return '<!-- wp:group {"className":"cipe-aval-links","style":{"spacing":{"margin":{"top":"40px"},"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group cipe-aval-links" style="margin-top:40px">
		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size">Para conocer las bases y requisitos para avalar un proyecto o programa educativo, consulta el siguiente documento:</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"cipe-aval-buttons"} -->
		<div class="wp-block-buttons cipe-aval-buttons">
		' . cipe_aval_button( 'Bases y requisitos', cipe_aval_doc_url( 'bases', $to_media ) ) . '
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->';
}

/**
 * Bloques que van después del formulario: formato de aplicación y pago.
 */
function cipe_aval_after_markup( $to_media = true ) {
	return '<!-- wp:group {"className":"cipe-aval-links","style":{"spacing":{"margin":{"top":"48px"},"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group cipe-aval-links" style="margin-top:48px">
		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size">Para completar tu solicitud, descarga el formato de aplicación y realiza el pago:</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"cipe-aval-buttons"} -->
		<div class="wp-block-buttons cipe-aval-buttons">
		' . cipe_aval_button( 'Descargue el formato de aplicación aquí', cipe_aval_doc_url( 'formato', $to_media ) ) . '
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
 * Pone los documentos en los botones «Bases y requisitos» y «Descargue el
 * formato…» del Inicio (versión 0.8.1), solo si todavía no tienen enlace.
 *
 * @param array $blocks Bloques (se modifican).
 * @param array $done   Claves ya enlazadas.
 */
function cipe_aval_link_docs( &$blocks, &$done ) {
	foreach ( $blocks as &$block ) {
		if ( ! empty( $block['innerBlocks'] ) ) {
			cipe_aval_link_docs( $block['innerBlocks'], $done );
		}
		$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( 'core/button' !== $block['blockName'] || false === strpos( $class, 'cipe-aval-btn' ) || ! empty( $block['attrs']['url'] ) ) {
			continue;
		}
		$text = trim( wp_strip_all_tags( $block['innerHTML'] ) );
		$norm = function_exists( 'mb_strtolower' ) ? mb_strtolower( remove_accents( $text ) ) : strtolower( remove_accents( $text ) );
		foreach ( cipe_aval_docs() as $key => $doc ) {
			if ( isset( $done[ $key ] ) || false === strpos( $norm, $doc[3] ) ) {
				continue;
			}
			$new = cipe_parse_real_blocks( cipe_aval_button( $text, cipe_aval_doc_url( $key ) ) );
			if ( $new ) {
				$block        = $new[0];
				$done[ $key ] = true;
			}
			break;
		}
	}
	unset( $block );
}

/**
 * Enlaza los documentos en el Inicio, una sola vez.
 */
function cipe_upgrade_aval_docs_081() {
	if ( get_option( 'cipe_aval_docs_081' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;
	if ( ! $front || false === strpos( $front->post_content, 'cipe-aval-btn' ) ) {
		return;
	}
	update_option( 'cipe_aval_docs_081', 1 );
	$blocks = parse_blocks( $front->post_content );
	$done   = array();
	cipe_aval_link_docs( $blocks, $done );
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
	set_transient( 'cipe_aval_081_notice', 1, DAY_IN_SECONDS );
}
add_action( 'admin_init', 'cipe_upgrade_aval_docs_081', 33 );

/**
 * Aviso en el Escritorio después de enlazar los documentos.
 */
function cipe_aval_docs_notice() {
	if ( ! get_transient( 'cipe_aval_081_notice' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'cipe_aval_081_notice' );
	echo '<div class="notice notice-info is-dismissible"><p><strong>Tema 0.8.1:</strong> las «Bases y requisitos» (PDF) y el «Formato de aplicación» (Word) se copiaron a la Biblioteca de medios y se enlazaron a sus botones en «Solicitar aval». Para cambiarlos más adelante, sube el documento nuevo desde el enlace del botón.</p></div>';
}
add_action( 'admin_notices', 'cipe_aval_docs_notice' );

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
	// Botón de pago sin enlace propio: si la tienda (WooCommerce + plugin
	// IberoAPE) está lista, lleva directamente a pagar la aplicación.
	$text = remove_accents( wp_strip_all_tags( $html ) );
	if ( false !== stripos( $text, 'pago' ) && function_exists( 'iberoape_pago_url' ) ) {
		$pago = iberoape_pago_url();
		if ( '' !== $pago ) {
			$tags->set_attribute( 'href', $pago );
			return $tags->get_updated_html();
		}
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
