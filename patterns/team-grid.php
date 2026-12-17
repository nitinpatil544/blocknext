<?php
/**
 * Title: Team grid
 * Slug: blocknext/team-grid
 * Categories: blocknext-community, blocknext-features
 * Keywords: team, people, staff, about, profiles
 * Description: Four team members with a portrait placeholder, name and role.
 * Viewport Width: 1400
 *
 * @package BlockNext
 */

$blocknext_team = array(
	array( __( 'Team member name', 'blocknext' ), __( 'Job title', 'blocknext' ) ),
	array( __( 'Team member name', 'blocknext' ), __( 'Job title', 'blocknext' ) ),
	array( __( 'Team member name', 'blocknext' ), __( 'Job title', 'blocknext' ) ),
	array( __( 'Team member name', 'blocknext' ), __( 'Job title', 'blocknext' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--60)"><?php esc_html_e( 'Meet the team', 'blocknext' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">
<?php foreach ( $blocknext_team as $blocknext_member ) : ?>
		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"blocknext-media-frame is-square","style":{"border":{"radius":"var:custom|radius|large"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"gradient":"surface-soft","layout":{"type":"constrained"}} -->
			<div class="wp-block-group blocknext-media-frame is-square has-surface-soft-gradient-background has-background" style="border-radius:var(--wp--custom--radius--large);margin-bottom:var(--wp--preset--spacing--30)"></div>
			<!-- /wp:group -->
			<!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
			<h3 class="wp-block-heading has-medium-font-size" style="margin-bottom:0"><?php echo esc_html( $blocknext_member[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-soft","fontSize":"small"} -->
			<p class="has-contrast-soft-color has-text-color has-small-font-size"><?php echo esc_html( $blocknext_member[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
