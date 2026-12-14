const rtl = document.documentElement.dir === 'rtl';

const AYAHS = [
  {
    arabic: 'وَرَتِّلِ الْقُرْآنَ تَرْتِيلًا',
    translation: '“And recite the Qur’an with measured recitation.”',
    ref: 'Surah Al-Muzzammil · 73:4',
  },
  {
    arabic: 'اقْرَأْ بِاسْمِ رَبِّكَ الَّذِي خَلَقَ',
    translation: '“Read in the name of your Lord who created.”',
    ref: 'Surah Al-‘Alaq · 96:1',
  },
  {
    arabic: 'وَلَقَدْ يَسَّرْنَا الْقُرْآنَ لِلذِّكْرِ',
    translation: '“And We have certainly made the Qur’an easy for remembrance.”',
    ref: 'Surah Al-Qamar · 54:17',
  },
];

const AI_REPLIES = rtl ? {
  madd: { q: 'كم أمدّ المد المتصل؟', a: 'يمدّ المد المتصل أربع أو خمس حركات عندما تأتي الهمزة بعد حرف المد في الكلمة نفسها.' },
  ikhfa: { q: 'كيف يكون الإخفاء قبل القاف؟', a: 'أخفِ النون بغنة مفخمة مقدارها حركتان.' },
  streak: { q: 'كيف أوازن بين الحفظ والمراجعة؟', a: 'خصّص جزءًا للحفظ الجديد وجزأين للمراجعة القريبة وثلاثة أجزاء للمحفوظ السابق.' },
} : {
  madd: {
    q: 'How long do I hold Madd Muttasil?',
    a: 'Hold Connected Madd for 4 to 5 vowel counts when a Hamza follows Madd in the same word.',
  },
  ikhfa: {
    q: 'How does Ikhfa sound before ق?',
    a: 'Use a heavy nasal Ghunnah of 2 counts while hovering the tongue near the throat-uvula exit.',
  },
  streak: {
    q: 'Best way to balance Hifz & review?',
    a: 'Keep a 3-pillar split: 1 part new Sabaq, 2 parts recent Juz, and 3 parts older Manzil.',
  },
};

/**
 * Handles interactive widgets, responsive navbar measurement, RTL/EN-AR toggle,
 * marquee accessibility controls, and native modal trial booking.
 */
export class SiteUI {
  constructor() {
    this.ayahIdx = 0;
    this.countdownSeconds = 2 * 3600 + 44 * 60 + 18;
    this.countdownTimer = 0;
    this.typingTimer = 0;
    this.selectedTrack = 'Beginner';
    /** @type {ResizeObserver | null} */
    this.navObserver = null;
    this.abortController = new AbortController();
  }

  init() {
    const { signal } = this.abortController;

    this.initResponsiveNav(signal);
    this.initChips(signal);
    this.initNavColors(signal);
    this.initAyahWidget(signal);
    this.initCountdown();
    this.initAiTutorWidget(signal);
    this.initMarqueeToggle(signal);
    this.initDialog(signal);
  }

  initResponsiveNav(signal) {
    const nav = document.querySelector('.nav');
    const inner = document.querySelector('.nav-inner');
    const menu = document.getElementById('site-menu');
    if (!nav || !inner || !menu) return;

    let lastCollapsedWidth = 0;
    document.fonts.ready.then(() => { lastCollapsedWidth = 0; measure(); });

    const measure = () => {
      const wasWide = nav.classList.contains('is-wide');
      const currentWidth = nav.clientWidth;
      if (!wasWide && currentWidth <= lastCollapsedWidth && lastCollapsedWidth > 0) {
        return;
      }

      const wasOpen = !wasWide && menu.matches(':popover-open');
      nav.classList.add('is-measuring', 'is-wide');
      const fits = inner.scrollWidth <= inner.clientWidth + 1;
      if (fits) {
        menu.removeAttribute('popover');
        lastCollapsedWidth = 0;
      } else {
        nav.classList.remove('is-wide');
        menu.setAttribute('popover', 'auto');
        lastCollapsedWidth = currentWidth;
        if (wasOpen && typeof menu.showPopover === 'function') {
          menu.showPopover();
        }
      }
      requestAnimationFrame(() => nav.classList.remove('is-measuring'));
    };

    if ('ResizeObserver' in window) {
      this.navObserver = new ResizeObserver(measure);
      this.navObserver.observe(nav);
      this.navObserver.observe(menu);
    }
    measure();

    menu.querySelectorAll('a').forEach((link) => {
      link.addEventListener(
        'click',
        () => {
          if (!nav.classList.contains('is-wide') && menu.matches(':popover-open') && typeof menu.hidePopover === 'function') {
            menu.hidePopover();
          }
        },
        { signal }
      );
    });
  }

  initChips(signal) {
    const chips = document.querySelectorAll('.hero__chips .chip');
    const select = /** @type {HTMLSelectElement | null} */ (document.getElementById('trial-track'));
    chips.forEach((btn) => {
      btn.addEventListener(
        'click',
        () => {
          chips.forEach((c) => c.setAttribute('aria-pressed', 'false'));
          btn.setAttribute('aria-pressed', 'true');
          this.selectedTrack = btn.getAttribute('data-track') || 'Beginner';
          if (select) {
            select.value = this.selectedTrack;
            select.dispatchEvent(new Event('change', { bubbles: true }));
          }
        },
        { signal }
      );
    });
  }

  initNavColors(signal) {
    const nav = document.querySelector('.nav');
    const utility = document.querySelector('.utility-bar');
    const journey = document.querySelector('.journey');
    const stats = document.querySelector('#impact');
    if (!journey) {
      nav.classList.add('is-scrolled');
      return;
    }
    let frame;
    const paint = () => {
      frame = null;
      const offset = nav.parentElement.getBoundingClientRect().top + 90;
      const path = journey.getBoundingClientRect();
      const band = stats?.getBoundingClientRect();
      const atTop = path.top > offset;
      const dark = path.bottom <= offset || Boolean(band && band.top <= offset && band.bottom > offset);
      nav.classList.toggle('is-scrolled', dark);
      nav.classList.toggle('is-cream-scrolled', !dark && !atTop);
      utility.hidden = !atTop;
    };
    const schedule = () => { if (!frame) frame = requestAnimationFrame(paint); };
    window.addEventListener('scroll', schedule, { passive: true, signal });
    window.addEventListener('resize', schedule, { signal });
    paint();
  }

  initAyahWidget(signal) {
    const nextBtn = document.getElementById('ayah-next-btn');
    const arabicEl = document.getElementById('ayah-arabic-text');
    const transEl = document.getElementById('ayah-trans-text');
    const refEl = document.getElementById('ayah-ref-text');
    if (!nextBtn || !arabicEl || !transEl || !refEl) return;

    nextBtn.addEventListener(
      'click',
      () => {
        this.ayahIdx = (this.ayahIdx + 1) % AYAHS.length;
        const item = AYAHS[this.ayahIdx];
        arabicEl.textContent = item.arabic;
        transEl.textContent = rtl ? '' : item.translation;
        refEl.textContent = rtl ? ['سورة المزمل · ٧٣:٤','سورة العلق · ٩٦:١','سورة القمر · ٥٤:١٧'][this.ayahIdx] : item.ref;
      },
      { signal }
    );
  }

  initCountdown() {
    const hEl = document.getElementById('cd-hours');
    const mEl = document.getElementById('cd-mins');
    const sEl = document.getElementById('cd-secs');
    if (!hEl || !mEl || !sEl) return;

    const render = () => {
      const hrs = Math.floor(this.countdownSeconds / 3600);
      const mins = Math.floor((this.countdownSeconds % 3600) / 60);
      const secs = this.countdownSeconds % 60;
      hEl.textContent = String(hrs).padStart(2, '0');
      mEl.textContent = String(mins).padStart(2, '0');
      sEl.textContent = String(secs).padStart(2, '0');
    };
    render();

    this.countdownTimer = window.setInterval(() => {
      if (document.hidden) return;
      this.countdownSeconds = this.countdownSeconds > 0 ? this.countdownSeconds - 1 : 2 * 3600 + 44 * 60 + 18;
      render();
    }, 1000);
  }

  initAiTutorWidget(signal) {
    const feed = document.getElementById('ai-chat-feed');
    const buttons = document.querySelectorAll('.chat-prompt-btn');
    if (!feed || !buttons.length) return;

    buttons.forEach((btn) => {
      btn.addEventListener(
        'click',
        () => {
          const key = btn.getAttribute('data-prompt') || 'madd';
          const pair = AI_REPLIES[key] || AI_REPLIES.madd;
          window.clearTimeout(this.typingTimer);

          feed.innerHTML = '';
          const userBubble = document.createElement('p');
          userBubble.className = 'chat-bubble chat-bubble--user';
          userBubble.textContent = pair.q;

          const aiBubble = document.createElement('p');
          aiBubble.className = 'chat-bubble chat-bubble--ai';
          aiBubble.textContent = rtl ? 'لحظة…' : 'Thinking…';

          feed.append(userBubble, aiBubble);
          this.typingTimer = window.setTimeout(() => {
            aiBubble.textContent = pair.a;
          }, 340);
        },
        { signal }
      );
    });
  }

  initMarqueeToggle(signal) {
    const btn = document.getElementById('marquee-pause-btn');
    const viewport = document.querySelector('.marquee-viewport');
    const label = document.getElementById('marquee-pause-label');
    if (!btn || !viewport || !label) return;

    btn.addEventListener(
      'click',
      () => {
        const paused = viewport.getAttribute('data-paused') === 'true';
        const nextPaused = !paused;
        viewport.setAttribute('data-paused', String(nextPaused));
        label.textContent = rtl ? (nextPaused ? 'شغّل الشهادات' : 'أوقف الشهادات') : (nextPaused ? 'Play Stories' : 'Pause Stories');
      },
      { signal }
    );
  }

  initDialog(signal) {
    const dialog = document.getElementById('trial-dialog');
    if (!dialog?.showModal) return;
    const select = dialog.querySelector('#trial-track');
    const teacher = dialog.querySelector('#trial-teacher');
    const contact = dialog.querySelector('#tp-trial-contact');
    const url = contact && !dialog.querySelector('form.trial-form') ? new URL(contact.href) : null;
    const message = url?.searchParams.get('text') || '';
    const update = () => {
      if (!url || !select || !teacher) return;
      url.searchParams.set('text', message + '\\n' + select.value + ' · ' + teacher.selectedOptions[0].textContent);
      contact.href = url.href;
    };
    dialog.addEventListener('change', update, { signal });
    document.querySelectorAll('[data-open-trial]').forEach((trigger) => {
      trigger.addEventListener('click', (event) => {
        event.preventDefault();
        update();
        dialog.showModal();
      }, { signal });
    });
  }

  destroy() {
    this.abortController.abort();
    this.navObserver?.disconnect();
    this.navObserver = null;
    window.clearInterval(this.countdownTimer);
    window.clearTimeout(this.typingTimer);
  }
}
