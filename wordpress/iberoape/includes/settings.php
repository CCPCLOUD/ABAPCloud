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
		'asunto_contacto'  => '[IberoAPE] Nuevo mensaje de contacto: {nombre}',
		'asunto_solicitud' => '[IberoAPE] Nueva solicitud de aval: {nombre}',
		'remitente'        => 'IberoAPE',
		'privacidad_info' => 'Responsable: Consejo Iberoamericano de Arte, Psicología y Educación. Finalidad: gestionar tu solicitud o consulta. Legitimación: tu consentimiento y, en las solicitudes de aval, el proceso de evaluación que solicitas. Destinatarios: no se ceden datos a terceros, salvo obligación legal; los miembros del Consejo en otros países pueden acceder a ellos con las garantías del RGPD. Derechos: acceso, rectificación, supresión y demás derechos que se explican en el aviso de privacidad.',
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
		'asunto_contacto'  => sanitize_text_field( isset( $input['asunto_contacto'] ) ? $input['asunto_contacto'] : '' ),
		'asunto_solicitud' => sanitize_text_field( isset( $input['asunto_solicitud'] ) ? $input['asunto_solicitud'] : '' ),
		'remitente'        => sanitize_text_field( isset( $input['remitente'] ) ? $input['remitente'] : '' ),
		'privacidad_info' => sanitize_textarea_field( isset( $input['privacidad_info'] ) ? $input['privacidad_info'] : '' ),
	);
}

/**
 * Texto sugerido para la guía de Ajustes → Privacidad de WordPress.
 */
function iberoape_privacy_policy_content() {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}
	$content = '<p>Los formularios «Solicitar aval» y «Contacto» guardan en el panel (menú IberoAPE) el nombre, la institución, el correo y el texto enviado, junto con la fecha en que se aceptó el aviso de privacidad, y envían un aviso por correo al equipo. La dirección IP solo se usa de forma temporal (10 minutos) para limitar envíos masivos. El registro de proyectos avalados es público en la web. El plugin no usa cookies ni servicios externos.</p>';
	wp_add_privacy_policy_content( 'IberoAPE – Registro y formularios', wp_kses_post( $content ) );
}
add_action( 'admin_init', 'iberoape_privacy_policy_content' );
