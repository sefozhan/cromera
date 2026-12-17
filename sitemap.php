<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * sitemap.php — arama motorları için site haritası
 * --------------------------------------------------------------------------
 * Adresler, isteğin geldiği alan adından otomatik üretilir; bu yüzden
 * dosyada düzenlemeniz gereken bir alan adı yoktur.
 *
 * Yayına aldıktan sonra robots.txt içindeki "Sitemap:" satırını açın.
 * ==========================================================================
 */

require_once __DIR__ . '/inc/helpers.php';

$pages = [
    ['loc' => absolute_url(url('')),             'tr' => true,  'priority' => '1.0'],
    ['loc' => absolute_url(url('en/')),          'tr' => false, 'priority' => '1.0'],
    ['loc' => absolute_url(url('gizlilik.php')), 'tr' => true,  'priority' => '0.3'],
    ['loc' => absolute_url(url('en/privacy.php')), 'tr' => false, 'priority' => '0.3'],
];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($pages as $page): ?>
  <url>
    <loc><?= e($page['loc']) ?></loc>
    <lastmod><?= e(date('Y-m-d')) ?></lastmod>
    <priority><?= e($page['priority']) ?></priority>
    <xhtml:link rel="alternate" hreflang="tr" href="<?= e(absolute_url(url(''))) ?>"/>
    <xhtml:link rel="alternate" hreflang="en" href="<?= e(absolute_url(url('en/'))) ?>"/>
  </url>
<?php endforeach; ?>
</urlset>
