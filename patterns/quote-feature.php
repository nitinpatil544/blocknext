<?php
/**
 * Title: Feature quote
 * Slug: blocknext/quote-feature
 * Categories: blocknext-social
 * Keywords: quote, pullquote, testimonial, statement, editorial
 * Description: A single large quote on a full width band.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base-alt","layout":{"type":"constrained","contentSize":"780px"}} -->
<div class="wp-block-group alignfull has-base-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:quote {"className":"is-style-blocknext-editorial"} -->
	<blockquote class="wp-block-quote is-style-blocknext-editorial">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'We rebuilt the whole site in a weekend and the client picked a different colour scheme on the Monday. Nothing broke, because nothing was hardcoded.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
		<cite><?php esc_html_e( 'Marcus Reed, agency owner', 'blocknext' ); ?></cite>
	</blockquote>
	<!-- /wp:quote -->
</div>
<!-- /wp:group -->
