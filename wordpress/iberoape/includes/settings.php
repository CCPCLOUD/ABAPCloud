<?php
/**
 * Ajustes del plugin: correo de avisos y opciones de los desplegables.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto de los ajustes.
 */
function iberoape_default_settings() {
	return array(
		'email'   => get_option( 'admin_email' ),
		'tipos'   => "Educación y formación\nProcesos terapéuticos\nCultura y medioambiente\nDesarrollo social y humano\nPaz, diversidad y equidad\nOtro",
		'motivos' => "Solicitud de evaluación\nConsulta de un proyecto registrado\nOtro",
	);
}

/**
 * Devuelve un ajuste.
 *
 * @param string $key Clave del ajuste.
 * @return string
 */
function iberoape_get_setting( $key ) {
	$settings = wp_parse_args( (array) get_option( 'iberoape_settings', array() ), iberoape_default_settings() );
	return isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
}

/**
 * Convierte un ajuste de varias líneas en una lista.
 *
 * @param string $key Clave del ajuste.
 * @return string[]
 */
function iberoape_get_list( $key ) {
	$lines = preg_split( '/\r\n|\r|\n/', iberoape_get_setting( $key ) );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Registra los ajustes.
 */
function iberoape_register_settings() {
	register_setting(
		'iberoape_settings',
		'iberoape_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'iberoape_sanitize_settings',
			'default'           => iberoape_default_settings(),
		)
	);
}
add_action( 'admin_init', 'iberoape_register_settings' );

/**
 * Limpia los ajustes al guardarlos.
 *
 * @param array $input Datos enviados.
 * @return array
 */
function iberoape_sanitize_settings( $input ) {
	$input  = (array) $input;
	$emails = array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', isset( $input['email'] ) ? $input['email'] : '' ) ) ) );
	return array(
		'email'   => $emails ? implode( ', ', $emails ) : get_option( 'admin_email' ),
		'tipos'   => sanitize_textarea_field( isset( $input['tipos'] ) ? $input['tipos'] : '' ),
		'motivos' => sanitize_textarea_field( isset( $input['motivos'] ) ? $input['motivos'] : '' ),
	);
}
