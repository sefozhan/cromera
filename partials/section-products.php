<?php
declare(strict_types=1);

/** section-products.php — ürün portföyü bölümü */

/** @var array $c */
?>
<section class="section" id="products">
  <div class="shell">
    <div class="section-head section-head--split reveal">
      <div>
        <span class="eyebrow"><?= e($c['products']['eyebrow']) ?></span>
        <h2 class="h2">
          <?= e($c['products']['title'][0]) ?> <span class="accent"><?= e($c['products']['title'][1]) ?></span>
        </h2>
      </div>
      <p class="section-head__aside"><?= e($c['products']['aside']) ?></p>
    </div>

    <div class="grid grid--products">
      <?php foreach ($c['products']['items'] as $index => $item): ?>
        <?php partial('card-product', ['item' => $item, 'index' => $index]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
