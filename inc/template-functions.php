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
 * Estimated reading time for the current post.
 *
 * @since 1.0.0
 * @param int|WP_Post|null $post Optional post to measure.
 * @return int Reading time in minutes, minimum 1.
 */
function blocknext_reading_time( $post = null ) {
	$post = get_post( $post );

	if ( ! $post instanceof WP_Post ) {
		return 1;
	}

	/*
	 * preg_match_all() with \p{L} counts words in every script.
	 * str_word_count() only sees ASCII, so Hindi, Japanese, Chinese, Arabic,
	 * Thai and Russian posts would all report zero words.
	 */
	$text    = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$words   = (int) preg_match_all( '/[\p{L}\p{N}]+/u', $text );
	$minutes = (int) ceil( $words / 200 );

	return max( 1, $minutes );
}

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
