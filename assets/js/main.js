/* ==========================================================================
   main.js — uygulama giriş noktası
   --------------------------------------------------------------------------
   Her davranış kendi modülünde yaşar. Bu dosya yalnızca onları başlatır.
   Modüller native ES modülleri olarak yüklenir (derleme adımı yoktur).

   ÖNEMLİ: Yerel olarak file:// üzerinden açarsanız ES modülleri CORS
   nedeniyle engellenir. Projeyi PHP ile servis edin:
       php -S localhost:8000
   ========================================================================== */

import { initTopbar, initActiveSection, initMobileMenu } from './modules/nav.js';
import { initHeroSlider } from './modules/slider.js';
import { initReveal } from './modules/reveal.js';
import { initSampleForm } from './modules/form.js';
import { initLogoPreview } from './modules/logo-preview.js';

/* Bir modül hata verirse diğerleri çalışmaya devam etsin. */
function safely(name, fn) {
  try {
    fn();
  } catch (err) {
    console.error('[cromera] "' + name + '" başlatılamadı:', err);
  }
}

function boot() {
  safely('topbar', initTopbar);
  safely('activeSection', initActiveSection);
  safely('mobileMenu', initMobileMenu);
  safely('heroSlider', initHeroSlider);
  safely('reveal', initReveal);
  safely('sampleForm', initSampleForm);
  safely('logoPreview', initLogoPreview);
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
  boot();
}
