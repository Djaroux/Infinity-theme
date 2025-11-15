<?php
/**
 * Template part for displaying primary menu
 *
 * @package Infinity
 */
?>

<nav class="primary-menu" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'infinity' ); ?>">
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location'  => 'primary',
				'menu_class'      => 'primary-menu__list',
				'container'       => false,
				'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				'fallback_cb'     => false,
				'depth'           => 2,
				'walker'          => new class extends Walker_Nav_Menu {
					/**
					 * Start element output
					 */
					function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
						$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

						$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
						$classes[] = 'primary-menu__item';

						if ( $args->walker->has_children ) {
							$classes[] = 'primary-menu__item--has-children';
						}

						if ( in_array( 'current-menu-item', $classes ) ) {
							$classes[] = 'primary-menu__item--current';
						}

						$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
						$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

						$output .= $indent . '<li' . $class_names . '>';

						$atts           = array();
						$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
						$atts['target'] = ! empty( $item->target ) ? $item->target : '';
						$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
						$atts['href']   = ! empty( $item->url ) ? $item->url : '';
						$atts['class']  = 'primary-menu__link';

						if ( in_array( 'current-menu-item', $classes ) ) {
							$atts['aria-current'] = 'page';
						}

						$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

						$attributes = '';
						foreach ( $atts as $attr => $value ) {
							if ( ! empty( $value ) ) {
								$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
								$attributes .= ' ' . $attr . '="' . $value . '"';
							}
						}

						$title = apply_filters( 'the_title', $item->title, $item->ID );
						$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

						$item_output  = $args->before;
						$item_output .= '<a' . $attributes . '>';
						$item_output .= $args->link_before . $title . $args->link_after;
						$item_output .= '</a>';
						$item_output .= $args->after;

						$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
					}

					/**
					 * Start level output
					 */
					function start_lvl( &$output, $depth = 0, $args = null ) {
						$indent  = str_repeat( "\t", $depth );
						$output .= "\n$indent<ul class=\"primary-menu__submenu\">\n";
					}
				},
			)
		);
	} else {
		?>
		<div class="primary-menu__message">
			<?php
			if ( current_user_can( 'manage_options' ) ) {
				printf(
					/* translators: 1: Link to menu admin */
					wp_kses(
						__( 'Please <a href="%1$s">assign a menu</a> to the Primary Menu location.', 'infinity' ),
						array(
							'a' => array(
								'href' => array(),
							),
						)
					),
					esc_url( admin_url( 'nav-menus.php' ) )
				);
			}
			?>
		</div>
		<?php
	}
	?>
</nav>
