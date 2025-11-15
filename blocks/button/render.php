<?php
/**
 * Button Block Template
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
$text            = infinity_get_block_attribute( $attributes, 'text', 'Click me' );
$url             = infinity_get_block_attribute( $attributes, 'url', '#' );
$style           = infinity_get_block_attribute( $attributes, 'style', 'primary' );
$size            = infinity_get_block_attribute( $attributes, 'size', 'medium' );
$icon            = infinity_get_block_attribute( $attributes, 'icon', false );
$icon_position   = infinity_get_block_attribute( $attributes, 'iconPosition', 'after' );
$open_in_new_tab = infinity_get_block_attribute( $attributes, 'openInNewTab', false );

// Don't render if no text
if ( empty( $text ) ) {
	return;
}

// Build wrapper attributes
$wrapper_attributes = infinity_get_block_wrapper_attributes( $attributes );

// Prepare component args
$button_args = array(
	'text'       => $text,
	'url'        => $url,
	'style'      => $style,
	'size'       => $size,
	'icon'       => $icon,
	'icon_position' => $icon_position,
	'attributes' => array(
		'target' => $open_in_new_tab ? '_blank' : '_self',
		'rel'    => $open_in_new_tab ? 'noopener noreferrer' : '',
	),
);
?>

<div <?php echo $wrapper_attributes; ?>>
	<?php get_template_part( 'template-parts/components/button', null, $button_args ); ?>
</div>
