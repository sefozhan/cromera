/* ==========================================================================
   form.js — numune talep formu
   --------------------------------------------------------------------------
   Yaklaşım: form, JavaScript olmadan da çalışır (send-sample.php'ye normal
   POST yapar ve teşekkür sayfasına yönlenir). JavaScript varsa aynı uç
   noktaya fetch ile gönderilir, sayfa yenilenmez ve mesaj yerinde gösterilir.

   JavaScript herhangi bir nedenle başarısız olursa kullanıcı kaybolmaz:
   tarayıcı normal form gönderimini yapar.
   ========================================================================== */

export function initSampleForm() {
  const form = document.querySelector('[data-sample-form]');
  if (!form) return;

  const feedback = form.querySelector('[data-form-feedback]');
  const submitBtn = form.querySelector('[type="submit"]');

  let strings = {};
  try {
    strings = JSON.parse(form.dataset.strings || '{}');
  } catch (err) {
    strings = {};
  }

  if (!feedback || !window.fetch || !window.FormData) return; // yerel gönderime bırak

  const t = (key, fallback) => strings[key] || fallback;

  function show(message, ok) {
    feedback.textContent = message;
    feedback.classList.remove('form__feedback--ok', 'form__feedback--err');
    feedback.classList.add(ok ? 'form__feedback--ok' : 'form__feedback--err');
    feedback.hidden = false;
  }

  form.addEventListener('submit', async (event) => {
    // Tarayıcı doğrulaması zaten geçti; yine de güvenlik ağı
    if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

    event.preventDefault();

    const originalLabel = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = t('sending', 'Gönderiliyor…');
    }
    show(t('sending', 'Gönderiliyor…'), true);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
          'X-Requested-With': 'fetch',
          'Accept': 'application/json',
        },
      });

      const data = await response.json().catch(() => null);

      if (!response.ok || !data || data.ok !== true) {
        throw new Error((data && data.message) || t('error', 'Gönderilemedi.'));
      }

      show(data.message || t('ok', 'Talebiniz alındı.'), true);
      form.reset();
    } catch (err) {
      show(
        err && err.message
          ? err.message
          : t('error', 'Gönderilemedi. Lütfen doğrudan e-posta ile ulaşın.'),
        false
      );
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = originalLabel;
      }
    }
  });
}
