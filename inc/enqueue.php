<?php
/**
 * Asset loading.
 *
 * @package BlockNext
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end styles.
 *
 * Block themes do not load style.css automatically, so it is enqueued here.
 *
 * @since 1.0.0
 * @return void
 */
function blocknext_enqueue_styles() {
	wp_enqueue_style(
		'blocknext-style',
		get_stylesheet_uri(),
		array(),
		BLOCKNEXT_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'blocknext_enqueue_styles' );

/**
 * Load the same stylesheet inside the editor so the preview matches the front end.
 *
 * @since 1.0.0
 * @return void
 */
function blocknext_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'blocknext_editor_styles' );
