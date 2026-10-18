<?php
/**
 * Title: Contact details
 * Slug: blocknext/contact-details
 * Categories: blocknext-community, blocknext-cta
 * Keywords: contact, address, email, phone, enquiry, form
 * Description: Contact details beside room for an enquiry form.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column {"width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Get in touch', 'blocknext' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"medium"} -->
			<p class="has-contrast-soft-color has-text-color has-medium-font-size"><?php esc_html_e( 'Tell us what you are building and we will reply within one working day.', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}}} -->
				<p class="has-x-small-font-size" style="margin-bottom:0;font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Email', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
				<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'hello@example.com', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}}} -->
				<p class="has-x-small-font-size" style="margin-bottom:0;font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Studio', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
				<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Replace with your street address, city and postcode.', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-blocknext-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-blocknext-card">
				<!-- wp:heading {"level":3,"fontSize":"medium"} -->
				<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Send a message', 'blocknext' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
				<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Replace this card with the form block from your form plugin. The card styling will wrap whatever you put inside it.', 'blocknext' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
