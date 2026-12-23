<?php
/**
 * Tienda (WooCommerce): pago de la aplicación para el aval.
 *
 * Solo actúa si WooCommerce está activo:
 * - Crea una vez el producto «Aplicación para aval de proyecto y/o programa
 *   educativo» (virtual, sin envío, una unidad por compra).
 * - Da la dirección que lleva directamente a «Finalizar compra» con ese
 *   producto en el carrito: la usa el botón «Realice su pago aquí» del tema.
 * - Pide en el pago el nombre del proyecto, para saber a qué solicitud
 *   corresponde cada pedido.
 *
 * @package iberoape
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿Está WooCommerce activo?
 */
function iberoape_tienda_activa() {
	return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
}

/**
 * Datos iniciales del producto (se pueden cambiar después en Productos).
 */
function iberoape_pago_producto_datos() {
	return array(
		'nombre'      => 'Aplicación para aval de proyecto y/o programa educativo',
		'sku'         => 'APLICAAVAL2023',
		'precio'      => '4450',
		'descripcion' => 'Pago de la aplicación para solicitar el aval del Consejo Iberoamericano de Arte, Psicología y Educación para un proyecto y/o programa educativo.',
	);
}

/**
 * Crea el producto la primera vez que un administrador entra al panel con
 * WooCommerce activo. Si ya existe uno con la misma referencia (SKU), lo usa.
 * Si después lo borras, no se vuelve a crear.
 */
function iberoape_crear_producto_pago() {
	if ( ! iberoape_tienda_activa() || get_option( 'iberoape_pago_producto_creado' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	update_option( 'iberoape_pago_producto_creado', 1 );

	$datos = iberoape_pago_producto_datos();
	$id    = (int) wc_get_product_id_by_sku( $datos['sku'] );
	if ( ! $id ) {
		$product = new WC_Product_Simple();
		$product->set_name( $datos['nombre'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_sku( $datos['sku'] );
		$product->set_regular_price( $datos['precio'] );
		$product->set_virtual( true );
		$product->set_sold_individually( true );
		$product->set_short_description( $datos['descripcion'] );
		$id = (int) $product->save();
		if ( $id ) {
			set_transient( 'iberoape_pago_producto_aviso', $id, DAY_IN_SECONDS );
		}
	}
	if ( $id ) {
		update_option( 'iberoape_pago_producto', $id );
	}
}
add_action( 'admin_init', 'iberoape_crear_producto_pago', 40 );

/**
 * Aviso tras crear el producto.
 */
function iberoape_aviso_producto_pago() {
	$id = (int) get_transient( 'iberoape_pago_producto_aviso' );
	if ( ! $id || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	delete_transient( 'iberoape_pago_producto_aviso' );
	printf(
		'<div class="notice notice-info is-dismissible"><p><strong>IberoAPE:</strong> se creó el producto «%1$s» (%4$s). El botón «Realice su pago aquí» lleva directamente a pagarlo. Revisa la moneda y los métodos de pago en <a href="%2$s">WooCommerce → Ajustes</a>. <a href="%3$s">Ver el producto</a></p></div>',
		esc_html( get_the_title( $id ) ),
		esc_url( admin_url( 'admin.php?page=wc-settings' ) ),
		esc_url( get_edit_post_link( $id ) ),
		esc_html( html_entity_decode( wp_strip_all_tags( wc_price( (float) get_post_meta( $id, '_regular_price', true ) ) ) ) )
	);
}
add_action( 'admin_notices', 'iberoape_aviso_producto_pago' );

/**
 * Producto del pago, si está publicado y se puede comprar.
 *
 * @return WC_Product|null
 */
function iberoape_pago_producto() {
	if ( ! iberoape_tienda_activa() ) {
		return null;
	}
	$id      = (int) get_option( 'iberoape_pago_producto' );
	$product = $id ? wc_get_product( $id ) : null;
	if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_purchasable() ) {
		return null;
	}
	return $product;
}

/**
 * Dirección del botón «Realice su pago aquí»: Finalizar compra con el
 * producto ya en el carrito. Vacía si la tienda no está lista.
 *
 * @return string
 */
function iberoape_pago_url() {
	$product = iberoape_pago_producto();
	if ( ! $product ) {
		return '';
	}
	$checkout = wc_get_checkout_url();
	if ( ! $checkout ) {
		return '';
	}
	return add_query_arg( 'add-to-cart', $product->get_id(), $checkout );
}

/**
 * Campo «Nombre del proyecto» en Finalizar compra (pago con bloques).
 * Aparece en el pedido y en los correos de WooCommerce.
 */
function iberoape_campo_proyecto_checkout() {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	woocommerce_register_additional_checkout_field(
		array(
			'id'       => 'iberoape/proyecto',
			'label'    => 'Nombre del proyecto o programa que solicita el aval',
			'location' => 'order',
			'type'     => 'text',
			'required' => true,
		)
	);
}
add_action( 'woocommerce_init', 'iberoape_campo_proyecto_checkout' );

/**
 * Si la aplicación ya está en el carrito (por ejemplo, al pulsar dos veces el
 * botón de pago), no se vuelve a añadir: así no sale el error «no puedes
 * añadir otra unidad» y se va directo a pagar.
 */
function iberoape_evitar_doble_pago() {
	// phpcs:disable WordPress.Security.NonceVerification -- enlace público de añadir al carrito.
	if ( ! iberoape_tienda_activa() || empty( $_REQUEST['add-to-cart'] ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$product = iberoape_pago_producto();
	if ( ! $product || (int) $_REQUEST['add-to-cart'] !== $product->get_id() ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( (int) $item['product_id'] === $product->get_id() ) {
			unset( $_REQUEST['add-to-cart'], $_GET['add-to-cart'], $_POST['add-to-cart'] );
			return;
		}
	}
	// phpcs:enable
}
add_action( 'wp_loaded', 'iberoape_evitar_doble_pago', 19 );

/**
 * Sin el aviso «se ha añadido al carrito» al llegar a Finalizar compra desde
 * el botón de pago: el producto ya se ve en el resumen del pedido.
 *
 * @param string $message  Mensaje.
 * @param array  $products ID => cantidad.
 * @return string
 */
function iberoape_sin_aviso_carrito( $message, $products ) {
	$product = iberoape_pago_producto();
	if ( $product && array_key_exists( $product->get_id(), (array) $products ) ) {
		return '';
	}
	return $message;
}
add_filter( 'wc_add_to_cart_message_html', 'iberoape_sin_aviso_carrito', 10, 2 );
