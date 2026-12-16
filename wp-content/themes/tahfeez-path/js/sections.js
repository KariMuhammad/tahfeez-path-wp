(() => {
  const preference = matchMedia('(prefers-reduced-motion: reduce)');
  if (preference.matches || !window.IntersectionObserver || !Element.prototype.animate) return;
  const active = new Set();
  const observer = new IntersectionObserver(entries => {
    for (const {target, isIntersecting} of entries) {
      if (!isIntersecting) continue;
      observer.unobserve(target);
      if (preference.matches || target.matches(':focus-within')) continue;
      const subtle = target.dataset.motion === 'reduced';
      const animation = target.animate([
        {opacity:subtle ? .85 : .6, transform:subtle ? 'none' : 'translateY(14px)'},
        {opacity:1, transform:'none'}
      ], {duration:subtle ? 160 : 460, easing:'ease-out'});
      active.add(animation);
      animation.onfinish = () => active.delete(animation);
    }
  });
  preference.addEventListener('change', () => {
    if (preference.matches) {
      active.forEach(animation => animation.cancel());
      active.clear();
    }
  });
  document.querySelectorAll(':is(.tp-section,.tp-study):not([data-motion="off"])').forEach(node => observer.observe(node));
})();
