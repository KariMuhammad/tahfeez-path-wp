wp.customize.bind('ready', () => {
  wp.customize.previewer.bind('tp-edit-section', key => {
    if (typeof key !== 'string' || !key.startsWith('tp_')) return;
    wp.customize.section(key)?.focus();
  });
});
