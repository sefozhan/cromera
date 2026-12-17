/* ==========================================================================
   nav.js — üst bar durumu, aktif bölüm vurgusu, mobil menü
   ========================================================================== */

const STICK_AFTER = 60; // px — bu kadar kaydırılınca üst bar zemini koyulaşır

/* --------------------------------------------------------------------------
   1. Kaydırıldığında üst barın zemini koyulaşsın
   requestAnimationFrame ile sınırlandırılır: her kaydırma olayında
   sınıf değiştirmek yerine kare başına bir kez hesaplanır.
   -------------------------------------------------------------------------- */
export function initTopbar() {
  const bar = document.querySelector('[data-topbar]');
  if (!bar) return;

  let queued = false;

  const apply = () => {
    queued = false;
    bar.classList.toggle('is-stuck', window.scrollY > STICK_AFTER);
  };

  apply();
  window.addEventListener('scroll', () => {
    if (queued) return;
    queued = true;
    window.requestAnimationFrame(apply);
  }, { passive: true });
}

/* --------------------------------------------------------------------------
   2. Görünen bölüme göre menüde vurgu
   Eski sürümde "ANASAYFA" bağlantısı kalıcı olarak işaretliydi.
   -------------------------------------------------------------------------- */
export function initActiveSection() {
  const links = Array.from(document.querySelectorAll('[data-nav-link]'));
  if (!links.length || !('IntersectionObserver' in window)) return;

  const targets = links
    .map((link) => {
      const id = (link.getAttribute('href') || '').replace('#', '');
      const section = id ? document.getElementById(id) : null;
      return section ? { link, section } : null;
    })
    .filter(Boolean);

  if (!targets.length) return;

  const visible = new Map();

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => visible.set(entry.target, entry.isIntersecting));

    // Görünür bölümler arasından en yukarıdakini seç
    const current = targets
      .filter((t) => visible.get(t.section))
      .sort((a, b) => a.section.offsetTop - b.section.offsetTop)[0];

    links.forEach((link) => link.removeAttribute('aria-current'));
    if (current) current.link.setAttribute('aria-current', 'page');
  }, {
    // Üst barın yüksekliği kadar üstten kırp, alttan da erken bırak
    rootMargin: '-88px 0px -55% 0px',
    threshold: 0,
  });

  targets.forEach((t) => observer.observe(t.section));
}

/* --------------------------------------------------------------------------
   3. Mobil menü
   - Açıkken arka plan kaydırması kilitlenir (eski sürümde kilitlenmiyordu)
   - Escape ile kapanır
   - Kapalıyken `inert` ile sekme sırasından ve ekran okuyucudan çıkar
   - Odak tuzağı: Tab menünün içinde döner
   - Kapanınca odak hamburger butonuna geri döner
   -------------------------------------------------------------------------- */
export function initMobileMenu() {
  const menu = document.querySelector('[data-mobile-menu]');
  const openBtn = document.querySelector('[data-menu-open]');
  const closeBtn = document.querySelector('[data-menu-close]');
  if (!menu || !openBtn) return;

  const focusables = () =>
    Array.from(menu.querySelectorAll('a[href], button:not([disabled])'));

  let lastFocused = null;
  let isOpen = false;

  const onKeydown = (event) => {
    if (event.key === 'Escape') {
      event.preventDefault();
      close();
      return;
    }
    if (event.key !== 'Tab') return;

    const items = focusables();
    if (!items.length) return;
    const first = items[0];
    const last = items[items.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  };

  function open() {
    if (isOpen) return;
    isOpen = true;
    lastFocused = document.activeElement;

    menu.classList.add('is-open');
    menu.removeAttribute('inert');
    menu.setAttribute('aria-hidden', 'false');
    openBtn.setAttribute('aria-expanded', 'true');
    document.body.classList.add('is-locked');

    const first = focusables()[0];
    if (first) first.focus();

    document.addEventListener('keydown', onKeydown);
  }

  function close() {
    if (!isOpen) return;
    isOpen = false;

    menu.classList.remove('is-open');
    menu.setAttribute('inert', '');
    menu.setAttribute('aria-hidden', 'true');
    openBtn.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('is-locked');

    document.removeEventListener('keydown', onKeydown);

    if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
  }

  openBtn.setAttribute('aria-expanded', 'false');
  menu.setAttribute('inert', '');
  menu.setAttribute('aria-hidden', 'true');

  openBtn.addEventListener('click', open);
  if (closeBtn) closeBtn.addEventListener('click', close);

  // Menüdeki bir bağlantıya tıklanınca menüyü kapat
  menu.querySelectorAll('a[href]').forEach((link) => {
    link.addEventListener('click', close);
  });

  // Masaüstü genişliğine geçilirse menüyü kapat
  const desktop = window.matchMedia('(min-width: 768px)');
  desktop.addEventListener('change', (event) => {
    if (event.matches) close();
  });
}
