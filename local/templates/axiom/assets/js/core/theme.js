/**
 * Axiom Theme Core
 * Base functionality and utilities
 */

export const Theme = {
  /**
   * Theme configuration
   */
  config: {
    breakpoints: {
      xs: 0,
      sm: 640,
      md: 768,
      lg: 1024,
      xl: 1280,
      '2xl': 1536,
    },
    storagePrefix: 'axiom_',
  },

  /**
   * Initialize theme
   */
  init() {
    this.bindEvents();
    this.initScrollHandlers();
    console.log('Axiom Theme initialized');
  },

  /**
   * Bind global event listeners
   */
  bindEvents() {
    // Window resize with debounce
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        this.handleResize();
      }, 250);
    });

    // Scroll event with throttle
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset;
      if (currentScroll !== lastScroll) {
        this.handleScroll(currentScroll, lastScroll);
        lastScroll = currentScroll;
      }
    }, { passive: true });
  },

  /**
   * Handle window resize
   */
  handleResize() {
    window.dispatchEvent(new CustomEvent('axiom:resize'));
  },

  /**
   * Handle scroll
   * @param {number} current - Current scroll position
   * @param {number} last - Last scroll position
   */
  handleScroll(current, last) {
    const direction = current > last ? 'down' : 'up';
    
    window.dispatchEvent(new CustomEvent('axiom:scroll', {
      detail: { position: current, direction },
    }));
  },

  /**
   * Initialize scroll handlers for header, back-to-top, etc.
   */
  initScrollHandlers() {
    // Add scrolled class to body when page is scrolled
    const scrollThreshold = 50;
    
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > scrollThreshold) {
        document.body.classList.add('ax-scrolled');
      } else {
        document.body.classList.remove('ax-scrolled');
      }
    }, { passive: true });
  },

  /**
   * Get current breakpoint
   * @returns {string} Current breakpoint name
   */
  getCurrentBreakpoint() {
    const width = window.innerWidth;
    const { breakpoints } = this.config;
    
    if (width >= breakpoints['2xl']) return '2xl';
    if (width >= breakpoints.xl) return 'xl';
    if (width >= breakpoints.lg) return 'lg';
    if (width >= breakpoints.md) return 'md';
    if (width >= breakpoints.sm) return 'sm';
    return 'xs';
  },

  /**
   * Check if current viewport matches breakpoint
   * @param {string} breakpoint - Breakpoint to check
   * @returns {boolean}
   */
  isBreakpoint(breakpoint) {
    const current = this.getCurrentBreakpoint();
    const breakpoints = ['xs', 'sm', 'md', 'lg', 'xl', '2xl'];
    return breakpoints.indexOf(current) >= breakpoints.indexOf(breakpoint);
  },

  /**
   * Local storage wrapper
   */
  storage: {
    prefix: 'axiom_',
    
    get(key) {
      try {
        const item = localStorage.getItem(this.prefix + key);
        return item ? JSON.parse(item) : null;
      } catch (e) {
        console.warn('LocalStorage error:', e);
        return null;
      }
    },
    
    set(key, value) {
      try {
        localStorage.setItem(this.prefix + key, JSON.stringify(value));
        return true;
      } catch (e) {
        console.warn('LocalStorage error:', e);
        return false;
      }
    },
    
    remove(key) {
      try {
        localStorage.removeItem(this.prefix + key);
        return true;
      } catch (e) {
        console.warn('LocalStorage error:', e);
        return false;
      }
    },
  },

  /**
   * Debounce function
   * @param {Function} func - Function to debounce
   * @param {number} wait - Wait time in ms
   * @returns {Function}
   */
  debounce(func, wait = 250) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  },

  /**
   * Throttle function
   * @param {Function} func - Function to throttle
   * @param {number} limit - Limit time in ms
   * @returns {Function}
   */
  throttle(func, limit = 250) {
    let inThrottle;
    return function(...args) {
      if (!inThrottle) {
        func.apply(this, args);
        inThrottle = true;
        setTimeout(() => (inThrottle = false), limit);
      }
    };
  },

  /**
   * Smooth scroll to element
   * @param {string|Element} target - Target selector or element
   * @param {Object} options - Scroll options
   */
  scrollTo(target, options = {}) {
    const element = typeof target === 'string' ? document.querySelector(target) : target;
    if (!element) return;

    const defaultOptions = {
      behavior: 'smooth',
      block: 'start',
      inline: 'nearest',
    };

    element.scrollIntoView({ ...defaultOptions, ...options });
  },

  /**
   * Trap focus within element (for modals, etc.)
   * @param {Element} element - Element to trap focus within
   * @returns {Function} Cleanup function
   */
  trapFocus(element) {
    const focusableSelectors = [
      'a[href]',
      'area[href]',
      'input:not([disabled]):not([type="hidden"])',
      'select:not([disabled])',
      'textarea:not([disabled])',
      'button:not([disabled])',
      '[tabindex]:not([tabindex="-1"])',
    ].join(',');

    const focusableElements = element.querySelectorAll(focusableSelectors);
    const firstFocusable = focusableElements[0];
    const lastFocusable = focusableElements[focusableElements.length - 1];

    function handleKeydown(e) {
      if (e.key !== 'Tab') return;

      if (e.shiftKey) {
        if (document.activeElement === firstFocusable) {
          e.preventDefault();
          lastFocusable.focus();
        }
      } else {
        if (document.activeElement === lastFocusable) {
          e.preventDefault();
          firstFocusable.focus();
        }
      }
    }

    element.addEventListener('keydown', handleKeydown);
    firstFocusable?.focus();

    // Return cleanup function
    return () => {
      element.removeEventListener('keydown', handleKeydown);
    };
  },

  /**
   * Detect if user prefers reduced motion
   * @returns {boolean}
   */
  prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  },

  /**
   * Detect if user prefers dark mode
   * @returns {boolean}
   */
  prefersDarkMode() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
  },
};
