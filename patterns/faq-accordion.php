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
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)" open><summary><?php esc_html_e( 'Your first question', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Answer in a few plain sentences. Start with the answer, then add the detail.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php esc_html_e( 'Your second question', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Think of the question visitors ask you most often, and answer it here.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php esc_html_e( 'Your third question', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Keep answers short. Link to a page with more detail if the topic is long.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|outline","style":"solid","width":"1px"}}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php esc_html_e( 'Your fourth question', 'blocknext' ); ?></summary>
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Delete any question you do not need. Four is plenty.', 'blocknext' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

</div>
<!-- /wp:group -->
