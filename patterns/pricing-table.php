<?php
/**
 * Title: Pricing table
 * Slug: blocknext/pricing-table
 * Categories: blocknext-shop, blocknext-features
 * Keywords: pricing, plans, tiers, subscription, compare
 * Description: Three pricing tiers with the middle plan highlighted.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"align":"center","textColor":"primary","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"}}} -->
		<p class="has-text-align-center has-primary-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Pricing', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Pick the plan that fits', 'blocknext' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-blocknext-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-blocknext-card">
				<!-- wp:heading {"level":3,"fontSize":"medium"} -->
				<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Starter', 'blocknext' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"xx-large","style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"},"spacing":{"margin":{"bottom":"0"}}}} -->
				<p class="has-xx-large-font-size" style="margin-bottom:0;font-weight:700;letter-spacing:-0.02em"><?php esc_html_e( 'Free', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
				<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Everything you need to publish your first site.', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-blocknext-checklist","fontSize":"small"} -->
				<ul class="wp-block-list is-style-blocknext-checklist has-small-font-size">
					<!-- wp:list-item --><li><?php esc_html_e( 'All block patterns', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Every style variation', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Community support', 'blocknext' ); ?></li><!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
				<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
					<!-- wp:button {"className":"is-style-outline","width":100} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get started', 'blocknext' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-blocknext-surface","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-blocknext-surface">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}}} -->
				<p class="has-primary-color has-text-color has-x-small-font-size" style="margin-bottom:0;font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Most popular', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"medium"} -->
				<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Professional', 'blocknext' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"xx-large","style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"},"spacing":{"margin":{"bottom":"0"}}}} -->
				<p class="has-xx-large-font-size" style="margin-bottom:0;font-weight:700;letter-spacing:-0.02em"><?php esc_html_e( '$49', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
				<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'For freelancers shipping client sites every month.', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-blocknext-checklist","fontSize":"small"} -->
				<ul class="wp-block-list is-style-blocknext-checklist has-small-font-size">
					<!-- wp:list-item --><li><?php esc_html_e( 'Everything in Starter', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Advanced blocks', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Starter site library', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Priority email support', 'blocknext' ); ?></li><!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
				<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
					<!-- wp:button {"width":100} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Choose Professional', 'blocknext' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-blocknext-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-blocknext-card">
				<!-- wp:heading {"level":3,"fontSize":"medium"} -->
				<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Agency', 'blocknext' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"xx-large","style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"},"spacing":{"margin":{"bottom":"0"}}}} -->
				<p class="has-xx-large-font-size" style="margin-bottom:0;font-weight:700;letter-spacing:-0.02em"><?php esc_html_e( '$149', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
				<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Unlimited sites and a licence your whole team can use.', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-blocknext-checklist","fontSize":"small"} -->
				<ul class="wp-block-list is-style-blocknext-checklist has-small-font-size">
					<!-- wp:list-item --><li><?php esc_html_e( 'Everything in Professional', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Unlimited sites', 'blocknext' ); ?></li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php esc_html_e( 'Team licence', 'blocknext' ); ?></li><!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
				<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
					<!-- wp:button {"className":"is-style-outline","width":100} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Talk to us', 'blocknext' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
