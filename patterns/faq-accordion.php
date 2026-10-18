<?php
/**
 * Title: FAQ accordion
 * Slug: blocknext/faq-accordion
 * Categories: blocknext-features
 * Keywords: faq, questions, accordion, details, support
 * Description: A centred heading above four expandable questions.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center","fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e( 'Common questions', 'blocknext' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:details {"showContent":true,"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)" open><summary><?php esc_html_e( 'Do I need a plugin to use this theme?', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'No. The theme works on its own. The companion plugin adds custom blocks, and the Pro version adds advanced blocks and starter sites.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php esc_html_e( 'Will my content break if I switch themes?', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'No. All custom blocks live in the plugin rather than the theme, so your content survives a theme change.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php esc_html_e( 'Does it work with page builders?', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Yes. A blank canvas template and a full width template are included, so builders can take over the whole page.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php esc_html_e( 'Is it accessible?', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'The theme targets WCAG 2.1 AA. Focus states are always visible, colour pairs meet contrast requirements, and motion respects the reduced-motion setting.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

</div>
<!-- /wp:group -->
