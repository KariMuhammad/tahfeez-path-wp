(() => {
  const choose = document.getElementById('tp-intro-choose');
  if (!choose) return;
  const update = (id, title) => {
    document.getElementById('tp-intro-id').value = id;
    document.getElementById('tp-intro-name').textContent = title;
  };
  const picker = wp.media({
    title: 'Teacher introduction',
    library: { type: ['audio', 'video'] },
    button: { text: 'Use this introduction' },
    multiple: false
  });
  picker.on('select', () => {
    const media = picker.state().get('selection').first().toJSON();
    update(media.id, media.title || media.filename);
  });
  choose.addEventListener('click', () => picker.open());
  document.getElementById('tp-intro-clear').addEventListener('click', () => update(0, ''));
})();
