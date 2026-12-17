<?php
/**
 * Small template helpers.
 *
 * @package BlockNext
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add helpful classes to the body element.
 *
 * @since 1.0.0
 * @param array $classes Existing body classes.
 * @return array
 */
function blocknext_body_classes( array $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'blocknext-archive-view';
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$classes[] = 'blocknext-has-featured-image';
	}

	return $classes;
}
add_filter( 'body_class', 'blocknext_body_classes' );

/**
 * Render the comment form's reply title as an h2.
 *
 * WordPress defaults to an h3, which skips a level on a post page: the post
 * title is the h1, the comments title is an h2, and the reply title would jump
 * to h3 with no h2 between them on posts that have no comments yet.
 *
 * @since 1.0.1
 * @param array $defaults Comment form defaults.
 * @return array
 */
function blocknext_comment_form_defaults( array $defaults ) {
	$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title">';
	$defaults['title_reply_after']  = '</h2>';

	return $defaults;
}
add_filter( 'comment_form_defaults', 'blocknext_comment_form_defaults' );
