import gsap from 'gsap';

/**
 * Adds quickTo magnetic pull on primary buttons and the soft gold cursor aura on desktop.
 */
export class MagneticButtons {
  constructor() {
    /** @type {Array<{ el: HTMLElement; move: (e: PointerEvent) => void; leave: () => void }>} */
    this.bindings = [];
    /** @type {((e: PointerEvent) => void) | null} */
    this.onWindowMove = null;
    /** @type {(() => void) | null} */
    this.onWindowLeave = null;
    /** @type {HTMLElement | null} */
    this.cursorGlow = null;
  }

  init() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      return;
    }

    const strength = 0.35;
    document.querySelectorAll('.magnetic').forEach((node) => {
      const el = /** @type {HTMLElement} */ (node);
      const xTo = gsap.quickTo(el, 'x', { duration: 0.45, ease: 'power3.out' });
      const yTo = gsap.quickTo(el, 'y', { duration: 0.45, ease: 'power3.out' });

      const move = (e) => {
        const rect = el.getBoundingClientRect();
        const dx = e.clientX - (rect.left + rect.width / 2);
        const dy = e.clientY - (rect.top + rect.height / 2);
        xTo(dx * strength);
        yTo(dy * strength);
      };

      const leave = () => {
        xTo(0);
        yTo(0);
      };

      el.addEventListener('pointermove', move);
      el.addEventListener('pointerleave', leave);
      this.bindings.push({ el, move, leave });
    });

    // Soft gold desktop cursor glow
    this.cursorGlow = document.querySelector('.cursor-glow');
    if (this.cursorGlow) {
      const gx = gsap.quickTo(this.cursorGlow, 'x', { duration: 0.5, ease: 'power3.out' });
      const gy = gsap.quickTo(this.cursorGlow, 'y', { duration: 0.5, ease: 'power3.out' });

      this.onWindowMove = (e) => {
        if (this.cursorGlow && this.cursorGlow.style.opacity !== '1') {
          this.cursorGlow.style.opacity = '1';
        }
        gx(e.clientX);
        gy(e.clientY);
      };

      this.onWindowLeave = () => {
        if (this.cursorGlow) this.cursorGlow.style.opacity = '0';
      };

      window.addEventListener('pointermove', this.onWindowMove, { passive: true });
      document.addEventListener('pointerleave', this.onWindowLeave);
    }
  }

  destroy() {
    this.bindings.forEach(({ el, move, leave }) => {
      el.removeEventListener('pointermove', move);
      el.removeEventListener('pointerleave', leave);
      gsap.set(el, { clearProps: 'x,y' });
    });
    this.bindings = [];

    if (this.onWindowMove) {
      window.removeEventListener('pointermove', this.onWindowMove);
      this.onWindowMove = null;
    }
    if (this.onWindowLeave) {
      document.removeEventListener('pointerleave', this.onWindowLeave);
      this.onWindowLeave = null;
    }
    if (this.cursorGlow) {
      this.cursorGlow.style.opacity = '0';
      this.cursorGlow = null;
    }
  }
}
