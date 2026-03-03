/**
 * Axiom BX Theme - Core JavaScript
 * Main entry point
 */

// Import core modules
import { Theme } from './core/theme.js';
import { Modal } from './components/modal.js';
import { Accordion } from './components/accordion.js';
import { Slider } from './components/slider.js';
import { LazyLoad } from './components/lazyload.js';
import { MobileMenu } from './components/mobile-menu.js';
import { Search } from './components/search.js';
import { ThemeToggle } from './components/theme-toggle.js';

/**
 * Initialize theme when DOM is ready
 */
document.addEventListener('DOMContentLoaded', () => {
  // Initialize base theme
  Theme.init();
  
  // Initialize components
  Modal.init();
  Accordion.init();
  Slider.init();
  LazyLoad.init();
  MobileMenu.init();
  Search.init();
  ThemeToggle.init();
  
  // Dispatch custom event for theme ready
  window.dispatchEvent(new CustomEvent('axiom:ready', { detail: { Theme } }));
});

// Export for external usage
export {
  Theme,
  Modal,
  Accordion,
  Slider,
  LazyLoad,
  MobileMenu,
  Search,
  ThemeToggle,
};
