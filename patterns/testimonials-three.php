<?php
/**
 * Title: Three testimonials
 * Slug: blocknext/testimonials-three
 * Categories: blocknext-social, testimonials
 * Keywords: testimonial, review, quote, social proof
 * Description: Three customer quotes in bordered cards.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center","fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Trusted by builders', 'blocknext' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|radius|large","color":"var:preset|color|outline","style":"solid","width":"1px"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--outline);border-style:solid;border-width:1px;border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:paragraph {"fontSize":"medium","style":{"typography":{"fontFamily":"var:preset|font-family|serif"},"color":{"text":"var:preset|color|contrast"}}} -->
				<p class="has-text-color has-medium-font-size" style="color:var(--wp--preset--color--contrast);font-family:var(--wp--preset--font-family--serif)"><?php esc_html_e( '"The first block theme where the checkout actually looked designed out of the box."', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"x-small","style":{"typography":{"fontWeight":"700"},"color":{"text":"var:preset|color|contrast"}}} -->
				<p class="has-text-color has-x-small-font-size" style="color:var(--wp--preset--color--contrast);font-weight:700"><?php esc_html_e( 'Priya Sharma — Freelance developer', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|radius|large","color":"var:preset|color|outline","style":"solid","width":"1px"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--outline);border-style:solid;border-width:1px;border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:paragraph {"fontSize":"medium","style":{"typography":{"fontFamily":"var:preset|font-family|serif"},"color":{"text":"var:preset|color|contrast"}}} -->
				<p class="has-text-color has-medium-font-size" style="color:var(--wp--preset--color--contrast);font-family:var(--wp--preset--font-family--serif)"><?php esc_html_e( '"Eight style variations meant I shipped three client sites from one theme."', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"x-small","style":{"typography":{"fontWeight":"700"},"color":{"text":"var:preset|color|contrast"}}} -->
				<p class="has-text-color has-x-small-font-size" style="color:var(--wp--preset--color--contrast);font-weight:700"><?php esc_html_e( 'Marcus Reed — Agency owner', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|radius|large","color":"var:preset|color|outline","style":"solid","width":"1px"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--outline);border-style:solid;border-width:1px;border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:paragraph {"fontSize":"medium","style":{"typography":{"fontFamily":"var:preset|font-family|serif"},"color":{"text":"var:preset|color|contrast"}}} -->
				<p class="has-text-color has-medium-font-size" style="color:var(--wp--preset--color--contrast);font-family:var(--wp--preset--font-family--serif)"><?php esc_html_e( '"The member directory finally looks like part of the site, not bolted on."', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"x-small","style":{"typography":{"fontWeight":"700"},"color":{"text":"var:preset|color|contrast"}}} -->
				<p class="has-text-color has-x-small-font-size" style="color:var(--wp--preset--color--contrast);font-weight:700"><?php esc_html_e( 'Elena Kovac — Community manager', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
