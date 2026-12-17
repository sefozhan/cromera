<?php
declare(strict_types=1);

/**
 * foot.php — ana alanı kapatır, alt bilgiyi basar, betikleri yükler
 * --------------------------------------------------------------------------
 * Logo önizleme çubuğu yalnızca yönetim modunda (?admin=1) basılır; normal
 * ziyaretçi bu araçları hiç görmez. Eski sürümde bu araç çubuğu tüm
 * ziyaretçilere açıktı.
 */

/** @var array $c */
?>
  </main>

  <?php partial('footer'); ?>

  <?php if (is_admin()): ?>
    <div class="admin-bar">
      <span class="admin-bar__label">Yönetim:</span>

      <input type="file" id="logo-input" class="sr-only"
             data-logo-input accept="image/png,image/webp,image/jpeg,image/svg+xml">

      <button class="btn btn--outline btn--sm" type="button" data-logo-pick>Logo Önizle</button>
      <button class="btn btn--outline btn--sm" type="button" data-logo-reset>Geri Al</button>

      <span class="admin-bar__label">
        Önizleme kalıcı değildir &mdash; asıl dosya: <?= e((string) config('brand.logo')) ?>
      </span>
    </div>
  <?php endif; ?>

  <script type="module" src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>
