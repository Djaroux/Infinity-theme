<?php
/**
 * Template part for displaying the sidebar
 *
 * @package Infinity
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside class="site-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'infinity' ); ?>">
	<div class="site-sidebar__container">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div>
</aside>
