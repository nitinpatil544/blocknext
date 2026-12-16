<?php
/**
 * Integration with bbPress.
 *
 * Styling only. bbPress keeps its own templates, hooks and behaviour; the
 * theme adds one stylesheet after bbPress's own and one block template.
 * Nothing here runs unless the bbPress plugin is active, so the theme works
 * exactly as before without it.
 *
 * @package BlockNext
 * @since   1.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether bbPress is active.
 *
 * @since 1.0.1
 * @return bool
 */
function blocknext_bbpress_is_active() {
	return function_exists( 'bbpress' );
}

/**
 * Decide whether the current request needs the bbPress stylesheet.
 *
 * The bbPress plugin prints its stylesheet on every front-end page. The theme
 * does not follow that: it loads only on bbPress screens and on singular
 * content that holds a bbPress shortcode (for example [bbp-forum-index] or
 * [bbp-login]). Widgets in a sidebar can be covered with the
 * blocknext_bbpress_load_styles filter.
 *
 * @since 1.0.1
 * @return bool
 */
function blocknext_bbpress_should_load_styles() {

	$load = false;

	if ( function_exists( 'is_bbpress' ) && is_bbpress() ) {
		$load = true;
	}

	if ( ! $load && is_singular() ) {
		$post = get_post();

		if ( $post instanceof WP_Post && false !== strpos( $post->post_content, '[bbp-' ) ) {
			$load = true;
		}
	}

	/**
	 * Filters whether the BlockNext bbPress stylesheet loads on this request.
	 *
	 * @since 1.0.1
	 *
	 * @param bool $load True to load the stylesheet.
	 */
	return (bool) apply_filters( 'blocknext_bbpress_load_styles', $load );
}

/**
 * Enqueue the bbPress stylesheet.
 *
 * It depends on the bbPress stylesheet when that is registered, so the
 * theme's rules always come after it and can refine it without !important.
 *
 * @since 1.0.1
 * @return void
 */
function blocknext_bbpress_enqueue_styles() {

	if ( ! blocknext_bbpress_is_active() || ! blocknext_bbpress_should_load_styles() ) {
		return;
	}

	$deps = array( 'blocknext-style' );

	if ( wp_style_is( 'bbp-default', 'registered' ) ) {
		$deps[] = 'bbp-default';
	}

	wp_enqueue_style(
		'blocknext-bbpress',
		BLOCKNEXT_URI . '/assets/css/bbpress.css',
		$deps,
		BLOCKNEXT_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'blocknext_bbpress_enqueue_styles', 20 );
