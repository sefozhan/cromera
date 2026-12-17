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
  <?php /* Arka plan görseli (isteğe bağlı): içerikteki 'bg' anahtarı bir
           inc/images.php anahtarı verirse <picture> ile silik olarak basılır. */ ?>
  <?php if (!empty($item['bg'])): ?>
    <span class="card__bg" aria-hidden="true"><?= picture($item['bg'], '') ?></span>
  <?php endif; ?>
  <h3 class="card__title"><?= e($item['title']) ?></h3>
  <span class="card__rule" aria-hidden="true"></span>
  <p class="card__text"><?= e($item['text']) ?></p>
  <span class="card__num" aria-hidden="true"><?= e(pad2((int) $index + 1)) ?></span>
</article>
