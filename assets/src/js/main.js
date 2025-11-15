/**
 * Main JavaScript Entry Point
 * Point d'entrée principal pour tous les scripts du thème
 *
 * @package Infinity
 * @since 1.0.0
 */

// Modules
import { initNavigation } from './modules/navigation.js';
import { initMobileMenu } from './modules/mobile-menu.js';
import { initScrollEffects } from './modules/scroll-effects.js';

// Components
import { initButtons } from './components/button.js';
import { initAccordions } from './components/accordion.js';

// Animations (chargement conditionnel)
// import { initGSAPAnimations } from './animations/gsap-animations.js';
// import { initThreeScene } from './animations/three-scene.js';

/**
 * Initialize all theme functionality
 */
function init() {
  console.log('Infinity 2025 Theme - Initialized');

  // Initialize modules
  initNavigation();
  initMobileMenu();
  initScrollEffects();

  // Initialize components
  initButtons();
  initAccordions();

  // Charger GSAP seulement si élément présent
  // if (document.querySelector('[data-gsap]')) {
  //   initGSAPAnimations();
  // }

  // Charger Three.js seulement si container présent
  // if (document.querySelector('#three-container')) {
  //   initThreeScene();
  // }
}

// DOM Content Loaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}

// Hot Module Replacement for Vite
if (import.meta.hot) {
  import.meta.hot.accept(() => {
    console.log('HMR update');
  });
}
