import { SiteUI } from './modules/SiteUI.js';

export async function enhance() {
  if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
    await import('@oddbird/popover-polyfill');
  }
  new SiteUI().init();
  document.documentElement.classList.add('tp-enhanced');
}
enhance().catch(console.error);
