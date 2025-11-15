/**
 * Navigation Module
 * Handles main navigation functionality
 *
 * @package Infinity
 * @since 1.0.0
 */

import { $, $$, addClass, removeClass, toggleClass } from '../utils/dom.js';
import { throttle } from '../utils/helpers.js';

/**
 * Initialize navigation
 */
export function initNavigation() {
  const header = $('.site-header');
  if (!header) return;

  // Sticky header on scroll
  handleStickyHeader(header);

  // Dropdown menus
  handleDropdowns();

  // Active menu item
  highlightActiveMenuItem();
}

/**
 * Handle sticky header on scroll
 *
 * @param {HTMLElement} header - Header element
 */
function handleStickyHeader(header) {
  let lastScroll = 0;

  const handleScroll = throttle(() => {
    const currentScroll = window.pageYOffset;

    if (currentScroll <= 0) {
      removeClass(header, 'header--scrolled');
      return;
    }

    if (currentScroll > lastScroll && currentScroll > 100) {
      // Scrolling down
      addClass(header, 'header--hidden');
      removeClass(header, 'header--scrolled');
    } else {
      // Scrolling up
      removeClass(header, 'header--hidden');
      addClass(header, 'header--scrolled');
    }

    lastScroll = currentScroll;
  }, 100);

  window.addEventListener('scroll', handleScroll);
}

/**
 * Handle dropdown menus
 */
function handleDropdowns() {
  const menuItems = $$('.menu-item-has-children');

  menuItems.forEach((item) => {
    const link = item.querySelector('a');
    const submenu = item.querySelector('.sub-menu');

    if (!link || !submenu) return;

    // Toggle on click (mobile)
    link.addEventListener('click', (e) => {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        toggleClass(item, 'is-open');
      }
    });

    // Hover (desktop)
    item.addEventListener('mouseenter', () => {
      if (window.innerWidth > 768) {
        addClass(item, 'is-open');
      }
    });

    item.addEventListener('mouseleave', () => {
      if (window.innerWidth > 768) {
        removeClass(item, 'is-open');
      }
    });
  });
}

/**
 * Highlight active menu item based on current URL
 */
function highlightActiveMenuItem() {
  const currentUrl = window.location.pathname;
  const menuLinks = $$('.menu a');

  menuLinks.forEach((link) => {
    const linkUrl = new URL(link.href).pathname;

    if (linkUrl === currentUrl) {
      addClass(link.parentElement, 'current-menu-item');
    }
  });
}
