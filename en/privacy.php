<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * en/privacy.php — Privacy notice (GDPR / KVKK template)
 * --------------------------------------------------------------------------
 * IMPORTANT: This is a TEMPLATE, not legal advice. Replace every
 * [BRACKETED PLACEHOLDER] and have it reviewed by a legal advisor before
 * publishing. The brackets are intentionally visible so the page cannot be
 * published by accident while incomplete.
 * ==========================================================================
 */

require_once dirname(__DIR__) . '/inc/helpers.php';

set_lang('en');

partial('head');
?>
<section class="section section--flush">
  <div class="shell prose">
    <span class="eyebrow">PRIVACY</span>
    <h1 class="h2">Privacy Notice</h1>

    <p class="lead">
      This notice explains how <strong>[COMPANY LEGAL NAME]</strong> ("the Company")
      processes your personal data when you use the sample request form on this
      website, in line with the Turkish Personal Data Protection Law No. 6698
      ("KVKK") and, where applicable, the EU GDPR.
    </p>

    <h2>1. Data Controller</h2>
    <p>
      Data controller: <strong>[COMPANY LEGAL NAME]</strong><br>
      Address: <?= e((string) config('contact.address')) ?><br>
      E-mail: <a href="mailto:<?= e((string) config('contact.email')) ?>"><?= e((string) config('contact.email')) ?></a><br>
      Trade registry no.: <strong>[REGISTRY NO]</strong><br>
      Tax office / no.: <strong>[TAX OFFICE / NO]</strong>
    </p>

    <h2>2. Data We Process</h2>
    <ul>
      <li><strong>Identity data:</strong> first name, last name</li>
      <li><strong>Contact data:</strong> e-mail address, phone number, company name</li>
      <li><strong>Request data:</strong> polymer type, process, colour code and the technical notes you submit</li>
      <li><strong>Technical data:</strong> IP address and timestamp recorded in server logs on submission</li>
    </ul>

    <h2>3. Purposes</h2>
    <ul>
      <li>Evaluating and answering sample, colour matching and quotation requests</li>
      <li>Fulfilling technical data sheet (TDS) and safety data sheet (MSDS) requests</li>
      <li>Business communication where you have asked us to contact you</li>
      <li>Meeting legal obligations and preserving evidence in case of disputes</li>
    </ul>

    <h2>4. Legal Basis</h2>
    <p>
      Processing is based on your explicit consent given in the form, together
      with the necessity of processing for the performance of a contract and for
      our legitimate interests.
    </p>

    <h2>5. Recipients</h2>
    <p>
      Your data is shared only to the extent required with
      <strong>[HOSTING / E-MAIL PROVIDER NAME]</strong>, which provides our
      hosting and e-mail infrastructure. Any transfer outside Türkiye is carried
      out in accordance with the applicable provisions of KVKK and the GDPR.
    </p>

    <h2>6. Retention</h2>
    <p>
      Request data is kept for <strong>[RETENTION PERIOD, e.g. 2 years]</strong>
      after the request is closed, then deleted, destroyed or anonymised.
    </p>

    <h2>7. Your Rights</h2>
    <p>
      You may request access to, rectification of, or erasure of your personal
      data, object to processing, and request restriction or portability where
      applicable. Send requests to
      <a href="mailto:<?= e((string) config('contact.email')) ?>"><?= e((string) config('contact.email')) ?></a>.
      Requests are answered within 30 days.
    </p>

    <h2>8. Cookies</h2>
    <p>
      This website uses <strong>[COOKIE USE: only strictly necessary cookies /
      analytics cookies]</strong>. If you use analytics or marketing cookies,
      update this section and add a cookie banner.
    </p>

    <p class="prose__meta">Last updated: <strong>[DATE]</strong></p>

    <p class="prose__back"><a class="quality-foot__link" href="<?= e(url('en/')) ?>">&larr; Back to home</a></p>
  </div>
</section>
<?php
partial('foot');
