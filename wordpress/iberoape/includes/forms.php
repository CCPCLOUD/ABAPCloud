<?php
/**
 * Formularios de Solicitar aval y Contacto.
 *
 * Lo enviado se guarda en el panel (Solicitudes / Mensajes) y se avisa por correo.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Definición de los campos de cada formulario.
 *
 * @param string $form solicitud|contacto.
 * @return array
 */
function iberoape_form_fields( $form ) {
	if ( 'solicitud' === $form ) {
		return array(
			'nombre'      => array( 'label' => 'Nombre', 'type' => 'text', 'width' => 'half', 'max' => 150, 'autocomplete' => 'name' ),
			'institucion' => array( 'label' => 'Institución', 'type' => 'text', 'width' => 'half', 'max' => 200, 'autocomplete' => 'organization' ),
			'correo'      => array( 'label' => 'Correo', 'type' => 'email', 'width' => 'half', 'max' => 150, 'autocomplete' => 'email' ),
			'tipo'        => array( 'label' => 'Tipo de proyecto', 'type' => 'select', 'width' => 'half', 'options' => iberoape_get_list( 'tipos' ) ),
			'descripcion' => array( 'label' => 'Descripción', 'type' => 'textarea', 'width' => 'full', 'max' => 5000, 'class' => 'ape-input--grow' ),
		);
	}
	return array(
		'nombre'  => array( 'label' => 'Nombre', 'type' => 'text', 'width' => 'half', 'max' => 150, 'autocomplete' => 'name' ),
		'correo'  => array( 'label' => 'Correo', 'type' => 'email', 'width' => 'half', 'max' => 150, 'autocomplete' => 'email' ),
		'motivo'  => array( 'label' => 'Motivo de consulta', 'type' => 'select', 'width' => 'full', 'options' => iberoape_get_list( 'motivos' ) ),
		'mensaje' => array( 'label' => 'Mensaje', 'type' => 'textarea', 'width' => 'full', 'max' => 5000, 'class' => 'ape-input--message' ),
	);
}

/**
 * Pinta un formulario.
 *
 * @param string $form  solicitud|contacto.
 * @param array  $attrs Atributos del bloque (nota, boton).
 * @return string
 */
function iberoape_render_form( $form, $attrs = array() ) {
	$form   = 'solicitud' === $form ? 'solicitud' : 'contacto';
	$anchor = 'ape-form-' . $form;

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- solo lectura de parámetros de vuelta.
	$ok    = isset( $_GET['ape_ok'] ) ? sanitize_key( $_GET['ape_ok'] ) : '';
	$key   = isset( $_GET['ape_k'] ) ? sanitize_key( $_GET['ape_k'] ) : '';
	// phpcs:enable

	if ( $ok === $form ) {
		$msg = 'solicitud' === $form
			? '<strong>¡Gracias! Recibimos tu solicitud.</strong> Te escribiremos al correo que indicaste para continuar con la documentación.'
			: '<strong>¡Gracias! Recibimos tu mensaje.</strong> Te responderemos lo antes posible.';
		return '<div id="' . esc_attr( $anchor ) . '" class="ape-alert ape-alert--success" role="status"><p>' . wp_kses( $msg, array( 'strong' => array() ) ) . '</p><p><a href="' . esc_url( remove_query_arg( array( 'ape_ok', 'ape_k' ) ) . '#' . $anchor ) . '">Enviar otro</a></p></div>';
	}

	$old    = array();
	$errors = array();
	if ( $key ) {
		$saved = get_transient( 'ape_form_' . $key );
		if ( is_array( $saved ) && isset( $saved['form'] ) && $saved['form'] === $form ) {
			$old    = (array) $saved['values'];
			$errors = (array) $saved['errors'];
		}
	}

	$defaults = 'solicitud' === $form
		? array( 'nota' => 'El aval se otorga al proyecto evaluado y al alcance indicado en el dictamen.', 'boton' => 'Solicitar evaluación' )
		: array( 'nota' => '', 'boton' => 'Enviar mensaje' );
	$attrs    = wp_parse_args(
		array_filter(
			(array) $attrs,
			function ( $v ) {
				return is_string( $v ) && '' !== $v;
			}
		),
		$defaults
	);

	ob_start();
	?>
	<form id="<?php echo esc_attr( $anchor ); ?>" class="ape-form ape-form--<?php echo esc_attr( $form ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( $errors ) : ?>
			<div class="ape-alert ape-alert--error" role="alert">
				<p><strong>Revisa estos datos:</strong></p>
				<ul>
					<?php foreach ( $errors as $error ) : ?>
						<li><?php echo esc_html( $error ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<div class="ape-form__grid">
			<?php
			foreach ( iberoape_form_fields( $form ) as $name => $field ) :
				$id    = 'ape-' . $form . '-' . $name;
				$value = isset( $old[ $name ] ) ? $old[ $name ] : '';
				$class = 'ape-input' . ( isset( $field['class'] ) ? ' ' . $field['class'] : '' );
				$auto  = isset( $field['autocomplete'] ) ? ' autocomplete="' . esc_attr( $field['autocomplete'] ) . '"' : '';
				$max   = isset( $field['max'] ) ? ' maxlength="' . (int) $field['max'] . '"' : '';
				?>
				<div class="ape-field ape-field--<?php echo esc_attr( $field['width'] ); ?>">
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
					<?php if ( 'select' === $field['type'] ) : ?>
						<select id="<?php echo esc_attr( $id ); ?>" name="ape[<?php echo esc_attr( $name ); ?>]" class="<?php echo esc_attr( $class ); ?> ape-select" required>
							<option value="" disabled <?php selected( '', $value ); ?>>Selecciona una opción</option>
							<?php foreach ( $field['options'] as $option ) : ?>
								<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $option, $value ); ?>><?php echo esc_html( $option ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'textarea' === $field['type'] ) : ?>
						<textarea id="<?php echo esc_attr( $id ); ?>" name="ape[<?php echo esc_attr( $name ); ?>]" class="<?php echo esc_attr( $class ); ?>" rows="1" required<?php echo $max; // phpcs:ignore ?>><?php echo esc_textarea( $value ); ?></textarea>
					<?php else : ?>
						<input type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="ape[<?php echo esc_attr( $name ); ?>]" class="<?php echo esc_attr( $class ); ?>" value="<?php echo esc_attr( $value ); ?>" required<?php echo $max . $auto; // phpcs:ignore ?>>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<?php // Campo trampa para robots: las personas no lo ven. ?>
		<div class="ape-hp" aria-hidden="true">
			<label for="ape-<?php echo esc_attr( $form ); ?>-web">No rellenes este campo</label>
			<input type="text" id="ape-<?php echo esc_attr( $form ); ?>-web" name="ape_web" value="" tabindex="-1" autocomplete="off">
		</div>
		<input type="hidden" name="action" value="iberoape_enviar">
		<input type="hidden" name="ape_form" value="<?php echo esc_attr( $form ); ?>">
		<input type="hidden" name="ape_t" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="ape_redirect" value="<?php echo esc_url( remove_query_arg( array( 'ape_ok', 'ape_k' ) ) ); ?>">
		<?php wp_nonce_field( 'iberoape_enviar_' . $form, 'ape_nonce' ); ?>

		<?php
		$privacy_url  = get_privacy_policy_url();
		$privacy_info = iberoape_get_setting( 'privacidad_info' );
		?>
		<div class="ape-privacy">
			<label class="ape-check" for="ape-<?php echo esc_attr( $form ); ?>-privacidad">
				<input type="checkbox" id="ape-<?php echo esc_attr( $form ); ?>-privacidad" name="ape_privacidad" value="1" required <?php checked( ! empty( $old['privacidad'] ) ); ?>>
				<span>
					<?php if ( $privacy_url ) : ?>
						He leído y acepto el <a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener">aviso de privacidad</a>.
					<?php else : ?>
						He leído y acepto el aviso de privacidad.
					<?php endif; ?>
				</span>
			</label>
			<?php if ( '' !== trim( $privacy_info ) ) : ?>
				<p class="ape-privacy__info"><?php echo esc_html( $privacy_info ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( '' !== trim( $attrs['nota'] ) ) : ?>
			<p class="ape-form__note"><?php echo esc_html( $attrs['nota'] ); ?></p>
		<?php endif; ?>

		<div class="wp-block-button is-style-arrow ape-form__submit">
			<button type="submit" class="wp-block-button__link wp-element-button"><?php echo esc_html( $attrs['boton'] ); ?></button>
		</div>
	</form>
	<?php
	return (string) ob_get_clean();
}

/**
 * Recibe un formulario enviado.
 */
function iberoape_handle_submit() {
	$form     = isset( $_POST['ape_form'] ) && 'solicitud' === $_POST['ape_form'] ? 'solicitud' : 'contacto';
	$redirect = isset( $_POST['ape_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['ape_redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$anchor   = '#ape-form-' . $form;

	$nonce = isset( $_POST['ape_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ape_nonce'] ) ) : '';
	$hp    = isset( $_POST['ape_web'] ) ? trim( (string) wp_unslash( $_POST['ape_web'] ) ) : ''; // phpcs:ignore
	$t     = isset( $_POST['ape_t'] ) ? (int) $_POST['ape_t'] : 0;

	// Robots: campo trampa relleno o envío en menos de 3 segundos. Se finge éxito.
	if ( '' !== $hp || ( $t && time() - $t < 3 ) ) {
		wp_safe_redirect( add_query_arg( 'ape_ok', $form, $redirect ) . $anchor );
		exit;
	}

	$raw    = isset( $_POST['ape'] ) ? (array) wp_unslash( $_POST['ape'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$fields = iberoape_form_fields( $form );
	$values = array();
	$errors = array();

	foreach ( $fields as $name => $field ) {
		$value = isset( $raw[ $name ] ) ? (string) $raw[ $name ] : '';
		$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		if ( isset( $field['max'] ) ) {
			$value = mb_substr( $value, 0, (int) $field['max'] );
		}
		$values[ $name ] = $value;

		if ( '' === trim( $value ) ) {
			$errors[] = sprintf( 'Falta «%s».', $field['label'] );
		} elseif ( 'email' === $field['type'] && ! is_email( $value ) ) {
			$errors[] = 'El correo no parece válido.';
		} elseif ( 'select' === $field['type'] && ! in_array( $value, $field['options'], true ) ) {
			$errors[] = sprintf( 'Elige una opción en «%s».', $field['label'] );
		}
	}

	$values['privacidad'] = empty( $_POST['ape_privacidad'] ) ? '' : '1';
	if ( '' === $values['privacidad'] ) {
		$errors[] = 'Para enviar el formulario debes aceptar el aviso de privacidad.';
	}

	if ( ! wp_verify_nonce( $nonce, 'iberoape_enviar_' . $form ) ) {
		$errors[] = 'La página llevaba mucho tiempo abierta. Vuelve a enviar el formulario.';
	}

	// Límite: 5 envíos cada 10 minutos por dirección IP.
	$ip_key = 'ape_rl_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( ! $errors && $count >= 5 ) {
		$errors[] = 'Has enviado varios formularios seguidos. Espera unos minutos e inténtalo de nuevo.';
	}

	if ( $errors ) {
		$key = strtolower( wp_generate_password( 12, false ) );
		set_transient( 'ape_form_' . $key, array( 'form' => $form, 'values' => $values, 'errors' => $errors ), 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'ape_k', $key, $redirect ) . $anchor );
		exit;
	}
	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$type  = 'solicitud' === $form ? 'ape_solicitud' : 'ape_mensaje';
	$title = 'solicitud' === $form ? $values['nombre'] . ' — ' . $values['institucion'] : $values['nombre'];

	$post_id = wp_insert_post(
		array(
			'post_type'   => $type,
			'post_status' => 'publish',
			'post_title'  => $title,
		),
		true
	);

	if ( ! is_wp_error( $post_id ) ) {
		foreach ( $values as $name => $value ) {
			update_post_meta( $post_id, '_ape_' . $name, $value );
		}
		// Fecha y hora en que se aceptó el aviso de privacidad.
		update_post_meta( $post_id, '_ape_privacidad', current_time( 'mysql' ) );
		if ( 'solicitud' === $form ) {
			update_post_meta( $post_id, '_ape_estado', 'nueva' );
		}
		iberoape_send_notification( $form, $values, $post_id );
	}

	wp_safe_redirect( add_query_arg( 'ape_ok', $form, $redirect ) . $anchor );
	exit;
}
add_action( 'admin_post_iberoape_enviar', 'iberoape_handle_submit' );
add_action( 'admin_post_nopriv_iberoape_enviar', 'iberoape_handle_submit' );

/**
 * Envía el aviso por correo al equipo.
 */
function iberoape_send_notification( $form, $values, $post_id ) {
	$to = iberoape_get_setting( 'email' );
	if ( ! $to ) {
		return;
	}
	$subject = iberoape_get_setting( 'solicitud' === $form ? 'asunto_solicitud' : 'asunto_contacto' );
	if ( '' === trim( $subject ) ) {
		$defaults = iberoape_default_settings();
		$subject  = $defaults[ 'solicitud' === $form ? 'asunto_solicitud' : 'asunto_contacto' ];
	}
	$replace = array();
	foreach ( array( 'nombre', 'correo', 'motivo', 'institucion', 'tipo' ) as $key ) {
		$replace[ '{' . $key . '}' ] = isset( $values[ $key ] ) ? $values[ $key ] : '';
	}
	$subject = strtr( $subject, $replace );
	$subject = trim( preg_replace( '/\s+/', ' ', str_replace( array( "\r", "\n" ), ' ', $subject ) ) );

	$lines = array();
	foreach ( iberoape_form_fields( $form ) as $name => $field ) {
		$lines[] = $field['label'] . ': ' . $values[ $name ];
	}
	$lines[] = 'Aviso de privacidad: aceptado';
	$lines[] = '';
	$lines[] = 'Verlo en el panel: ' . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );

	$headers = array();
	if ( is_email( $values['correo'] ) ) {
		$headers[] = 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $values['nombre'] ) . ' <' . $values['correo'] . '>';
	}
	$from_name = iberoape_get_setting( 'remitente' );
	$set_from  = function () use ( $from_name ) {
		return $from_name;
	};
	if ( '' !== trim( $from_name ) ) {
		add_filter( 'wp_mail_from_name', $set_from );
	}
	wp_mail( $to, $subject, implode( "\n", $lines ), $headers );
	remove_filter( 'wp_mail_from_name', $set_from );
}
