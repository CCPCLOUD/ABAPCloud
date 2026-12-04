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
 * Normaliza un texto para comparar: sin tildes, en minúsculas y con los
 * espacios simplificados («PSICOLOGÍA» = «psicologia»).
 */
function iberoape_normalizar( $text ) {
	$text = remove_accents( wp_strip_all_tags( (string) $text ) );
	$text = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
	return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * Busca proyectos por nombre, institución, alcance o número de registro.
 * No distingue mayúsculas ni tildes, y encuentra los proyectos que
 * contienen todas las palabras buscadas, en cualquier orden.
 *
 * @param string $term  Texto buscado.
 * @param int    $limit  Máximo de resultados.
 * @param mixed  $status Estados de publicación en los que buscar.
 * @return int[] IDs encontrados.
 */
function iberoape_buscar_registros( $term, $limit = 20, $status = 'publish' ) {
	$term = iberoape_normalizar( $term );
	if ( mb_strlen( $term ) < 2 ) {
		return array();
	}
	$words = array_filter( explode( ' ', $term ), 'strlen' );
	$found = array();
	foreach ( iberoape_todos_registros( $status ) as $id ) {
		$haystack = iberoape_normalizar(
			implode(
				' ',
				array(
					iberoape_nombre_proyecto( $id ),
					iberoape_meta( $id, 'numero' ),
					iberoape_meta( $id, 'institucion' ),
					iberoape_meta( $id, 'alcance' ),
				)
			)
		);
		$ok = true;
		foreach ( $words as $word ) {
			if ( false === strpos( $haystack, $word ) ) {
				$ok = false;
				break;
			}
		}
		if ( $ok ) {
			$found[] = $id;
			if ( count( $found ) >= $limit ) {
				break;
			}
		}
	}
	return $found;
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
		'Nombre del proyecto'     => iberoape_nombre_proyecto( $post_id ),
		'Institución responsable' => iberoape_meta( $post_id, 'institucion' ),
		'Número de registro'      => iberoape_meta( $post_id, 'numero' ),
		'Alcance del aval'        => iberoape_meta( $post_id, 'alcance' ),
		'Fecha de emisión'        => iberoape_fecha( iberoape_meta( $post_id, 'fecha_emision' ) ),
		'Vigencia'                => trim( $ini . ' – ' . $fin, ' –' ),
		'Estado'                  => iberoape_estado_publico( $post_id ),
	);
}

/**
 * Nombre del proyecto para la web. Si se guardó sin nombre en la caja del
 * título, se usa la primera línea del «Alcance del aval».
 */
function iberoape_nombre_proyecto( $post_id ) {
	$nombre = trim( wp_strip_all_tags( get_the_title( $post_id ) ) );
	if ( '' === $nombre ) {
		$lineas = preg_split( '/\r\n|\r|\n/', iberoape_meta( $post_id, 'alcance' ) );
		$nombre = trim( (string) $lineas[0] );
	}
	return $nombre;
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
			'mostrarTodos'   => true,
			'botonTodos'     => 'Ver todos los registros',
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
	if ( $attrs['mostrarTodos'] ) {
		$html .= iberoape_render_todos( $attrs );
	}
	$html .= '</div>';
	return $html;
}

/**
 * Todos los registros publicados, ordenados por número de registro.
 *
 * @return int[]
 */
function iberoape_todos_registros( $status = 'publish' ) {
	$ids = get_posts(
		array(
			'post_type'      => 'ape_registro',
			'post_status'    => $status,
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	usort(
		$ids,
		function ( $a, $b ) {
			$na = iberoape_meta( $a, 'numero' );
			$nb = iberoape_meta( $b, 'numero' );
			if ( '' === $na || '' === $nb ) {
				return ( '' === $na ) - ( '' === $nb );
			}
			return strnatcasecmp( $na, $nb );
		}
	);
	return array_map( 'intval', $ids );
}

/**
 * Botón «Ver todos los registros» y, si se pidió, la tabla con todos.
 */
function iberoape_render_todos( $attrs ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- consulta pública (GET).
	$abierto = isset( $_GET['registros'] ) && 'todos' === $_GET['registros'];
	$base    = get_permalink() ? get_permalink() : home_url( '/' );
	$texto   = '' !== trim( (string) $attrs['botonTodos'] ) ? $attrs['botonTodos'] : 'Ver todos los registros';

	$html = '<div class="ape-todos" id="ape-registro-todos">';
	if ( ! $abierto ) {
		$html .= '<p class="ape-todos__action"><a class="ape-todos__button" href="' . esc_url( add_query_arg( 'registros', 'todos', $base ) ) . '#ape-registro-todos">' . esc_html( $texto ) . '</a></p>';
		return $html . '</div>';
	}

	$ids = iberoape_todos_registros();
	if ( ! $ids ) {
		$html .= '<div class="ape-empty" role="status"><p>Todavía no hay proyectos en el registro.</p></div>';
	} else {
		$html .= '<p class="ape-registro__count" role="status">' . esc_html( sprintf( 1 === count( $ids ) ? '%d proyecto en el registro' : '%d proyectos en el registro', count( $ids ) ) ) . '</p>';
		$cols  = array(
			'proyecto'    => 'Proyecto o programa',
			'institucion' => 'Institución responsable',
			'numero'      => 'Número de registro',
			'fecha'       => 'Fecha de emisión',
			'estado'      => 'Estado',
		);
		$html .= '<div class="ape-tabla-wrap"><table class="ape-tabla"><thead><tr>';
		foreach ( $cols as $label ) {
			$html .= '<th scope="col">' . esc_html( $label ) . '</th>';
		}
		$html .= '</tr></thead><tbody>';
		foreach ( $ids as $id ) {
			$numero = iberoape_meta( $id, 'numero' );
			$titulo = esc_html( iberoape_nombre_proyecto( $id ) );
			if ( '' !== $numero && '' !== $titulo ) {
				// El nombre abre la ficha completa de ese proyecto.
				$titulo = '<a href="' . esc_url( add_query_arg( 'registro', rawurlencode( $numero ), $base ) ) . '#ape-registro">' . $titulo . '</a>';
			}
			$celdas = array(
				'proyecto'    => $titulo,
				'institucion' => esc_html( iberoape_meta( $id, 'institucion' ) ),
				'numero'      => esc_html( $numero ),
				'fecha'       => esc_html( iberoape_fecha( iberoape_meta( $id, 'fecha_emision' ) ) ),
				'estado'      => esc_html( iberoape_estado_publico( $id ) ),
			);
			$html .= '<tr>';
			foreach ( $celdas as $key => $value ) {
				$tag   = 'proyecto' === $key ? 'th scope="row"' : 'td';
				$html .= '<' . $tag . ' data-label="' . esc_attr( $cols[ $key ] ) . '">' . ( '' !== $value ? $value : '—' ) . '</' . strtok( $tag, ' ' ) . '>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
	}
	$html .= '<p class="ape-todos__action"><a class="ape-todos__button" href="' . esc_url( remove_query_arg( 'registros', $base ) ) . '#ape-registro">Ocultar el listado</a></p>';
	return $html . '</div>';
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
