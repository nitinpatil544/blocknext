<?php
/**
 * Title: About split
 * Slug: blocknext/about-split
 * Categories: blocknext-features, blocknext-community
 * Keywords: about, story, introduction, media, split
 * Description: A story told beside a tall media placeholder.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:group {"className":"blocknext-media-frame","style":{"border":{"radius":"var:custom|radius|x-large"}},"gradient":"surface-soft","layout":{"type":"constrained"}} -->
			<div class="wp-block-group blocknext-media-frame has-surface-soft-gradient-background has-background" style="border-radius:var(--wp--custom--radius--x-large)"></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"}}} -->
			<p class="has-primary-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'About us', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'We started with one stubborn problem', 'blocknext' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php esc_html_e( 'Open with the problem you kept running into, not with your founding date. A visitor decides whether to keep reading in the first sentence.', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
			<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php esc_html_e( 'Then say what you built, who it is for, and what has changed since. Two short paragraphs beat one long one.', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
