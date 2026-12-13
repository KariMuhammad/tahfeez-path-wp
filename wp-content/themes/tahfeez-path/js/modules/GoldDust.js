/**
 * Renders ~120 molten-gold dust motes drifting right and upward across the hero
 * canvas with subtle pointer parallax, automatically paused when hidden or off-screen.
 */
export class GoldDust {
  /**
   * @param {string} selector - CSS selector for the target canvas element
   */
  constructor(selector) {
    this.selector = selector;
    /** @type {HTMLCanvasElement | null} */
    this.canvas = null;
    /** @type {CanvasRenderingContext2D | null} */
    this.ctx = null;
    this.particles = [];
    this.rafId = 0;
    this.width = 0;
    this.height = 0;
    this.dpr = 1;
    this.mouseX = 0;
    this.mouseY = 0;
    this.isInView = true;
    this.isRunning = false;
    /** @type {IntersectionObserver | null} */
    this.observer = null;

    this.onResize = () => this.resize();
    this.onVisibility = () => this.syncRunState();
    this.onPointerMove = (e) => {
      this.mouseX = (e.clientX / Math.max(1, window.innerWidth) - 0.5) * 28;
      this.mouseY = (e.clientY / Math.max(1, window.innerHeight) - 0.5) * 20;
    };
    this.frame = () => this.drawFrame();
  }

  init() {
    this.canvas = document.querySelector(this.selector);
    if (!this.canvas) return;
    this.ctx = this.canvas.getContext('2d');
    if (!this.ctx) return;

    this.resize();
    this.seedParticles(120);

    window.addEventListener('resize', this.onResize, { passive: true });
    document.addEventListener('visibilitychange', this.onVisibility);
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      window.addEventListener('pointermove', this.onPointerMove, { passive: true });
    }

    if ('IntersectionObserver' in window) {
      this.observer = new IntersectionObserver(
        (entries) => {
          this.isInView = Boolean(entries[0]?.isIntersecting);
          this.syncRunState();
        },
        { rootMargin: '100px' }
      );
      this.observer.observe(this.canvas);
    }

    this.syncRunState();
  }

  resize() {
    if (!this.canvas) return;
    const rect = this.canvas.getBoundingClientRect();
    this.dpr = Math.min(window.devicePixelRatio || 1, 2);
    this.width = Math.max(1, rect.width);
    this.height = Math.max(1, rect.height);
    this.canvas.width = Math.floor(this.width * this.dpr);
    this.canvas.height = Math.floor(this.height * this.dpr);
  }

  seedParticles(count) {
    this.particles = Array.from({ length: count }, () => ({
      x: Math.random() * this.width,
      y: Math.random() * this.height,
      r: 0.9 + Math.random() * 2.2,
      vx: 0.22 + Math.random() * 0.45,
      vy: -(0.14 + Math.random() * 0.32),
      alpha: 0.25 + Math.random() * 0.65,
      phase: Math.random() * Math.PI * 2,
      depth: 0.4 + Math.random() * 0.8,
    }));
  }

  syncRunState() {
    const shouldRun = !document.hidden && this.isInView;
    if (shouldRun && !this.isRunning) {
      this.isRunning = true;
      this.rafId = requestAnimationFrame(this.frame);
    } else if (!shouldRun && this.isRunning) {
      this.isRunning = false;
      cancelAnimationFrame(this.rafId);
      this.rafId = 0;
    }
  }

  drawFrame() {
    if (!this.isRunning || !this.ctx) return;

    const ctx = this.ctx;
    ctx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);
    ctx.clearRect(0, 0, this.width, this.height);

    const t = performance.now() * 0.0014;

    for (let i = 0; i < this.particles.length; i += 1) {
      const p = this.particles[i];
      p.x += p.vx;
      p.y += p.vy;

      if (p.x > this.width + 20) p.x = -20;
      if (p.y < -20) {
        p.y = this.height + 20;
        p.x = Math.random() * this.width;
      }

      const px = p.x + this.mouseX * p.depth;
      const py = p.y + this.mouseY * p.depth;
      const pulse = 0.65 + 0.35 * Math.sin(t + p.phase);
      const a = p.alpha * pulse;

      ctx.beginPath();
      ctx.arc(px, py, p.r * 2.1, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(255, 233, 168, ${(a * 0.22).toFixed(3)})`;
      ctx.fill();

      ctx.beginPath();
      ctx.arc(px, py, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(232, 204, 132, ${a.toFixed(3)})`;
      ctx.fill();
    }

    this.rafId = requestAnimationFrame(this.frame);
  }

  destroy() {
    this.isRunning = false;
    cancelAnimationFrame(this.rafId);
    this.rafId = 0;

    window.removeEventListener('resize', this.onResize);
    document.removeEventListener('visibilitychange', this.onVisibility);
    window.removeEventListener('pointermove', this.onPointerMove);
    this.observer?.disconnect();
    this.observer = null;
    this.ctx = null;
    this.canvas = null;
  }
}
