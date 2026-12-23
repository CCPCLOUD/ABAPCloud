<?php
/**
 * Plugin Name: IberoAPE – Registro y formularios
 * Description: Registro de proyectos avalados con buscador, formulario de solicitud de aval y formulario de contacto. Las solicitudes y mensajes se guardan en el panel y se avisan por correo.
 * Version: 1.6.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: iberoape
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IBEROAPE_VERSION', '1.6.0' );
define( 'IBEROAPE_FILE', __FILE__ );
define( 'IBEROAPE_DIR', plugin_dir_path( __FILE__ ) );
define( 'IBEROAPE_URL', plugin_dir_url( __FILE__ ) );

require_once IBEROAPE_DIR . 'includes/settings.php';
require_once IBEROAPE_DIR . 'includes/post-types.php';
require_once IBEROAPE_DIR . 'includes/admin.php';
require_once IBEROAPE_DIR . 'includes/forms.php';
require_once IBEROAPE_DIR . 'includes/registro.php';
require_once IBEROAPE_DIR . 'includes/blocks.php';
require_once IBEROAPE_DIR . 'includes/tienda.php';
