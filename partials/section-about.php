<?php
declare(strict_types=1);

/**
 * section-about.php — hakkımızda bölümü
 * İstatistik satırı yalnızca inc/content-*.php içindeki 'stats' dizisi
 * doldurulduğunda görünür.
 */

/** @var array $c */
?>
<section class="section" id="about">
  <div class="shell about">
    <div class="about__text reveal">
      <span class="eyebrow"><?= e($c['about']['eyebrow']) ?></span>
      <h2 class="h2 about__title">
        <?= e($c['about']['title'][0]) ?> <span class="accent"><?= e($c['about']['title'][1]) ?></span>
      </h2>

      <div class="about__body">
        <?php foreach ($c['about']['paragraphs'] as $paragraph): ?>
          <p class="lead"><?= e($paragraph) ?></p>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($c['about']['stats'])): ?>
        <div class="stats">
          <?php foreach ($c['about']['stats'] as $stat): ?>
            <div>
              <p class="stat__value"><?= e($stat['value']) ?></p>
              <p class="stat__label"><?= e($stat['label']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="about__media reveal">
      <figure class="about__figure">
        <?= picture($c['about']['image']['key'], $c['about']['image']['alt']) ?>
      </figure>
      <span class="about__frame" aria-hidden="true"></span>
      <div class="about__badge">
        <p class="about__badge-title"><?= e($c['about']['badge']['title']) ?></p>
        <p class="about__badge-sub"><?= e($c['about']['badge']['sub']) ?></p>
      </div>
    </div>
  </div>
</section>
