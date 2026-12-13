import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';

/**
 * Orchestrates scroll reveals, 3-layer parallax, pinned horizontal Memorize
 * cards, quick-card hover tilt, revision ring fill, and AI tutor typing cues.
 */
export class Reveals {
  constructor() {
    /** @type {ScrollTrigger[]} */
    this.triggers = [];
    /** @type {gsap.core.Tween[]} */
    this.tweens = [];
    /** @type {gsap.core.Timeline[]} */
    this.timelines = [];
    /** @type {gsap.MatchMedia | null} */
    this.mm = null;
    /** @type {Array<{ el: HTMLElement; move: (e: PointerEvent) => void; leave: () => void }>} */
    this.tiltHandlers = [];
  }

  init() {
    // 1. Staggered section/card reveals
    const batches = ScrollTrigger.batch('[data-reveal]', {
      start: 'top 88%',
      once: true,
      onEnter: (els) =>
        gsap.fromTo(
          els,
          { y: 40, autoAlpha: 0 },
          {
            y: 0,
            autoAlpha: 1,
            stagger: 0.12,
            duration: 1,
            ease: 'power3.out',
            overwrite: true,
          }
        ),
    });
    this.triggers.push(...batches);

    // 2. 3-Layer parallax (Section 2 LEARN + decorative elements)
    gsap.utils.toArray('[data-parallax]').forEach((el) => {
      const node = /** @type {HTMLElement} */ (el);
      const amount = Number(node.dataset.parallax) || 15;
      const tw = gsap.to(node, {
        yPercent: -amount,
        ease: 'none',
        scrollTrigger: {
          trigger: node.closest('.learn-stage') || node,
          scrub: true,
        },
      });
      this.tweens.push(tw);
    });

    // 3. Section 3 MEMORIZE: Horizontal pinned scroll on desktop/tablet
    this.mm = gsap.matchMedia();
    this.mm.add('(min-width: 601px)', () => {
      const track = /** @type {HTMLElement | null} */ (document.querySelector('.memorize-track'));
      const viewport = /** @type {HTMLElement | null} */ (document.querySelector('.memorize-viewport'));
      if (!track || !viewport) return;

      const getDistance = () => Math.max(0, track.scrollWidth - viewport.clientWidth);

      const horiz = gsap.to(track, {
        x: () => (document.documentElement.dir === 'rtl' ? getDistance() : -getDistance()),
        ease: 'none',
        scrollTrigger: {
          trigger: '.step-memorize',
          start: 'top 12%',
          end: () => `+=${Math.max(400, getDistance() + 180)}`,
          pin: true,
          scrub: 1,
          invalidateOnRefresh: true,
        },
      });
      this.tweens.push(horiz);

      return () => {
        horiz.scrollTrigger?.kill();
        horiz.kill();
      };
    });

    // 4. Section 4 GROW: Revision streak circular ring DrawSVG
    const ring = document.querySelector('#streak-ring-progress');
    if (ring) {
      gsap.set(ring, { drawSVG: '0%' });
      const ringTween = gsap.to(ring, {
        drawSVG: '88%',
        duration: 1.4,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: ring,
          start: 'top 86%',
          once: true,
        },
      });
      this.tweens.push(ringTween);
    }

    // 5. Section 4 GROW: Ask AI Tutor chat bubble typing cadence
    const bubbles = gsap.utils.toArray('#ai-chat-feed .chat-bubble');
    if (bubbles.length) {
      const chatTl = gsap.timeline({
        scrollTrigger: {
          trigger: '#ai-chat-feed',
          start: 'top 86%',
          once: true,
        },
      }).from(bubbles, {
        y: 16,
        autoAlpha: 0,
        stagger: 0.45,
        duration: 0.55,
        ease: 'power3.out',
      });
      this.timelines.push(chatTl);
    }

    // 6. Section 1 Quick-Access hover tilt (desktop fine pointer only)
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      document.querySelectorAll('.quick-card').forEach((card) => {
        const el = /** @type {HTMLElement} */ (card);
        const rotX = gsap.quickTo(el, 'rotationX', { duration: 0.35, ease: 'power3.out' });
        const rotY = gsap.quickTo(el, 'rotationY', { duration: 0.35, ease: 'power3.out' });

        const move = (e) => {
          const rect = el.getBoundingClientRect();
          const nx = (e.clientX - rect.left) / rect.width - 0.5;
          const ny = (e.clientY - rect.top) / rect.height - 0.5;
          rotX(-ny * 10);
          rotY(nx * 10);
        };
        const leave = () => {
          rotX(0);
          rotY(0);
        };

        el.addEventListener('pointermove', move);
        el.addEventListener('pointerleave', leave);
        this.tiltHandlers.push({ el, move, leave });
      });
    }
  }

  destroy() {
    this.mm?.revert();
    this.mm = null;
    this.triggers.forEach((t) => t.kill());
    this.triggers = [];
    this.tweens.forEach((tw) => tw.kill());
    this.tweens = [];
    this.timelines.forEach((tl) => tl.kill());
    this.timelines = [];
    this.tiltHandlers.forEach(({ el, move, leave }) => {
      el.removeEventListener('pointermove', move);
      el.removeEventListener('pointerleave', leave);
      gsap.set(el, { clearProps: 'transform' });
    });
    this.tiltHandlers = [];
  }
}
