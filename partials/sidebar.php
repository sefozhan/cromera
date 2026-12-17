<?php
declare(strict_types=1);

/**
 * sidebar.php — sol dikey menü (yalnızca lg ve üzeri genişliklerde görünür)
 * --------------------------------------------------------------------------
 * Eski sürümde logonun altında "PNG Yükle / Değiştir" yazısı vardı ve logoya
 * tıklamak ziyaretçiye dosya seçici açıyordu. Bu davranış kaldırıldı:
 * logoyu değiştirmek için inc/config.php içindeki 'brand' bloğunu kullanın.
 */

/** @var array $c */

$logoAlt = trim((string) config('company.name') . ' ' . (string) config('company.suffix'))
         . ' — ' . (string) config('company.tagline');
$logo    = media((string) config('brand.logo'));
$logoW   = (int) config('brand.logo_width');
$logoH   = (int) config('brand.logo_height');
?>
<aside class="sidebar">
  <a class="sidebar__brand" href="#home" aria-label="<?= e($c['a11y']['logo_home']) ?>">
    <span class="sidebar__logo">
      <img data-logo-img src="<?= e($logo) ?>" alt="<?= e($logoAlt) ?>"
           width="<?= e((string) $logoW) ?>" height="<?= e((string) $logoH) ?>">
    </span>
    <span class="sidebar__rule"></span>
  </a>

  <div class="sidebar__tagline">
    <span><?= e((string) config('company.sector')) ?></span>
  </div>

  <?php /* Sosyal medya — hesaplar aktif olunca config.php 'social' içindeki
           url'leri doldurun. url boşsa "#" (boş yönlendirme) olur.
           Sıra yukarıdan aşağıyadır (bkz. inc/config.php → social). */ ?>
  <div class="sidebar__social">
    <?php foreach ((array) config('social') as $social): ?>
      <?php $socialHref = trim((string) ($social['url'] ?? '')) !== '' ? (string) $social['url'] : '#'; ?>
      <a class="icon-btn" href="<?= e($socialHref) ?>"
         title="<?= e($social['label']) ?>" aria-label="<?= e($social['label']) ?>">
        <?= icon((string) $social['icon'], 'icon--solid') ?>
      </a>
    <?php endforeach; ?>
  </div>
</aside>
