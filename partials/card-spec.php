<?php
declare(strict_types=1);

/**
 * card-spec.php — teknoloji / yöntem kartı
 *
 * @var array $item ['label' =>, 'method' =>, 'text' =>, 'equipment' =>]
 *
 * 'equipment' boş bırakılırsa cihaz satırı hiç basılmaz.
 */
?>
<article class="spec-card reveal">
  <p class="spec-card__label"><?= e($item['label']) ?></p>
  <h3 class="spec-card__title"><?= e($item['method']) ?></h3>
  <p class="spec-card__text"><?= e($item['text']) ?></p>
  <?php if (trim((string) $item['equipment']) !== ''): ?>
    <p class="spec-card__equipment"><?= e($item['equipment']) ?></p>
  <?php endif; ?>
</article>
