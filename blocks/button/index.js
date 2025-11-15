/**
 * Button Block
 * Registers the Infinity Button block
 */

import { registerBlockType } from '@wordpress/blocks';
import edit from './edit';
import metadata from './block.json';

/**
 * Register: Button Block
 */
registerBlockType(metadata.name, {
	...metadata,
	edit,
	save: () => null, // Server-side rendering
});
