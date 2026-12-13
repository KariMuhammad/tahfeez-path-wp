import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

/**
 * Coordinates Lenis smooth scrolling with GSAP's ticker and ScrollTrigger.
 */
export class SmoothScroll {
  constructor() {
    /** @type {Lenis | null} */
    this.lenis = null;
    /** @type {((time: number) => void) | null} */
    this.tick = null;
    /** @type {((e: MouseEvent) => void) | null} */
    this.onAnchorClick = null;
  }

  init() {
    this.lenis = new Lenis({
      duration: 1.2,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    });

    this.lenis.on('scroll', ScrollTrigger.update);
    this.tick = (t) => {
      this.lenis?.raf(t * 1000);
    };
    gsap.ticker.add(this.tick);
    gsap.ticker.lagSmoothing(0);

    // Smooth anchor navigation integrated with Lenis
    this.onAnchorClick = (event) => {
      const target = /** @type {HTMLElement | null} */ (event.target);
      const anchor = target?.closest('a[href^="#"]');
      // Native skip navigation transfers keyboard focus to the main landmark.
      if (!anchor || anchor.classList.contains('skip-link') || event.defaultPrevented) return;
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const dest = document.getElementById(href.slice(1));
      if (!dest) return;
      event.preventDefault();
      this.lenis?.scrollTo(dest, { offset: -72 });
    };
    document.addEventListener('click', this.onAnchorClick);
  }

  destroy() {
    if (this.onAnchorClick) {
      document.removeEventListener('click', this.onAnchorClick);
      this.onAnchorClick = null;
    }
    if (this.tick) {
      gsap.ticker.remove(this.tick);
      this.tick = null;
    }
    this.lenis?.destroy();
    this.lenis = null;
  }
}
