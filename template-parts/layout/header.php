<?php
/**
 * Template part for displaying the header
 *
 * @package Infinity
 */
?>

<header class="site-header" role="banner">
	<div class="site-header__container">
		<div class="site-header__logo">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo-link" rel="home">
					<span class="site-header__logo-text"><?php bloginfo( 'name' ); ?></span>
				</a>
				<?php
			}
			?>
		</div>

		<nav class="site-header__navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'infinity' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'site-header__menu',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<button
			class="site-header__mobile-toggle"
			aria-label="<?php esc_attr_e( 'Toggle Mobile Menu', 'infinity' ); ?>"
			aria-expanded="false"
			aria-controls="mobile-menu"
		>
			<span class="site-header__mobile-toggle-icon"></span>
			<span class="site-header__mobile-toggle-icon"></span>
			<span class="site-header__mobile-toggle-icon"></span>
		</button>
	</div>
</header>
