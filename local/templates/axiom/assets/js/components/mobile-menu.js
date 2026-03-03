/**
 * Mobile Menu Component
 * Hamburger menu for mobile devices
 */

export const MobileMenu = {
  /**
   * State
   */
  state: {
    isOpen: false,
    menuElement: null,
  },

  /**
   * Default options
   */
  defaults: {
    breakpoint: 'md', // Menu opens below this breakpoint
    animationDuration: 300,
    closeOnLinkClick: true,
    closeOnOutsideClick: true,
  },

  /**
   * Initialize mobile menu
   */
  init() {
    this.setupMenu();
    this.bindEvents();
  },

  /**
   * Setup menu structure
   */
  setupMenu() {
    const menu = document.querySelector('.ax-mobile-menu');
    if (!menu) return;

    this.state.menuElement = menu;

    // Create toggle button if not exists
    let toggle = document.querySelector('[data-mobile-menu-toggle]');
    if (!toggle) {
      toggle = this.createToggleButton();
      document.body.insertBefore(toggle, document.body.firstChild);
    }

    // Setup submenu toggles
    menu.querySelectorAll('.ax-menu__item--has-children > .ax-menu__link').forEach((link) => {
      const toggleBtn = document.createElement('button');
      toggleBtn.className = 'ax-mobile-menu__submenu-toggle';
      toggleBtn.setAttribute('aria-expanded', 'false');
      toggleBtn.setAttribute('aria-label', 'Toggle submenu');
      toggleBtn.innerHTML = '<span class="ax-icon">+</span>';
      
      link.parentNode.insertBefore(toggleBtn, link.nextSibling);
      
      toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        this.toggleSubmenu(toggleBtn);
      });
    });
  },

  /**
   * Create toggle button
   * @returns {Element}
   */
  createToggleButton() {
    const button = document.createElement('button');
    button.className = 'ax-mobile-menu-toggle';
    button.setAttribute('data-mobile-menu-toggle', '');
    button.setAttribute('aria-label', 'Toggle menu');
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-controls', 'mobile-menu');
    button.innerHTML = `
      <span class="ax-mobile-menu-toggle__icon">
        <span></span>
        <span></span>
        <span></span>
      </span>
    `;
    return button;
  },

  /**
   * Bind events
   */
  bindEvents() {
    // Toggle button
    document.querySelectorAll('[data-mobile-menu-toggle]').forEach((toggle) => {
      toggle.addEventListener('click', () => {
        this.toggle();
      });
    });

    // Close on link click
    if (this.defaults.closeOnLinkClick) {
      this.state.menuElement?.querySelectorAll('.ax-menu__link').forEach((link) => {
        if (!link.parentNode.classList.contains('ax-menu__item--has-children')) {
          link.addEventListener('click', () => {
            this.close();
          });
        }
      });
    }

    // Close on outside click
    if (this.defaults.closeOnOutsideClick) {
      document.addEventListener('click', (e) => {
        if (
          this.state.isOpen &&
          !this.state.menuElement?.contains(e.target) &&
          !e.target.closest('[data-mobile-menu-toggle]')
        ) {
          this.close();
        }
      });
    }

    // Close on ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && this.state.isOpen) {
        this.close();
      }
    });

    // Handle resize
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 768 && this.state.isOpen) {
        this.close();
      }
    });
  },

  /**
   * Toggle menu
   */
  toggle() {
    if (this.state.isOpen) {
      this.close();
    } else {
      this.open();
    }
  },

  /**
   * Open menu
   */
  open() {
    const menu = this.state.menuElement;
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    
    if (!menu) return;

    this.state.isOpen = true;
    menu.classList.add('ax-mobile-menu--active');
    menu.setAttribute('aria-hidden', 'false');
    document.body.classList.add('ax-mobile-menu-open');
    document.body.style.overflow = 'hidden';

    if (toggle) {
      toggle.setAttribute('aria-expanded', 'true');
      toggle.classList.add('ax-mobile-menu-toggle--active');
    }

    // Focus first link
    const firstLink = menu.querySelector('.ax-menu__link');
    if (firstLink) {
      setTimeout(() => firstLink.focus(), this.defaults.animationDuration);
    }

    // Dispatch event
    menu.dispatchEvent(new CustomEvent('axiom:mobilemenu:open', { bubbles: true }));
  },

  /**
   * Close menu
   */
  close() {
    const menu = this.state.menuElement;
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    
    if (!menu) return;

    this.state.isOpen = false;
    menu.classList.remove('ax-mobile-menu--active');
    menu.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('ax-mobile-menu-open');
    document.body.style.overflow = '';

    if (toggle) {
      toggle.setAttribute('aria-expanded', 'false');
      toggle.classList.remove('ax-mobile-menu-toggle--active');
    }

    // Dispatch event
    menu.dispatchEvent(new CustomEvent('axiom:mobilemenu:close', { bubbles: true }));
  },

  /**
   * Toggle submenu
   * @param {Element} toggleBtn
   */
  toggleSubmenu(toggleBtn) {
    const item = toggleBtn.parentNode;
    const submenu = item.querySelector('.ax-menu__submenu');
    
    if (!submenu) return;

    const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
    
    toggleBtn.setAttribute('aria-expanded', !isExpanded);
    item.classList.toggle('ax-menu__item--expanded', !isExpanded);
    
    if (!isExpanded) {
      submenu.style.maxHeight = submenu.scrollHeight + 'px';
    } else {
      submenu.style.maxHeight = '0';
    }
  },
};
