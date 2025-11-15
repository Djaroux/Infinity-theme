/**
 * Mobile Menu Module
 * Handles mobile menu toggle and interactions
 *
 * @package Infinity
 * @since 1.0.0
 */

import { $, addClass, removeClass, toggleClass } from '../utils/dom.js';

/**
 * Initialize mobile menu
 */
export function initMobileMenu() {
  const menuToggle = $('.mobile-menu-toggle');
  const mobileMenu = $('.mobile-menu');
  const body = document.body;

  if (!menuToggle || !mobileMenu) return;

  // Toggle menu on button click
  menuToggle.addEventListener('click', () => {
    toggleMenu();
  });

  // Close menu on overlay click
  const overlay = $('.mobile-menu-overlay');
  if (overlay) {
    overlay.addEventListener('click', () => {
      closeMenu();
    });
  }

  // Close menu on escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && body.classList.contains('mobile-menu-open')) {
      closeMenu();
    }
  });

  // Close menu on window resize
  window.addEventListener('resize', () => {
    if (window.innerWidth > 768 && body.classList.contains('mobile-menu-open')) {
      closeMenu();
    }
  });

  /**
   * Toggle mobile menu
   */
  function toggleMenu() {
    toggleClass(body, 'mobile-menu-open');
    toggleClass(mobileMenu, 'is-open');
    toggleClass(menuToggle, 'is-active');

    // Toggle aria-expanded
    const isOpen = body.classList.contains('mobile-menu-open');
    menuToggle.setAttribute('aria-expanded', isOpen);

    // Prevent body scroll when menu is open
    if (isOpen) {
      body.style.overflow = 'hidden';
    } else {
      body.style.overflow = '';
    }
  }

  /**
   * Close mobile menu
   */
  function closeMenu() {
    removeClass(body, 'mobile-menu-open');
    removeClass(mobileMenu, 'is-open');
    removeClass(menuToggle, 'is-active');
    menuToggle.setAttribute('aria-expanded', 'false');
    body.style.overflow = '';
  }
}
