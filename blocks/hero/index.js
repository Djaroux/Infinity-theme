/**
 * Hero Block
 * Registers the Infinity Hero block
 */

import { registerBlockType } from '@wordpress/blocks';
import edit from './edit';
import metadata from './block.json';

/**
 * Register: Hero Block
 */
registerBlockType(metadata.name, {
	...metadata,
	edit,
	save: () => null, // Server-side rendering
});
