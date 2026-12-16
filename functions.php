<?php
/**
 * BlockNext theme bootstrap.
 *
 * Loads the theme modules. All feature code lives in inc/ so this file
 * stays readable as the theme grows.
 *
 * @package BlockNext
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/*
 * Theme constants.
 *
 * The version is read from the stylesheet header rather than typed here. A
 * literal drifts the moment style.css is bumped and nothing reports it: the
 * constant feeds the ?ver= on the enqueued stylesheet, so a stale value leaves
 * every returning visitor on the cached CSS from the previous release.
 *
 * wp_get_theme( get_template() ) names the parent explicitly. A bare
 * wp_get_theme() returns the active child theme, whose version is unrelated.
 */
define( 'BLOCKNEXT_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'BLOCKNEXT_DIR', get_template_directory() );
define( 'BLOCKNEXT_URI', get_template_directory_uri() );

/**
 * Load theme modules.
 */
require_once BLOCKNEXT_DIR . '/inc/setup.php';
require_once BLOCKNEXT_DIR . '/inc/enqueue.php';
require_once BLOCKNEXT_DIR . '/inc/block-styles.php';
require_once BLOCKNEXT_DIR . '/inc/patterns.php';
require_once BLOCKNEXT_DIR . '/inc/template-functions.php';
require_once BLOCKNEXT_DIR . '/inc/bbpress.php';
