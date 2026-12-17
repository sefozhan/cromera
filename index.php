<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * index.php — Türkçe ana sayfa
 * --------------------------------------------------------------------------
 * Bu dosya kasıtlı olarak kısadır: yalnızca hangi bölümlerin hangi sırayla
 * basılacağını söyler. Bölümlerin içeriği partials/ klasöründedir.
 *
 * Bir bölümü kaldırmak için satırını silin; yeni bir bölüm eklemek için
 * partials/ içine yeni bir dosya koyup buraya bir satır ekleyin.
 * ==========================================================================
 */

require_once __DIR__ . '/inc/helpers.php';

set_lang('tr');

partial('head');              // <head>, menüler, <main> açılışı
partial('section-hero');      // 1. Tam ekran slayt
partial('section-about');     // 2. Hakkımızda
partial('section-products');  // 3. Ürün portföyü
partial('section-technology');// 4. Teknoloji & Ar-Ge
partial('section-quality');   // 5. Standartlar & uyumluluk
partial('section-contact');   // 6. İletişim & numune formu
partial('foot');              // </main>, footer, betikler
