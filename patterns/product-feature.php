<?php
/**
 * Title: Product feature row
 * Slug: blocknext/product-feature
 * Categories: blocknext-shop, blocknext-features
 * Keywords: product, feature, detail, shop, highlight
 * Description: A product or feature described beside a media placeholder.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"blocknext-media-frame is-square","style":{"border":{"radius":"var:custom|radius|x-large"}},"gradient":"primary-fade","layout":{"type":"constrained"}} -->
			<div class="wp-block-group blocknext-media-frame is-square has-primary-fade-gradient-background has-background" style="border-radius:var(--wp--custom--radius--x-large)"></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"}}} -->
			<p class="has-primary-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'New this season', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Built to be kept, not replaced', 'blocknext' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"medium"} -->
			<p class="has-contrast-soft-color has-text-color has-medium-font-size"><?php esc_html_e( 'Describe the product in a sentence or two. Say what it is made of, who it is for, and the one thing that makes a visitor choose it over the alternative.', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"className":"is-style-blocknext-checklist","fontSize":"small"} -->
			<ul class="wp-block-list is-style-blocknext-checklist has-small-font-size">
				<!-- wp:list-item --><li><?php esc_html_e( 'Free delivery over a set amount', 'blocknext' ); ?></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><?php esc_html_e( 'Thirty day returns, no questions', 'blocknext' ); ?></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><?php esc_html_e( 'Two year guarantee', 'blocknext' ); ?></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Shop the range', 'blocknext' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
