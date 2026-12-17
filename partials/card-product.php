<?php
declare(strict_types=1);

/**
 * card-product.php — ürün kategori kartı
 *
 * @var array $item  ['icon' =>, 'title' =>, 'text' =>]
 * @var int   $index sıfır tabanlı sıra (kart numarası için)
 */
?>
<article class="card card--product reveal">
  <?= icon($item['icon'], 'card__icon') ?>
  <h3 class="card__title"><?= e($item['title']) ?></h3>
  <span class="card__rule" aria-hidden="true"></span>
  <p class="card__text"><?= e($item['text']) ?></p>
  <span class="card__num" aria-hidden="true"><?= e(pad2((int) $index + 1)) ?></span>
</article>
