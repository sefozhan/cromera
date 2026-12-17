/* ==========================================================================
   slider.js — hero slayt gösterisi
   --------------------------------------------------------------------------
   Eski sürüme göre düzeltilenler:
   - Slayt sayısı artık elle yazılmıyor, DOM'dan sayılıyor ("03" sabitti)
   - Buton etiketi ve hedefi slaytla birlikte değişiyor (hepsi #contact'a
     gidiyordu, metin başka yeri vaat ediyordu)
   - Fare üzerine gelince / odaklanınca / sekme gizlenince otomatik geçiş durur
   - "Hareketi azalt" tercihinde otomatik geçiş hiç başlamaz
   - Klavye (← →) ve dokunmatik kaydırma desteği eklendi
   ========================================================================== */

const AUTOPLAY_MS = 6500;
const SWIPE_MIN_PX = 45;

export function initHeroSlider() {
  const hero = document.querySelector('[data-hero]');
  if (!hero) return;

  const slides = Array.from(hero.querySelectorAll('[data-slide]'));
  if (slides.length < 2) return;

  const eyebrowEl = hero.querySelector('[data-hero-eyebrow]');
  const titleEl   = hero.querySelector('[data-hero-title]');
  const textEl    = hero.querySelector('[data-hero-text]');
  const ctaEl     = hero.querySelector('[data-hero-cta]');
  const currentEl = hero.querySelector('[data-hero-current]');
  const totalEl   = hero.querySelector('[data-hero-total]');
  const prevBtn   = hero.querySelector('[data-slide-prev]');
  const nextBtn   = hero.querySelector('[data-slide-next]');

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  let index = slides.findIndex((s) => s.classList.contains('is-active'));
  if (index < 0) index = 0;

  let timer = null;

  const pad = (n) => String(n).padStart(2, '0');

  // Toplam slayt sayısını gerçek sayıdan yaz
  if (totalEl) totalEl.textContent = pad(slides.length);

  function paint(next) {
    slides.forEach((slide, i) => {
      const active = i === next;
      slide.classList.toggle('is-active', active);
      slide.setAttribute('aria-hidden', active ? 'false' : 'true');
    });

    const data = slides[next].dataset;

    if (eyebrowEl && data.eyebrow) eyebrowEl.textContent = data.eyebrow;
    if (titleEl && data.title) titleEl.textContent = data.title;
    if (textEl && data.text) textEl.textContent = data.text;

    if (ctaEl) {
      if (data.ctaLabel) ctaEl.textContent = data.ctaLabel;
      if (data.ctaHref) ctaEl.setAttribute('href', data.ctaHref);
    }

    if (currentEl) currentEl.textContent = pad(next + 1);
  }

  function go(delta) {
    index = (index + delta + slides.length) % slides.length;
    paint(index);
    restart();
  }

  function stop() {
    if (timer !== null) {
      window.clearInterval(timer);
      timer = null;
    }
  }

  function start() {
    stop();
    if (reducedMotion.matches) return;
    if (document.hidden) return;
    timer = window.setInterval(() => {
      index = (index + 1) % slides.length;
      paint(index);
    }, AUTOPLAY_MS);
  }

  function restart() {
    stop();
    start();
  }

  if (nextBtn) nextBtn.addEventListener('click', () => go(1));
  if (prevBtn) prevBtn.addEventListener('click', () => go(-1));

  // Fare ile üzerine gelince duraklat
  hero.addEventListener('mouseenter', stop);
  hero.addEventListener('mouseleave', start);

  // Klavye odağı hero içindeyken duraklat, çıkınca devam et
  hero.addEventListener('focusin', stop);
  hero.addEventListener('focusout', (event) => {
    if (!hero.contains(event.relatedTarget)) start();
  });

  // Sekme arka plandayken boşa çalışmasın
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stop();
    else start();
  });

  // Klavye ile gezinme
  hero.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft')  { event.preventDefault(); go(-1); }
    if (event.key === 'ArrowRight') { event.preventDefault(); go(1); }
  });

  // Dokunmatik kaydırma (mobilde slayt değiştirmenin doğal yolu)
  let touchStartX = 0;
  let touchStartY = 0;

  hero.addEventListener('touchstart', (event) => {
    const touch = event.changedTouches[0];
    touchStartX = touch.clientX;
    touchStartY = touch.clientY;
  }, { passive: true });

  hero.addEventListener('touchend', (event) => {
    const touch = event.changedTouches[0];
    const dx = touch.clientX - touchStartX;
    const dy = touch.clientY - touchStartY;

    // Yatay hareket belirginse slayt değiştir, dikey kaydırmaya karışma
    if (Math.abs(dx) < SWIPE_MIN_PX || Math.abs(dx) < Math.abs(dy)) return;
    go(dx < 0 ? 1 : -1);
  }, { passive: true });

  // Kullanıcı tercihini sonradan değiştirirse uygula
  reducedMotion.addEventListener('change', () => {
    if (reducedMotion.matches) stop();
    else start();
  });

  paint(index);
  start();
}
