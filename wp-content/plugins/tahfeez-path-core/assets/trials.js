(function () {
	'use strict';

	const cfg = window.tpTrialsConfig || {};
	const msgs = cfg.messages || {};
	const prefs = cfg.preferences || { any: 'Any teacher', female: 'Female teacher', male: 'Male teacher' };
	const whatsappBase = typeof cfg.whatsappBase === 'string' ? cfg.whatsappBase : '';

	const TZ_ALIASES = {
		'Asia/Calcutta': 'Asia/Kolkata',
		'Asia/Katmandu': 'Asia/Kathmandu',
		'Asia/Rangoon': 'Asia/Yangon',
		'Asia/Saigon': 'Asia/Ho_Chi_Minh',
		'Europe/Kiev': 'Europe/Kyiv',
		'America/Buenos_Aires': 'America/Argentina/Buenos_Aires',
		'Pacific/Ponape': 'Pacific/Pohnpei',
		'Pacific/Truk': 'Pacific/Chuuk',
		'US/Eastern': 'America/New_York',
		'US/Central': 'America/Chicago',
		'US/Mountain': 'America/Denver',
		'US/Pacific': 'America/Los_Angeles'
	};

	const msg = (key, fallback) => (typeof msgs[key] === 'string' && msgs[key] ? msgs[key] : fallback);

	const announcer = document.createElement('div');
	announcer.setAttribute('aria-live', 'polite');
	announcer.setAttribute('aria-atomic', 'true');
	announcer.style.cssText = 'position:absolute;clip-path:inset(50%);overflow:hidden;width:1px;height:1px;margin:-1px;padding:0;border:0;white-space:nowrap;';

	let announceTimer = null;
	let announcedField = null;
	const interacted = new WeakSet();
	const announced = new WeakSet();
	const formatters = new Map();

	const getFormatter = (timeZone) => {
		if (!formatters.has(timeZone)) {
			formatters.set(
				timeZone,
				new Intl.DateTimeFormat('en-CA', {
					timeZone,
					year: 'numeric',
					month: '2-digit',
					day: '2-digit',
					hour: '2-digit',
					minute: '2-digit',
					hourCycle: 'h23'
				})
			);
		}
		return formatters.get(timeZone);
	};

	const partsInTimeZone = (utcMs, timeZone) => {
		const parts = getFormatter(timeZone).formatToParts(new Date(utcMs));
		const out = {};
		for (const part of parts) {
			if (part.type !== 'literal') {
				out[part.type] = Number(part.value);
			}
		}
		return out;
	};

	const offsetAtUtcMs = (utcMs, timeZone) => {
		const p = partsInTimeZone(utcMs, timeZone);
		const localAsUtc = Date.UTC(p.year, p.month - 1, p.day, p.hour, p.minute, 0);
		return localAsUtc - utcMs;
	};

	const validateLocalDateTime = (rawValue, timeZone) => {
		const trimmed = (rawValue || '').trim();
		if (!trimmed) {
			return { ok: true, error: '' };
		}
		if (!timeZone) {
			return { ok: false, error: msg('requiredTimezone', 'Please select your time zone.') };
		}

		const match = trimmed.match(/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2})(?::(\d{2}))?$/);
		if (!match) {
			return { ok: false, error: msg('invalidDateTime', 'Please enter a valid local date and time.') };
		}

		const year = Number(match[1]);
		const month = Number(match[2]);
		const day = Number(match[3]);
		const hour = Number(match[4]);
		const minute = Number(match[5]);

		const calendarCheck = new Date(Date.UTC(year, month - 1, day));
		if (
			calendarCheck.getUTCFullYear() !== year ||
			calendarCheck.getUTCMonth() + 1 !== month ||
			calendarCheck.getUTCDate() !== day ||
			hour > 23 ||
			minute > 59
		) {
			return { ok: false, error: msg('invalidDateTime', 'Please enter a valid local date and time.') };
		}

		let resolvedUtcMs = null;

		if (typeof globalThis.Temporal !== 'undefined' && typeof globalThis.Temporal.ZonedDateTime !== 'undefined') {
			try {
				const zdt = globalThis.Temporal.ZonedDateTime.from(
					{ year, month, day, hour, minute, timeZone },
					{ disambiguation: 'reject' }
				);
				resolvedUtcMs = Number(zdt.epochMilliseconds);
			} catch (err) {
				if (err instanceof RangeError) {
					try {
						const earlier = globalThis.Temporal.ZonedDateTime.from(
							{ year, month, day, hour, minute, timeZone },
							{ disambiguation: 'earlier' }
						);
						const later = globalThis.Temporal.ZonedDateTime.from(
							{ year, month, day, hour, minute, timeZone },
							{ disambiguation: 'later' }
						);
						if (earlier.epochMilliseconds !== later.epochMilliseconds && earlier.toPlainDateTime().equals(later.toPlainDateTime())) {
							return { ok: false, error: msg('dstOverlap', 'This time repeats during a Daylight Saving Time transition.') };
						}
					} catch (_) {
						// Fall through to gap error.
					}
					return { ok: false, error: msg('dstGap', 'This time does not exist in the selected time zone due to a Daylight Saving Time change.') };
				}
				return { ok: false, error: msg('invalidDateTime', 'Please enter a valid local date and time.') };
			}
		} else {
			try {
				const guess = Date.UTC(year, month - 1, day, hour, minute, 0);
				const approx = guess - offsetAtUtcMs(guess, timeZone);
				const probeOffsets = new Set([
					offsetAtUtcMs(approx, timeZone),
					offsetAtUtcMs(approx - 7200000, timeZone),
					offsetAtUtcMs(approx + 7200000, timeZone)
				]);
				const matches = new Set();
				for (const off of probeOffsets) {
					const cand = guess - off;
					const p = partsInTimeZone(cand, timeZone);
					if (p.year === year && p.month === month && p.day === day && p.hour === hour && p.minute === minute) {
						matches.add(cand);
					}
				}
				if (matches.size === 0) {
					return { ok: false, error: msg('dstGap', 'This time does not exist in the selected time zone due to a Daylight Saving Time change.') };
				}
				if (matches.size > 1) {
					return { ok: false, error: msg('dstOverlap', 'This time repeats during a Daylight Saving Time transition.') };
				}
				resolvedUtcMs = matches.values().next().value;
			} catch (_) {
				return { ok: false, error: msg('requiredTimezone', 'Please select your time zone.') };
			}
		}

		const now = Date.now();
		if (resolvedUtcMs <= now) {
			return { ok: false, error: msg('pastTime', 'Please choose a future date and time.') };
		}


		return { ok: true, error: '' };
	};

	const linkError = (el, shown) => {
		const errorId = el.dataset.error;
		if (!errorId) return;
		const ids = (el.getAttribute('aria-describedby') || '')
			.split(/\s+/)
			.filter((id) => id && id !== errorId);
		if (shown) ids.push(errorId);
		if (ids.length) {
			el.setAttribute('aria-describedby', ids.join(' '));
		} else {
			el.removeAttribute('aria-describedby');
		}
	};

	const spokenText = (node) => {
		if (!node) return '';
		const copy = node.cloneNode(true);
		copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
		return (copy.textContent || '').replace(/\s+/g, ' ').trim();
	};

	const announceError = (el, errorEl) => {
		if (!errorEl) return;
		const labelNode = el.labels && el.labels[0] ? el.labels[0] : null;
		const prefix = labelNode ? spokenText(labelNode) + ': ' : '';
		clearTimeout(announceTimer);
		announcer.textContent = '';
		announcedField = el;
		announceTimer = setTimeout(() => {
			announcer.textContent = prefix + spokenText(errorEl);
		}, 400);
	};

	const getControlGroup = (form, el) => {
		if (el.type === 'radio' && el.name) {
			return Array.from(form.querySelectorAll(`input[type="radio"][name="${CSS.escape(el.name)}"]`));
		}
		return [el];
	};

	const validateControl = (form, el) => {
		const tzSelect = form.querySelector('[data-tp-timezone]');
		const name = el.name || '';
		let errorMsg = '';

		if (name === 'track') {
			if (!el.value) {
				errorMsg = msg('requiredTrack', 'Please choose a starting track or program.');
			}
		} else if (name === 'preference') {
			if (!el.value || !Object.prototype.hasOwnProperty.call(prefs, el.value.toLowerCase())) {
				errorMsg = msg('requiredTeacher', 'Please choose a teacher preference.');
			}
		} else if (name === 'minutes') {
			const group = getControlGroup(form, el);
			const checked = group.find((r) => r.checked && !r.disabled);
			if (!checked) {
				errorMsg = msg('requiredDuration', 'Please choose a preferred regular lesson duration.');
			}
		} else if (name === 'name') {
			const val = el.value.trim();
			if (val.length < 2 || val.length > 150) {
				errorMsg = msg('requiredName', 'Please enter your full name.');
			}
		} else if (name === 'email') {
			const val = el.value.trim();
			el.setCustomValidity('');
			if (!val || el.validity.typeMismatch || val.length > 190 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
				errorMsg = msg('requiredEmail', 'Please enter a valid email address.');
			}
		} else if (name === 'phone') {
			const val = el.value.trim();
			if (val) {
				const digits = val.replace(/\D/g, '');
				if (val.length > 32 || !/^\+?[0-9 ()-]+$/.test(val) || digits.length < 7 || digits.length > 15) {
					errorMsg = msg('invalidPhone', 'Enter a valid WhatsApp number (7-15 digits) or leave it blank.');
				}
			}
		} else if (name === 'timezone') {
			if (!el.value) {
				errorMsg = msg('requiredTimezone', 'Please select your time zone.');
			}
		} else if (name === 'preferred_local') {
			const result = validateLocalDateTime(el.value, tzSelect ? tzSelect.value : '');
			if (!result.ok) {
				errorMsg = result.error;
			}
		} else if (name === 'privacy') {
			if (!el.checked) {
				errorMsg = msg('requiredPrivacy', 'Please acknowledge the privacy notice to submit.');
			}
		}

		for (const item of getControlGroup(form, el)) {
			item.setCustomValidity(errorMsg);
		}
		return errorMsg;
	};

	const syncFieldUI = (form, el, shouldShow, shouldAnnounce) => {
		const errorMsg = validateControl(form, el);
		const isInvalid = Boolean(errorMsg);
		const errorEl = el.dataset.error ? document.getElementById(el.dataset.error) : null;
		const group = getControlGroup(form, el);

		if (isInvalid && shouldShow) {
			for (const item of group) {
				item.setAttribute('aria-invalid', 'true');
				linkError(item, true);
			}
			if (errorEl) {
				errorEl.textContent = errorMsg;
				errorEl.hidden = false;
			}
			if (shouldAnnounce && !announced.has(el)) {
				announceError(el, errorEl);
				for (const item of group) announced.add(item);
			}
		} else if (!isInvalid) {
			for (const item of group) {
				item.setAttribute('aria-invalid', 'false');
				linkError(item, false);
				announced.delete(item);
			}
			if (errorEl) {
				errorEl.textContent = '';
				errorEl.hidden = true;
			}
			if (announcedField && group.includes(announcedField)) {
				clearTimeout(announceTimer);
				announcer.textContent = '';
			}
		}

		return !isInvalid;
	};

	const detectTimeZone = (form) => {
		const tzSelect = form.querySelector('[data-tp-timezone]');
		const hintEl = form.querySelector('[data-tp-tz-hint]');
		if (!tzSelect) return;

		let detected = '';
		try {
			detected = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
		} catch (_) {
			detected = '';
		}

		if (detected && !tzSelect.querySelector(`option[value="${CSS.escape(detected)}"]`) && TZ_ALIASES[detected]) {
			detected = TZ_ALIASES[detected];
		}

		const hasOption = Boolean(detected && tzSelect.querySelector(`option[value="${CSS.escape(detected)}"]`));

		if (!tzSelect.dataset.tpPreselected && !tzSelect.value && hasOption) {
			tzSelect.value = detected;
		}

		if (hintEl) {
			if (hasOption) {
				hintEl.textContent = msg('tzDetected', 'Detected browser time zone: {tz}. You can change it if needed.').replace('{tz}', detected);
			} else {
				hintEl.textContent = msg('tzManual', 'Choose the IANA time zone for your preferred slot.');
			}
		}
	};

	const syncDurations = (form) => {
		const trackSelect = form.querySelector('[data-tp-track]');
		const hintEl = form.querySelector('[data-tp-duration-hint]');
		const radios = Array.from(form.querySelectorAll('[data-tp-duration]'));
		if (!trackSelect || !radios.length) return;

		const option = trackSelect.selectedOptions && trackSelect.selectedOptions[0];
		const rawDurations = option && option.dataset.durations ? option.dataset.durations : '30,45,60';
		const allowed = rawDurations
			.split(',')
			.map((s) => Number(s.trim()))
			.filter((n) => n === 30 || n === 45 || n === 60);
		const validDurations = allowed.length ? allowed : [30, 45, 60];

		let firstAllowed = null;
		let checkedValid = false;

		for (const radio of radios) {
			const val = Number(radio.dataset.tpDuration);
			const isAllowed = validDurations.includes(val);
			radio.disabled = !isAllowed;
			if (!isAllowed && radio.checked) {
				radio.checked = false;
			}
			if (isAllowed && !firstAllowed) {
				firstAllowed = radio;
			}
			if (isAllowed && radio.checked) {
				checkedValid = true;
			}
		}

		if (!checkedValid && firstAllowed) {
			firstAllowed.checked = true;
		}

		if (radios.some((r) => r.getAttribute('aria-invalid') === 'true')) {
			const activeRadio = radios.find((r) => r.checked && !r.disabled) || radios[0];
			if (activeRadio) {
				syncFieldUI(form, activeRadio, false, false);
			}
		}

		if (hintEl) {
			if (validDurations.length === 3) {
				hintEl.textContent = msg(
					'durationsAll',
					'The free placement trial is 30 minutes. Regular lessons are offered in 30, 45, or 60 minutes.'
				);
			} else {
				hintEl.textContent = msg(
					'durationsLimited',
					'The free placement trial is 30 minutes. This program offers {list}-minute regular lessons.'
				).replace('{list}', validDurations.join(' / '));
			}
		}
	};

	const syncWhatsAppLink = (form) => {
		const link = form.querySelector('[data-tp-whatsapp-link]');
		if (!link || !whatsappBase) return;

		const trackSelect = form.querySelector('[data-tp-track]');
		const teacherSelect = form.querySelector('[data-tp-teacher]');

		let trackLabel = '';
		if (trackSelect && trackSelect.value) {
			const opt = trackSelect.selectedOptions && trackSelect.selectedOptions[0];
			trackLabel = opt ? (opt.dataset.trackLabel || opt.textContent || '').trim() : '';
		}

		const rawPref = teacherSelect ? (teacherSelect.value || 'any').toLowerCase() : 'any';
		const prefLabel = prefs[rawPref] || prefs.any || rawPref;

		const parts = [msg('whatsappIntro', 'Hello, I would like to book a free 30-minute placement session.')];
		if (trackLabel) {
			parts.push(msg('whatsappTrack', 'Track/Program: ') + trackLabel + '.');
		}
		parts.push(msg('whatsappTeacher', 'Teacher preference: ') + prefLabel + '.');

		link.href = whatsappBase + '?text=' + encodeURIComponent(parts.join(' '));
	};

	const syncFormState = (form) => {
		syncDurations(form);
		syncWhatsAppLink(form);
	};

	const initForm = (form) => {
		form.noValidate = true;

		detectTimeZone(form);
		syncFormState(form);

		const controls = Array.from(form.querySelectorAll('input, select, textarea')).filter(
			(el) => el.type !== 'hidden' && el.name !== 'tp_website'
		);

		for (const el of controls) {
			if (el.getAttribute('aria-invalid') !== 'true') {
				el.setAttribute('aria-invalid', 'false');
			}
		}

		const trackSelect = form.querySelector('[data-tp-track]');
		const teacherSelect = form.querySelector('[data-tp-teacher]');
		const tzSelect = form.querySelector('[data-tp-timezone]');
		const dtInput = form.querySelector('[data-tp-preferred-at]');
		const contactLink = form.querySelector('[data-tp-whatsapp-link]');
		const submitBtn = form.querySelector('[data-tp-submit]');

		if (trackSelect) {
			trackSelect.addEventListener('change', () => {
				syncFormState(form);
			});
			trackSelect.addEventListener('input', () => {
				syncFormState(form);
			});
		}

		if (teacherSelect) {
			teacherSelect.addEventListener('change', () => {
				syncWhatsAppLink(form);
			});
			teacherSelect.addEventListener('input', () => {
				syncWhatsAppLink(form);
			});
		}

		if (tzSelect) {
			tzSelect.addEventListener('change', () => {
				if (dtInput && (dtInput.value || interacted.has(dtInput))) {
					syncFieldUI(form, dtInput, true, true);
				}
			});
		}

		form.addEventListener('focusin', () => {
			syncFormState(form);
		});

		if (contactLink) {
			contactLink.addEventListener('pointerdown', () => syncFormState(form));
			contactLink.addEventListener('focus', () => syncFormState(form));
		}

		form.addEventListener(
			'blur',
			(e) => {
				const el = e.target;
				if (!el.matches?.('input, select, textarea') || el.type === 'hidden' || el.name === 'tp_website') return;
				if (interacted.has(el) || el.value !== '') {
					syncFieldUI(form, el, true, true);
				}
			},
			true
		);

		form.addEventListener('input', (e) => {
			const el = e.target;
			if (!el.matches?.('input, select, textarea') || el.type === 'hidden' || el.name === 'tp_website') return;
			interacted.add(el);
			if (el.getAttribute('aria-invalid') === 'true') {
				syncFieldUI(form, el, false, false);
			}
		});

		form.addEventListener(
			'change',
			(e) => {
				const el = e.target;
				if (!el.matches?.('input, select, textarea') || el.type === 'hidden' || el.name === 'tp_website') return;
				interacted.add(el);
				syncFieldUI(form, el, true, true);
			},
			true
		);

		form.addEventListener('submit', (e) => {
			syncFormState(form);
			let firstInvalid = null;
			const seenGroups = new Set();

			for (const el of controls) {
				if (el.type === 'radio' && el.name) {
					if (seenGroups.has(el.name)) continue;
					seenGroups.add(el.name);
				}
				interacted.add(el);
				const valid = syncFieldUI(form, el, true, false);
				if (!valid && !firstInvalid) {
					firstInvalid = el;
				}
			}

			if (firstInvalid) {
				e.preventDefault();
				firstInvalid.focus();
				const errEl = firstInvalid.dataset.error ? document.getElementById(firstInvalid.dataset.error) : null;
				announceError(firstInvalid, errEl);
				return;
			}

			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.setAttribute('aria-busy', 'true');
				submitBtn.textContent = msg('submitting', 'Submitting request...');
			}
		});

		// Observe modal wrapper attribute changes in case external JS mutates values silently before opening.
		const container = form.closest('dialog, [role="dialog"], .modal, .tp-modal, [data-modal], [data-tp-modal]') || form.parentElement;
		if (container && typeof MutationObserver !== 'undefined') {
			const observer = new MutationObserver(() => syncFormState(form));
			observer.observe(container, { attributes: true, attributeFilter: ['open', 'hidden', 'class', 'aria-hidden', 'style'] });
		}

		window.addEventListener('pageshow', (event) => {
			if (event.persisted && submitBtn) {
				submitBtn.disabled = false;
				submitBtn.removeAttribute('aria-busy');
				submitBtn.textContent = msg('submitDefault', 'Request free 30-minute trial');
			}
		});
	};

	const boot = () => {
		const forms = document.querySelectorAll('form.trial-form[data-tp-trial-form]');
		if (!forms.length) return;
		if (!announcer.isConnected && document.body) {
			document.body.appendChild(announcer);
		}
		forms.forEach(initForm);

		if (window.location.search.includes('tp_result=')) {
			const notice = document.querySelector('.tp-trial-notice[tabindex="-1"]');
			if (notice) {
				notice.focus();
			}
		}
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
