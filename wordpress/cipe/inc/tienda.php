<?php
/**
 * Ajustes del tema para WooCommerce (versión 0.8.2).
 *
 * La tienda solo cobra la aplicación del aval, así que no hacen falta el
 * icono de «Mi cuenta» ni el mini carrito que WooCommerce añade solo a la
 * cabecera: se quitan para que el menú no se descoloque.
 *
 * @package cipe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Quita los bloques que WooCommerce engancha automáticamente en la cabecera.
 *
 * @param string[] $hooked Bloques enganchados.
 * @return string[]
 */
function cipe_sin_bloques_tienda_en_cabecera( $hooked ) {
	return array_values( array_diff( (array) $hooked, array( 'woocommerce/customer-account', 'woocommerce/mini-cart' ) ) );
}
add_filter( 'hooked_block_types', 'cipe_sin_bloques_tienda_en_cabecera', 20 );
