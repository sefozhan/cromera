<?php
declare(strict_types=1);

/**
 * en/thanks.php — thank-you page for no-JavaScript submissions
 */

require_once dirname(__DIR__) . '/inc/helpers.php';

set_lang('en');

$isError = ($_GET['status'] ?? '') === 'error';

partial('head');
?>
<section class="section section--flush">
  <div class="shell prose">
    <span class="eyebrow"><?= $isError ? 'SOMETHING WENT WRONG' : 'THANK YOU' ?></span>
    <h1 class="h2">
      <?= $isError ? 'Your request could not be sent' : 'Your request has been received' ?>
    </h1>

    <p class="lead">
      <?php if ($isError): ?>
        Your request could not be delivered for a technical reason. Please write
        to <a href="mailto:<?= e((string) config('contact.email')) ?>"><?= e((string) config('contact.email')) ?></a>
        directly and we will get back to you shortly.
      <?php else: ?>
        Your sample and colour request has reached our team. We will get back to
        you once it has been reviewed.
      <?php endif; ?>
    </p>

    <p class="prose__back">
      <a class="quality-foot__link" href="<?= e(url('en/')) ?>">&larr; Back to home</a>
    </p>
  </div>
</section>
<?php
partial('foot');
