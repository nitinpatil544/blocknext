<?php
/**
 * Title: 404 content
 * Slug: blocknext/404-content
 * Categories: blocknext-pages
 * Inserter: no
 * Description: The body of the "page not found" template.
 *
 * Rendered as a PHP pattern rather than written inline in templates/404.html
 * for two reasons: home_url() resolves correctly on subdirectory installs,
 * where a hardcoded "/" would leave the site, and the strings are translatable,
 * which text inside an .html template can never be.
 *
 * @package BlockNext
 */

?>
<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">

	<!-- wp:paragraph {"align":"center","textColor":"contrast-soft","fontSize":"display","style":{"typography":{"letterSpacing":"-0.05em","fontWeight":"700"},"spacing":{"margin":{"bottom":"0"}}}} -->
	<p class="has-text-align-center has-contrast-soft-color has-text-color has-display-font-size" style="margin-bottom:0;font-weight:700;letter-spacing:-0.05em">404</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"x-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'That page has moved on', 'blocknext' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
	<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'The page you were looking for does not exist. Try a search, or start again from the homepage.', 'blocknext' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'blocknext' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search this site…', 'blocknext' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'blocknext' ); ?>"} /-->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'blocknext' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</main>
<!-- /wp:group -->
