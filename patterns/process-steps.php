<?php
/**
 * Title: Process steps
 * Slug: blocknext/process-steps
 * Categories: blocknext-features
 * Keywords: process, steps, how it works, timeline, onboarding
 * Description: Three numbered steps describing how something works.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

$blocknext_steps = array(
	array( '01', __( 'Choose a style', 'blocknext' ), __( 'Pick a variation and the whole site follows it. Nothing is hardcoded, so you can change your mind later.', 'blocknext' ) ),
	array( '02', __( 'Build with patterns', 'blocknext' ), __( 'Drop in a hero, a pricing table, a team grid. Edit the text and the layout holds.', 'blocknext' ) ),
	array( '03', __( 'Publish and adjust', 'blocknext' ), __( 'Change spacing, colour and type in the Site Editor. No code, no child theme.', 'blocknext' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--60)"><?php esc_html_e( 'How it works', 'blocknext' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
<?php foreach ( $blocknext_steps as $blocknext_step ) : ?>
		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"xx-large","style":{"typography":{"fontWeight":"700","letterSpacing":"-0.03em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
			<p class="has-primary-color has-text-color has-xx-large-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:700;letter-spacing:-0.03em"><?php echo esc_html( $blocknext_step[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:separator {"className":"is-style-blocknext-dotted","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}}} -->
			<hr class="wp-block-separator has-alpha-channel-opacity is-style-blocknext-dotted" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30)"/>
			<!-- /wp:separator -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $blocknext_step[1] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
			<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php echo esc_html( $blocknext_step[2] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
