<?php
/**
 * Title: Portfolio grid
 * Slug: blocknext/gallery-grid
 * Categories: blocknext-features
 * Keywords: portfolio, gallery, work, projects, grid, case studies
 * Description: Six project tiles with a caption under each.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

$blocknext_projects = array(
	array( __( 'Project name', 'blocknext' ), __( 'Type of work', 'blocknext' ) ),
	array( __( 'Project name', 'blocknext' ), __( 'Type of work', 'blocknext' ) ),
	array( __( 'Project name', 'blocknext' ), __( 'Type of work', 'blocknext' ) ),
	array( __( 'Project name', 'blocknext' ), __( 'Type of work', 'blocknext' ) ),
	array( __( 'Project name', 'blocknext' ), __( 'Type of work', 'blocknext' ) ),
	array( __( 'Project name', 'blocknext' ), __( 'Type of work', 'blocknext' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Selected work', 'blocknext' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group alignwide">
<?php foreach ( $blocknext_projects as $blocknext_project ) : ?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"blocknext-media-frame is-wide","style":{"border":{"radius":"var:custom|radius|large"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"gradient":"surface-soft","layout":{"type":"constrained"}} -->
			<div class="wp-block-group blocknext-media-frame is-wide has-surface-soft-gradient-background has-background" style="border-radius:var(--wp--custom--radius--large);margin-bottom:var(--wp--preset--spacing--30)"></div>
			<!-- /wp:group -->
			<!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
			<h3 class="wp-block-heading has-medium-font-size" style="margin-bottom:0"><?php echo esc_html( $blocknext_project[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
			<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php echo esc_html( $blocknext_project[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
