document.querySelectorAll('.tp-study-mushaf').forEach(reader => {
  const size = reader.querySelector('input[type=range]');
  if (!size) return;
  const loading = reader.querySelector('.study-loading');
  reader.querySelector('form').addEventListener('submit', () => { loading.hidden = false; });
  window.addEventListener('pageshow', () => { loading.hidden = true; });
  const fit = () => { size.max = String(Math.max(34, Math.min(52, 2 * Math.floor(reader.clientWidth / 16)))); };
  fit();
  window.addEventListener('resize', () => { fit(); apply(); });
  try { size.value = localStorage.getItem('tp-reading-size') || size.value; } catch {}
  const apply = () => reader.style.setProperty('--reading-size', size.value + 'px');
  apply();
  size.parentElement.hidden = false;
  size.addEventListener('input', () => {
    apply();
    try { localStorage.setItem('tp-reading-size', size.value); } catch {}
  });
});
