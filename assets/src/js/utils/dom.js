/**
 * DOM Manipulation Utilities
 *
 * @package Infinity
 * @since 1.0.0
 */

/**
 * Query selector wrapper
 *
 * @param {string} selector - CSS selector
 * @param {HTMLElement} context - Context element (default: document)
 * @return {HTMLElement|null} Found element
 */
export function $(selector, context = document) {
  return context.querySelector(selector);
}

/**
 * Query selector all wrapper
 *
 * @param {string} selector - CSS selector
 * @param {HTMLElement} context - Context element (default: document)
 * @return {NodeList} Found elements
 */
export function $$(selector, context = document) {
  return context.querySelectorAll(selector);
}

/**
 * Add class to element
 *
 * @param {HTMLElement} element - Target element
 * @param {string} className - Class name to add
 */
export function addClass(element, className) {
  if (element) {
    element.classList.add(className);
  }
}

/**
 * Remove class from element
 *
 * @param {HTMLElement} element - Target element
 * @param {string} className - Class name to remove
 */
export function removeClass(element, className) {
  if (element) {
    element.classList.remove(className);
  }
}

/**
 * Toggle class on element
 *
 * @param {HTMLElement} element - Target element
 * @param {string} className - Class name to toggle
 */
export function toggleClass(element, className) {
  if (element) {
    element.classList.toggle(className);
  }
}

/**
 * Check if element has class
 *
 * @param {HTMLElement} element - Target element
 * @param {string} className - Class name to check
 * @return {boolean} True if element has class
 */
export function hasClass(element, className) {
  return element ? element.classList.contains(className) : false;
}

/**
 * Create element with attributes
 *
 * @param {string} tag - HTML tag name
 * @param {Object} attrs - Element attributes
 * @param {string} content - Element content
 * @return {HTMLElement} Created element
 */
export function createElement(tag, attrs = {}, content = '') {
  const element = document.createElement(tag);

  Object.keys(attrs).forEach((key) => {
    if (key === 'class') {
      element.className = attrs[key];
    } else if (key === 'dataset') {
      Object.keys(attrs[key]).forEach((dataKey) => {
        element.dataset[dataKey] = attrs[key][dataKey];
      });
    } else {
      element.setAttribute(key, attrs[key]);
    }
  });

  if (content) {
    element.innerHTML = content;
  }

  return element;
}

/**
 * Remove element from DOM
 *
 * @param {HTMLElement} element - Element to remove
 */
export function removeElement(element) {
  if (element && element.parentNode) {
    element.parentNode.removeChild(element);
  }
}

/**
 * Get element siblings
 *
 * @param {HTMLElement} element - Target element
 * @return {Array} Array of sibling elements
 */
export function getSiblings(element) {
  if (!element.parentNode) return [];
  return Array.from(element.parentNode.children).filter((child) => child !== element);
}

/**
 * Insert element after another element
 *
 * @param {HTMLElement} newElement - Element to insert
 * @param {HTMLElement} referenceElement - Reference element
 */
export function insertAfter(newElement, referenceElement) {
  referenceElement.parentNode.insertBefore(newElement, referenceElement.nextSibling);
}

/**
 * Wrap element with another element
 *
 * @param {HTMLElement} element - Element to wrap
 * @param {HTMLElement} wrapper - Wrapper element
 */
export function wrapElement(element, wrapper) {
  element.parentNode.insertBefore(wrapper, element);
  wrapper.appendChild(element);
}
