import gsap from 'gsap';

/**
 * Draws the golden S-curve journey path across sections and guides the
 * faceless traveler sprite along it via MotionPathPlugin.
 */
export class JourneyPath {
  constructor() {
    /** @type {gsap.core.Tween | null} */
    this.draw = null;
    /** @type {gsap.core.Tween | null} */
    this.drawGlow = null;
    /** @type {gsap.core.Tween | null} */
    this.walk = null;
  }

  init() {
    const path = document.querySelector('#journey-path');
    const glowPath = document.querySelector('#journey-path-glow');
    const traveler = document.querySelector('#traveler');
    if (!path) return;

    const st = {
      trigger: '.journey',
      start: 'top 60%',
      end: 'bottom 80%',
      scrub: true,
    };

    gsap.set(path, { drawSVG: '0%' });
    this.draw = gsap.to(path, { drawSVG: '100%', ease: 'none', scrollTrigger: st });

    if (glowPath) {
      gsap.set(glowPath, { drawSVG: '0%' });
      this.drawGlow = gsap.to(glowPath, { drawSVG: '100%', ease: 'none', scrollTrigger: st });
    }

    if (traveler) {
      this.walk = gsap.to(traveler, {
        motionPath: {
          path,
          align: path,
          alignOrigin: [0.5, 0.9],
        },
        ease: 'none',
        scrollTrigger: st,
      });
    }
  }

  destroy() {
    this.draw?.kill();
    this.draw = null;
    this.drawGlow?.kill();
    this.drawGlow = null;
    this.walk?.kill();
    this.walk = null;
  }
}
