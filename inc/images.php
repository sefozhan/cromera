<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * images.php — görsel tanımları (tek doğruluk kaynağı)
 * --------------------------------------------------------------------------
 * Bu dosyayı HEM şablonlar (picture() yardımcısı) HEM de dönüştürme aracı
 * (araclar/gorsel-isle.php) okur. Böylece üretilen dosya adları ile
 * şablonların beklediği adlar asla birbirinden ayrı düşmez.
 *
 * ---------------------------------------------------------------------------
 * NASIL ÇALIŞIR
 * ---------------------------------------------------------------------------
 * Kaynak fotoğraflarınızı assets/img/kaynak/ klasörüne koyun (adı serbest,
 * uzantısı .jpg/.jpeg/.png/.webp olabilir — dosya adı 'source' ile eşleşmeli).
 * Sonra:
 *
 *     php araclar/gorsel-isle.php
 *
 * Araç her kaynağı belirtilen orana kırpar, verilen genişliklerde WebP ve
 * JPEG üretir. Şablonlar bu dosyaları <picture> ile sunar.
 *
 * ---------------------------------------------------------------------------
 * ALANLAR
 * ---------------------------------------------------------------------------
 *  source    assets/img/kaynak/ içindeki dosya adı (uzantısız)
 *  base      assets/img/ içinde üretilecek dosyaların ön eki
 *  sizes     <img sizes> niteliği — tarayıcıya görselin ekranda kaç piksel
 *            yer kapladığını söyler, doğru dosyayı indirmesini sağlar
 *  landscape yatay kırpım: ratio [genişlik, yükseklik], widths üretilecek px
 *  portrait  dikey kırpım (isteğe bağlı): telefon gibi dikey ekranlarda
 *            kullanılır. Yoksa yatay sürüm her yerde geçerlidir.
 *  quality   WebP/JPEG sıkıştırma kalitesi (75-85 arası önerilir)
 *
 * ---------------------------------------------------------------------------
 * NEDEN DİKEY KIRPIM
 * ---------------------------------------------------------------------------
 * Hero tam ekran yüksekliğinde. Telefon dikey tutulduğunda ekran oranı
 * ~1:2 olur. Yatay (16:9) bir görsel bu alanı kaplamak için kenarlardan
 * %70 kırpılır ve görüntünün sadece ortası görünür. Dikey kırpım bunu önler.
 * Şablon, ekran dikeyse (max-aspect-ratio: 1/1) dikey sürümü sunar.
 * ==========================================================================
 */

return [

    /* ------------------------------------------------------------- Hero slaytları */
    'hero_1' => [
        'source'    => 'hero-01',
        'base'      => 'hero-01',
        'sizes'     => '100vw',
        'landscape' => ['ratio' => [16, 9], 'widths' => [1920, 1280], 'w' => 1920, 'h' => 1080],
        'portrait'  => ['ratio' => [9, 16], 'widths' => [900, 640],   'w' => 900,  'h' => 1600],
        'quality'   => 78,
    ],

    'hero_2' => [
        'source'    => 'hero-02',
        'base'      => 'hero-02',
        'sizes'     => '100vw',
        'landscape' => ['ratio' => [16, 9], 'widths' => [1920, 1280], 'w' => 1920, 'h' => 1080],
        'portrait'  => ['ratio' => [9, 16], 'widths' => [900, 640],   'w' => 900,  'h' => 1600],
        'quality'   => 78,
    ],

    'hero_3' => [
        'source'    => 'hero-03',
        'base'      => 'hero-03',
        'sizes'     => '100vw',
        'landscape' => ['ratio' => [16, 9], 'widths' => [1920, 1280], 'w' => 1920, 'h' => 1080],
        'portrait'  => ['ratio' => [9, 16], 'widths' => [900, 640],   'w' => 900,  'h' => 1600],
        'quality'   => 78,
    ],

    /* ------------------------------------------------------- Hakkımızda görseli */
    'about' => [
        'source'    => 'about',
        'base'      => 'about',
        // Masaüstünde 12 kolonlu ızgaranın 6 kolonu ≈ %45, mobilde tam genişlik
        'sizes'     => '(min-width: 1024px) 45vw, 100vw',
        'landscape' => ['ratio' => [2, 1], 'widths' => [1000, 640], 'w' => 1000, 'h' => 500],
        'quality'   => 80,
    ],

    /* ------------------------------------ Ürün kartı arka plan görselleri
     * Ürünler bölümündeki kartların arkasına SİLİK olarak yerleştirilir
     * (bkz. partials/card-product.php → 'bg' anahtarı).
     * Kart görseli object-fit: cover ile kapladığı için oran esnektir; kareye
     * yakın (4:3) tutmak kırpıldığında da doğal görünür.
     * ---------------------------------------------------------------------- */
    'prod_color' => [
        'source'    => 'colorful-powder-explosion',
        'base'      => 'prod-color',
        'sizes'     => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'landscape' => ['ratio' => [4, 3], 'widths' => [800, 480], 'w' => 800, 'h' => 600],
        'quality'   => 72,
    ],

    'prod_white' => [
        'source'    => 'beyaz-mb',
        'base'      => 'prod-white',
        'sizes'     => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'landscape' => ['ratio' => [4, 3], 'widths' => [800, 480], 'w' => 800, 'h' => 600],
        'quality'   => 72,
    ],

    'prod_black' => [
        'source'    => 'blackpigment',
        'base'      => 'prod-black',
        'sizes'     => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'landscape' => ['ratio' => [4, 3], 'widths' => [800, 480], 'w' => 800, 'h' => 600],
        'quality'   => 72,
    ],

    'prod_uv' => [
        'source'    => 'additive-mb',
        'base'      => 'prod-uv',
        'sizes'     => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'landscape' => ['ratio' => [4, 3], 'widths' => [800, 480], 'w' => 800, 'h' => 600],
        'quality'   => 72,
    ],

    'prod_slip' => [
        'source'    => 'additive-mb-2',
        'base'      => 'prod-slip',
        'sizes'     => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'landscape' => ['ratio' => [4, 3], 'widths' => [800, 480], 'w' => 800, 'h' => 600],
        'quality'   => 72,
    ],

    'prod_eng' => [
        'source'    => 'renkli-masterbatch-3',
        'base'      => 'prod-eng',
        'sizes'     => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'landscape' => ['ratio' => [4, 3], 'widths' => [800, 480], 'w' => 800, 'h' => 600],
        'quality'   => 72,
    ],
];
