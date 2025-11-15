/**
 * Card Block
 * Registers the Infinity Card block
 */

import { registerBlockType } from '@wordpress/blocks';
import edit from './edit';
import metadata from './block.json';

/**
 * Register: Card Block
 */
registerBlockType(metadata.name, {
	...metadata,
	edit,
	save: () => null, // Server-side rendering
});
