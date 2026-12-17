<?php
declare(strict_types=1);

/**
 * section-quality.php — standartlar ve uyumluluk bölümü
 * --------------------------------------------------------------------------
 * Bu bölüm BİLGİLENDİRİCİDİR: alıcıların sorduğu düzenlemeleri listeler,
 * "belgemiz var" iddiası içermez. Gerçek belgeler content-*.php içindeki
 * 'documents' dizisine eklendiğinde indirme bağlantılarına dönüşür.
 */

/** @var array $c */

$documents = $c['quality']['documents'];
?>
<section class="section section--tight" id="quality">
  <div class="shell">
    <div class="section-head section-head--center reveal">
      <span class="eyebrow"><?= e($c['quality']['eyebrow']) ?></span>
      <h2 class="h2">
        <?= e($c['quality']['title'][0]) ?> <span class="accent"><?= e($c['quality']['title'][1]) ?></span>
      </h2>
      <p class="section-head__intro"><?= e($c['quality']['intro']) ?></p>
    </div>

    <div class="grid grid--standards">
      <?php foreach ($c['quality']['standards'] as $standard): ?>
        <?php partial('card-standard', ['standard' => $standard]); ?>
      <?php endforeach; ?>
    </div>

    <div class="quality-foot reveal">
      <p class="quality-foot__text"><?= e($c['quality']['documents_empty_note']) ?></p>

      <?php if (!empty($documents)): ?>
        <div class="quality-docs">
          <?php foreach ($documents as $document): ?>
            <a class="quality-foot__link" href="<?= e(url($document['file'])) ?>" download>
              <?= e($document['code']) ?> &middot; <?= e($c['quality']['download_label']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <a class="quality-foot__link" href="#contact"><?= e($c['sidebar']['sample']) ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>
