/**
 * Accordion Component
 * Handles accordion expand/collapse functionality
 *
 * @package Infinity
 * @since 1.0.0
 */

import { $$, addClass, removeClass, toggleClass } from '../utils/dom.js';

/**
 * Initialize accordions
 */
export function initAccordions() {
  const accordions = $$('.accordion');

  accordions.forEach((accordion) => {
    const items = accordion.querySelectorAll('.accordion__item');
    const allowMultiple = accordion.dataset.multiple === 'true';

    items.forEach((item) => {
      const trigger = item.querySelector('.accordion__trigger');
      const content = item.querySelector('.accordion__content');

      if (!trigger || !content) return;

      // Set initial ARIA attributes
      const isOpen = item.classList.contains('is-open');
      trigger.setAttribute('aria-expanded', isOpen);
      content.setAttribute('aria-hidden', !isOpen);

      trigger.addEventListener('click', () => {
        const isCurrentlyOpen = item.classList.contains('is-open');

        // Close other items if multiple is not allowed
        if (!allowMultiple && !isCurrentlyOpen) {
          items.forEach((otherItem) => {
            if (otherItem !== item) {
              closeAccordionItem(otherItem);
            }
          });
        }

        // Toggle current item
        if (isCurrentlyOpen) {
          closeAccordionItem(item);
        } else {
          openAccordionItem(item);
        }
      });
    });
  });
}

/**
 * Open accordion item
 *
 * @param {HTMLElement} item - Accordion item element
 */
function openAccordionItem(item) {
  const trigger = item.querySelector('.accordion__trigger');
  const content = item.querySelector('.accordion__content');

  addClass(item, 'is-open');
  trigger.setAttribute('aria-expanded', 'true');
  content.setAttribute('aria-hidden', 'false');

  // Animate height
  content.style.maxHeight = content.scrollHeight + 'px';
}

/**
 * Close accordion item
 *
 * @param {HTMLElement} item - Accordion item element
 */
function closeAccordionItem(item) {
  const trigger = item.querySelector('.accordion__trigger');
  const content = item.querySelector('.accordion__content');

  removeClass(item, 'is-open');
  trigger.setAttribute('aria-expanded', 'false');
  content.setAttribute('aria-hidden', 'true');

  // Animate height
  content.style.maxHeight = null;
}

/**
 * Toggle accordion item
 *
 * @param {HTMLElement} item - Accordion item element
 */
export function toggleAccordionItem(item) {
  const isOpen = item.classList.contains('is-open');

  if (isOpen) {
    closeAccordionItem(item);
  } else {
    openAccordionItem(item);
  }
}
