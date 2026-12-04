<?php
/**
 * Title: Página – Cuerpo colegiado
 * Slug: cipe/page-cuerpo-colegiado
 * Categories: cipe
 * Block Types: core/post-content
 * Post Types: page
 * Inserter: no
 * Description: Presentación del cuerpo colegiado y fichas de sus integrantes.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"8px","bottom":"80px"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:8px;padding-bottom:80px">
	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading">Una mirada plural para <br>evaluar cada proyecto</h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"cipe-lead","style":{"spacing":{"margin":{"top":"22px"}}},"fontSize":"x-large"} -->
	<p class="cipe-lead has-x-large-font-size" style="margin-top:22px">La evaluación reúne conocimientos de las artes, la psicología y la educación, <br>con atención al contexto y al valor social de cada propuesta.</p>
	<!-- /wp:paragraph -->

	<?php echo cipe_director_markup( get_theme_file_uri( 'assets/images/ariadna-arias.jpg' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<?php echo cipe_ambassadors_markup(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
