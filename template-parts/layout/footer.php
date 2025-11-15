<?php
/**
 * Template part for displaying the footer
 *
 * @package Infinity
 */
?>

<footer class="site-footer" role="contentinfo">
	<div class="site-footer__container">
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__navigation" role="navigation" aria-label="<?php esc_attr_e( 'Footer Navigation', 'infinity' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'site-footer__menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="site-footer__info">
			<p class="site-footer__copyright">
				<?php
				printf(
					/* translators: 1: Copyright symbol, 2: Current year, 3: Site name */
					esc_html__( '%1$s %2$s %3$s. All rights reserved.', 'infinity' ),
					'&copy;',
					esc_html( date_i18n( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>

			<p class="site-footer__credits">
				<?php
				printf(
					/* translators: 1: Theme name, 2: Theme author */
					esc_html__( 'Theme: %1$s by %2$s', 'infinity' ),
					'Infinity',
					'<a href="' . esc_url( 'https://infinity-studio.com' ) . '" rel="designer">Infinity Studio</a>'
				);
				?>
			</p>
		</div>
	</div>
</footer>
