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

  <div class="sidebar__actions">
    <a class="icon-btn" href="#contact"
       title="<?= e($c['sidebar']['sample']) ?>" aria-label="<?= e($c['sidebar']['sample']) ?>">
      <?= icon('file') ?>
    </a>
    <a class="icon-btn" href="#technology"
       title="<?= e($c['sidebar']['lab']) ?>" aria-label="<?= e($c['sidebar']['lab']) ?>">
      <?= icon('target') ?>
    </a>
    <a class="icon-btn" href="#quality"
       title="<?= e($c['sidebar']['certs']) ?>" aria-label="<?= e($c['sidebar']['certs']) ?>">
      <?= icon('check') ?>
    </a>
    <a class="icon-btn" href="mailto:<?= e((string) config('contact.email')) ?>"
       title="<?= e((string) config('contact.email')) ?>" aria-label="<?= e($c['sidebar']['mail']) ?>">
      <?= icon('mail') ?>
    </a>
  </div>
</aside>
