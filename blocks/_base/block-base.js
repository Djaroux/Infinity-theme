/**
 * Base Block Utilities
 * Shared JavaScript functions for Gutenberg blocks
 */

/**
 * Get attribute value with fallback
 * @param {Object} attributes - Block attributes
 * @param {string} key - Attribute key
 * @param {*} defaultValue - Default value if attribute is undefined
 * @return {*} Attribute value or default
 */
export const getAttributeValue = (attributes, key, defaultValue = '') => {
	return attributes[key] !== undefined ? attributes[key] : defaultValue;
};

/**
 * Generate class names from attributes
 * @param {string} baseClass - Base CSS class
 * @param {Object} modifiers - Object with modifier keys and values
 * @return {string} Combined class names
 */
export const generateClassNames = (baseClass, modifiers = {}) => {
	const classes = [baseClass];

	Object.entries(modifiers).forEach(([key, value]) => {
		if (value) {
			classes.push(`${baseClass}--${key}-${value}`);
		}
	});

	return classes.filter(Boolean).join(' ');
};

/**
 * Validate URL
 * @param {string} url - URL to validate
 * @return {boolean} True if valid URL
 */
export const isValidURL = (url) => {
	if (!url) return false;

	try {
		new URL(url);
		return true;
	} catch (e) {
		// Check if it's a relative URL
		return url.startsWith('/') || url.startsWith('#');
	}
};

/**
 * Get image data from media object
 * @param {Object} media - WordPress media object
 * @param {string} size - Image size to retrieve
 * @return {Object} Image data with url, alt, id
 */
export const getImageData = (media, size = 'full') => {
	if (!media) return null;

	const imageUrl = media.sizes?.[size]?.url || media.url;

	return {
		id: media.id,
		url: imageUrl,
		alt: media.alt || '',
		width: media.sizes?.[size]?.width || media.width,
		height: media.sizes?.[size]?.height || media.height,
	};
};

/**
 * Debounce function
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @return {Function} Debounced function
 */
export const debounce = (func, wait = 300) => {
	let timeout;
	return function executedFunction(...args) {
		const later = () => {
			clearTimeout(timeout);
			func(...args);
		};
		clearTimeout(timeout);
		timeout = setTimeout(later, wait);
	};
};

/**
 * Get alignment class
 * @param {string} alignment - Alignment value (left, center, right)
 * @return {string} Alignment class
 */
export const getAlignmentClass = (alignment) => {
	if (!alignment || alignment === 'none') return '';
	return `has-text-align-${alignment}`;
};

/**
 * Strip HTML tags from string
 * @param {string} html - HTML string
 * @return {string} Plain text
 */
export const stripHTML = (html) => {
	const tmp = document.createElement('DIV');
	tmp.innerHTML = html;
	return tmp.textContent || tmp.innerText || '';
};
