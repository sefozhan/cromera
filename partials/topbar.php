<?php
declare(strict_types=1);

/**
 * topbar.php — sabit üst gezinme çubuğu
 * --------------------------------------------------------------------------
 * Dil bağlantısı artık bir buton değil gerçek bir bağlantıdır: TR ve EN
 * ayrı sayfalar olduğu için arama motorları iki dili de indeksleyebilir.
 */

/** @var array $c */

$logoAlt = trim((string) config('company.name') . ' ' . (string) config('company.suffix'))
         . ' — ' . (string) config('company.tagline');
$logo    = media((string) config('brand.logo'));
$logoW   = (int) config('brand.logo_width');
$logoH   = (int) config('brand.logo_height');
?>
<header class="topbar" data-topbar>
  <a class="topbar__logo logo-slot" href="#home" aria-label="<?= e($c['a11y']['logo_home']) ?>">
    <img data-logo-img src="<?= e($logo) ?>" alt="<?= e($logoAlt) ?>"
         width="<?= e((string) $logoW) ?>" height="<?= e((string) $logoH) ?>">
  </a>

  <nav class="topbar__nav" aria-label="<?= e($c['a11y']['menu_label']) ?>">
    <?php foreach ($c['nav'] as $item): ?>
      <a class="nav-link" data-nav-link href="#<?= e($item['id']) ?>"><?= e($item['label']) ?></a>
    <?php endforeach; ?>

    <a class="lang-toggle"
       href="<?= e(url($c['lang_switch']['href'])) ?>"
       hreflang="<?= e($c['lang_switch']['hreflang']) ?>"
       lang="<?= e($c['lang_switch']['hreflang']) ?>"
       title="<?= e($c['lang_switch']['title']) ?>"><?= e($c['lang_switch']['label']) ?></a>
  </nav>

  <button class="topbar__burger" type="button" data-menu-open
          aria-controls="mobile-menu" aria-label="<?= e($c['a11y']['menu_open']) ?>">
    <?= icon('menu') ?>
  </button>
</header>
