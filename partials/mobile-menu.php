<?php
declare(strict_types=1);

/**
 * mobile-menu.php — mobil menü perdesi
 * --------------------------------------------------------------------------
 * Kapalıyken "inert" niteliği taşır; böylece bağlantılar sekme sırasına ve
 * ekran okuyucuya girmez. nav.js menü açılırken bu niteliği kaldırır.
 *
 * Dil değiştirici burada da bulunur: eski sürümde mobil menüde yoktu ve
 * mobil kullanıcı İngilizce'ye geçemiyordu.
 */

/** @var array $c */
?>
<div class="mobile-menu" id="mobile-menu" data-mobile-menu inert aria-hidden="true">
  <button class="mobile-menu__close" type="button" data-menu-close
          aria-label="<?= e($c['a11y']['menu_close']) ?>">&times;</button>

  <nav class="mobile-menu__nav" aria-label="<?= e($c['a11y']['menu_label']) ?>">
    <?php foreach ($c['nav'] as $item): ?>
      <a href="#<?= e($item['id']) ?>" data-nav-link><?= e($item['label']) ?></a>
    <?php endforeach; ?>

    <a class="lang-toggle mobile-menu__lang"
       href="<?= e(url($c['lang_switch']['href'])) ?>"
       hreflang="<?= e($c['lang_switch']['hreflang']) ?>"
       lang="<?= e($c['lang_switch']['hreflang']) ?>"
       title="<?= e($c['lang_switch']['title']) ?>"><?= e($c['lang_switch']['label']) ?></a>
  </nav>
</div>
