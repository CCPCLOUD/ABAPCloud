<?php
/**
 * Buscador público del registro de proyectos avalados.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Busca proyectos por nombre, institución o número de registro.
 *
 * @param string $term  Texto buscado.
 * @param int    $limit Máximo de resultados.
 * @return int[] IDs encontrados.
 */
function iberoape_buscar_registros( $term, $limit = 20 ) {
	global $wpdb;
	$term = trim( $term );
	if ( mb_strlen( $term ) < 2 ) {
		return array();
	}
	$like = '%' . $wpdb->esc_like( $term ) . '%';
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT p.ID FROM {$wpdb->posts} p
			LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key IN ('_ape_numero', '_ape_institucion')
			WHERE p.post_type = 'ape_registro' AND p.post_status = 'publish'
			AND ( p.post_title LIKE %s OR m.meta_value LIKE %s )
			ORDER BY p.post_title ASC LIMIT %d",
			$like,
			$like,
			(int) $limit
		)
	);
	return array_map( 'intval', $ids );
}

/**
 * Filas de una ficha: etiqueta => valor.
 */
function iberoape_ficha_rows( $post_id = 0 ) {
	if ( ! $post_id ) {
		return array(
			'Nombre del proyecto'     => '[Nombre del proyecto]',
			'Institución responsable' => '[Institución responsable]',
			'Número de registro'      => '[Número de registro]',
			'Alcance del aval'        => '[Proyecto, edición y modalidad]',
			'Fecha de emisión'        => '[Fecha]',
			'Vigencia'                => '[Inicio y término]',
			'Estado'                  => '[Estado del aval]',
		);
	}
	$ini = iberoape_fecha( iberoape_meta( $post_id, 'vigencia_inicio' ) );
	$fin = iberoape_fecha( iberoape_meta( $post_id, 'vigencia_fin' ) );
	return array(
		'Nombre del proyecto'     => get_the_title( $post_id ),
		'Institución responsable' => iberoape_meta( $post_id, 'institucion' ),
		'Número de registro'      => iberoape_meta( $post_id, 'numero' ),
		'Alcance del aval'        => iberoape_meta( $post_id, 'alcance' ),
		'Fecha de emisión'        => iberoape_fecha( iberoape_meta( $post_id, 'fecha_emision' ) ),
		'Vigencia'                => trim( $ini . ' – ' . $fin, ' –' ),
		'Estado'                  => iberoape_estado_publico( $post_id ),
	);
}

/**
 * Pinta una ficha.
 */
function iberoape_render_ficha( $post_id = 0 ) {
	if ( $post_id ) {
		$estado = iberoape_estado_publico( $post_id );
		$head   = 'Ficha de registro' . ( $estado ? ' · ' . $estado : '' );
	} else {
		$head = 'Ejemplo de ficha · No es un registro real';
	}
	$html  = '<article class="ape-ficha' . ( $post_id ? '' : ' ape-ficha--ejemplo' ) . '">';
	$html .= '<header class="ape-ficha__head">' . esc_html( $head ) . '</header>';
	$html .= '<dl class="ape-ficha__body">';
	foreach ( iberoape_ficha_rows( $post_id ) as $label => $value ) {
		$html .= '<div class="ape-ficha__row"><dt>' . esc_html( $label ) . '</dt><dd>' . nl2br( esc_html( '' !== $value ? $value : '—' ) ) . '</dd></div>';
	}
	$html .= '</dl></article>';
	return $html;
}

/**
 * Icono de lupa.
 */
function iberoape_icon_search() {
	return '<svg class="ape-icon" viewBox="0 0 36 36" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="15.5" cy="15.5" r="12.5"/><path d="M24.5 24.5 34 34"/></svg>';
}

/**
 * Bloque «Buscador del registro»: caja de búsqueda + resultados.
 */
function iberoape_render_registro( $attrs = array() ) {
	$attrs = wp_parse_args(
		(array) $attrs,
		array(
			'placeholder'  => 'Nombre del proyecto, institución o número de registro.',
			'mostrarEjemplo' => true,
		)
	);
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- búsqueda pública (GET).
	$term = isset( $_GET['registro'] ) ? sanitize_text_field( wp_unslash( $_GET['registro'] ) ) : '';
	$term = mb_substr( $term, 0, 100 );

	$html  = '<div class="ape-registro" id="ape-registro">';
	$html .= '<form class="ape-search" role="search" method="get" action="' . esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ) . '#ape-registro">';
	$html .= '<label class="screen-reader-text" for="ape-registro-q">Buscar en el registro</label>';
	$html .= '<input type="search" id="ape-registro-q" class="ape-search__input" name="registro" value="' . esc_attr( $term ) . '" placeholder="' . esc_attr( $attrs['placeholder'] ) . '" minlength="2" maxlength="100">';
	$html .= '<button type="submit" class="ape-search__button" aria-label="Buscar">' . iberoape_icon_search() . '</button>';
	$html .= '</form>';

	if ( '' === $term ) {
		if ( $attrs['mostrarEjemplo'] ) {
			$html .= iberoape_render_ficha( 0 );
		}
	} else {
		$ids = iberoape_buscar_registros( $term );
		if ( $ids ) {
			$html .= '<p class="ape-registro__count" role="status">' . esc_html( sprintf( 1 === count( $ids ) ? '%d resultado para «%s»' : '%d resultados para «%s»', count( $ids ), $term ) ) . '</p>';
			foreach ( $ids as $id ) {
				$html .= iberoape_render_ficha( $id );
			}
		} else {
			$html .= '<div class="ape-empty" role="status">' . iberoape_icon_search() . '<p>No se encontraron registros con los datos ingresados.</p></div>';
		}
	}
	$html .= '</div>';
	return $html;
}

/**
 * URL de la página de consulta del registro.
 */
function iberoape_registro_url() {
	// Web de una sola página: el registro está en el Inicio.
	$front_id = (int) get_option( 'page_on_front' );
	if ( 'page' === get_option( 'show_on_front' ) && $front_id && has_block( 'iberoape/registro', $front_id ) ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( 'consultar-registro' );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/' );
}

/**
 * El buscador del Inicio (bloque Buscar con la clase «cipe-search») envía
 * la búsqueda a la página Consultar registro en lugar de al buscador general.
 */
function iberoape_redirect_home_search( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'cipe-search' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'form' ) ) {
		$tags->set_attribute( 'action', iberoape_registro_url() . '#ape-registro' );
	}
	while ( $tags->next_tag( 'input' ) ) {
		if ( 's' === $tags->get_attribute( 'name' ) ) {
			$tags->set_attribute( 'name', 'registro' );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/search', 'iberoape_redirect_home_search', 10, 2 );
