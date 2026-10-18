<?php
/**
 * Pattern categories.
 *
 * The patterns themselves are auto-registered by WordPress from /patterns.
 * This file only declares the categories they are grouped under.
 *
 * @package BlockNext
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register BlockNext pattern categories.
 *
 * @since 1.0.0
 * @return void
 */
function blocknext_register_pattern_categories() {

	$categories = array(
		'blocknext-hero'      => __( 'BlockNext: Hero', 'blocknext' ),
		'blocknext-features'  => __( 'BlockNext: Features', 'blocknext' ),
		'blocknext-social'    => __( 'BlockNext: Social proof', 'blocknext' ),
		'blocknext-cta'       => __( 'BlockNext: Call to action', 'blocknext' ),
		'blocknext-shop'      => __( 'BlockNext: Shop', 'blocknext' ),
		'blocknext-community' => __( 'BlockNext: Community', 'blocknext' ),
		'blocknext-pages'     => __( 'BlockNext: Full pages', 'blocknext' ),
	);

	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category( $slug, array( 'label' => $label ) );
	}
}
add_action( 'init', 'blocknext_register_pattern_categories' );
