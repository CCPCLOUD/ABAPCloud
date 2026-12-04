<?php
/**
 * Web de una sola página (desde la versión 0.6.0).
 *
 * Todo el contenido está en el Inicio, una sección debajo de otra, y el menú
 * lleva a cada sección.
 *
 * @package cipe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Script de la página única: cabecera fija, menú que sigue la sección visible
 * y cierre del menú del móvil al elegir una sección.
 */
function cipe_enqueue_onepage_script() {
	wp_enqueue_script(
		'cipe-onepage',
		get_theme_file_uri( 'assets/js/onepage.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cipe_enqueue_onepage_script' );

/**
 * Contenido de un archivo de patrón del tema (sin pasar por el registro).
 *
 * @param string $name Nombre del archivo sin extensión.
 * @return string
 */
function cipe_pattern_file_content( $name ) {
	$file = get_theme_file_path( 'patterns/' . $name . '.php' );
	if ( ! is_readable( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( (string) ob_get_clean() );
}

/**
 * Cambia los enlaces a las antiguas páginas del menú por enlaces a su sección
 * del Inicio («/contacto/» → «/#contacto»).
 *
 * @param string $content Contenido de bloques.
 * @return string
 */
function cipe_fix_internal_links( $content ) {
	foreach ( array_keys( cipe_menu_pages() ) as $slug ) {
		$old_full = home_url( '/' . $slug . '/' );
		$content  = str_replace(
			array(
				'href="/' . $slug . '/"',
				'"url":"/' . $slug . '/"',
				'href="' . $old_full . '"',
				'"url":"' . $old_full . '"',
			),
			array(
				'href="/#' . $slug . '"',
				'"url":"/#' . $slug . '"',
				'href="/#' . $slug . '"',
				'"url":"/#' . $slug . '"',
			),
			$content
		);
	}
	return $content;
}

/**
 * Convierte los títulos H1 de una página en H2 (en una página solo debe haber
 * un H1) conservando su tamaño.
 *
 * @param array $blocks Bloques analizados.
 * @return array
 */
function cipe_demote_h1( $blocks ) {
	foreach ( $blocks as &$block ) {
		if ( 'core/heading' === $block['blockName'] && isset( $block['attrs']['level'] ) && 1 === (int) $block['attrs']['level'] ) {
			unset( $block['attrs']['level'] ); // 2 es el nivel por defecto.
			$classes = array( 'cipe-section-title' );
			if ( empty( $block['attrs']['fontSize'] ) && empty( $block['attrs']['style']['typography']['fontSize'] ) ) {
				$block['attrs']['fontSize'] = 'xx-large';
				$classes[]                  = 'has-xx-large-font-size';
			}
			$block['attrs']['className'] = trim( ( isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '' ) . ' cipe-section-title' );
			foreach ( $block['innerContent'] as $i => $chunk ) {
				if ( ! is_string( $chunk ) ) {
					continue;
				}
				$chunk = str_replace( array( '<h1', '</h1>' ), array( '<h2', '</h2>' ), $chunk );
				$tags  = new WP_HTML_Tag_Processor( $chunk );
				if ( $tags->next_tag( 'h2' ) ) {
					foreach ( $classes as $class ) {
						$tags->add_class( $class );
					}
				}
				$block['innerContent'][ $i ] = $tags->get_updated_html();
			}
			$block['innerHTML'] = implode( '', array_filter( $block['innerContent'], 'is_string' ) );
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = cipe_demote_h1( $block['innerBlocks'] );
		}
	}
	unset( $block );
	return $blocks;
}

/**
 * Convierte el contenido de una página en una sección del Inicio: un grupo con
 * ancla (id) para que el menú pueda saltar hasta él.
 *
 * @param string $content Contenido de bloques de la página.
 * @param string $anchor  Ancla de la sección.
 * @return string
 */
function cipe_make_section( $content, $anchor ) {
	$blocks = array_values(
		array_filter(
			parse_blocks( $content ),
			function ( $block ) {
				return ! empty( $block['blockName'] );
			}
		)
	);
	if ( ! $blocks ) {
		return '';
	}

	if ( 1 === count( $blocks ) && 'core/group' === $blocks[0]['blockName'] ) {
		$group = $blocks[0];
	} else {
		$group = array(
			'blockName'    => 'core/group',
			'attrs'        => array(
				'align'  => 'full',
				'layout' => array( 'type' => 'constrained' ),
			),
			'innerBlocks'  => $blocks,
			'innerHTML'    => '<div class="wp-block-group alignfull"></div>',
			'innerContent' => array_merge( array( '<div class="wp-block-group alignfull">' ), array_fill( 0, count( $blocks ), null ), array( '</div>' ) ),
		);
	}

	$group['attrs']['anchor']    = $anchor;
	$group['attrs']['className'] = trim( ( isset( $group['attrs']['className'] ) ? $group['attrs']['className'] : '' ) . ' cipe-section' );

	// Algo más de aire arriba que en las páginas sueltas.
	$more_space = isset( $group['attrs']['style']['spacing']['padding']['top'] ) && '8px' === $group['attrs']['style']['spacing']['padding']['top'];
	if ( $more_space ) {
		$group['attrs']['style']['spacing']['padding']['top'] = '72px';
	}

	$tags = new WP_HTML_Tag_Processor( (string) $group['innerContent'][0] );
	if ( $tags->next_tag() ) {
		$tags->set_attribute( 'id', $anchor );
		$tags->add_class( 'cipe-section' );
		if ( $more_space ) {
			$tags->set_attribute( 'style', str_replace( 'padding-top:8px', 'padding-top:72px', (string) $tags->get_attribute( 'style' ) ) );
		}
	}
	$group['innerContent'][0] = $tags->get_updated_html();
	$group['innerBlocks']     = cipe_demote_h1( $group['innerBlocks'] );

	return cipe_fix_internal_links( serialize_block( $group ) );
}

/**
 * Secciones del Inicio a partir de las páginas del menú.
 *
 * @param bool $from_pages Usar el contenido actual de las páginas (si existen)
 *                         en lugar del diseño original del tema.
 * @return string
 */
function cipe_onepage_sections_content( $from_pages ) {
	$out = '';
	foreach ( array_keys( cipe_menu_pages() ) as $slug ) {
		$content = '';
		if ( $from_pages ) {
			$page = get_page_by_path( $slug );
			if ( $page && '' !== trim( $page->post_content ) ) {
				$content = $page->post_content;
			}
		}
		if ( '' === $content ) {
			$content = cipe_pattern_file_content( 'page-' . $slug );
		}
		$section = cipe_make_section( $content, $slug );
		if ( '' !== $section ) {
			$out .= "\n\n" . $section;
		}
	}
	return $out;
}

/**
 * Paso a una sola página (versión 0.6.0).
 *
 * 1. Añade al final del Inicio el contenido actual de cada página del menú
 *    (con los cambios que hayas hecho) como una sección con ancla. Antes se
 *    guarda una revisión del Inicio por si quieres volver atrás.
 * 2. Pasa esas páginas a borrador (no se borran).
 * 3. Cambia los enlaces del menú, los botones y el pie a las secciones.
 */
function cipe_upgrade_onepage_060() {
	if ( get_option( 'cipe_onepage_060' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$front_id = (int) get_option( 'page_on_front' );
	$front    = ( 'page' === get_option( 'show_on_front' ) && $front_id ) ? get_post( $front_id ) : null;
	if ( ! $front ) {
		return; // Aún no hay Inicio: se intentará de nuevo cuando lo haya.
	}
	update_option( 'cipe_onepage_060', 1 );

	if ( false === strpos( $front->post_content, 'id="quienes-somos"' ) ) {
		if ( function_exists( 'wp_save_post_revision' ) ) {
			wp_save_post_revision( $front->ID );
		}
		$content = cipe_fix_internal_links( rtrim( $front->post_content ) ) . cipe_onepage_sections_content( true );
		wp_update_post(
			array(
				'ID'           => $front->ID,
				'post_content' => wp_slash( $content ),
			)
		);
	}

	$drafted = array();
	foreach ( cipe_menu_pages() as $slug => $info ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status && $page->ID !== $front->ID ) {
			wp_update_post(
				array(
					'ID'          => $page->ID,
					'post_status' => 'draft',
				)
			);
			$drafted[] = $page->post_title;
		}
	}

	// Menú, cabecera y pie guardados desde el Editor del sitio (si los hay).
	$posts = get_posts(
		array(
			'post_type'   => array( 'wp_navigation', 'wp_template_part', 'wp_template' ),
			'post_status' => 'any',
			'numberposts' => -1,
		)
	);
	foreach ( $posts as $post ) {
		$fixed = cipe_fix_internal_links( $post->post_content );
		if ( $fixed !== $post->post_content ) {
			wp_update_post(
				array(
					'ID'           => $post->ID,
					'post_content' => wp_slash( $fixed ),
				)
			);
		}
	}

	set_transient(
		'cipe_onepage_notice',
		array(
			'id'      => $front->ID,
			'drafted' => $drafted,
		),
		DAY_IN_SECONDS
	);
}
add_action( 'admin_init', 'cipe_upgrade_onepage_060', 20 );

/**
 * Aviso del panel tras el paso a una sola página.
 */
function cipe_onepage_notice() {
	$data = get_transient( 'cipe_onepage_notice' );
	if ( ! $data || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'cipe_onepage_notice' );
	$text = __( 'Listo: todo el contenido está ahora en el Inicio, una sección debajo de otra, y el menú lleva a cada sección.', 'cipe' );
	if ( ! empty( $data['drafted'] ) ) {
		$text .= ' ' . sprintf(
			/* translators: %s: lista de páginas. */
			__( 'Estas páginas pasaron a borrador (no se han borrado) y sus direcciones antiguas llevan a su sección: %s.', 'cipe' ),
			implode( ', ', $data['drafted'] )
		);
	}
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html( $text ),
		esc_url( get_edit_post_link( $data['id'] ) ),
		esc_html__( 'Editar el Inicio', 'cipe' )
	);
}
add_action( 'admin_notices', 'cipe_onepage_notice' );

/**
 * Las direcciones antiguas (/contacto/, /quienes-somos/…) llevan a su sección
 * del Inicio cuando esas páginas ya no están publicadas.
 */
function cipe_redirect_old_pages() {
	// Solo se respeta la vista previa explícita del editor («Vista previa»).
	if ( isset( $_GET['preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$slug = '';
	$obj  = get_queried_object();
	if ( is_page() && $obj instanceof WP_Post && 'publish' !== $obj->post_status ) {
		$slug = $obj->post_name;
	} elseif ( is_404() ) {
		$path      = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		$home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		if ( '' !== $home_path && 0 === strpos( $path, $home_path ) ) {
			$path = trim( substr( $path, strlen( $home_path ) ), '/' );
		}
		$slug = $path;
	}
	if ( '' === $slug || ! array_key_exists( $slug, cipe_menu_pages() ) ) {
		return;
	}
	$url    = home_url( '/' );
	$anchor = '#' . $slug;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- búsqueda pública de solo lectura.
	if ( 'consultar-registro' === $slug && isset( $_GET['registro'] ) ) {
		$url    = add_query_arg( 'registro', rawurlencode( sanitize_text_field( wp_unslash( $_GET['registro'] ) ) ), $url );
		$anchor = '#ape-registro';
	}
	// phpcs:enable
	wp_safe_redirect( $url . $anchor, 302 );
	exit;
}
add_action( 'template_redirect', 'cipe_redirect_old_pages' );
