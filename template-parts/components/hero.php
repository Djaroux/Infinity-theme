<?php
/**
 * Hero component
 *
 * @package Infinity
 *
 * @param array $args {
 *     Hero arguments
 *
 *     @type string $title            Hero title (required)
 *     @type string $subtitle         Hero subtitle (optional)
 *     @type int    $background_image Background image attachment ID (optional)
 *     @type string $cta_text         Call-to-action button text (optional)
 *     @type string $cta_link         Call-to-action button URL (optional)
 *     @type string $alignment        Content alignment: 'left', 'center', 'right' (default: 'center')
 *     @type string $height           Hero height: 'small', 'medium', 'large', 'full' (default: 'medium')
 *     @type string $overlay          Overlay opacity: 'none', 'light', 'medium', 'dark' (default: 'medium')
 *     @type string $class            Additional CSS classes (optional)
 * }
 */

$defaults = array(
	'title'            => '',
	'subtitle'         => '',
	'background_image' => 0,
	'cta_text'         => '',
	'cta_link'         => '',
	'alignment'        => 'center',
	'height'           => 'medium',
	'overlay'          => 'medium',
	'class'            => '',
);

$args = wp_parse_args( $args, $defaults );

// Validate required fields
if ( empty( $args['title'] ) ) {
	return;
}

// Build hero classes
$hero_classes = array(
	'hero',
	'hero--align-' . esc_attr( $args['alignment'] ),
	'hero--height-' . esc_attr( $args['height'] ),
	'hero--overlay-' . esc_attr( $args['overlay'] ),
);

if ( ! empty( $args['background_image'] ) ) {
	$hero_classes[] = 'hero--has-background';
}

if ( ! empty( $args['class'] ) ) {
	$hero_classes[] = esc_attr( $args['class'] );
}

// Get background image URL
$background_url = '';
if ( ! empty( $args['background_image'] ) ) {
	$background_url = wp_get_attachment_image_url( $args['background_image'], 'full' );
}
?>

<section class="<?php echo esc_attr( implode( ' ', $hero_classes ) ); ?>" role="banner">
	<?php if ( ! empty( $background_url ) ) : ?>
		<div class="hero__background" style="background-image: url('<?php echo esc_url( $background_url ); ?>');" role="img" aria-label="<?php echo esc_attr( $args['title'] ); ?>"></div>
		<div class="hero__overlay"></div>
	<?php endif; ?>

	<div class="hero__container">
		<div class="hero__content">
			<h1 class="hero__title">
				<?php echo esc_html( $args['title'] ); ?>
			</h1>

			<?php if ( ! empty( $args['subtitle'] ) ) : ?>
				<p class="hero__subtitle">
					<?php echo esc_html( $args['subtitle'] ); ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $args['cta_text'] ) && ! empty( $args['cta_link'] ) ) : ?>
				<div class="hero__actions">
					<a href="<?php echo esc_url( $args['cta_link'] ); ?>" class="hero__cta button button--primary button--lg">
						<span class="button__text">
							<?php echo esc_html( $args['cta_text'] ); ?>
						</span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
