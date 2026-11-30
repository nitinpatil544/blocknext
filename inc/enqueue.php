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
 * The parent's file is addressed directly: get_stylesheet_uri() would point at
 * a child theme's stylesheet and the parent's rules would never load.
 *
 * @since 1.0.0
 * @return void
 */
function blocknext_enqueue_styles() {
	wp_enqueue_style(
		'blocknext-style',
		BLOCKNEXT_URI . '/style.css',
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
