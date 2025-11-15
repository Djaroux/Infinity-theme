<?php
/**
 * Card component
 *
 * @package Infinity
 *
 * @param array $args {
 *     Card arguments
 *
 *     @type string $title   Card title (required)
 *     @type string $content Card content (optional)
 *     @type int    $image   Image attachment ID (optional)
 *     @type string $link    Card link URL (optional)
 *     @type string $style   Card style: 'default', 'bordered', 'elevated' (default: 'default')
 *     @type string $class   Additional CSS classes (optional)
 * }
 */

$defaults = array(
	'title'   => '',
	'content' => '',
	'image'   => 0,
	'link'    => '',
	'style'   => 'default',
	'class'   => '',
);

$args = wp_parse_args( $args, $defaults );

// Validate required fields
if ( empty( $args['title'] ) ) {
	return;
}

// Build card classes
$card_classes = array(
	'card',
	'card--' . esc_attr( $args['style'] ),
);

if ( ! empty( $args['image'] ) ) {
	$card_classes[] = 'card--has-image';
}

if ( ! empty( $args['class'] ) ) {
	$card_classes[] = esc_attr( $args['class'] );
}

$card_tag = ! empty( $args['link'] ) ? 'a' : 'div';
$card_atts = '';

if ( ! empty( $args['link'] ) ) {
	$card_atts = ' href="' . esc_url( $args['link'] ) . '"';
}
?>

<<?php echo esc_html( $card_tag ); ?> class="<?php echo esc_attr( implode( ' ', $card_classes ) ); ?>"<?php echo $card_atts; ?>>
	<?php if ( ! empty( $args['image'] ) ) : ?>
		<div class="card__image">
			<?php
			echo wp_get_attachment_image(
				$args['image'],
				'medium',
				false,
				array(
					'class' => 'card__image-element',
					'loading' => 'lazy',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="card__body">
		<h3 class="card__title">
			<?php echo esc_html( $args['title'] ); ?>
		</h3>

		<?php if ( ! empty( $args['content'] ) ) : ?>
			<div class="card__content">
				<?php echo wp_kses_post( $args['content'] ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $args['link'] ) ) : ?>
			<div class="card__footer">
				<span class="card__link-text">
					<?php esc_html_e( 'Learn More', 'infinity' ); ?>
					<span class="card__link-icon" aria-hidden="true">&rarr;</span>
				</span>
			</div>
		<?php endif; ?>
	</div>
</<?php echo esc_html( $card_tag ); ?>>
