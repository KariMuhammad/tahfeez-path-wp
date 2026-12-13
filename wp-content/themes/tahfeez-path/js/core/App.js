import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';
import SplitText from 'gsap/SplitText';
import DrawSVGPlugin from 'gsap/DrawSVGPlugin';
import MotionPathPlugin from 'gsap/MotionPathPlugin';

import { Preloader } from './Preloader.js';
import { SmoothScroll } from './SmoothScroll.js';
import { HeroScene } from '../modules/HeroScene.js';
import { JourneyPath } from '../modules/JourneyPath.js';
import { Reveals } from '../modules/Reveals.js';
import { Counters } from '../modules/Counters.js';
import { MagneticButtons } from '../modules/MagneticButtons.js';
import { GoldDust } from '../modules/GoldDust.js';

/**
 * Root motion & experience controller.
 * Manages GSAP plugin registration and lifecycle of all scene modules.
 */
export class App {
  constructor() {
    gsap.registerPlugin(ScrollTrigger, SplitText, DrawSVGPlugin, MotionPathPlugin);
    /** @type {Array<{ init: () => void; destroy?: () => void }>} */
    this.modules = [];
    this.destroyed = false;
  }

  async init() {
    await Preloader.run();
    if (this.destroyed) return;

    this.modules = [
      new SmoothScroll(),
      new HeroScene(),
      new Reveals(),
      new JourneyPath(),
      new Counters(),
      new MagneticButtons(),
      new GoldDust('#dust'),
    ];

    // The preloader awaits font readiness, outside the parent matchMedia context.
    // Track the scene's animations separately so a preference change restores CSS.
    this.scene = gsap.context(() => {});
    this.scene.add(() => {
      this.modules.forEach((m) => m.init());
    });
    ScrollTrigger.refresh();
  }

  destroy() {
    this.destroyed = true;
    this.scene?.revert();
    this.modules.forEach((m) => m.destroy?.());
    this.modules = [];
    this.scene = null;
  }
}
