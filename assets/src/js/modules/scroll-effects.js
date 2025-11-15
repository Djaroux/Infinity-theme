/**
 * Scroll Effects Module
 * Handles scroll-based animations and effects
 *
 * @package Infinity
 * @since 1.0.0
 */

import { $$, addClass, removeClass } from '../utils/dom.js';
import { throttle, isInViewport } from '../utils/helpers.js';

/**
 * Initialize scroll effects
 */
export function initScrollEffects() {
  // Fade in on scroll
  initFadeInOnScroll();

  // Back to top button
  initBackToTop();
}

/**
 * Initialize fade in on scroll animation
 */
function initFadeInOnScroll() {
  const elements = $$('[data-fade-in]');
  if (elements.length === 0) return;

  const handleScroll = throttle(() => {
    elements.forEach((element) => {
      if (isInViewport(element)) {
        addClass(element, 'is-visible');
      }
    });
  }, 100);

  window.addEventListener('scroll', handleScroll);
  handleScroll(); // Check on page load
}

/**
 * Initialize back to top button
 */
function initBackToTop() {
  const button = document.querySelector('.back-to-top');
  if (!button) return;

  const handleScroll = throttle(() => {
    if (window.pageYOffset > 300) {
      addClass(button, 'is-visible');
    } else {
      removeClass(button, 'is-visible');
    }
  }, 100);

  button.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth',
    });
  });

  window.addEventListener('scroll', handleScroll);
}

/**
 * Reveal elements on scroll (for custom animations)
 *
 * @param {string} selector - Element selector
 * @param {string} className - Class to add when visible
 */
export function revealOnScroll(selector, className = 'is-revealed') {
  const elements = $$(selector);
  if (elements.length === 0) return;

  const handleScroll = throttle(() => {
    elements.forEach((element) => {
      if (isInViewport(element)) {
        addClass(element, className);
      }
    });
  }, 100);

  window.addEventListener('scroll', handleScroll);
  handleScroll(); // Check on page load
}
