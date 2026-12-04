<?php
/**
 * Panel de administración: campos, columnas y página de ajustes.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Página de ajustes dentro del menú IberoAPE.
 */
function iberoape_admin_menu() {
	add_submenu_page(
		'edit.php?post_type=ape_registro',
		'Ajustes de IberoAPE',
		'Ajustes',
		'manage_options',
		'iberoape-ajustes',
		'iberoape_render_settings_page'
	);
}
add_action( 'admin_menu', 'iberoape_admin_menu' );

/**
 * Pinta la página de ajustes.
 */
function iberoape_render_settings_page() {
	?>
	<div class="wrap">
		<h1>Ajustes de IberoAPE</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'iberoape_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ape-email">Correo para los avisos</label></th>
					<td>
						<input type="text" id="ape-email" class="regular-text" name="iberoape_settings[email]" value="<?php echo esc_attr( iberoape_get_setting( 'email' ) ); ?>">
						<p class="description">Aquí llega un aviso por cada solicitud o mensaje nuevo. Puedes poner varios separados por comas.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ape-remitente">Nombre del remitente</label></th>
					<td>
						<input type="text" id="ape-remitente" class="regular-text" name="iberoape_settings[remitente]" value="<?php echo esc_attr( iberoape_get_setting( 'remitente' ) ); ?>">
						<p class="description">Nombre que aparece como «De» en los avisos. Vacío: «WordPress».</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ape-asunto-contacto">Asunto: mensaje de contacto</label></th>
					<td>
						<input type="text" id="ape-asunto-contacto" class="large-text" name="iberoape_settings[asunto_contacto]" value="<?php echo esc_attr( iberoape_get_setting( 'asunto_contacto' ) ); ?>">
						<p class="description">Puedes usar <code>{nombre}</code>, <code>{correo}</code> y <code>{motivo}</code>: se sustituyen por lo que escribió la persona.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ape-asunto-solicitud">Asunto: solicitud de aval</label></th>
					<td>
						<input type="text" id="ape-asunto-solicitud" class="large-text" name="iberoape_settings[asunto_solicitud]" value="<?php echo esc_attr( iberoape_get_setting( 'asunto_solicitud' ) ); ?>">
						<p class="description">Puedes usar <code>{nombre}</code>, <code>{correo}</code>, <code>{institucion}</code> y <code>{tipo}</code>.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ape-tipos">Tipos de proyecto</label></th>
					<td>
						<textarea id="ape-tipos" class="large-text" rows="7" name="iberoape_settings[tipos]"><?php echo esc_textarea( iberoape_get_setting( 'tipos' ) ); ?></textarea>
						<p class="description">Opciones del desplegable «Tipo de proyecto» en Solicitar aval. Una por línea.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ape-motivos">Motivos de consulta</label></th>
					<td>
						<textarea id="ape-motivos" class="large-text" rows="5" name="iberoape_settings[motivos]"><?php echo esc_textarea( iberoape_get_setting( 'motivos' ) ); ?></textarea>
						<p class="description">Opciones del desplegable «Motivo de consulta» en Contacto. Una por línea.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ape-privacidad-info">Información básica de privacidad</label></th>
					<td>
						<textarea id="ape-privacidad-info" class="large-text" rows="5" name="iberoape_settings[privacidad_info]"><?php echo esc_textarea( iberoape_get_setting( 'privacidad_info' ) ); ?></textarea>
						<p class="description">Texto breve que aparece en letra pequeña bajo la casilla de aceptación de los formularios (primera capa informativa del RGPD). Déjalo vacío para no mostrarlo. El aviso completo es la página elegida en <a href="<?php echo esc_url( admin_url( 'options-privacy.php' ) ); ?>">Ajustes → Privacidad</a>.</p>
					</td>
				</tr>
			</table>
			<?php submit_button( 'Guardar ajustes' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Texto de ayuda en el campo del título.
 */
function iberoape_title_placeholder( $text, $post ) {
	return 'ape_registro' === $post->post_type ? 'Nombre del proyecto' : $text;
}
add_filter( 'enter_title_here', 'iberoape_title_placeholder', 10, 2 );

/**
 * Cajas de campos en la pantalla de edición.
 */
function iberoape_add_meta_boxes() {
	add_meta_box( 'ape_registro_datos', 'Datos del aval', 'iberoape_render_registro_box', 'ape_registro', 'normal', 'high' );
	add_meta_box( 'ape_solicitud_datos', 'Datos enviados', 'iberoape_render_readonly_box', 'ape_solicitud', 'normal', 'high' );
	add_meta_box( 'ape_solicitud_seguimiento', 'Seguimiento', 'iberoape_render_seguimiento_box', 'ape_solicitud', 'side', 'high' );
	add_meta_box( 'ape_mensaje_datos', 'Datos enviados', 'iberoape_render_readonly_box', 'ape_mensaje', 'normal', 'high' );
	add_meta_box( 'ape_mensaje_seguimiento', 'Notas internas', 'iberoape_render_seguimiento_box', 'ape_mensaje', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'iberoape_add_meta_boxes' );

/**
 * Campos editables de un proyecto registrado.
 */
function iberoape_render_registro_box( $post ) {
	wp_nonce_field( 'iberoape_save', 'iberoape_nonce' );
	$campos = iberoape_campos( 'ape_registro' );
	echo '<table class="form-table" role="presentation">';
	foreach ( $campos as $key => $label ) {
		$value = iberoape_meta( $post->ID, $key );
		$id    = 'ape-' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'estado' === $key ) {
			echo '<select id="' . esc_attr( $id ) . '" name="ape[' . esc_attr( $key ) . ']">';
			foreach ( iberoape_estados_aval() as $val => $txt ) {
				echo '<option value="' . esc_attr( $val ) . '"' . selected( $value ? $value : 'vigente', $val, false ) . '>' . esc_html( $txt ) . '</option>';
			}
			echo '</select><p class="description">Si la vigencia ya terminó, en la web se mostrará «Vencido» automáticamente.</p>';
		} elseif ( 'alcance' === $key ) {
			echo '<textarea id="' . esc_attr( $id ) . '" class="large-text" rows="2" name="ape[' . esc_attr( $key ) . ']" placeholder="Proyecto, edición y modalidad">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( in_array( $key, array( 'fecha_emision', 'vigencia_inicio', 'vigencia_fin' ), true ) ) {
			echo '<input type="date" id="' . esc_attr( $id ) . '" name="ape[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '">';
		} else {
			echo '<input type="text" id="' . esc_attr( $id ) . '" class="regular-text" name="ape[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

/**
 * Muestra (solo lectura) lo que la persona envió desde la web.
 */
function iberoape_render_readonly_box( $post ) {
	echo '<table class="widefat striped" role="presentation"><tbody>';
	foreach ( iberoape_campos( $post->post_type ) as $key => $label ) {
		$value = iberoape_meta( $post->ID, $key );
		if ( 'correo' === $key && $value ) {
			$value_html = '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
		} else {
			$value_html = nl2br( esc_html( $value ) );
		}
		echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>' . $value_html . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<tr><th>Recibido</th><td>' . esc_html( get_the_date( 'd/m/Y H:i', $post ) ) . '</td></tr>';
	$privacidad = iberoape_meta( $post->ID, 'privacidad' );
	$privacidad = $privacidad ? 'Aceptado el ' . mysql2date( 'd/m/Y H:i', $privacidad ) : 'Sin registro (enviado antes de la versión 1.2.0)';
	echo '<tr><th>Aviso de privacidad</th><td>' . esc_html( $privacidad ) . '</td></tr>';
	echo '</tbody></table>';
}

/**
 * Estado (solo solicitudes) y notas internas.
 */
function iberoape_render_seguimiento_box( $post ) {
	wp_nonce_field( 'iberoape_save', 'iberoape_nonce' );
	if ( 'ape_solicitud' === $post->post_type ) {
		$estado = iberoape_meta( $post->ID, 'estado' );
		echo '<p><label for="ape-estado"><strong>Estado</strong></label><br><select id="ape-estado" name="ape[estado]" style="width:100%">';
		foreach ( iberoape_estados_solicitud() as $val => $txt ) {
			echo '<option value="' . esc_attr( $val ) . '"' . selected( $estado ? $estado : 'nueva', $val, false ) . '>' . esc_html( $txt ) . '</option>';
		}
		echo '</select></p>';
	}
	echo '<p><label for="ape-notas"><strong>Notas internas</strong></label><br><textarea id="ape-notas" name="ape[notas]" rows="5" style="width:100%">' . esc_textarea( iberoape_meta( $post->ID, 'notas' ) ) . '</textarea></p>';
	echo '<p class="description">Solo las ve el equipo en el panel.</p>';
}

/**
 * Guarda los campos.
 */
function iberoape_save_post( $post_id, $post ) {
	if ( ! isset( $_POST['iberoape_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['iberoape_nonce'] ) ), 'iberoape_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$data = isset( $_POST['ape'] ) ? (array) wp_unslash( $_POST['ape'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( 'ape_registro' === $post->post_type ) {
		$allowed = array_keys( iberoape_campos( 'ape_registro' ) );
	} elseif ( 'ape_solicitud' === $post->post_type ) {
		$allowed = array( 'estado', 'notas' );
	} elseif ( 'ape_mensaje' === $post->post_type ) {
		$allowed = array( 'notas' );
	} else {
		return;
	}

	foreach ( $allowed as $key ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$value = in_array( $key, array( 'alcance', 'notas' ), true ) ? sanitize_textarea_field( $data[ $key ] ) : sanitize_text_field( $data[ $key ] );
		if ( in_array( $key, array( 'fecha_emision', 'vigencia_inicio', 'vigencia_fin' ), true ) && $value && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			$value = '';
		}
		update_post_meta( $post_id, '_ape_' . $key, $value );
	}
}
add_action( 'save_post', 'iberoape_save_post', 10, 2 );

/**
 * Aviso al editar un proyecto del registro que no tiene nombre.
 */
function iberoape_aviso_sin_nombre() {
	$screen = get_current_screen();
	if ( ! $screen || 'ape_registro' !== $screen->post_type || 'post' !== $screen->base ) {
		return;
	}
	$post = get_post();
	if ( ! $post || 'auto-draft' === $post->post_status || '' !== trim( $post->post_title ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Este proyecto no tiene nombre.</strong> Escríbelo en la caja grande de arriba («Nombre del proyecto») y pulsa «Actualizar»: es el dato que aparece en la columna «Proyecto o programa» y en la ficha de la web.</p></div>';
}
add_action( 'admin_notices', 'iberoape_aviso_sin_nombre' );

/**
 * Columnas de los listados.
 */
function iberoape_columns( $columns ) {
	$screen = get_current_screen();
	$type   = $screen ? $screen->post_type : '';
	$date   = isset( $columns['date'] ) ? $columns['date'] : 'Fecha';
	unset( $columns['date'] );

	if ( 'ape_registro' === $type ) {
		$columns['title']           = 'Proyecto';
		$columns['ape_numero']      = 'N.º de registro';
		$columns['ape_institucion'] = 'Institución';
		$columns['ape_vigencia']    = 'Vigencia';
		$columns['ape_estado']      = 'Estado';
	} elseif ( 'ape_solicitud' === $type ) {
		$columns['title']           = 'Solicitud';
		$columns['ape_correo']      = 'Correo';
		$columns['ape_tipo']        = 'Tipo de proyecto';
		$columns['ape_estado']      = 'Estado';
		$columns['date']            = 'Recibida';
	} elseif ( 'ape_mensaje' === $type ) {
		$columns['title']      = 'Mensaje de';
		$columns['ape_correo'] = 'Correo';
		$columns['ape_motivo'] = 'Motivo';
		$columns['date']       = 'Recibido';
	} else {
		$columns['date'] = $date;
	}
	return $columns;
}
add_filter( 'manage_ape_registro_posts_columns', 'iberoape_columns' );
add_filter( 'manage_ape_solicitud_posts_columns', 'iberoape_columns' );
add_filter( 'manage_ape_mensaje_posts_columns', 'iberoape_columns' );

/**
 * Contenido de las columnas.
 */
function iberoape_column_content( $column, $post_id ) {
	if ( 0 !== strpos( $column, 'ape_' ) ) {
		return;
	}
	$key  = substr( $column, 4 );
	$type = get_post_type( $post_id );

	if ( 'vigencia' === $key ) {
		$ini = iberoape_fecha( iberoape_meta( $post_id, 'vigencia_inicio' ) );
		$fin = iberoape_fecha( iberoape_meta( $post_id, 'vigencia_fin' ) );
		echo esc_html( trim( $ini . ' – ' . $fin, ' –' ) );
	} elseif ( 'estado' === $key && 'ape_registro' === $type ) {
		echo esc_html( iberoape_estado_publico( $post_id ) );
	} elseif ( 'estado' === $key ) {
		$estados = iberoape_estados_solicitud();
		$estado  = iberoape_meta( $post_id, 'estado' );
		echo esc_html( isset( $estados[ $estado ] ) ? $estados[ $estado ] : $estados['nueva'] );
	} else {
		echo esc_html( iberoape_meta( $post_id, $key ) );
	}
}
add_action( 'manage_ape_registro_posts_custom_column', 'iberoape_column_content', 10, 2 );
add_action( 'manage_ape_solicitud_posts_custom_column', 'iberoape_column_content', 10, 2 );
add_action( 'manage_ape_mensaje_posts_custom_column', 'iberoape_column_content', 10, 2 );

/**
 * En el listado del registro, la búsqueda también mira el número, la institución
 * y el alcance, sin distinguir tildes ni mayúsculas (incluye borradores).
 */
function iberoape_admin_search( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'ape_registro' !== $query->get( 'post_type' ) || '' === (string) $query->get( 's' ) ) {
		return;
	}
	$ids = iberoape_buscar_registros( (string) $query->get( 's' ), 500, array( 'publish', 'draft', 'pending', 'private', 'future' ) );
	$query->set( 's', '' );
	$query->set( 'post__in', $ids ? $ids : array( 0 ) );
}
add_action( 'pre_get_posts', 'iberoape_admin_search' );
