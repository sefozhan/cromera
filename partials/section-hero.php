<?php
declare(strict_types=1);

/**
 * section-hero.php — tam ekran slayt gösterisi
 * --------------------------------------------------------------------------
 * İlk slaydın metni doğrudan HTML'e basılır; JavaScript çalışmazsa da sayfa
 * anlamlı görünür. Diğer slaytların metinleri data- niteliklerinde taşınır
 * ve slider.js tarafından panele yazılır.
 *
 * Slayt sayısı elle yazılmaz, diziden sayılır.
 */

/** @var array $c */

$slides = $c['hero']['slides'];
$total  = count($slides);
$first  = $slides[0];
?>
<section class="hero" id="home" data-hero
         role="region" aria-roledescription="carousel" aria-label="<?= e($c['hero']['label']) ?>">
  <div class="hero__slides">
    <?php foreach ($slides as $i => $slide): ?>
      <div class="hero__slide<?= $i === 0 ? ' is-active' : '' ?>"
           data-slide
           data-eyebrow="<?= e($slide['eyebrow']) ?>"
           data-title="<?= e($slide['title']) ?>"
           data-text="<?= e($slide['text']) ?>"
           data-cta-label="<?= e($slide['cta_label']) ?>"
           data-cta-href="<?= e($slide['cta_href']) ?>"
           role="group"
           aria-roledescription="slide"
           aria-label="<?= e(($i + 1) . ' / ' . $total) ?>"
           aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
        <?= picture($slide['image'], $slide['alt'], ['eager' => $i === 0]) ?>
        <span class="hero__scrim" aria-hidden="true"></span>
      </div>
    <?php endforeach; ?>
  </div>

  <?php /* Bronz köşe çerçevesi — inc/config.php → decor.corner_frame ile kapatılır */ ?>
  <?php if (config('decor.corner_frame')): ?>
    <div class="corner-frame" aria-hidden="true"></div>
  <?php endif; ?>

  <div class="hero__content">
    <div class="hero__panel">
      <p class="hero__eyebrow" data-hero-eyebrow><?= e($first['eyebrow']) ?></p>
      <h1 class="hero__title" data-hero-title><?= e($first['title']) ?></h1>
      <p class="hero__text" data-hero-text><?= e($first['text']) ?></p>
      <a class="btn btn--ghost" data-hero-cta href="<?= e($first['cta_href']) ?>"><?= e($first['cta_label']) ?></a>
    </div>
  </div>

  <div class="hero__controls">
    <button class="slider-btn" type="button" data-slide-prev aria-label="<?= e($c['a11y']['prev_slide']) ?>">
      <?= icon('chevron-left') ?>
    </button>
    <button class="slider-btn" type="button" data-slide-next aria-label="<?= e($c['a11y']['next_slide']) ?>">
      <?= icon('chevron-right') ?>
    </button>
    <p class="hero__counter" aria-hidden="true">
      <b data-hero-current>01</b> / <span data-hero-total><?= e(pad2($total)) ?></span>
    </p>
  </div>
</section>
