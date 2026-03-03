/**
 * Slider/Carousel Component
 * Using Swiper.js or custom implementation
 */

import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, Lazy, EffectFade } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

export const Slider = {
  /**
   * Default options
   */
  defaults: {
    modules: [Navigation, Pagination, Autoplay, Lazy, EffectFade],
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: false,
    navigation: true,
    pagination: true,
    lazy: true,
    breakpoints: {},
  },

  /**
   * Initialize sliders
   */
  init() {
    document.querySelectorAll('.ax-slider').forEach((sliderElement) => {
      const options = this.parseOptions(sliderElement);
      this.createSlider(sliderElement, options);
    });
  },

  /**
   * Parse options from data attributes
   * @param {Element} sliderElement
   * @returns {Object}
   */
  parseOptions(sliderElement) {
    const dataset = sliderElement.dataset;
    const options = { ...this.defaults };

    if (dataset.slidesPerView) {
      options.slidesPerView = parseInt(dataset.slidesPerView, 10);
    }
    if (dataset.spaceBetween) {
      options.spaceBetween = parseInt(dataset.spaceBetween, 10);
    }
    if (dataset.loop === 'false') {
      options.loop = false;
    }
    if (dataset.autoplay === 'true') {
      options.autoplay = {
        delay: parseInt(dataset.autoplayDelay || '5000', 10),
        disableOnInteraction: false,
      };
    }
    if (dataset.navigation === 'false') {
      options.navigation = false;
    }
    if (dataset.pagination === 'false') {
      options.pagination = false;
    }

    // Parse breakpoints
    if (dataset.breakpoints) {
      try {
        options.breakpoints = JSON.parse(dataset.breakpoints);
      } catch (e) {
        console.warn('Invalid breakpoints format:', e);
      }
    }

    return options;
  },

  /**
   * Create slider instance
   * @param {Element} sliderElement
   * @param {Object} options
   */
  createSlider(sliderElement, options) {
    const wrapper = sliderElement.querySelector('.ax-slider__wrapper');
    if (!wrapper) {
      console.warn('Slider wrapper not found');
      return;
    }

    const sliderOptions = {
      ...options,
      el: sliderElement,
      wrapperClass: 'ax-slider__wrapper',
      slideClass: 'ax-slider__slide',
    };

    // Navigation
    if (options.navigation) {
      sliderOptions.navigation = {
        nextEl: sliderElement.querySelector('.ax-slider__next') || '.ax-slider__next',
        prevEl: sliderElement.querySelector('.ax-slider__prev') || '.ax-slider__prev',
      };
    }

    // Pagination
    if (options.pagination) {
      sliderOptions.pagination = {
        el: sliderElement.querySelector('.ax-slider__pagination') || '.ax-slider__pagination',
        clickable: true,
        dynamicBullets: true,
      };
    }

    // Create slider
    const swiper = new Swiper(sliderOptions);

    // Store instance
    sliderElement.swiper = swiper;

    // Dispatch event
    sliderElement.dispatchEvent(new CustomEvent('axiom:slider:init', {
      detail: { swiper },
      bubbles: true,
    }));
  },

  /**
   * Get slider instance
   * @param {string|Element} selector
   * @returns {Swiper|null}
   */
  getInstance(selector) {
    const element = typeof selector === 'string' 
      ? document.querySelector(selector) 
      : selector;
    return element?.swiper || null;
  },

  /**
   * Destroy slider
   * @param {string|Element} selector
   */
  destroy(selector) {
    const swiper = this.getInstance(selector);
    if (swiper) {
      swiper.destroy(true, true);
    }
  },
};
