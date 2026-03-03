/**
 * Lazy Load Component
 * Lazy loading images and content
 */

export const LazyLoad = {
  /**
   * Default options
   */
  defaults: {
    rootMargin: '50px',
    threshold: 0,
    loadedClass: 'ax-lazy--loaded',
    errorClass: 'ax-lazy--error',
    placeholderClass: 'ax-lazy__placeholder',
    dataSrc: 'data-src',
    dataSrcset: 'data-srcset',
    dataSizes: 'data-sizes',
  },

  /**
   * Observer instance
   */
  observer: null,

  /**
   * Initialize lazy loading
   */
  init() {
    if (!('IntersectionObserver' in window)) {
      // Fallback for browsers without IntersectionObserver
      this.loadAll();
      return;
    }

    this.observer = new IntersectionObserver(
      this.handleIntersection.bind(this),
      {
        rootMargin: this.defaults.rootMargin,
        threshold: this.defaults.threshold,
      }
    );

    // Observe all lazy elements
    document.querySelectorAll('.ax-lazy').forEach((element) => {
      this.observer.observe(element);
    });
  },

  /**
   * Handle intersection
   * @param {Array} entries
   */
  handleIntersection(entries) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        this.load(entry.target);
        this.observer.unobserve(entry.target);
      }
    });
  },

  /**
   * Load element
   * @param {Element} element
   */
  load(element) {
    const { dataSrc, dataSrcset, dataSizes, loadedClass } = this.defaults;

    // Handle images
    if (element.tagName === 'IMG') {
      const src = element.getAttribute(dataSrc);
      const srcset = element.getAttribute(dataSrcset);
      const sizes = element.getAttribute(dataSizes);

      if (src) {
        element.src = src;
        element.removeAttribute(dataSrc);
      }

      if (srcset) {
        element.srcset = srcset;
        element.removeAttribute(dataSrcset);
      }

      if (sizes) {
        element.sizes = sizes;
        element.removeAttribute(dataSizes);
      }

      // Handle load event
      element.onload = () => {
        element.classList.add(loadedClass);
        element.dispatchEvent(new CustomEvent('axiom:lazy:loaded', { bubbles: true }));
      };

      // Handle error event
      element.onerror = () => {
        element.classList.add(this.defaults.errorClass);
        element.dispatchEvent(new CustomEvent('axiom:lazy:error', { bubbles: true }));
      };
    }

    // Handle background images
    if (element.classList.contains('ax-lazy--bg')) {
      const src = element.getAttribute(dataSrc);
      if (src) {
        const img = new Image();
        img.onload = () => {
          element.style.backgroundImage = `url(${src})`;
          element.classList.add(loadedClass);
          element.removeAttribute(dataSrc);
          element.dispatchEvent(new CustomEvent('axiom:lazy:loaded', { bubbles: true }));
        };
        img.src = src;
      }
    }

    // Handle iframes
    if (element.tagName === 'IFRAME') {
      const src = element.getAttribute(dataSrc);
      if (src) {
        element.src = src;
        element.removeAttribute(dataSrc);
        element.classList.add(loadedClass);
        element.dispatchEvent(new CustomEvent('axiom:lazy:loaded', { bubbles: true }));
      }
    }

    // Handle content loading
    if (element.classList.contains('ax-lazy--content')) {
      const src = element.getAttribute(dataSrc);
      if (src) {
        fetch(src)
          .then((response) => response.text())
          .then((html) => {
            element.innerHTML = html;
            element.classList.add(loadedClass);
            element.removeAttribute(dataSrc);
            element.dispatchEvent(new CustomEvent('axiom:lazy:loaded', { bubbles: true }));
          })
          .catch(() => {
            element.classList.add(this.defaults.errorClass);
            element.dispatchEvent(new CustomEvent('axiom:lazy:error', { bubbles: true }));
          });
      }
    }
  },

  /**
   * Load all elements (fallback)
   */
  loadAll() {
    document.querySelectorAll('.ax-lazy').forEach((element) => {
      this.load(element);
    });
  },

  /**
   * Add new element to observe
   * @param {Element} element
   */
  observe(element) {
    if (this.observer) {
      this.observer.observe(element);
    }
  },

  /**
   * Unobserve element
   * @param {Element} element
   */
  unobserve(element) {
    if (this.observer) {
      this.observer.unobserve(element);
    }
  },

  /**
   * Refresh lazy load (re-scan for new elements)
   */
  refresh() {
    if (this.observer) {
      this.observer.disconnect();
      document.querySelectorAll('.ax-lazy').forEach((element) => {
        this.observer.observe(element);
      });
    }
  },
};
