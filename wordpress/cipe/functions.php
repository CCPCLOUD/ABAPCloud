<?php
/**
 * Funciones del tema.
 *
 * @package cipe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga los estilos del tema en la web y en el editor.
 */
function cipe_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'cipe_setup' );

function cipe_enqueue_styles() {
	wp_enqueue_style(
		'cipe-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'cipe_enqueue_styles' );

/**
 * Estilos extra para el bloque Botón (se eligen en el panel "Estilos" del editor).
 */
function cipe_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'arrow',
			'label' => __( 'Con flecha', 'cipe' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'arrow-outline',
			'label' => __( 'Contorno con flecha', 'cipe' ),
		)
	);
}
add_action( 'init', 'cipe_register_block_styles' );

/**
 * Categoría propia para los patrones del tema.
 */
function cipe_register_pattern_category() {
	register_block_pattern_category(
		'cipe',
		array( 'label' => __( 'Consejo Iberoamericano', 'cipe' ) )
	);
}
add_action( 'init', 'cipe_register_pattern_category' );

/**
 * Marca como activo el enlace del menú que apunta a la página actual
 * (WordPress no lo hace solo con los enlaces personalizados).
 */
function cipe_mark_current_nav_link( $block_content, $block ) {
	$url = isset( $block['attrs']['url'] ) ? $block['attrs']['url'] : '';
	if ( '' === $url ) {
		return $block_content;
	}
	$link_path    = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	$request_path = untrailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
	$home_path    = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );

	// Los enlaces relativos ("/contacto/") se entienden respecto a la portada.
	if ( '' !== $home_path && 0 !== strpos( $link_path, $home_path ) && ! preg_match( '#^https?://#', $url ) ) {
		$link_path = $home_path . $link_path;
	}

	if ( $link_path !== $request_path ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( 'li' ) ) {
		$tags->add_class( 'current-menu-item' );
	}
	if ( $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'aria-current', 'page' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'cipe_mark_current_nav_link', 10, 2 );

/**
 * Configuración única del Inicio (desde la versión 0.2.0).
 *
 * Crea la página "Inicio" con las secciones del diseño y la pone como
 * portada del sitio. Así el Inicio se edita desde Páginas, como las demás.
 * Solo se ejecuta una vez y no toca nada si ya hay una portada configurada.
 */
function cipe_setup_home_page() {
	if ( get_option( 'cipe_home_setup_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'cipe_home_setup_done', 1 );

	// Si ya hay una página estática como portada, se respeta.
	$front_id = (int) get_option( 'page_on_front' );
	if ( 'page' === get_option( 'show_on_front' ) && $front_id && get_post( $front_id ) ) {
		return;
	}

	$page = get_page_by_path( 'inicio' );
	if ( $page ) {
		$page_id = $page->ID;
	} else {
		$registry = WP_Block_Patterns_Registry::get_instance();
		$content  = '';
		foreach ( array( 'cipe/home-hero', 'cipe/home-steps', 'cipe/home-search' ) as $slug ) {
			$pattern = $registry->get_registered( $slug );
			if ( $pattern ) {
				$content .= trim( $pattern['content'] ) . "\n\n";
			}
		}

		$page_id = wp_insert_post(
			array(
				'post_title'    => 'Inicio',
				'post_name'     => 'inicio',
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_content'  => $content,
				'page_template' => 'page-no-title',
			),
			true
		);
		if ( is_wp_error( $page_id ) ) {
			return;
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
	set_transient( 'cipe_home_setup_notice', $page_id, DAY_IN_SECONDS );
}
add_action( 'admin_init', 'cipe_setup_home_page' );

/**
 * Aviso en el panel cuando se ha configurado el Inicio.
 */
function cipe_home_setup_notice() {
	$page_id = get_transient( 'cipe_home_setup_notice' );
	if ( ! $page_id || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'cipe_home_setup_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Listo: la página "Inicio" se ha creado y ahora es la portada del sitio. Ya puedes editarla desde Páginas.', 'cipe' ),
		esc_url( get_edit_post_link( $page_id ) ),
		esc_html__( 'Editar el Inicio', 'cipe' )
	);
}
add_action( 'admin_notices', 'cipe_home_setup_notice' );
