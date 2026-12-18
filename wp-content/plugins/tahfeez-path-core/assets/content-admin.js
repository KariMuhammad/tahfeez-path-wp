(() => {
  const moveNode = (container, node, ref) => {
    if (typeof container.moveBefore === 'function') {
      container.moveBefore(node, ref);
    } else {
      container.insertBefore(node, ref);
    }
  };

  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const validateNumericField = (el) => {
    if (!el.matches?.('input[data-tp-int-min], input[data-tp-positive-price]')) return;
    if (el.validity.badInput) {
      el.setCustomValidity('Enter a valid number.');
      return;
    }
    const raw = el.value.trim();
    if (el.hasAttribute('data-tp-int-min')) {
      const min = Number(el.dataset.tpIntMin || '1');
      const max = Number(el.dataset.tpIntMax || '1000');
      if (!/^\d+$/.test(raw)) {
        el.setCustomValidity(`Enter a whole number from ${min} to ${max}.`);
        return;
      }
      const n = Number(raw);
      if (n < min || n > max) {
        el.setCustomValidity(`Enter a whole number from ${min} to ${max}.`);
        return;
      }
      el.setCustomValidity('');
      return;
    }
    if (el.hasAttribute('data-tp-positive-price')) {
      if (!/^\d+(?:\.\d{1,2})?$/.test(raw) || Number(raw) <= 0) {
        el.setCustomValidity('Enter a positive price in USD (up to 2 decimal places).');
        return;
      }
      el.setCustomValidity('');
    }
  };

  const flagged = new WeakSet();
  const dirty = new WeakSet();

  const isFieldUserInvalid = (el) => {
    if (el.matches(':user-invalid')) return true;
    return dirty.has(el) && !el.validity.valid;
  };

  const syncFieldAria = (el, forceCheck = false) => {
    if (!el.matches?.('input, select, textarea')) return;
    if (forceCheck) {
      dirty.add(el);
      validateNumericField(el);
    }
    const invalid = isFieldUserInvalid(el);
    el.classList.toggle('tp-user-invalid', invalid);
    if (invalid) {
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
    }
  };

  const announce = (repeater, message) => {
    const status = repeater.querySelector('[data-tp-status]');
    if (!status) return;
    status.textContent = '';
    requestAnimationFrame(() => {
      status.textContent = message;
    });
  };

  const reindexRepeater = (repeater) => {
    const rowsWrap = repeater.querySelector('[data-tp-rows]');
    if (!rowsWrap) return;
    const rows = Array.from(rowsWrap.children).filter((el) => el.matches('[data-tp-row]'));
    const emptyHint = repeater.querySelector('[data-tp-empty-hint]');
    if (emptyHint) emptyHint.hidden = rows.length > 0;

    const key = repeater.dataset.tpRepeater || 'item';
    const prefix = repeater.dataset.tpPrefix || 'tp_items';
    const label = repeater.dataset.tpItemLabel || 'Item';

    rows.forEach((row, idx) => {
      const num = idx + 1;
      const titleEl = row.querySelector('[data-tp-row-title]');
      if (titleEl) titleEl.textContent = `${label} #${num}`;

      const upBtn = row.querySelector('[data-tp-move="-1"]');
      const downBtn = row.querySelector('[data-tp-move="1"]');
      const removeBtn = row.querySelector('[data-tp-remove]');
      if (upBtn) {
        upBtn.disabled = idx === 0;
        upBtn.setAttribute('aria-label', `Move ${label} ${num} up`);
      }
      if (downBtn) {
        downBtn.disabled = idx === rows.length - 1;
        downBtn.setAttribute('aria-label', `Move ${label} ${num} down`);
      }
      if (removeBtn) {
        removeBtn.setAttribute('aria-label', `Remove ${label} ${num}`);
      }

      row.querySelectorAll('[data-tp-field]').forEach((input) => {
        const fieldKey = input.dataset.tpField;
        const fieldId = `tp-${key}-${idx}-${fieldKey}`;
        input.name = `${prefix}[${idx}][${fieldKey}]`;
        input.id = fieldId;
        const wrap = input.closest('.tp-field');
        if (!wrap) return;
        const fieldLabel = wrap.querySelector('label');
        if (fieldLabel) fieldLabel.htmlFor = fieldId;
        const errorEl = wrap.querySelector('.tp-field-error');
        if (errorEl) {
          const errId = `${fieldId}-error`;
          errorEl.id = errId;
          input.dataset.error = errId;
          if (input.getAttribute('aria-invalid') === 'true') {
            linkError(input, true);
          }
        }
      });
    });
  };

  const createRowFromTemplate = (repeater, values = null) => {
    const template = repeater.querySelector('template[data-tp-template]');
    if (!template || !template.content.firstElementChild) return null;
    const row = template.content.firstElementChild.cloneNode(true);
    if (values && typeof values === 'object') {
      row.querySelectorAll('[data-tp-field]').forEach((input) => {
        const fieldKey = input.dataset.tpField;
        if (!(fieldKey in values)) return;
        if (input.type === 'checkbox') {
          input.checked = Boolean(values[fieldKey]);
        } else {
          input.value = values[fieldKey] == null ? '' : String(values[fieldKey]);
        }
      });
    }
    return row;
  };

  const initRepeater = (repeater) => {
    const rowsWrap = repeater.querySelector('[data-tp-rows]');
    if (!rowsWrap) return;
    reindexRepeater(repeater);

    repeater.addEventListener('click', (event) => {
      const addBtn = event.target.closest('[data-tp-add]');
      if (addBtn && repeater.contains(addBtn)) {
        const row = createRowFromTemplate(repeater);
        if (!row) return;
        rowsWrap.append(row);
        reindexRepeater(repeater);
        row.querySelectorAll('input, select, textarea').forEach((el) => {
          if (el.hasAttribute('aria-invalid')) el.setAttribute('aria-invalid', 'false');
        });
        const label = repeater.dataset.tpItemLabel || 'Item';
        const total = rowsWrap.querySelectorAll('[data-tp-row]').length;
        announce(repeater, `Added ${label} ${total} of ${total}.`);
        const firstInput = row.querySelector('input:not([type="hidden"]), select, textarea');
        if (firstInput) firstInput.focus();
        return;
      }

      const resetBtn = event.target.closest('[data-tp-reset-plans]');
      if (resetBtn && repeater.contains(resetBtn)) {
        const jsonEl = document.getElementById('tp-default-plans-json');
        if (!jsonEl) return;
        let defaults;
        try {
          defaults = JSON.parse(jsonEl.textContent || '[]');
        } catch {
          return;
        }
        if (!Array.isArray(defaults) || defaults.length === 0) return;
        const freshRows = defaults
          .map((item) => createRowFromTemplate(repeater, item))
          .filter(Boolean);
        rowsWrap.replaceChildren(...freshRows);
        reindexRepeater(repeater);
        rowsWrap.querySelectorAll('input, select, textarea').forEach((el) => {
          dirty.delete(el);
          flagged.delete(el);
          el.classList.remove('tp-user-invalid');
          if (el.setCustomValidity) el.setCustomValidity('');
          if (el.hasAttribute('aria-invalid')) el.setAttribute('aria-invalid', 'false');
          linkError(el, false);
        });
        announce(repeater, `Loaded ${freshRows.length} default plans. Save changes to apply.`);
        return;
      }

      const moveBtn = event.target.closest('[data-tp-move]');
      if (moveBtn && repeater.contains(moveBtn)) {
        const row = moveBtn.closest('[data-tp-row]');
        if (!row) return;
        const delta = Number(moveBtn.dataset.tpMove);
        if (delta < 0) {
          const prev = row.previousElementSibling;
          if (!prev) return;
          moveNode(rowsWrap, row, prev);
        } else if (delta > 0) {
          const next = row.nextElementSibling;
          if (!next) return;
          moveNode(rowsWrap, next, row);
        }
        reindexRepeater(repeater);

        const rows = Array.from(rowsWrap.children).filter((el) => el.matches('[data-tp-row]'));
        const newIdx = rows.indexOf(row);
        const label = repeater.dataset.tpItemLabel || 'Item';
        announce(repeater, `Moved ${label} to position ${newIdx + 1} of ${rows.length}.`);

        let focusTarget = moveBtn;
        if (moveBtn.disabled) {
          const fallbackSelector = delta < 0 ? '[data-tp-move="1"]' : '[data-tp-move="-1"]';
          const siblingMove = row.querySelector(fallbackSelector);
          focusTarget = siblingMove && !siblingMove.disabled
            ? siblingMove
            : (row.querySelector('[data-tp-remove]') || moveBtn);
        }
        if (focusTarget && document.activeElement !== focusTarget) {
          focusTarget.focus({ preventScroll: true });
        }
        return;
      }

      const removeBtn = event.target.closest('[data-tp-remove]');
      if (removeBtn && repeater.contains(removeBtn)) {
        const row = removeBtn.closest('[data-tp-row]');
        if (!row) return;
        const rows = Array.from(rowsWrap.children).filter((el) => el.matches('[data-tp-row]'));
        const idx = rows.indexOf(row);
        const nextRow = rows[idx + 1] || rows[idx - 1] || null;
        row.remove();
        reindexRepeater(repeater);

        const remaining = rowsWrap.querySelectorAll('[data-tp-row]').length;
        const label = repeater.dataset.tpItemLabel || 'Item';
        announce(repeater, `Removed ${label}. ${remaining} remaining.`);

        const nextFocus = nextRow
          ? (nextRow.querySelector('[data-tp-remove]') || nextRow.querySelector('input, select, textarea'))
          : repeater.querySelector('[data-tp-add]');
        if (nextFocus) nextFocus.focus();
      }
    });
  };

  document.querySelectorAll('[data-tp-repeater]').forEach(initRepeater);

  document.querySelectorAll('[data-tp-validate-form]').forEach((form) => {
    form.querySelectorAll('input, select, textarea').forEach((el) => {
      if (!el.hasAttribute('aria-invalid') && el.type !== 'hidden' && el.type !== 'submit') {
        el.setAttribute('aria-invalid', 'false');
      }
    });

    form.addEventListener('blur', (event) => {
      if (event.target.matches('input, select, textarea')) {
        syncFieldAria(event.target, true);
      }
    }, true);

    form.addEventListener('input', (event) => {
      const el = event.target;
      if (!el.matches('input, select, textarea')) return;
      if (el.setCustomValidity) el.setCustomValidity('');
      validateNumericField(el);
      if (el.hasAttribute('aria-invalid')) {
        syncFieldAria(el, false);
      }
    });

    form.addEventListener('change', (event) => {
      if (event.target.matches('input, select, textarea')) {
        syncFieldAria(event.target, true);
      }
    }, true);

    form.addEventListener('invalid', (event) => {
      syncFieldAria(event.target, true);
    }, true);

    form.addEventListener('submit', (event) => {
      const fields = Array.from(form.querySelectorAll('input, select, textarea'));
      fields.forEach(validateNumericField);
      const firstInvalid = fields.find((el) => el.willValidate && !el.validity.valid);
      if (firstInvalid) {
        event.preventDefault();
        fields.forEach((el) => {
          if (el.willValidate && !el.validity.valid) syncFieldAria(el, true);
        });
        firstInvalid.focus();
        firstInvalid.reportValidity();
      }
    });
  });
})();
