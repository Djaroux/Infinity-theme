<?php
/**
 * Card Block Template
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
$title           = infinity_get_block_attribute( $attributes, 'title', '' );
$content_text    = infinity_get_block_attribute( $attributes, 'content', '' );
$image_id        = infinity_get_block_attribute( $attributes, 'imageId', 0 );
$image_url       = infinity_get_block_attribute( $attributes, 'imageUrl', '' );
$image_alt       = infinity_get_block_attribute( $attributes, 'imageAlt', '' );
$link            = infinity_get_block_attribute( $attributes, 'link', '' );
$style           = infinity_get_block_attribute( $attributes, 'style', 'default' );
$open_in_new_tab = infinity_get_block_attribute( $attributes, 'openInNewTab', false );

// Build wrapper attributes
$wrapper_attributes = infinity_get_block_wrapper_attributes( $attributes );

// Prepare component args
$card_args = array(
	'title'     => $title,
	'content'   => $content_text,
	'image_id'  => $image_id,
	'image_url' => $image_url,
	'image_alt' => $image_alt,
	'link'      => $link,
	'style'     => $style,
	'attributes' => array(
		'target' => $open_in_new_tab ? '_blank' : '_self',
		'rel'    => $open_in_new_tab ? 'noopener noreferrer' : '',
	),
);
?>

<div <?php echo $wrapper_attributes; ?>>
	<?php get_template_part( 'template-parts/components/card', null, $card_args ); ?>
</div>
