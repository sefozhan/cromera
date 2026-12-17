<?php
declare(strict_types=1);

/**
 * section-contact.php — iletişim bilgileri ve numune talep formu
 * --------------------------------------------------------------------------
 * Form send-sample.php'ye normal POST yapar; JavaScript varsa aynı uç noktaya
 * fetch ile gönderilir ve sayfa yenilenmez (bkz. assets/js/modules/form.js).
 *
 * Eski sürümden farkları: e-posta alanı eklendi (yanıt verebilmek için),
 * her alanın name niteliği var, etiketler for/id ile bağlı, KVKK onayı zorunlu.
 */

/** @var array $c */

$f        = $c['contact']['fields'];
$contact  = config('contact');
$email    = (string) $contact['email'];
$emailLab = (string) $contact['email_lab'];
$phone    = (string) $contact['phone'];
$hours    = (string) $contact['hours'];
$address  = (string) $contact['address'];

$consent = str_replace(
    '{privacy}',
    '<a href="' . e(url($c['contact']['consent_href'])) . '">' . e($c['contact']['consent_label']) . '</a>',
    e($c['contact']['consent'])
);
?>
<section class="section section--flush" id="contact">
  <div class="shell contact">
    <div class="contact__info reveal">
      <span class="eyebrow"><?= e($c['contact']['eyebrow']) ?></span>
      <h2 class="h2 contact__title">
        <?= e($c['contact']['title'][0]) ?> <span class="accent"><?= e($c['contact']['title'][1]) ?></span>
      </h2>
      <p class="lead"><?= e($c['contact']['text']) ?></p>

      <div class="contact__list">
        <div class="contact__item">
          <p class="contact__item-label"><?= e($c['contact']['info']['address']) ?></p>
          <p class="contact__item-value"><?= e($address) ?></p>
        </div>

        <div class="contact__item">
          <p class="contact__item-label"><?= e($c['contact']['info']['email']) ?></p>
          <p class="contact__item-value">
            <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
            <?php if ($emailLab !== ''): ?>
              &bull; <a href="mailto:<?= e($emailLab) ?>"><?= e($emailLab) ?></a>
            <?php endif; ?>
          </p>
        </div>

        <?php /* Telefon yalnızca config.php'de doldurulduysa görünür */ ?>
        <?php if ($phone !== ''): ?>
          <div class="contact__item">
            <p class="contact__item-label"><?= e($c['contact']['info']['phone']) ?></p>
            <p class="contact__item-value"><a href="<?= e(tel_href($phone)) ?>"><?= e($phone) ?></a></p>
          </div>
        <?php endif; ?>

        <div class="contact__item">
          <p class="contact__item-label"><?= e($c['contact']['info']['hours']) ?></p>
          <p class="contact__item-value"><?= e($hours) ?></p>
        </div>
      </div>
    </div>

    <div class="contact__form-wrap reveal">
      <h3 class="contact__form-title"><?= e($c['contact']['form_title']) ?></h3>

      <form class="form" data-sample-form
            action="<?= e(url('send-sample.php')) ?>" method="post"
            data-strings="<?= e(json_encode($c['contact']['strings'], JSON_UNESCAPED_UNICODE)) ?>">

        <input type="hidden" name="lang" value="<?= e($c['lang']) ?>">

        <?php /* Formun acilis saati: botlar formu saniyeler icinde doldurur.
                 send-sample.php bu degeri kontrol eder. Oturum (session)
                 destegi olmayan sunucularda da calisir. */ ?>
        <input type="hidden" name="form_time" value="<?= e((string) time()) ?>">

        <?php /* Bot tuzağı: gerçek kullanıcı görmez, doldurulursa istek reddedilir */ ?>
        <div class="honeypot" aria-hidden="true">
          <label for="f-website">Website</label>
          <input type="text" id="f-website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="form__row form__row--2">
          <div class="field">
            <label class="field__label" for="f-company">
              <?= e($f['company']['label']) ?> <span class="req" aria-hidden="true">*</span>
            </label>
            <input class="field__control" id="f-company" name="company" type="text"
                   required maxlength="120" autocomplete="organization"
                   placeholder="<?= e($f['company']['placeholder']) ?>">
          </div>

          <div class="field">
            <label class="field__label" for="f-name">
              <?= e($f['name']['label']) ?> <span class="req" aria-hidden="true">*</span>
            </label>
            <input class="field__control" id="f-name" name="name" type="text"
                   required maxlength="120" autocomplete="name"
                   placeholder="<?= e($f['name']['placeholder']) ?>">
          </div>
        </div>

        <div class="form__row form__row--2">
          <div class="field">
            <label class="field__label" for="f-email">
              <?= e($f['email']['label']) ?> <span class="req" aria-hidden="true">*</span>
            </label>
            <input class="field__control" id="f-email" name="email" type="email"
                   required maxlength="160" autocomplete="email"
                   placeholder="<?= e($f['email']['placeholder']) ?>">
          </div>

          <div class="field">
            <label class="field__label" for="f-phone"><?= e($f['phone']['label']) ?></label>
            <input class="field__control" id="f-phone" name="phone" type="tel"
                   maxlength="40" autocomplete="tel"
                   placeholder="<?= e($f['phone']['placeholder']) ?>">
          </div>
        </div>

        <div class="form__row form__row--3">
          <div class="field">
            <label class="field__label" for="f-polymer"><?= e($f['polymer']['label']) ?></label>
            <select class="field__control" id="f-polymer" name="polymer">
              <?php foreach ($f['polymer']['options'] as $option): ?>
                <option><?= e($option) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label class="field__label" for="f-process"><?= e($f['process']['label']) ?></label>
            <select class="field__control" id="f-process" name="process">
              <?php foreach ($f['process']['options'] as $option): ?>
                <option><?= e($option) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label class="field__label" for="f-color"><?= e($f['color']['label']) ?></label>
            <input class="field__control" id="f-color" name="color" type="text"
                   maxlength="80" placeholder="<?= e($f['color']['placeholder']) ?>">
          </div>
        </div>

        <div class="field">
          <label class="field__label" for="f-message"><?= e($f['message']['label']) ?></label>
          <textarea class="field__control" id="f-message" name="message" rows="3"
                    maxlength="2000" placeholder="<?= e($f['message']['placeholder']) ?>"></textarea>
        </div>

        <?php /* KVKK: form kişisel veri topladığı için açık rıza zorunludur */ ?>
        <label class="checkbox" for="f-consent">
          <input type="checkbox" id="f-consent" name="consent" value="1" required>
          <span><?= $consent ?></span>
        </label>

        <div class="form__actions">
          <button class="btn btn--solid" type="submit"><?= e($c['contact']['submit']) ?></button>
          <p class="form__feedback" data-form-feedback role="status" aria-live="polite" hidden></p>
        </div>
      </form>
    </div>
  </div>
</section>
