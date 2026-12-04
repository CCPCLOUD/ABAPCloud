<?php
/**
 * Title: Página – Contacto
 * Slug: cipe/page-contacto
 * Categories: cipe
 * Block Types: core/post-content
 * Post Types: page
 * Inserter: no
 * Description: Formulario de contacto y correo institucional (requiere el plugin IberoAPE).
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"8px","bottom":"80px"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:8px;padding-bottom:80px">
	<!-- wp:heading {"level":1,"fontSize":"title-medium"} -->
	<h1 class="wp-block-heading has-title-medium-font-size">Conversemos sobre tu proyecto</h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"cipe-lead","style":{"spacing":{"margin":{"top":"7px"}}},"fontSize":"x-large"} -->
	<p class="cipe-lead has-x-large-font-size" style="margin-top:7px">Te orientamos sobre la solicitud de evaluación y la consulta de <br>proyectos registrados.</p>
	<!-- /wp:paragraph -->

	<!-- wp:iberoape/formulario-contacto {"style":{"spacing":{"margin":{"top":"41px"}}}} /-->

	<!-- wp:group {"className":"cipe-contact-line","style":{"spacing":{"margin":{"top":"23px"},"blockGap":"38px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group cipe-contact-line" style="margin-top:23px">
		<!-- wp:image {"width":"38px","height":"30px","sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/correo.svg' ) ); ?>" alt="" style="width:38px;height:30px"/></figure>
		<!-- /wp:image -->
		<!-- wp:paragraph {"fontSize":"medium-large"} -->
		<p class="has-medium-large-font-size">[Correo institucional por confirmar]</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
