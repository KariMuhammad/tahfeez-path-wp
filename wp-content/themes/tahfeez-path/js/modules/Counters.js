import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';

/**
 * Animates stat band numeric counters from zero upon entering the viewport.
 */
export class Counters {
  constructor() {
    /** @type {ScrollTrigger[]} */
    this.triggers = [];
    /** @type {gsap.core.Tween[]} */
    this.tweens = [];
    this.labels = new Map();
  }

  init() {
    const items = gsap.utils.toArray('[data-count-to]');
    if (!items.length) return;

    items.forEach((node) => {
      const el = /** @type {HTMLElement} */ (node);
      const target = Number(el.dataset.countTo || 0);
      const prefix = el.dataset.countPrefix || '';
      const suffix = el.dataset.countSuffix || '';
      const state = { val: 0 };

      this.labels.set(el, el.textContent);
      el.textContent = `${prefix}0${suffix}`;

      const tween = gsap.to(state, {
        val: target,
        duration: 1.6,
        ease: 'power3.out',
        paused: true,
        onUpdate: () => {
          el.textContent = `${prefix}${Math.round(state.val)}${suffix}`;
        },
      });

      const st = ScrollTrigger.create({
        trigger: el,
        start: 'top 90%',
        once: true,
        onEnter: () => tween.play(),
      });

      this.tweens.push(tween);
      this.triggers.push(st);
    });
  }

  destroy() {
    this.triggers.forEach((st) => st.kill());
    this.triggers = [];
    this.tweens.forEach((tw) => tw.kill());
    this.tweens = [];
    this.labels.forEach((label, el) => { el.textContent = label; });
    this.labels.clear();
  }
}
