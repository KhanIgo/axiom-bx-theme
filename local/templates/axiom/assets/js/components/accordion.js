/**
 * Accordion Component
 * Expandable content sections
 */

export const Accordion = {
  /**
   * Default options
   */
  defaults: {
    allowMultiple: false,
    animationDuration: 300,
    defaultOpen: null,
  },

  /**
   * Initialize accordions
   */
  init() {
    document.querySelectorAll('.ax-accordion').forEach((accordion) => {
      const options = {
        ...this.defaults,
        ...this.parseOptions(accordion),
      };
      this.setupAccordion(accordion, options);
    });
  },

  /**
   * Parse data options from element
   * @param {Element} accordion
   * @returns {Object}
   */
  parseOptions(accordion) {
    return {
      allowMultiple: accordion.dataset.allowMultiple === 'true',
      defaultOpen: accordion.dataset.defaultOpen,
    };
  },

  /**
   * Setup accordion
   * @param {Element} accordion
   * @param {Object} options
   */
  setupAccordion(accordion, options) {
    const items = accordion.querySelectorAll('.ax-accordion__item');
    const triggers = accordion.querySelectorAll('.ax-accordion__trigger');

    triggers.forEach((trigger, index) => {
      const item = items[index];
      const content = item.querySelector('.ax-accordion__content');
      const isOpen = options.defaultOpen === index || 
                     trigger.getAttribute('aria-expanded') === 'true';

      // Set initial state
      trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      trigger.setAttribute('aria-controls', `accordion-content-${index}`);
      
      if (content) {
        content.id = `accordion-content-${index}`;
        content.setAttribute('aria-hidden', !isOpen);
        
        if (!isOpen) {
          content.style.maxHeight = '0';
          content.style.overflow = 'hidden';
        }
      }

      // Bind click event
      trigger.addEventListener('click', (e) => {
        e.preventDefault();
        this.toggle(item, accordion, options);
      });

      // Open default item
      if (isOpen) {
        this.open(item);
      }
    });
  },

  /**
   * Toggle accordion item
   * @param {Element} item
   * @param {Element} accordion
   * @param {Object} options
   */
  toggle(item, accordion, options) {
    const trigger = item.querySelector('.ax-accordion__trigger');
    const content = item.querySelector('.ax-accordion__content');
    const isOpen = trigger.getAttribute('aria-expanded') === 'true';

    if (isOpen) {
      this.close(item);
    } else {
      // Close other items if allowMultiple is false
      if (!options.allowMultiple) {
        accordion.querySelectorAll('.ax-accordion__item').forEach((otherItem) => {
          if (otherItem !== item) {
            this.close(otherItem);
          }
        });
      }
      this.open(item);
    }
  },

  /**
   * Open accordion item
   * @param {Element} item
   */
  open(item) {
    const trigger = item.querySelector('.ax-accordion__trigger');
    const content = item.querySelector('.ax-accordion__content');

    if (!content) return;

    trigger.setAttribute('aria-expanded', 'true');
    content.setAttribute('aria-hidden', 'false');
    item.classList.add('ax-accordion__item--active');

    // Animate open
    content.style.maxHeight = content.scrollHeight + 'px';
    
    // Dispatch event
    item.dispatchEvent(new CustomEvent('axiom:accordion:open', { bubbles: true }));
  },

  /**
   * Close accordion item
   * @param {Element} item
   */
  close(item) {
    const trigger = item.querySelector('.ax-accordion__trigger');
    const content = item.querySelector('.ax-accordion__content');

    if (!content) return;

    trigger.setAttribute('aria-expanded', 'false');
    content.setAttribute('aria-hidden', 'true');
    item.classList.remove('ax-accordion__item--active');

    // Animate closed
    content.style.maxHeight = '0';
    
    // Dispatch event
    item.dispatchEvent(new CustomEvent('axiom:accordion:close', { bubbles: true }));
  },
};
