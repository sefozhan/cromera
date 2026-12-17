<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * icons.php — satır içi SVG ikon kütüphanesi
 * --------------------------------------------------------------------------
 * Değerler yalnızca <svg> etiketinin İÇ gövdesidir; sarmalayıcı ve
 * erişilebilirlik nitelikleri icon() yardımcısı tarafından eklenir.
 *
 * Tüm ikonlar 24×24 kutuda, çizgi tabanlı (fill: none) ve `currentColor`
 * kullanır; yani rengi bulundukları metinden alırlar.
 * ==========================================================================
 */

return [

    /* ------------------------------------------------ Ürün kategori ikonları */
    'color' => '<circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18"/>',

    'white' => '<rect x="4" y="4" width="16" height="16" rx="1"/><path d="M4 12h16M12 4v16"/>',

    'black' => '<path d="M12 3l9 16H3z"/>',

    'uv' => '<circle cx="12" cy="12" r="4"/>'
          . '<path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1"/>',

    'slip' => '<path d="M4 17l6-6 4 4 6-8"/><path d="M14 7h6v6"/>',

    'engineering' => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/>'
                   . '<path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>',

    /* ------------------------------------------------------- Arayüz ikonları */
    'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',

    'chevron-left'  => '<path d="M15 19l-7-7 7-7"/>',
    'chevron-right' => '<path d="M9 5l7 7-7 7"/>',

    'file' => '<path d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.6a1 1 0 0 1 .7.3l5.4 5.4a1 1 0 0 1 .3.7V19a2 2 0 0 1-2 2z"/>',

    'mail' => '<path d="M3 8l7.9 5.3a2 2 0 0 0 2.2 0L21 8"/>'
            . '<path d="M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z"/>',

    'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',

    'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>',

    'check' => '<circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/>',

    'location' => '<path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',

    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',

    'download' => '<path d="M12 3v12m0 0l-4-4m4 4l4-4M4 19h16"/>',
];
