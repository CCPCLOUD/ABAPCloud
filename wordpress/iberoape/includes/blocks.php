<?php
/**
 * Bloques del editor: Formulario de solicitud, Formulario de contacto y Buscador del registro.
 *
 * Son bloques dinámicos: el contenido se genera en el servidor y en el
 * editor se ve una vista previa.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra estilos, script del editor y bloques.
 */
function iberoape_register_blocks() {
	wp_register_style( 'iberoape', IBEROAPE_URL . 'assets/iberoape.css', array(), IBEROAPE_VERSION );
	wp_register_script(
		'iberoape-editor',
		IBEROAPE_URL . 'assets/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ),
		IBEROAPE_VERSION,
		true
	);

	$text = array( 'type' => 'string', 'default' => '' );

	register_block_type(
		'iberoape/formulario-solicitud',
		array(
			'api_version'     => 3,
			'title'           => 'Formulario: Solicitar aval',
			'category'        => 'widgets',
			'editor_script'   => 'iberoape-editor',
			'style'           => 'iberoape',
			'attributes'      => array( 'nota' => $text, 'boton' => $text ),
			'supports'        => array( 'html' => false, 'align' => array( 'wide' ), 'spacing' => array( 'margin' => true ) ),
			'render_callback' => function ( $attrs ) {
				return '<div ' . get_block_wrapper_attributes() . '>' . iberoape_render_form( 'solicitud', $attrs ) . '</div>';
			},
		)
	);

	register_block_type(
		'iberoape/formulario-contacto',
		array(
			'api_version'     => 3,
			'title'           => 'Formulario: Contacto',
			'category'        => 'widgets',
			'editor_script'   => 'iberoape-editor',
			'style'           => 'iberoape',
			'attributes'      => array( 'nota' => $text, 'boton' => $text ),
			'supports'        => array( 'html' => false, 'align' => array( 'wide' ), 'spacing' => array( 'margin' => true ) ),
			'render_callback' => function ( $attrs ) {
				return '<div ' . get_block_wrapper_attributes() . '>' . iberoape_render_form( 'contacto', $attrs ) . '</div>';
			},
		)
	);

	register_block_type(
		'iberoape/registro',
		array(
			'api_version'     => 3,
			'title'           => 'Buscador del registro',
			'category'        => 'widgets',
			'editor_script'   => 'iberoape-editor',
			'style'           => 'iberoape',
			'attributes'      => array(
				'placeholder'    => $text,
				'mostrarEjemplo' => array( 'type' => 'boolean', 'default' => true ),
				'mostrarTodos'   => array( 'type' => 'boolean', 'default' => true ),
				'botonTodos'     => $text,
			),
			'supports'        => array( 'html' => false, 'align' => array( 'wide' ), 'spacing' => array( 'margin' => true ) ),
			'render_callback' => function ( $attrs ) {
				if ( empty( $attrs['placeholder'] ) ) {
					unset( $attrs['placeholder'] );
				}
				return '<div ' . get_block_wrapper_attributes() . '>' . iberoape_render_registro( $attrs ) . '</div>';
			},
		)
	);
}
add_action( 'init', 'iberoape_register_blocks' );
