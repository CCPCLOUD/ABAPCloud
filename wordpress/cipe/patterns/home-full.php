<?php
/**
 * Title: Inicio – Página completa
 * Slug: cipe/home-full
 * Categories: cipe, featured
 * Block Types: core/post-content
 * Post Types: page
 * Description: Toda la web en una sola página: portada, pasos, buscador, Quiénes somos, Cuerpo colegiado, Solicitar aval, Consultar registro y Contacto.
 */

echo cipe_fix_internal_links( cipe_pattern_file_content( 'home-hero' ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput
echo cipe_pattern_file_content( 'home-steps' ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput
echo cipe_pattern_file_content( 'home-search' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo cipe_onepage_sections_content( false ); // phpcs:ignore WordPress.Security.EscapeOutput
