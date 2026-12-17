<?php
declare(strict_types=1);

/**
 * head.php — belge başı, meta etiketler, stil dosyaları ve sayfa iskeleti
 * --------------------------------------------------------------------------
 * Her sayfa bu dosyayla başlar, partials/foot.php ile biter.
 * Kenar çubuğu, üst bar ve mobil menü burada çağrılır; böylece menüde
 * yapılan tek bir değişiklik tüm sayfalara aynı anda yansır.
 */

/** @var array  $c    aktif dilin içeriği (partial() tarafından sağlanır) */
/** @var string $lang aktif dil kodu */

$siteName  = trim((string) config('company.name') . ' ' . (string) config('company.suffix'));
$canonical = absolute_url(url($lang === 'en' ? 'en/' : ''));

$organization = [
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => $siteName,
    'url'      => absolute_url(url('')),
    'logo'     => absolute_url(url((string) config('brand.logo'))),
    'email'    => (string) config('contact.email'),
    'address'  => [
        '@type'          => 'PostalAddress',
        'streetAddress'  => (string) config('contact.address'),
        'addressCountry' => 'TR',
    ],
];

if ((string) config('contact.phone') !== '') {
    $organization['telephone'] = (string) config('contact.phone');
}
?>
<!DOCTYPE html>
<html lang="<?= e($c['html_lang']) ?>" class="no-js<?= config('decor.section_dividers') ? '' : ' no-dividers' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= e($c['meta']['title']) ?></title>
  <meta name="description" content="<?= e($c['meta']['description']) ?>">

  <link rel="canonical" href="<?= e($canonical) ?>">
  <link rel="alternate" hreflang="tr" href="<?= e(absolute_url(url(''))) ?>">
  <link rel="alternate" hreflang="en" href="<?= e(absolute_url(url('en/'))) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e(absolute_url(url(''))) ?>">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($c['meta']['title']) ?>">
  <meta property="og:description" content="<?= e($c['meta']['description']) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e(absolute_url(image_file('hero_1', 'landscape', null, 'jpg'))) ?>">
  <meta property="og:locale" content="<?= $lang === 'en' ? 'en_US' : 'tr_TR' ?>">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(media((string) config('brand.favicon'))) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(media((string) config('brand.apple_icon'))) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Didact+Gothic&family=Oswald:wght@200;300;400;500&display=swap">

  <link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/layout.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/sections.css')) ?>">

  <!-- "js" sinifi yalnizca JavaScript calisiyorsa eklenir. Gorunume girme
       animasyonu bu sinifa baglidir; JS yoksa icerik gorunur kalir. -->
  <script>document.documentElement.classList.replace('no-js', 'js');</script>

  <script type="application/ld+json"><?= json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body>
  <a class="skip-link" href="#main"><?= e($c['a11y']['skip']) ?></a>

  <?php /* Dikey mimari çizgiler — inc/config.php → decor.arch_lines ile kapatılır */ ?>
  <?php if (config('decor.arch_lines')): ?>
    <div class="arch-lines" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
  <?php endif; ?>

  <?php partial('sidebar'); ?>
  <?php partial('topbar'); ?>
  <?php partial('mobile-menu'); ?>

  <main class="main" id="main">
