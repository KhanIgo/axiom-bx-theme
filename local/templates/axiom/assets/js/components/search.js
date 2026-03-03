/**
 * Search Component
 * Live search with autocomplete
 */

export const Search = {
  /**
   * State
   */
  state: {
    isOpen: false,
    query: '',
    results: [],
    selectedIndex: -1,
  },

  /**
   * Default options
   */
  defaults: {
    minLength: 3,
    delay: 300,
    maxResults: 10,
    searchUrl: '/search/ajax.php',
  },

  /**
   * Debounce timer
   */
  debounceTimer: null,

  /**
   * Initialize search
   */
  init() {
    this.setupSearchForms();
    this.setupLiveSearch();
    this.bindGlobalEvents();
  },

  /**
   * Setup search forms
   */
  setupSearchForms() {
    document.querySelectorAll('.ax-search').forEach((search) => {
      const form = search.querySelector('form');
      const input = search.querySelector('input[type="search"], input[type="text"]');
      
      if (!input) return;

      // Store reference
      input.searchComponent = this;

      // Bind input event
      input.addEventListener('input', (e) => {
        this.handleInput(e.target);
      });

      // Bind focus
      input.addEventListener('focus', () => {
        this.showResults(search);
      });

      // Bind keyboard navigation
      input.addEventListener('keydown', (e) => {
        this.handleKeydown(e, search);
      });
    });
  },

  /**
   * Setup live search
   */
  setupLiveSearch() {
    // Create results container if not exists
    document.querySelectorAll('.ax-search').forEach((search) => {
      let results = search.querySelector('.ax-search__results');
      
      if (!results) {
        results = document.createElement('div');
        results.className = 'ax-search__results';
        results.setAttribute('role', 'listbox');
        search.appendChild(results);
      }
    });
  },

  /**
   * Handle input
   * @param {Element} input
   */
  handleInput(input) {
    const query = input.value.trim();
    const search = input.closest('.ax-search');
    
    // Clear previous timer
    clearTimeout(this.debounceTimer);

    // Hide results if query is too short
    if (query.length < this.defaults.minLength) {
      this.hideResults(search);
      this.state.query = query;
      return;
    }

    // Debounce search
    this.debounceTimer = setTimeout(() => {
      this.search(query, search);
    }, this.defaults.delay);
  },

  /**
   * Perform search
   * @param {string} query
   * @param {Element} search
   */
  async search(query, search) {
    try {
      const response = await fetch(this.defaults.searchUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `q=${encodeURIComponent(query)}&limit=${this.defaults.maxResults}`,
      });

      if (!response.ok) throw new Error('Search failed');

      const data = await response.json();
      this.state.results = data.results || [];
      this.state.query = query;
      
      this.renderResults(search);
      this.showResults(search);
    } catch (error) {
      console.error('Search error:', error);
      this.showError(search);
    }
  },

  /**
   * Render results
   * @param {Element} search
   */
  renderResults(search) {
    const resultsContainer = search.querySelector('.ax-search__results');
    if (!resultsContainer) return;

    const { results } = this.state;

    if (results.length === 0) {
      resultsContainer.innerHTML = `
        <div class="ax-search__empty">
          No results found for "${this.state.query}"
        </div>
      `;
      return;
    }

    resultsContainer.innerHTML = `
      <ul class="ax-search__list" role="list">
        ${results.map((item, index) => `
          <li class="ax-search__item" role="option" id="search-result-${index}" data-url="${item.url}">
            <a href="${item.url}" class="ax-search__link">
              ${item.icon ? `<span class="ax-search__icon">${item.icon}</span>` : ''}
              <span class="ax-search__content">
                <span class="ax-search__title">${item.title}</span>
                ${item.excerpt ? `<span class="ax-search__excerpt">${item.excerpt}</span>` : ''}
              </span>
            </a>
          </li>
        `).join('')}
      </ul>
    `;

    // Bind click events
    resultsContainer.querySelectorAll('.ax-search__link').forEach((link) => {
      link.addEventListener('click', (e) => {
        this.selectResult(link.closest('.ax-search__item'));
      });
    });
  },

  /**
   * Show results
   * @param {Element} search
   */
  showResults(search) {
    const resultsContainer = search.querySelector('.ax-search__results');
    if (!resultsContainer) return;

    resultsContainer.classList.add('ax-search__results--active');
    resultsContainer.setAttribute('aria-hidden', 'false');
    this.state.isOpen = true;
  },

  /**
   * Hide results
   * @param {Element} search
   */
  hideResults(search) {
    const resultsContainer = search.querySelector('.ax-search__results');
    if (!resultsContainer) return;

    resultsContainer.classList.remove('ax-search__results--active');
    resultsContainer.setAttribute('aria-hidden', 'true');
    this.state.isOpen = false;
    this.state.selectedIndex = -1;
  },

  /**
   * Show error
   * @param {Element} search
   */
  showError(search) {
    const resultsContainer = search.querySelector('.ax-search__results');
    if (!resultsContainer) return;

    resultsContainer.innerHTML = `
      <div class="ax-search__error">
        An error occurred while searching. Please try again.
      </div>
    `;
    this.showResults(search);
  },

  /**
   * Handle keyboard navigation
   * @param {KeyboardEvent} e
   * @param {Element} search
   */
  handleKeydown(e, search) {
    const resultsContainer = search.querySelector('.ax-search__results');
    const items = resultsContainer?.querySelectorAll('.ax-search__item') || [];
    
    switch (e.key) {
      case 'ArrowDown':
        e.preventDefault();
        this.state.selectedIndex = Math.min(this.state.selectedIndex + 1, items.length - 1);
        this.highlightResult(items);
        break;

      case 'ArrowUp':
        e.preventDefault();
        this.state.selectedIndex = Math.max(this.state.selectedIndex - 1, 0);
        this.highlightResult(items);
        break;

      case 'Enter':
        if (this.state.selectedIndex >= 0 && items[this.state.selectedIndex]) {
          e.preventDefault();
          this.selectResult(items[this.state.selectedIndex]);
        }
        break;

      case 'Escape':
        this.hideResults(search);
        break;
    }
  },

  /**
   * Highlight result
   * @param {NodeList} items
   */
  highlightResult(items) {
    items.forEach((item, index) => {
      if (index === this.state.selectedIndex) {
        item.classList.add('ax-search__item--highlighted');
        item.setAttribute('aria-selected', 'true');
        item.scrollIntoView({ block: 'nearest' });
      } else {
        item.classList.remove('ax-search__item--highlighted');
        item.setAttribute('aria-selected', 'false');
      }
    });
  },

  /**
   * Select result
   * @param {Element} item
   */
  selectResult(item) {
    const url = item.dataset.url;
    if (url) {
      window.location.href = url;
    }
  },

  /**
   * Bind global events
   */
  bindGlobalEvents() {
    // Close on outside click
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.ax-search')) {
        document.querySelectorAll('.ax-search').forEach((search) => {
          this.hideResults(search);
        });
      }
    });
  },
};
