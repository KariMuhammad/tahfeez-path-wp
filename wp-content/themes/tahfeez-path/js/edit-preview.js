// Use the native Customizer channel so the preview also works in subdirectory installs.
wp.customize.bind('preview-ready', () => {
  const arabic = document.documentElement.dir === 'rtl';
  const sections = [
    ['.hero', 'hero', 'Hero', 'المقدمة'],
    ['#quick-access', 'quick-access', 'Quick access', 'الوصول السريع'],
    ['#learn', 'learn', 'Learn', 'تعلّم'],
    ['#memorize', 'memorize', 'Memorize', 'احفظ'],
    ['#grow', 'grow', 'Grow', 'ارتقِ'],
    ['#impact', 'milestones', 'Milestones', 'الأرقام'],
    ['#stories', 'testimonials', 'Testimonials', 'الشهادات'],
    ['.final-cta', 'final-cta', 'Closing invitation', 'الدعوة الختامية'],
    ['.site-footer', 'brand', 'Brand', 'الهوية']
  ];
  for (const [selector, key, en, ar] of sections) {
    const section = document.querySelector(selector);
    if (!section || section.querySelector('.tp-edit-shortcut')) continue;
    if (getComputedStyle(section).position === 'static') section.style.position = 'relative';
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'tp-edit-shortcut';
    button.textContent = arabic ? '✎ تحرير ' + ar : '✎ Edit ' + en;
    button.addEventListener('click', () => wp.customize.preview.send('tp-edit-section', 'tp_' + key));
    section.append(button);
  }
});
