<?php
declare(strict_types=1);

/**
 * card-standard.php — standart / düzenleme kartı
 *
 * @var array $c        içerik (indirme etiketi için)
 * @var array $standard ['code' =>, 'note' =>, 'file' => (isteğe bağlı)]
 *
 * 'file' alanı doldurulduğunda kart indirme bağlantısına dönüşür.
 */
?>
<article class="standard-card reveal">
  <p class="standard-card__code"><?= e($standard['code']) ?></p>
  <p class="standard-card__note"><?= e($standard['note']) ?></p>
  <?php if (!empty($standard['file'])): ?>
    <a class="standard-card__link" href="<?= e(url($standard['file'])) ?>" download>
      <?= e($c['quality']['download_label']) ?>
    </a>
  <?php endif; ?>
</article>
