<?php
/**
 * Hero Block Template
 *
 * @package Infinity
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get block helpers
require_once get_template_directory() . '/blocks/_base/block-helpers.php';

// Get attributes
$title                = infinity_get_block_attribute( $attributes, 'title', '' );
$subtitle             = infinity_get_block_attribute( $attributes, 'subtitle', '' );
$background_image_id  = infinity_get_block_attribute( $attributes, 'backgroundImageId', 0 );
$background_image_url = infinity_get_block_attribute( $attributes, 'backgroundImageUrl', '' );
$cta_text             = infinity_get_block_attribute( $attributes, 'ctaText', '' );
$cta_link             = infinity_get_block_attribute( $attributes, 'ctaLink', '' );
$alignment            = infinity_get_block_attribute( $attributes, 'alignment', 'center' );
$overlay_opacity      = infinity_get_block_attribute( $attributes, 'overlayOpacity', 50 );
$min_height           = infinity_get_block_attribute( $attributes, 'minHeight', 'medium' );
$cta_style            = infinity_get_block_attribute( $attributes, 'ctaStyle', 'primary' );
$open_in_new_tab      = infinity_get_block_attribute( $attributes, 'openInNewTab', false );

// Build wrapper attributes
$wrapper_attributes = infinity_get_block_wrapper_attributes( $attributes );

// Prepare component args
$hero_args = array(
	'title'              => $title,
	'subtitle'           => $subtitle,
	'background_image_id' => $background_image_id,
	'background_image_url' => $background_image_url,
	'cta_text'           => $cta_text,
	'cta_link'           => $cta_link,
	'alignment'          => $alignment,
	'overlay_opacity'    => $overlay_opacity,
	'min_height'         => $min_height,
	'cta_style'          => $cta_style,
	'attributes'         => array(
		'target' => $open_in_new_tab ? '_blank' : '_self',
		'rel'    => $open_in_new_tab ? 'noopener noreferrer' : '',
	),
);
?>

<div <?php echo $wrapper_attributes; ?>>
	<?php get_template_part( 'template-parts/components/hero', null, $hero_args ); ?>
</div>
