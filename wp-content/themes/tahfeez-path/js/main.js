import gsap from 'gsap';
import { App } from './core/App.js';
import './site.js';

// Full cinematic GSAP + Lenis choreography when motion is permitted
const mm = gsap.matchMedia();
mm.add('(prefers-reduced-motion: no-preference)', () => {
  const app = new App();
  const root = document.documentElement;
  root.classList.add('tp-animated');
  const timer = setTimeout(() => { document.getElementById('preloader').hidden = true; }, 4000);
  app.init().catch((error) => {
    console.error(error);
    root.classList.remove('tp-animated');
    app.destroy();
  }).finally(() => clearTimeout(timer));
  return () => {
    clearTimeout(timer);
    root.classList.remove('tp-animated');
    app.destroy();
  };
});
