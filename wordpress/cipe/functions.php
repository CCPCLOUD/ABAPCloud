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

// Web de una sola página (desde la versión 0.6.0).
require_once get_theme_file_path( 'inc/onepage.php' );

// Cuerpo colegiado: ficha de la Directora General (desde la versión 0.7.0).
require_once get_theme_file_path( 'inc/cuerpo-colegiado.php' );

// Botones de Solicitar aval: bases, formato de aplicación y pago (0.8.0).
require_once get_theme_file_path( 'inc/solicitar-aval.php' );

// WooCommerce: sin icono de cuenta ni mini carrito en la cabecera (0.8.2).
require_once get_theme_file_path( 'inc/tienda.php' );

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
	if ( '' === $url || false !== strpos( $url, '#' ) ) {
		return $block_content; // Los enlaces a secciones (#) los marca assets/js/onepage.js al desplazarse.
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
		$content = cipe_fix_internal_links( cipe_home_content() ) . cipe_onepage_sections_content( false );

		$page_id = wp_insert_post(
			array(
				'post_title'    => 'Inicio',
				'post_name'     => 'inicio',
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_content'  => wp_slash( $content ),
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

/**
 * Páginas del menú con su diseño (desde la versión 0.4.0): slug => patrón.
 */
function cipe_menu_pages() {
	return array(
		'quienes-somos'      => array( 'Quiénes somos', 'cipe/page-quienes-somos' ),
		'cuerpo-colegiado'   => array( 'Cuerpo colegiado', 'cipe/page-cuerpo-colegiado' ),
		'solicitar-aval'     => array( 'Solicitar aval', 'cipe/page-solicitar-aval' ),
		'consultar-registro' => array( 'Consultar registro', 'cipe/page-consultar-registro' ),
		'contacto'           => array( 'Contacto', 'cipe/page-contacto' ),
	);
}

/**
 * Configuración única de las páginas del menú (desde la versión 0.4.0).
 *
 * Rellena con su diseño las páginas del menú que estén vacías (y crea las que
 * falten). Nunca toca una página que ya tenga contenido.
 */
function cipe_setup_menu_pages() {
	if ( get_option( 'cipe_pages_setup_040' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'cipe_pages_setup_040', 1 );

	$registry = WP_Block_Patterns_Registry::get_instance();
	$done     = array();

	foreach ( cipe_menu_pages() as $slug => $info ) {
		list( $title, $pattern_slug ) = $info;
		$pattern = $registry->get_registered( $pattern_slug );
		if ( ! $pattern ) {
			continue;
		}
		$content = trim( $pattern['content'] );
		$page    = get_page_by_path( $slug );

		if ( $page && '' !== trim( $page->post_content ) ) {
			continue; // Ya tiene contenido: no se toca.
		}

		if ( $page ) {
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_content' => $content,
				)
			);
			$page_id = $page->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_content' => $content,
				)
			);
		}
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-no-title' );
			$done[] = $title;
		}
	}

	if ( $done ) {
		set_transient( 'cipe_pages_setup_notice', $done, DAY_IN_SECONDS );
	}
}
// Desde la versión 0.6.0 ya no se crean páginas sueltas: todo va en el Inicio.

/**
 * Avisos del panel: páginas rellenadas y plugin IberoAPE necesario.
 */
function cipe_pages_setup_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done = get_transient( 'cipe_pages_setup_notice' );
	if ( $done ) {
		delete_transient( 'cipe_pages_setup_notice' );
		printf(
			'<div class="notice notice-success is-dismissible"><p>%s <strong>%s</strong>.</p></div>',
			esc_html__( 'Listo: se aplicó el diseño a estas páginas:', 'cipe' ),
			esc_html( implode( ', ', $done ) )
		);
	}
	if ( ! function_exists( 'iberoape_render_form' ) ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'El tema necesita el plugin «IberoAPE – Registro y formularios» para los formularios y el buscador del registro. Instálalo y actívalo en Plugins → Añadir nuevo plugin → Subir plugin.', 'cipe' )
		);
	}
}
add_action( 'admin_notices', 'cipe_pages_setup_notice' );

/**
 * Contenido de la página de Inicio según los patrones actuales del tema.
 */
function cipe_home_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$content  = '';
	foreach ( array( 'cipe/home-hero', 'cipe/home-steps', 'cipe/home-search' ) as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( $pattern ) {
			$content .= trim( $pattern['content'] ) . "\n\n";
		}
	}
	return $content;
}

/**
 * Ajuste de espacios del Inicio (versión 0.4.0).
 *
 * Solo se aplica si la página de Inicio sigue exactamente como la creó la
 * versión 0.2.0; si ya la editaste, no se toca.
 */
function cipe_upgrade_home_040() {
	if ( get_option( 'cipe_home_upgrade_040' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'cipe_home_upgrade_040', 1 );

	$front_id = (int) get_option( 'page_on_front' );
	$page     = $front_id ? get_post( $front_id ) : null;
	if ( ! $page ) {
		return;
	}
	$original_020 = '9ebbe80b1c61bf02382372852debe8ac';
	if ( md5( preg_replace( '/\s+/', '', $page->post_content ) ) !== $original_020 ) {
		return;
	}
	wp_update_post(
		array(
			'ID'           => $page->ID,
			'post_content' => cipe_home_content(),
		)
	);
}
add_action( 'admin_init', 'cipe_upgrade_home_040' );

/**
 * Enlace del pie al aviso de privacidad (desde la versión 0.5.0).
 *
 * Apunta siempre a la página elegida en Ajustes → Privacidad y se oculta
 * mientras esa página no esté publicada.
 */
function cipe_privacy_footer_link( $block_content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( ' ' . $class . ' ', ' cipe-privacy-link ' ) ) {
		return $block_content;
	}
	$url = get_privacy_policy_url();
	if ( '' === $url ) {
		return '';
	}
	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'href', $url );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/paragraph', 'cipe_privacy_footer_link', 10, 2 );

/**
 * Borrador del aviso de privacidad (desde la versión 0.5.0).
 *
 * Crea la página «Aviso de privacidad» como borrador y la marca como página de
 * privacidad del sitio (Ajustes → Privacidad). Si ya hay una página de
 * privacidad publicada o editada, no se toca. La «Política de privacidad» de
 * ejemplo que WordPress crea al instalarse, si nunca se editó, se reutiliza.
 */
function cipe_setup_privacy_page() {
	if ( get_option( 'cipe_privacy_setup_050' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'cipe_privacy_setup_050', 1 );

	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'cipe/page-aviso-privacidad' );
	if ( ! $pattern ) {
		return;
	}

	$current_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$current    = $current_id ? get_post( $current_id ) : null;
	$reuse      = 0;

	if ( $current && 'page' === $current->post_type && 'trash' !== $current->post_status ) {
		$untouched = 'draft' === $current->post_status && $current->post_modified_gmt === $current->post_date_gmt;
		if ( ! $untouched ) {
			return; // Página de privacidad ya publicada o editada: se respeta.
		}
		$reuse = $current->ID;
	}

	$existing = get_page_by_path( 'aviso-de-privacidad' );
	if ( $existing && 'trash' !== $existing->post_status ) {
		if ( '' !== trim( $existing->post_content ) ) {
			update_option( 'wp_page_for_privacy_policy', $existing->ID );
			return;
		}
		$reuse = $existing->ID;
	}

	$data = array(
		'post_title'   => 'Aviso de privacidad',
		'post_name'    => 'aviso-de-privacidad',
		'post_type'    => 'page',
		'post_status'  => 'draft',
		'post_content' => trim( $pattern['content'] ),
	);
	if ( $reuse ) {
		$data['ID'] = $reuse;
		$page_id    = wp_update_post( $data, true );
	} else {
		$page_id = wp_insert_post( $data, true );
	}
	if ( ! $page_id || is_wp_error( $page_id ) ) {
		return;
	}
	update_post_meta( $page_id, '_wp_page_template', 'page-no-title' );
	update_option( 'wp_page_for_privacy_policy', $page_id );
	set_transient( 'cipe_privacy_setup_notice', $page_id, DAY_IN_SECONDS );
}
add_action( 'admin_init', 'cipe_setup_privacy_page' );

/**
 * Avisos del panel sobre el aviso de privacidad.
 */
function cipe_privacy_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$created = get_transient( 'cipe_privacy_setup_notice' );
	if ( $created ) {
		delete_transient( 'cipe_privacy_setup_notice' );
	}
	$page_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$page    = $page_id ? get_post( $page_id ) : null;
	if ( ! $page || 'publish' === $page->post_status ) {
		return;
	}
	// El recordatorio solo sale en el Escritorio y en el listado de Páginas.
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $created && ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'edit-page' ), true ) ) ) {
		return;
	}
	$text = $created
		? __( 'Se creó el borrador del «Aviso de privacidad». Completa los datos entre [corchetes], revísalo y pulsa Publicar. Hasta entonces no aparecerá en el pie de página ni en los formularios.', 'cipe' )
		: __( 'El «Aviso de privacidad» está sin publicar. Complétalo y publícalo para que aparezca en el pie de página y en los formularios.', 'cipe' );
	printf(
		'<div class="notice notice-%s"><p>%s <a href="%s">%s</a></p></div>',
		$created ? 'success' : 'warning',
		esc_html( $text ),
		esc_url( get_edit_post_link( $page_id ) ),
		esc_html__( 'Editar el aviso de privacidad', 'cipe' )
	);
}
add_action( 'admin_notices', 'cipe_privacy_notice' );

/**
 * Aviso de privacidad para personas de cualquier país (versión 0.5.1).
 *
 * Sustituye el texto del aviso por el nuevo solo si la página sigue
 * exactamente como la creó la versión 0.5.0; si ya la editaste, no se toca.
 */
function cipe_upgrade_privacy_051() {
	if ( get_option( 'cipe_privacy_upgrade_051' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'cipe_privacy_upgrade_051', 1 );

	$page_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$page    = $page_id ? get_post( $page_id ) : null;
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'cipe/page-aviso-privacidad' );
	if ( ! $page || ! $pattern ) {
		return;
	}
	$original_050 = '136ae73bd4522973679975a0de18ded8';
	if ( md5( preg_replace( '/\s+/', '', $page->post_content ) ) !== $original_050 ) {
		return;
	}
	wp_update_post(
		array(
			'ID'           => $page->ID,
			'post_content' => trim( $pattern['content'] ),
		)
	);
	set_transient( 'cipe_privacy_upgrade_notice', $page->ID, DAY_IN_SECONDS );
}
add_action( 'admin_init', 'cipe_upgrade_privacy_051' );

/**
 * Aviso del panel cuando se actualiza el texto del aviso de privacidad.
 */
function cipe_privacy_upgrade_notice() {
	$page_id = get_transient( 'cipe_privacy_upgrade_notice' );
	if ( ! $page_id || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'cipe_privacy_upgrade_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'El «Aviso de privacidad» se actualizó con la versión para personas de cualquier país (transferencias internacionales, derechos ARCO y edad mínima).', 'cipe' ),
		esc_url( get_edit_post_link( $page_id ) ),
		esc_html__( 'Revisarlo', 'cipe' )
	);
}
add_action( 'admin_notices', 'cipe_privacy_upgrade_notice' );

/**
 * En móvil se ocultan los saltos de línea pensados para escritorio; para que
 * no se peguen las palabras, se asegura un espacio antes de cada salto.
 */
function cipe_space_before_br( $block_content ) {
	if ( false === stripos( $block_content, '<br' ) ) {
		return $block_content;
	}
	return preg_replace( '/(?<=[^\s>])<br\s*\/?>/i', ' <br>', $block_content );
}
add_filter( 'render_block_core/heading', 'cipe_space_before_br' );
add_filter( 'render_block_core/paragraph', 'cipe_space_before_br' );
