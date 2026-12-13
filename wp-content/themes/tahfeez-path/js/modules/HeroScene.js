import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';
import SplitText from 'gsap/SplitText';

/**
 * Controls the hero video playback, synchronized GSAP intro timeline,
 * desktop door-zoom + light-flood scroll choreography, and nav theme transitions.
 */
export class HeroScene {
  constructor() {
    /** @type {HTMLVideoElement | null} */
    this.video = null;
    /** @type {SplitText | null} */
    this.split = null;
    /** @type {gsap.core.Timeline | null} */
    this.intro = null;
    /** @type {gsap.core.Timeline | null} */
    this.scrollTl = null;
    /** @type {ScrollTrigger | null} */
    this.navThemeTrigger = null;
    /** @type {gsap.core.Tween | null} */
    this.finalDoorTween = null;
    /** @type {(() => void) | null} */
    this.onVideoEnded = null;
    /** @type {gsap.MatchMedia | null} */
    this.mm = null;
  }

  init() {
    this.video = document.querySelector('.hero__video');
    const titleEl = document.querySelector('.hero__title');
    if (titleEl) {
      this.split = SplitText.create(titleEl, { type: 'lines,words', mask: 'lines' });
    }

    // Intro timeline synced to video beats (0.2s -> 3.5s door opening)
    this.intro = gsap.timeline({ defaults: { ease: 'power4.out' } })
      .from('.nav', { y: -30, autoAlpha: 0, duration: 1 }, 0.2)
      .from('.hero__eyebrow', { y: 20, autoAlpha: 0, duration: 0.9 }, 0.8);

    if (this.split?.words?.length) {
      this.intro.from(this.split.words, { yPercent: 110, stagger: 0.06, duration: 1.1 }, 1.4);
    }

    this.intro
      .from('.hero__sub, .hero__chips-wrap, .hero__cta > *', { y: 24, autoAlpha: 0, stagger: 0.08, duration: 0.95 }, 2.4)
      .to('.hero__glow', { opacity: 1, scale: 1.4, duration: 2.5, ease: 'sine.inOut' }, 3.5);

    // Desktop-only video playback + freeze on open-door last frame + pin & zoom into door
    this.mm = gsap.matchMedia();
    this.mm.add('(min-width: 768px)', () => {
      if (this.video) {
        this.onVideoEnded = () => {
          this.video?.pause();
        };
        this.video.addEventListener('ended', this.onVideoEnded);
        this.video.classList.remove('tp-blocked');
        this.video.play().catch(() => this.video.classList.add('tp-blocked'));
      }

      this.scrollTl = gsap.timeline({
        scrollTrigger: {
          trigger: '.hero',
          start: 'top top',
          end: '+=120%',
          scrub: 1,
          pin: true,
        },
      })
        .to('.hero__video', { scale: 1.6, transformOrigin: '50% 45%', ease: 'none' }, 0)
        .to('.hero__content, .hero__scroll-hint', { yPercent: -20, autoAlpha: 0, ease: 'none' }, 0)
        .to('.hero__flood', { clipPath: 'circle(150% at 50% 45%)', ease: 'none' }, 0.3);

      return () => {
        if (this.video && this.onVideoEnded) {
          this.video.pause();
          this.video.removeEventListener('ended', this.onVideoEnded);
        }
        this.scrollTl?.kill();
        this.scrollTl = null;
      };
    });

    // Section 7 Final CTA doorway subtle light flood bloom on scroll
    const finalBg = document.querySelector('.final-cta__bg');
    if (finalBg) {
      this.finalDoorTween = gsap.fromTo(
        finalBg,
        { scale: 1, opacity: 0.45 },
        {
          scale: 1.18,
          opacity: 0.78,
          ease: 'none',
          scrollTrigger: {
            trigger: '.final-cta',
            start: 'top 85%',
            end: 'center center',
            scrub: true,
          },
        }
      );
    }
  }

  destroy() {
    if (this.video && this.onVideoEnded) {
      this.video.removeEventListener('ended', this.onVideoEnded);
      this.onVideoEnded = null;
    }
    this.video?.pause();
    this.mm?.revert();
    this.mm = null;
    this.intro?.kill();
    this.intro = null;
    this.scrollTl?.kill();
    this.scrollTl = null;
    this.navThemeTrigger?.kill();
    this.navThemeTrigger = null;
    this.finalDoorTween?.kill();
    this.finalDoorTween = null;
    this.split?.revert();
    this.split = null;
  }
}
