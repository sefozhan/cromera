<?php
declare(strict_types=1);

/** section-technology.php — teknoloji ve Ar-Ge yaklaşımı bölümü */

/** @var array $c */
?>
<section class="section section--tinted" id="technology">
  <div class="shell">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e($c['technology']['eyebrow']) ?></span>
      <h2 class="h2">
        <?= e($c['technology']['title'][0]) ?> <span class="accent"><?= e($c['technology']['title'][1]) ?></span>
      </h2>
    </div>

    <div class="grid grid--specs">
      <?php foreach ($c['technology']['items'] as $item): ?>
        <?php partial('card-spec', ['item' => $item]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
