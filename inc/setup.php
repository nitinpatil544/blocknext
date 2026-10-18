<?php
/**
 * Theme setup.
 *
 * @package BlockNext
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports.
 *
 * Block themes get many features automatically, so this list is
 * deliberately short. Menus, widgets and the Customizer are not
 * registered — the Site Editor replaces all three.
 *
 * @since 1.0.0
 * @return void
 */
function blocknext_setup() {

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Core block styles and the theme's editor styles.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );

	// Layout.
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	// Media.
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Valid HTML5 markup for core output.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// Feeds and the design tools panel (border, spacing, typography).
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'appearance-tools' );

	/*
	 * WooCommerce.
	 *
	 * Declaring support clears the "theme untested" notice in
	 * WooCommerce > Status. The three gallery supports only affect the classic
	 * product gallery, which stores that have not adopted the Product Gallery
	 * block still use.
	 */
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	/*
	 * No load_theme_textdomain() call.
	 *
	 * Since WordPress 4.6 translations for .org-hosted themes load automatically,
	 * and since 6.7 loading a textdomain before `init` raises a
	 * _load_textdomain_just_in_time notice. The Text Domain header in style.css
	 * is all WordPress needs.
	 */
}
add_action( 'after_setup_theme', 'blocknext_setup' );

/**
 * Register the block template part areas used by the theme.
 *
 * @since 1.0.0
 * @param array $areas Existing template part areas.
 * @return array
 */
function blocknext_template_part_areas( array $areas ) {
	$areas[] = array(
		'area'        => 'sidebar',
		'area_tag'    => 'aside',
		'label'       => __( 'Sidebar', 'blocknext' ),
		'description' => __( 'Complementary content shown alongside the main column.', 'blocknext' ),
		'icon'        => 'sidebar',
	);

	return $areas;
}
add_filter( 'default_wp_template_part_areas', 'blocknext_template_part_areas' );
