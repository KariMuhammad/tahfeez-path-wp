import gsap from 'gsap';

/**
 * Draws the Tahfeez Path horseshoe arch and golden path with DrawSVG,
 * waits briefly for font readiness, then reveals the hero stage.
 */
export class Preloader {
  /**
   * Executes the preloader entrance and resolves once the curtain has exited.
   * @returns {Promise<void>}
   */
  static async run() {
    const el = document.getElementById('preloader');
    if (!el) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
      el.hidden = true;
      return;
    }

    const arch = el.querySelector('#preloader-arch');
    const path = el.querySelector('#preloader-path');
    const star = el.querySelector('#preloader-star');
    const label = el.querySelector('.preloader__label');

    const fontWait = document.fonts
      ? Promise.race([document.fonts.ready, new Promise((r) => setTimeout(r, 900))])
      : Promise.resolve();

    await new Promise((resolve) => {
      const tl = gsap.timeline({
        defaults: { ease: 'power3.out' },
        onComplete: async () => {
          await fontWait;
          gsap.to(el, {
            autoAlpha: 0,
            duration: 0.45,
            ease: 'power2.out',
            onComplete: () => {
              el.hidden = true;
              resolve();
            },
          });
        },
      });

      if (arch) {
        gsap.set(arch, { drawSVG: '0%' });
        tl.to(arch, { drawSVG: '100%', duration: 0.55 }, 0);
      }
      if (path) {
        gsap.set(path, { drawSVG: '0%' });
        tl.to(path, { drawSVG: '100%', duration: 0.5 }, 0.22);
      }
      if (star) {
        tl.from(star, { scale: 0.4, autoAlpha: 0, transformOrigin: '50% 50%', duration: 0.4 }, 0.35);
      }
      if (label) {
        tl.from(label, { y: 10, autoAlpha: 0, duration: 0.4 }, 0.3);
      }
    });
  }
}
