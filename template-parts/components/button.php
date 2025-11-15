<?php
/**
 * Button component
 *
 * @package Infinity
 *
 * @param array $args {
 *     Button arguments
 *
 *     @type string $text     Button text (required)
 *     @type string $url      Button URL (required)
 *     @type string $style    Button style: 'primary', 'secondary', 'outline' (default: 'primary')
 *     @type string $size     Button size: 'sm', 'md', 'lg' (default: 'md')
 *     @type string $icon     Icon class name (optional)
 *     @type string $class    Additional CSS classes (optional)
 *     @type bool   $external Whether link is external (default: false)
 * }
 */

$defaults = array(
	'text'     => '',
	'url'      => '#',
	'style'    => 'primary',
	'size'     => 'md',
	'icon'     => '',
	'class'    => '',
	'external' => false,
);

$args = wp_parse_args( $args, $defaults );

// Validate required fields
if ( empty( $args['text'] ) ) {
	return;
}

// Build button classes
$button_classes = array(
	'button',
	'button--' . esc_attr( $args['style'] ),
	'button--' . esc_attr( $args['size'] ),
);

if ( ! empty( $args['icon'] ) ) {
	$button_classes[] = 'button--has-icon';
}

if ( ! empty( $args['class'] ) ) {
	$button_classes[] = esc_attr( $args['class'] );
}

// Build link attributes
$link_atts = array(
	'href'  => esc_url( $args['url'] ),
	'class' => implode( ' ', $button_classes ),
);

if ( $args['external'] ) {
	$link_atts['target'] = '_blank';
	$link_atts['rel']    = 'noopener noreferrer';
}

// Build attributes string
$attributes = '';
foreach ( $link_atts as $key => $value ) {
	$attributes .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
}
?>

<a<?php echo $attributes; ?>>
	<?php if ( ! empty( $args['icon'] ) ) : ?>
		<span class="button__icon <?php echo esc_attr( $args['icon'] ); ?>" aria-hidden="true"></span>
	<?php endif; ?>

	<span class="button__text">
		<?php echo esc_html( $args['text'] ); ?>
	</span>
</a>
