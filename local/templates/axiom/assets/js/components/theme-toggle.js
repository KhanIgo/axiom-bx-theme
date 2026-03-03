/**
 * Theme Toggle Component
 * Light/Dark mode switcher
 */

export const ThemeToggle = {
  /**
   * State
   */
  state: {
    currentTheme: 'light',
  },

  /**
   * Storage key
   */
  storageKey: 'axiom_theme',

  /**
   * Initialize theme toggle
   */
  init() {
    // Load saved theme or detect preference
    this.loadTheme();
    
    // Setup toggle buttons
    this.setupToggles();
    
    // Listen for system preference changes
    this.listenForSystemChanges();
  },

  /**
   * Load saved theme
   */
  loadTheme() {
    const savedTheme = localStorage.getItem(this.storageKey);
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    if (savedTheme) {
      this.state.currentTheme = savedTheme;
    } else {
      this.state.currentTheme = systemPrefersDark ? 'dark' : 'light';
    }
    
    this.applyTheme();
  },

  /**
   * Apply current theme
   */
  applyTheme() {
    document.documentElement.setAttribute('data-theme', this.state.currentTheme);
    
    // Update toggle buttons
    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
      toggle.setAttribute('aria-pressed', this.state.currentTheme === 'dark');
      
      // Update icon if exists
      const icon = toggle.querySelector('.ax-theme-toggle__icon');
      if (icon) {
        icon.innerHTML = this.state.currentTheme === 'dark' 
          ? this.getSunIcon() 
          : this.getMoonIcon();
      }
    });
    
    // Dispatch event
    window.dispatchEvent(new CustomEvent('axiom:theme:change', {
      detail: { theme: this.state.currentTheme },
    }));
  },

  /**
   * Setup toggle buttons
   */
  setupToggles() {
    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
      toggle.addEventListener('click', () => {
        this.toggle();
      });
    });
  },

  /**
   * Toggle theme
   */
  toggle() {
    this.state.currentTheme = this.state.currentTheme === 'light' ? 'dark' : 'light';
    this.saveTheme();
    this.applyTheme();
  },

  /**
   * Set specific theme
   * @param {string} theme - 'light' | 'dark' | 'auto'
   */
  setTheme(theme) {
    if (theme === 'auto') {
      const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      this.state.currentTheme = systemPrefersDark ? 'dark' : 'light';
    } else {
      this.state.currentTheme = theme;
    }
    
    this.saveTheme();
    this.applyTheme();
  },

  /**
   * Save theme to localStorage
   */
  saveTheme() {
    localStorage.setItem(this.storageKey, this.state.currentTheme);
  },

  /**
   * Listen for system preference changes
   */
  listenForSystemChanges() {
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    
    // Modern browsers
    if (mediaQuery.addEventListener) {
      mediaQuery.addEventListener('change', (e) => {
        const savedTheme = localStorage.getItem(this.storageKey);
        
        // Only auto-switch if no saved preference
        if (!savedTheme) {
          this.state.currentTheme = e.matches ? 'dark' : 'light';
          this.applyTheme();
        }
      });
    } else if (mediaQuery.addListener) {
      // Legacy support
      mediaQuery.addListener((e) => {
        const savedTheme = localStorage.getItem(this.storageKey);
        
        if (!savedTheme) {
          this.state.currentTheme = e.matches ? 'dark' : 'light';
          this.applyTheme();
        }
      });
    }
  },

  /**
   * Get current theme
   * @returns {string}
   */
  getTheme() {
    return this.state.currentTheme;
  },

  /**
   * Check if dark mode is active
   * @returns {boolean}
   */
  isDark() {
    return this.state.currentTheme === 'dark';
  },

  /**
   * Moon icon SVG
   * @returns {string}
   */
  getMoonIcon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
    </svg>`;
  },

  /**
   * Sun icon SVG
   * @returns {string}
   */
  getSunIcon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="5"></circle>
      <line x1="12" y1="1" x2="12" y2="3"></line>
      <line x1="12" y1="21" x2="12" y2="23"></line>
      <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
      <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
      <line x1="1" y1="12" x2="3" y2="12"></line>
      <line x1="21" y1="12" x2="23" y2="12"></line>
      <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
      <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
    </svg>`;
  },
};
