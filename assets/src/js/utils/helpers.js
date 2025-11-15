/**
 * Helper Functions
 *
 * @package Infinity
 * @since 1.0.0
 */

/**
 * Debounce function
 * Limits the rate at which a function can fire
 *
 * @param {Function} func - Function to debounce
 * @param {number} wait - Time to wait in milliseconds
 * @return {Function} Debounced function
 */
export function debounce(func, wait = 300) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

/**
 * Throttle function
 * Ensures function is called at most once in specified period
 *
 * @param {Function} func - Function to throttle
 * @param {number} limit - Time limit in milliseconds
 * @return {Function} Throttled function
 */
export function throttle(func, limit = 300) {
  let inThrottle;
  return function executedFunction(...args) {
    if (!inThrottle) {
      func.apply(this, args);
      inThrottle = true;
      setTimeout(() => (inThrottle = false), limit);
    }
  };
}

/**
 * Check if element is in viewport
 *
 * @param {HTMLElement} element - Element to check
 * @return {boolean} True if element is in viewport
 */
export function isInViewport(element) {
  const rect = element.getBoundingClientRect();
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  );
}

/**
 * Get scroll position
 *
 * @return {Object} Scroll position {x, y}
 */
export function getScrollPosition() {
  return {
    x: window.pageXOffset || document.documentElement.scrollLeft,
    y: window.pageYOffset || document.documentElement.scrollTop,
  };
}

/**
 * Smooth scroll to element
 *
 * @param {string|HTMLElement} target - Element or selector to scroll to
 * @param {number} offset - Offset from top in pixels
 */
export function scrollToElement(target, offset = 0) {
  const element = typeof target === 'string' ? document.querySelector(target) : target;

  if (element) {
    const targetPosition = element.getBoundingClientRect().top + window.pageYOffset - offset;
    window.scrollTo({
      top: targetPosition,
      behavior: 'smooth',
    });
  }
}

/**
 * Get data attribute value
 *
 * @param {HTMLElement} element - Element to get data from
 * @param {string} key - Data attribute key
 * @return {string|null} Data attribute value
 */
export function getData(element, key) {
  return element.dataset[key] || null;
}

/**
 * Set data attribute value
 *
 * @param {HTMLElement} element - Element to set data on
 * @param {string} key - Data attribute key
 * @param {string} value - Data attribute value
 */
export function setData(element, key, value) {
  element.dataset[key] = value;
}
