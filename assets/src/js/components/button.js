/**
 * Button Component
 * Handles button interactions and animations
 *
 * @package Infinity
 * @since 1.0.0
 */

import { $$, addClass, removeClass } from '../utils/dom.js';

/**
 * Initialize buttons
 */
export function initButtons() {
  const buttons = $$('.btn');

  buttons.forEach((button) => {
    // Add ripple effect on click
    button.addEventListener('click', function (e) {
      createRipple(e, this);
    });

    // Handle loading state
    if (button.dataset.loading === 'true') {
      addClass(button, 'btn--loading');
    }
  });
}

/**
 * Create ripple effect on button click
 *
 * @param {Event} event - Click event
 * @param {HTMLElement} button - Button element
 */
function createRipple(event, button) {
  const ripple = document.createElement('span');
  const diameter = Math.max(button.clientWidth, button.clientHeight);
  const radius = diameter / 2;

  const rect = button.getBoundingClientRect();
  const x = event.clientX - rect.left - radius;
  const y = event.clientY - rect.top - radius;

  ripple.style.width = ripple.style.height = `${diameter}px`;
  ripple.style.left = `${x}px`;
  ripple.style.top = `${y}px`;
  ripple.classList.add('btn__ripple');

  const existingRipple = button.querySelector('.btn__ripple');
  if (existingRipple) {
    existingRipple.remove();
  }

  button.appendChild(ripple);

  setTimeout(() => {
    ripple.remove();
  }, 600);
}

/**
 * Set button loading state
 *
 * @param {HTMLElement} button - Button element
 * @param {boolean} loading - Loading state
 */
export function setButtonLoading(button, loading = true) {
  if (loading) {
    addClass(button, 'btn--loading');
    button.disabled = true;
  } else {
    removeClass(button, 'btn--loading');
    button.disabled = false;
  }
}
