<?php
/**
 * Custom block styles.
 *
 * These are presentation variations on core blocks, which is exactly what
 * belongs in a theme. Anything that adds new functionality belongs in a plugin.
 *
 * Card, Surface, Rounded and Editorial are styled entirely in theme.json under
 * styles.blocks.<block>.variations, so they inherit every preset and adapt to
 * each style variation automatically.
 *
 * Dotted and Checklist need CSS that theme.json cannot express (border-style on
 * a separator, and a generated list marker). Those two ship an inline_style,
 * written only with preset custom properties and loaded solely on pages where
 * the block appears.
 *
 * @package BlockNext
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register block style variations.
 *
 * @since 1.0.0
 * @return void
 */
function blocknext_register_block_styles() {

	register_block_style(
		'core/group',
		array(
			'name'  => 'blocknext-card',
			'label' => __( 'Card', 'blocknext' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'blocknext-surface',
			'label' => __( 'Surface', 'blocknext' ),
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'  => 'blocknext-rounded',
			'label' => __( 'Rounded', 'blocknext' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'blocknext-editorial',
			'label' => __( 'Editorial', 'blocknext' ),
		)
	);

	register_block_style(
		'core/separator',
		array(
			'name'         => 'blocknext-dotted',
			'label'        => __( 'Dotted', 'blocknext' ),
			'inline_style' => '.wp-block-separator.is-style-blocknext-dotted{'
				. 'background:none;'
				. 'border:0;'
				. 'border-block-start:2px dotted currentColor;'
				. 'height:0;'
				. '}',
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'         => 'blocknext-checklist',
			'label'        => __( 'Checklist', 'blocknext' ),
			'inline_style' => '.wp-block-list.is-style-blocknext-checklist{'
				. 'list-style:none;'
				. 'padding-inline-start:0;'
				. '}'
				. '.wp-block-list.is-style-blocknext-checklist li{'
				. 'position:relative;'
				. 'padding-inline-start:1.75em;'
				. '}'
				// Drawn from two borders rather than a character, so screen
				// readers announce nothing and no icon font is needed.
				. '.wp-block-list.is-style-blocknext-checklist li::before{'
				. 'content:"";'
				. 'position:absolute;'
				. 'inset-inline-start:0.15em;'
				. 'inset-block-start:0.4em;'
				. 'width:0.7em;'
				. 'height:0.35em;'
				. 'border-left:2px solid var(--wp--preset--color--primary);'
				. 'border-bottom:2px solid var(--wp--preset--color--primary);'
				. 'transform:rotate(-45deg);'
				. '}',
		)
	);
}
add_action( 'init', 'blocknext_register_block_styles' );
