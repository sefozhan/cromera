<?php
declare(strict_types=1);

/**
 * tesekkur.php — JavaScript olmadan gönderilen formlar için teşekkür sayfası
 * (JavaScript varsa kullanıcı bu sayfayı görmez; mesaj formun yanında çıkar.)
 */

require_once __DIR__ . '/inc/helpers.php';

set_lang('tr');

$isError = ($_GET['durum'] ?? '') === 'hata';

partial('head');
?>
<section class="section section--flush">
  <div class="shell prose">
    <span class="eyebrow"><?= $isError ? 'BİR SORUN OLUŞTU' : 'TEŞEKKÜRLER' ?></span>
    <h1 class="h2">
      <?= $isError ? 'Talep gönderilemedi' : 'Talebiniz alındı' ?>
    </h1>

    <p class="lead">
      <?php if ($isError): ?>
        Talebiniz teknik bir nedenle iletilemedi. Lütfen doğrudan
        <a href="mailto:<?= e((string) config('contact.email')) ?>"><?= e((string) config('contact.email')) ?></a>
        adresine yazın; en kısa sürede dönüş yapacağız.
      <?php else: ?>
        Numune ve renk talebiniz ekibimize iletildi. Değerlendirme sonrasında
        size dönüş yapacağız.
      <?php endif; ?>
    </p>

    <p class="prose__back">
      <a class="quality-foot__link" href="<?= e(url('')) ?>">&larr; Ana sayfaya dön</a>
    </p>
  </div>
</section>
<?php
partial('foot');
