// Fail closed, even on a cached page. No storage, network or free-form values.
(() => {
  function emit(event, source) {
    if (window.tpMeasurementConsent?.() === true) {
      window.dispatchEvent(new CustomEvent('tp:measurement', {detail:{event, source}}));
    }
  }
  const source = new URLSearchParams(location.search).get('utm_source');
  if (['google','facebook','instagram','meta'].includes(source)) emit('campaign', source);
  document.addEventListener('click', e => {
    const link = e.target.closest('a[href]');
    if (link?.hostname === 'wa.me') emit('whatsapp');
  });
})();
