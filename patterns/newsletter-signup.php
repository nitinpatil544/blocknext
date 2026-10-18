<?php
/**
 * Title: Newsletter signup
 * Slug: blocknext/newsletter-signup
 * Categories: blocknext-cta, blocknext-shop
 * Keywords: newsletter, subscribe, email, signup, mailing list
 * Description: A centred heading, a short line of text and room for a signup form.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|radius|x-large"}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group alignwide has-surface-background-color has-background" style="border-radius:var(--wp--custom--radius--x-large);margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'One email a month', 'blocknext' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"contrast-soft","fontSize":"medium"} -->
	<p class="has-text-align-center has-contrast-soft-color has-text-color has-medium-font-size"><?php esc_html_e( 'New patterns, release notes and the occasional build tip. No noise, and you can leave whenever you like.', 'blocknext' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"align":"center","textColor":"contrast-soft","fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<p class="has-text-align-center has-contrast-soft-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Replace this line with the signup form from your newsletter plugin.', 'blocknext' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
