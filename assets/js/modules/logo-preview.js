/* ==========================================================================
   logo-preview.js — yönetim çubuğu (yalnızca ?admin=1 iken yüklenir)
   --------------------------------------------------------------------------
   SADECE ÖNİZLEME. Yüklenen görsel sunucuya gitmez, tarayıcıda geçici olarak
   gösterilir; sayfa yenilenince kaybolur.

   Eski sürümdeki canvas tabanlı "şeffaflaştırma" ve siyah yazıyı ters çevirme
   mantığı kaldırıldı: beyaz zeminli logolarda beyaz iç detayları siliyor,
   "Arial Black" fontuna bağlı olduğu için her cihazda farklı görünüyordu.
   Kalıcı çözüm: logoyu araclar/logo-donustur.php ile dönüştürmek
   (bkz. README → "Logo değiştirmek"). Bu araç yalnızca "nasıl duracak?"
   sorusunu yanıtlar; sunucuya hiçbir şey yüklemez.
   ========================================================================== */

export function initLogoPreview() {
  const input = document.querySelector('[data-logo-input]');
  const pickBtn = document.querySelector('[data-logo-pick]');
  const resetBtn = document.querySelector('[data-logo-reset]');
  if (!input || !pickBtn) return;

  const images = () => Array.from(document.querySelectorAll('[data-logo-img]'));

  // Orijinal kaynakları bir kez sakla
  images().forEach((img) => {
    img.dataset.originalSrc = img.getAttribute('src') || '';
  });

  pickBtn.addEventListener('click', () => input.click());

  input.addEventListener('change', () => {
    const file = input.files && input.files[0];
    if (!file) return;

    const url = URL.createObjectURL(file);
    images().forEach((img) => { img.src = url; });
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      images().forEach((img) => {
        if (img.dataset.originalSrc) img.src = img.dataset.originalSrc;
      });
      input.value = '';
    });
  }
}
