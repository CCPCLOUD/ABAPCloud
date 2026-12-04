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

	<!-- wp:columns {"className":"cipe-members","style":{"spacing":{"margin":{"top":"64px"},"blockGap":{"left":"36px","top":"36px"}}}} -->
	<div class="wp-block-columns cipe-members" style="margin-top:64px">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-member">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cipe-member-photo"} -->
				<figure class="wp-block-image size-full cipe-member-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/miembro.svg' ) ); ?>" alt=""/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"className":"cipe-member-info","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group cipe-member-info">
					<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size" style="font-weight:700">[Nombre por confirmar]</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"align":"center","fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size">[Especialidad]</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"align":"center","fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size">[Trayectoria académica]</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-member">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cipe-member-photo"} -->
				<figure class="wp-block-image size-full cipe-member-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/miembro.svg' ) ); ?>" alt=""/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"className":"cipe-member-info","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group cipe-member-info">
					<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size" style="font-weight:700">[Nombre por confirmar]</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"align":"center","fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size">[Especialidad]</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"align":"center","fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size">[Trayectoria académica]</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"cipe-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group cipe-member">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cipe-member-photo"} -->
				<figure class="wp-block-image size-full cipe-member-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/miembro.svg' ) ); ?>" alt=""/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"className":"cipe-member-info","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group cipe-member-info">
					<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size" style="font-weight:700">[Nombre por confirmar]</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"align":"center","fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size">[Especialidad]</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"align":"center","fontSize":"medium-large"} -->
					<p class="has-text-align-center has-medium-large-font-size">[Trayectoria académica]</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
