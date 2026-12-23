<?php
/**
 * Title: Página – Solicitar aval
 * Slug: cipe/page-solicitar-aval
 * Categories: cipe
 * Block Types: core/post-content
 * Post Types: page
 * Inserter: no
 * Description: Pasos del proceso y formulario de solicitud de evaluación (requiere el plugin IberoAPE).
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"8px","bottom":"80px"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:8px;padding-bottom:80px">
	<!-- wp:heading {"level":1,"fontSize":"title-medium"} -->
	<h1 class="wp-block-heading has-title-medium-font-size">Comparte el proyecto que estás construyendo</h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"cipe-lead","style":{"spacing":{"margin":{"top":"7px"}}},"fontSize":"x-large"} -->
	<p class="cipe-lead has-x-large-font-size" style="margin-top:7px">Si tu propuesta integra las artes en procesos educativos, sociales o de <br>desarrollo humano, puedes solicitar su evaluación.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"className":"cipe-process","style":{"spacing":{"margin":{"top":"30px"},"blockGap":{"left":"0","top":"24px"}}}} -->
	<div class="wp-block-columns cipe-process" style="margin-top:30px">
		<!-- wp:column {"style":{"spacing":{"blockGap":"10px"}}} -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-process-number","backgroundColor":"primary","textColor":"base","layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-process-number has-base-color has-primary-background-color has-text-color has-background">
				<!-- wp:paragraph {"fontSize":"x-large"} -->
				<p class="has-x-large-font-size">1</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"align":"center","textColor":"primary","fontSize":"large"} -->
			<p class="has-text-align-center has-primary-color has-text-color has-large-font-size">Solicitud</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"style":{"spacing":{"blockGap":"10px"}}} -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-process-number is-outline","layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-process-number is-outline">
				<!-- wp:paragraph {"fontSize":"x-large"} -->
				<p class="has-x-large-font-size">2</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
			<p class="has-text-align-center has-large-font-size">Documentación</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"style":{"spacing":{"blockGap":"10px"}}} -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-process-number is-outline","layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-process-number is-outline">
				<!-- wp:paragraph {"fontSize":"x-large"} -->
				<p class="has-x-large-font-size">3</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
			<p class="has-text-align-center has-large-font-size">Evaluación</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"style":{"spacing":{"blockGap":"10px"}}} -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-process-number is-outline","layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-process-number is-outline">
				<!-- wp:paragraph {"fontSize":"x-large"} -->
				<p class="has-x-large-font-size">4</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
			<p class="has-text-align-center has-large-font-size">Dictamen</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<?php echo cipe_aval_before_markup(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:iberoape/formulario-solicitud {"style":{"spacing":{"margin":{"top":"23px"}}}} /-->

	<?php echo cipe_aval_after_markup(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
