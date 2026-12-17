/* ==========================================================================
   reveal.js — bölümler görünüme girerken yumuşak geçiş
   --------------------------------------------------------------------------
   Gizleme yalnızca `html.js` varken uygulanır (bkz. base.css). Böylece
   JavaScript çalışmazsa içerik görünür kalır; eski sürümde tüm bölümler
   boş görünüyordu.
   ========================================================================== */

export function initReveal() {
  const items = document.querySelectorAll('.reveal');
  if (!items.length) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Animasyon istenmiyorsa veya IntersectionObserver yoksa hepsini göster
  if (prefersReduced || !('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target); // bir kez göster, tekrar gözlemleme
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -5% 0px',
  });

  items.forEach((el) => observer.observe(el));
}
