<?php
declare(strict_types=1);

/** footer.php — alt bilgi */

/** @var array $c */

$siteName = trim((string) config('company.name') . ' ' . (string) config('company.suffix'));
$logoAlt  = $siteName . ' — ' . (string) config('company.tagline');
$logo     = media((string) config('brand.logo'));
$logoW    = (int) config('brand.logo_width');
$logoH    = (int) config('brand.logo_height');
?>
<footer class="footer">
  <div class="shell footer__inner">
    <div class="footer__brand">
      <a class="footer__logo logo-slot" href="#home" aria-label="<?= e($c['a11y']['logo_home']) ?>">
        <img data-logo-img src="<?= e($logo) ?>" alt="<?= e($logoAlt) ?>"
             width="<?= e((string) $logoW) ?>" height="<?= e((string) $logoH) ?>">
      </a>
      <span class="footer__divider"><?= e($c['footer']['sector']) ?></span>
    </div>

    <div class="footer__legal">
      <p>&copy; <?= e(copyright_years()) ?> <?= e($siteName) ?>. <?= e($c['footer']['rights']) ?></p>
      <nav class="footer__links" aria-label="<?= e($c['a11y']['menu_label']) ?>">
        <?php foreach ($c['footer']['links'] as $link): ?>
          <a href="<?= e(url($link['href'])) ?>"><?= e($link['label']) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </div>
</footer>
