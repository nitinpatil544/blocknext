<?php
/**
 * Title: Statistics band
 * Slug: blocknext/stats-band
 * Categories: blocknext-features
 * Keywords: stats, numbers, metrics, counter
 * Description: Four key numbers on a dark rounded band.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"border":{"radius":"var:custom|radius|x-large"}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:var(--wp--custom--radius--x-large);margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"base","fontSize":"xx-large","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
			<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-xx-large-font-size" style="margin-bottom:0">00</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
			<p class="has-text-align-center has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Your first number', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"base","fontSize":"xx-large","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
			<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-xx-large-font-size" style="margin-bottom:0">00</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
			<p class="has-text-align-center has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Your second number', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"base","fontSize":"xx-large","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
			<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-xx-large-font-size" style="margin-bottom:0">00</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
			<p class="has-text-align-center has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Your third number', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"base","fontSize":"xx-large","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
			<h3 class="wp-block-heading has-text-align-center has-base-color has-text-color has-xx-large-font-size" style="margin-bottom:0">00%</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","fontSize":"x-small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
			<p class="has-text-align-center has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Your fourth number', 'blocknext' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
