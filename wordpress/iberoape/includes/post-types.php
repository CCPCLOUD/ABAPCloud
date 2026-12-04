<?php
/**
 * Tipos de contenido: Registro, Solicitudes y Mensajes.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Estados posibles de un aval.
 */
function iberoape_estados_aval() {
	return array(
		'vigente'    => 'Vigente',
		'vencido'    => 'Vencido',
		'suspendido' => 'Suspendido',
		'revocado'   => 'Revocado',
	);
}

/**
 * Estados de seguimiento de una solicitud (coinciden con los pasos del proceso).
 */
function iberoape_estados_solicitud() {
	return array(
		'nueva'         => 'Nueva',
		'documentacion' => 'Documentación',
		'evaluacion'    => 'Evaluación',
		'dictamen'      => 'Dictamen',
		'aprobada'      => 'Aprobada',
		'no_aprobada'   => 'No aprobada',
	);
}

/**
 * Campos de cada tipo de contenido: clave => etiqueta.
 */
function iberoape_campos( $tipo ) {
	$campos = array(
		'ape_registro'  => array(
			'numero'          => 'Número de registro',
			'institucion'     => 'Institución responsable',
			'alcance'         => 'Alcance del aval',
			'fecha_emision'   => 'Fecha de emisión',
			'vigencia_inicio' => 'Vigencia – inicio',
			'vigencia_fin'    => 'Vigencia – término',
			'estado'          => 'Estado',
		),
		'ape_solicitud' => array(
			'nombre'      => 'Nombre',
			'institucion' => 'Institución',
			'correo'      => 'Correo',
			'tipo'        => 'Tipo de proyecto',
			'descripcion' => 'Descripción',
		),
		'ape_mensaje'   => array(
			'nombre'  => 'Nombre',
			'correo'  => 'Correo',
			'motivo'  => 'Motivo de consulta',
			'mensaje' => 'Mensaje',
		),
	);
	return isset( $campos[ $tipo ] ) ? $campos[ $tipo ] : array();
}

/**
 * Registra los tipos de contenido.
 */
function iberoape_register_post_types() {
	$common = array(
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_menu'        => 'edit.php?post_type=ape_registro',
		'show_in_rest'        => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'supports'            => array( 'title' ),
		// Permisos propios: solo el Administrador y el Gestor del registro.
		'capability_type'     => array( 'ape_item', 'ape_items' ),
		'map_meta_cap'        => true,
	);

	register_post_type(
		'ape_registro',
		array_merge(
			$common,
			array(
				'show_in_menu'  => true,
				'menu_position' => 26,
				'menu_icon'     => 'dashicons-awards',
				'labels'        => array(
					'name'               => 'Registro de proyectos',
					'singular_name'      => 'Proyecto registrado',
					'menu_name'          => 'IberoAPE',
					'all_items'          => 'Registro de proyectos',
					'add_new'            => 'Añadir proyecto',
					'add_new_item'       => 'Añadir proyecto',
					'edit_item'          => 'Editar proyecto registrado',
					'search_items'       => 'Buscar en el registro',
					'not_found'          => 'No hay proyectos registrados.',
					'not_found_in_trash' => 'No hay proyectos en la papelera.',
				),
			)
		)
	);

	$read_only = array(
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
	);

	register_post_type(
		'ape_solicitud',
		array_merge(
			$common,
			$read_only,
			array(
				'labels' => array(
					'name'          => 'Solicitudes de aval',
					'singular_name' => 'Solicitud de aval',
					'menu_name'     => 'Solicitudes',
					'all_items'     => 'Solicitudes de aval',
					'edit_item'     => 'Solicitud de aval',
					'search_items'  => 'Buscar solicitudes',
					'not_found'     => 'Todavía no hay solicitudes.',
				),
			)
		)
	);

	register_post_type(
		'ape_mensaje',
		array_merge(
			$common,
			$read_only,
			array(
				'labels' => array(
					'name'          => 'Mensajes de contacto',
					'singular_name' => 'Mensaje de contacto',
					'menu_name'     => 'Mensajes',
					'all_items'     => 'Mensajes de contacto',
					'edit_item'     => 'Mensaje de contacto',
					'search_items'  => 'Buscar mensajes',
					'not_found'     => 'Todavía no hay mensajes.',
				),
			)
		)
	);
}
add_action( 'init', 'iberoape_register_post_types' );

/**
 * Lee un campo guardado.
 */
function iberoape_meta( $post_id, $key ) {
	return (string) get_post_meta( $post_id, '_ape_' . $key, true );
}

/**
 * Formatea una fecha (AAAA-MM-DD) como DD/MM/AAAA.
 */
function iberoape_fecha( $date ) {
	if ( ! $date ) {
		return '';
	}
	$ts = strtotime( $date );
	return $ts ? date_i18n( 'd/m/Y', $ts ) : $date;
}

/**
 * Estado del aval que se muestra al público: un aval vigente cuya
 * vigencia ya terminó se muestra como vencido.
 */
function iberoape_estado_publico( $post_id ) {
	$estados = iberoape_estados_aval();
	$estado  = iberoape_meta( $post_id, 'estado' );
	$fin     = iberoape_meta( $post_id, 'vigencia_fin' );
	if ( 'vigente' === $estado && $fin && $fin < current_time( 'Y-m-d' ) ) {
		$estado = 'vencido';
	}
	return isset( $estados[ $estado ] ) ? $estados[ $estado ] : '';
}

/**
 * Permisos para gestionar el registro, las solicitudes y los mensajes.
 */
function iberoape_caps() {
	return array(
		'edit_ape_items',
		'edit_others_ape_items',
		'edit_published_ape_items',
		'edit_private_ape_items',
		'publish_ape_items',
		'read_private_ape_items',
		'delete_ape_items',
		'delete_others_ape_items',
		'delete_published_ape_items',
		'delete_private_ape_items',
	);
}

/**
 * Crea el rol «Gestor del registro» y da los permisos al Administrador.
 *
 * Se ejecuta al activar el plugin y también al actualizarlo subiendo un ZIP
 * nuevo (en ese caso WordPress no vuelve a «activar» el plugin).
 */
function iberoape_setup_roles() {
	if ( get_option( 'iberoape_roles_version' ) === IBEROAPE_VERSION ) {
		return;
	}
	$caps = iberoape_caps();

	remove_role( 'ape_gestor' );
	add_role(
		'ape_gestor',
		'Gestor del registro',
		array_merge( array( 'read' => true ), array_fill_keys( $caps, true ) )
	);

	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( $caps as $cap ) {
			$admin->add_cap( $cap );
		}
	}
	update_option( 'iberoape_roles_version', IBEROAPE_VERSION );
}
add_action( 'init', 'iberoape_setup_roles', 5 );
