<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * config.php — site künyesi ve dile bağlı olmayan ayarlar
 * --------------------------------------------------------------------------
 * Firma adı, e-posta, adres, form hedefi ve görsel yolları BURADAN yönetilir.
 * Bir bilgiyi değiştirdiğinizde hem Türkçe hem İngilizce sayfa güncellenir.
 *
 * Metinler (başlıklar, açıklamalar) burada değil, inc/content-tr.php ve
 * inc/content-en.php dosyalarındadır.
 * ==========================================================================
 */

return [

    /* ---------------------------------------------------------------- Künye */
    'company' => [
        'name'    => 'Cromera',
        'suffix'  => 'Masterbatch',
        'tagline' => "L'Art de la Couleur",
        'sector'  => 'Masterbatch & Polymer Additives',
    ],

    /* ------------------------------------------------------------------ Marka
     * Logoyu değiştirmek için:
     *   1) Yeni dosyayı assets/img/ klasörüne kopyalayın
     *   2) Aşağıdaki 'logo' yolunu ve gerçek piksel ölçülerini yazın
     *
     * Ölçüleri doğru vermek önemlidir: tarayıcı görselin yerini önceden
     * ayırır, böylece sayfa yüklenirken içerik zıplamaz (CLS).
     * ---------------------------------------------------------------------- */
    'brand' => [
        // Koyu zemin için üretilmiş açık varyant (bkz. araclar/logo-donustur.php)
        'logo'        => 'assets/img/logo-cromera-light.png',
        'logo_width'  => 760,
        'logo_height' => 483,
        'favicon'     => 'assets/img/favicon-32.png',
        'apple_icon'  => 'assets/img/favicon-180.png',
    ],

    /* ------------------------------------------------------------- Görsel dekor
     * Zemindeki dekoratif katmanları buradan açıp kapatabilirsiniz.
     * Üçünü de kapatırsanız tamamen düz bir zemin elde edilir.
     * ---------------------------------------------------------------------- */
    'decor' => [
        // Sayfa boyunca inen 4 dikey mimari çizgi (eski tasarımdan geliyor).
        // Bölüm ayırıcılarıyla kesişince "ekose" gibi bir doku oluşturuyordu.
        'arch_lines'       => false,

        // Hero bölümünün sağ üstündeki bronz köşe çerçevesi
        'corner_frame'     => true,

        // Bölümler arasındaki ince yatay ayırıcı çizgiler.
        // Kapatılırsa bölümler birbirine yaslanır; sayfa daha "düz" görünür.
        'section_dividers' => true,
    ],

    /* ------------------------------------------------------------ İletişim */
    'contact' => [
        'email'     => 'info@cromera.com.tr',
        'email_lab' => 'lab@cromera.com.tr',
        // TODO: Telefon numaranızı ekleyin. Boş bırakılırsa iletişim
        // bölümünde telefon satırı hiç görünmez (kırık tel: bağlantısı oluşmaz).
        'phone'     => '',                       // örn: '+90 352 000 00 00'
        'whatsapp'  => '',                       // örn: '905000000000'
        'address'   => 'Kayseri, Türkiye',
        'hours'     => 'Pazartesi – Cumartesi: 08:00 – 18:00',
        'map_url'   => '',                       // Google Maps paylaşım bağlantısı
    ],

    /* ------------------------------------------------------- Sosyal medya
     * Sol menüde (partials/sidebar.php) YUKARIDAN AŞAĞIYA bu sırayla gösterilir.
     * Hesap aktif olunca 'url' alanını doldurun; boş bırakılanlar "#" (boş
     * yönlendirme) olur — ikon görünür ama bir yere gitmez.
     * ---------------------------------------------------------------------- */
    'social' => [
        ['label' => 'LinkedIn',  'icon' => 'linkedin',  'url' => ''],
        ['label' => 'Instagram', 'icon' => 'instagram', 'url' => ''],
        ['label' => 'WhatsApp',  'icon' => 'whatsapp',  'url' => ''],
        ['label' => 'E-mail',    'icon' => 'envelope',  'url' => ''],
    ],

    /* ------------------------------------------------- Numune talep formu */
    'form' => [
        // Formun gönderileceği adres. Alan adınızla uyumlu olmalı, aksi halde
        // paylaşımlı sunucularda spam filtresine takılır.
        'recipient'      => 'info@cromera.com.tr',
        'subject_prefix' => '[Numune Talebi]',
        // Form gönderildikten sonra gidilecek sayfa (JS yoksa kullanılır)
        'thanks_tr'      => 'tesekkur.php',
        'thanks_en'      => 'en/thanks.php',
    ],

    /* ------------------------------------------------------------- Görseller
     * Görsellerin TANIMI inc/images.php dosyasındadır (tek doğruluk kaynağı).
     * Fotoğraf değiştirmek için:
     *
     *   1) Fotoğrafı assets/img/kaynak/ klasörüne koyun
     *      (adlar: hero-01, hero-02, hero-03, about — uzantı serbest)
     *   2) php araclar/gorsel-isle.php komutunu çalıştırın
     *
     * Araç görseli kırpar, birden fazla boyutta WebP + JPEG üretir.
     * Burada elle dosya yolu yazmanıza gerek yoktur.
     * ---------------------------------------------------------------------- */

    /* ------------------------------------------------------- Yönetim erişimi
     * Logo önizleme çubuğu yalnızca adres sonuna ?admin=1 eklenince görünür.
     * Basit bir koruma isterseniz aşağıya uzun ve tahmin edilemez bir anahtar
     * yazın; o zaman adres ?admin=ANAHTAR biçiminde olmalıdır.
     * ---------------------------------------------------------------------- */
    'admin_key' => '',
];
