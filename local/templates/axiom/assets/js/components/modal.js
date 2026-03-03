/**
 * Modal Component
 * Accessible modal dialogs
 */

export const Modal = {
  /**
   * Modal state
   */
  state: {
    isOpen: false,
    currentModal: null,
    previousFocus: null,
  },

  /**
   * Default options
   */
  defaults: {
    closeOnOverlay: true,
    closeOnEsc: true,
    trapFocus: true,
    animationDuration: 300,
  },

  /**
   * Initialize modals
   */
  init() {
    this.bindTriggers();
    this.bindGlobalEvents();
  },

  /**
   * Bind trigger buttons
   */
  bindTriggers() {
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
      trigger.addEventListener('click', (e) => {
        e.preventDefault();
        const modalId = trigger.getAttribute('data-modal-open');
        this.open(modalId);
      });
    });
  },

  /**
   * Bind global events
   */
  bindGlobalEvents() {
    // Close on overlay click
    document.querySelectorAll('.ax-modal__overlay').forEach((overlay) => {
      overlay.addEventListener('click', (e) => {
        if (e.target === overlay && this.defaults.closeOnOverlay) {
          this.close();
        }
      });
    });

    // Close buttons
    document.querySelectorAll('[data-modal-close]').forEach((button) => {
      button.addEventListener('click', () => {
        this.close();
      });
    });
  },

  /**
   * Open modal
   * @param {string} modalId - Modal ID or selector
   * @param {Object} options - Modal options
   */
  open(modalId, options = {}) {
    const modal = document.querySelector(modalId) || document.getElementById(modalId);
    if (!modal) {
      console.warn(`Modal "${modalId}" not found`);
      return;
    }

    const config = { ...this.defaults, ...options };

    // Store state
    this.state.previousFocus = document.activeElement;
    this.state.currentModal = modal;
    this.state.isOpen = true;

    // Show modal
    modal.classList.add('ax-modal--active');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('ax-modal-open');
    document.body.style.overflow = 'hidden';

    // Focus first focusable element
    const firstFocusable = modal.querySelector(
      'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    if (config.trapFocus && firstFocusable) {
      setTimeout(() => firstFocusable.focus(), config.animationDuration);
    }

    // Dispatch event
    modal.dispatchEvent(new CustomEvent('axiom:modal:open', { bubbles: true }));
  },

  /**
   * Close modal
   */
  close() {
    const modal = this.state.currentModal;
    if (!modal) return;

    // Hide modal
    modal.classList.remove('ax-modal--active');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('ax-modal-open');
    document.body.style.overflow = '';

    // Restore focus
    if (this.state.previousFocus) {
      this.state.previousFocus.focus();
    }

    // Reset state
    this.state.isOpen = false;
    this.state.currentModal = null;

    // Dispatch event
    modal.dispatchEvent(new CustomEvent('axiom:modal:close', { bubbles: true }));
  },

  /**
   * Close on ESC key
   */
  handleKeydown(e) {
    if (e.key === 'Escape' && this.defaults.closeOnEsc && this.state.isOpen) {
      this.close();
    }
  },
};
