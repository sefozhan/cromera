<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * content-tr.php — Türkçe sayfa içeriği
 * --------------------------------------------------------------------------
 * Buradaki metinler doğrudan siteye basılır. İngilizce karşılıkları
 * content-en.php içindedir ve İKİ DOSYANIN YAPISI BİREBİR AYNIDIR.
 * Bir anahtar eklerken diğer dosyaya da eklemeyi unutmayın.
 *
 * Köşeli parantezli notlar (// TODO) yayına almadan önce gözden geçirilmeli.
 * ==========================================================================
 */

return [

    'lang'      => 'tr',
    'html_lang' => 'tr',

    /* ------------------------------------------------------------------ SEO */
    'meta' => [
        'title'       => 'Cromera Masterbatch | Renk ve Katkı Masterbatch Üretimi',
        'description' => 'Plastik sanayisine yönelik renkli masterbatch, beyaz ve siyah konsantreler ile UV, antioksidan, slip ve mühendislik katkı sistemleri. Numune ve renk eşleme talebi için iletişime geçin.',
    ],

    /* ------------------------------------------------- Dil değiştirme bağlantısı */
    'lang_switch' => [
        'label'    => 'EN',
        'href'     => 'en/',
        'hreflang' => 'en',
        'title'    => 'Switch to English',
    ],

    /* ------------------------------------------------------------ Menü öğeleri */
    'nav' => [
        ['id' => 'home',       'label' => 'ANASAYFA'],
        ['id' => 'about',      'label' => 'HAKKIMIZDA'],
        ['id' => 'products',   'label' => 'ÜRÜNLER'],
        ['id' => 'technology', 'label' => 'TEKNOLOJİ'],
        ['id' => 'quality',    'label' => 'KALİTE'],
        ['id' => 'contact',    'label' => 'İLETİŞİM'],
    ],

    /* ------------------------------------------------- Erişilebilirlik metinleri */
    'a11y' => [
        'skip'       => 'İçeriğe atla',
        'menu_open'  => 'Menüyü aç',
        'menu_close' => 'Menüyü kapat',
        'menu_label' => 'Ana menü',
        'prev_slide' => 'Önceki slayt',
        'next_slide' => 'Sonraki slayt',
        'logo_home'  => 'Cromera ana sayfa',
    ],

    /* --------------------------------------------- Kenar çubuğu kısayolları */
    'sidebar' => [
        'sample' => 'Numune Talebi',
        'lab'    => 'Teknoloji & Ar-Ge',
        'certs'  => 'Kalite & Standartlar',
        'mail'   => 'E-posta Gönder',
    ],

    /* ==================================================================== HERO
     * Her slaydın kendi butonu ve hedefi vardır. Eski sürümde buton metni
     * slaytla değişiyor ama bağlantı hep #contact'a gidiyordu.
     * ===================================================================== */
    'hero' => [
        'label'  => 'Tanıtım slaytları',
        'slides' => [
            [
                'image'     => 'hero_1',
                'alt'       => 'Masterbatch üretim hattı',
                'eyebrow'   => 'MİMARSİNAN OSB • KAYSERİ',
                'title'     => 'ENDÜSTRİYEL GÜÇ & AR-GE',
                'text'      => 'PE, PP, ABS, PET ve mühendislik plastikleri için yüksek konsantrasyonlu renk ve katkı masterbatch formülasyonları.',
                'cta_label' => 'NUMUNE TALEP ET →',
                'cta_href'  => '#contact',
            ],
            [
                'image'     => 'hero_2',
                'alt'       => 'Renk ölçüm laboratuvarı',
                'eyebrow'   => 'RENK BİLİMİ • SPEKTROFOTOMETRİK KONTROL',
                'title'     => 'ÖLÇÜLEBİLİR RENK TUTARLIĞI',
                'text'      => 'L*a*b* hedef kilitleme ve CIEDE2000 tolerans değerlendirmesiyle lot bazlı renk onayı; tekrarlanabilir, belgelenebilir sonuç.',
                'cta_label' => 'TEKNOLOJİYİ GÖR →',
                'cta_href'  => '#technology',
            ],
            [
                'image'     => 'hero_3',
                'alt'       => 'Polimer granül ve pigment dağılımı',
                'eyebrow'   => 'DİSPERSİYON • FİLTRE BASINÇ DEĞERİ',
                'title'     => 'İNCE FİLMDE KUSURSUZ DAĞILIM',
                'text'      => 'İnce film, elyaf ve yüksek hızlı enjeksiyon hatları için optimize edilmiş pigment dağılımı ve düşük filtre basınç değerleri.',
                'cta_label' => 'ÜRÜN PORTFÖYÜ →',
                'cta_href'  => '#products',
            ],
        ],
    ],

    /* ============================================================== HAKKIMIZDA */
    'about' => [
        'eyebrow' => 'HAKKIMIZDA',
        'title'   => ['CROMERA', 'MASTERBATCH'],

        // TODO: Bu iki paragraf firmanızın gerçek durumunu anlatmalıdır.
        'paragraphs' => [
            "Kayseri Mimarsinan Organize Sanayi Bölgesi'nde kurulu tesisimizde plastik sanayisine yönelik renkli masterbatch, beyaz ve siyah konsantreler ile fonksiyonel polimer katkı sistemleri üretiyoruz.",
            'Her formülasyon müşterinin polimeri, prosesi ve son kullanım koşullarına göre geliştirilir. Pigment seçiminden taşıyıcı reçineye kadar tüm bileşenler ısı stabilitesi, dağılım kalitesi ve renk haslığı gözetilerek belirlenir.',
        ],

        'badge' => [
            'title' => "L'ART DE LA COULEUR",
            'sub'   => 'Polimer Kimyası & Renk Mühendisliği',
        ],

        'image' => [
            'key' => 'about',
            'alt' => 'Ekstrüzyon ve Ar-Ge çalışması',
        ],

        /* ------------------------------------------------------------------
         * İSTATİSTİK SATIRI — şu an boş, bu yüzden sitede görünmüyor.
         * Gerçek ve doğrulanabilir verileriniz hazır olduğunda aşağıdaki
         * kalıbı doldurun; satır otomatik olarak görünür:
         *
         *   ['value' => 'ΔE < 0,5', 'label' => 'Renk Toleransı'],
         *
         * Doğrulanmamış bir değer yazmayın: alıcı bunu sözleşme eki olarak
         * kullanabilir.
         * ------------------------------------------------------------------ */
        'stats' => [],
    ],

    /* ================================================================ ÜRÜNLER */
    'products' => [
        'eyebrow' => 'ÜRÜN PORTFÖYÜMÜZ',
        'title'   => ['MASTERBATCH', 'ÇÖZÜMLERİ'],
        'aside'   => 'Enjeksiyon, film üfleme, levha, boru, elyaf ve şişirme proseslerine yönelik yüksek konsantrasyonlu formülasyonlar.',

        'items' => [
            [
                'icon'  => 'color',
                'bg'    => 'prod_color',
                'title' => 'RENKLİ MASTERBATCH',
                'text'  => 'RAL, Pantone ve fiziksel numuneye göre eşleştirilen organik ve inorganik pigment kombinasyonları; ısı ve ışık haslığı proses koşullarına göre seçilir.',
            ],
            [
                'icon'  => 'white',
                'bg'    => 'prod_white',
                'title' => 'BEYAZ MASTERBATCH',
                'text'  => 'Yüksek oranlı rutil TiO₂ yüklemeleriyle güçlü örtücülük; ince filmlerde jel ve nokta oluşumunu önlemeye yönelik dağılım hedefi.',
            ],
            [
                'icon'  => 'black',
                'bg'    => 'prod_black',
                'title' => 'SİYAH & NIR MASTERBATCH',
                'text'  => 'Yüksek jetness karbon siyahı serileri ve geri dönüşüm ayırma hatlarında okunabilen NIR-transparan siyah formülasyonları.',
            ],
            [
                'icon'  => 'uv',
                'bg'    => 'prod_uv',
                'title' => 'UV & ANTİOKSİDAN',
                'text'  => 'Sera filmleri, dış mekân uygulamaları ve boru hatları için HALS ve UV absorber bazlı fotostabilizatör sistemleri.',
            ],
            [
                'icon'  => 'slip',
                'bg'    => 'prod_slip',
                'title' => 'SLIP, ANTI-BLOCK & PPA',
                'text'  => 'Yüksek hızlı ambalaj hatlarında sürtünme katsayısını düşüren, film bloklaşmasını önleyen ve ekstrüzyon verimini artıran katkı paketleri.',
            ],
            [
                'icon'  => 'engineering',
                'bg'    => 'prod_eng',
                'title' => 'MÜHENDİSLİK & EFEKT',
                'text'  => 'PA6, PA66, PC, PET ve ABS için yüksek sıcaklığa dayanıklı reçeteler; sedef (mica), metalik ve antistatik çözümler.',
            ],
        ],
    ],

    /* ============================================================== TEKNOLOJİ
     * Kartlar "uygulanan yöntemi" anlatır. 'equipment' alanı boş bırakılırsa
     * cihaz adı hiç görünmez; kendi cihaz modelinizi yazdığınızda otomatik
     * olarak başlığa eklenir.
     * ===================================================================== */
    'technology' => [
        'eyebrow' => 'TEKNOLOJİ & AR-GE YAKLAŞIMI',
        'title'   => ['ÖLÇÜLEBİLİR', 'RENK BİLİMİ'],

        'items' => [
            [
                'label'     => 'RENK ÖLÇÜMÜ',
                'method'    => 'Spektrofotometrik kontrol',
                'text'      => 'D65/10° optik geometride L*a*b* hedef kilitleme ve CIEDE2000 tolerans değerlendirmesiyle lot bazlı renk onayı.',
                'equipment' => '', // örn: 'Konica Minolta CM-36dG'
            ],
            [
                'label'     => 'DİSPERSİYON',
                'method'    => 'Filtre basınç testi',
                'text'      => 'Filtre basınç değeri ölçümüyle ince film ve elyaf hatlarında aglomerasyon ve tıkanma riskinin değerlendirilmesi.',
                'equipment' => '',
            ],
            [
                'label'     => 'REOLOJİ & TERMAL',
                'method'    => 'MFI, kül ve nem analizi',
                'text'      => 'Erime akış indeksi, kül tayini ve nem ölçümüyle proses güvenliğinin ve parti tekrarlanabilirliğinin kontrolü.',
                'equipment' => '',
            ],
            [
                'label'     => 'ÜRETİM',
                'method'    => 'Çift vidalı ekstrüzyon',
                'text'      => 'Yüksek kesme enerjili çift vidalı ekstrüder hatlarında gravimetrik besleme ve granülasyon kontrolü.',
                'equipment' => '',
            ],
        ],
    ],

    /* ================================================================== KALİTE
     * Bu bölüm BİLGİLENDİRİCİDİR: masterbatch alımında alıcıların talep ettiği
     * düzenlemeleri listeler. "Belgemiz var" iddiası içermez.
     *
     * Elinizde gerçekten belge varsa 'documents' dizisine ekleyin; bölüm
     * otomatik olarak indirme bağlantılarına dönüşür.
     * ===================================================================== */
    'quality' => [
        'eyebrow' => 'STANDARTLAR & UYUMLULUK',
        'title'   => ['ALICILARIN TALEP ETTİĞİ', 'DÜZENLEMELER'],
        'intro'   => 'Masterbatch tedarikinde alıcıların en sık sorduğu düzenlemeler ve kapsamları aşağıdadır. Ürününüzün tabi olduğu gereklilikleri birlikte değerlendirip uygun reçeteyi kurgularız.',

        'standards' => [
            ['code' => 'ISO 9001',    'note' => 'Kalite Yönetimi'],
            ['code' => 'REACH',       'note' => 'AB Kimyasal Düzenlemesi'],
            ['code' => 'RoHS',        'note' => 'Tehlikeli Madde Kısıtı'],
            ['code' => 'EU 10/2011',  'note' => 'Gıda ile Temas'],
            ['code' => 'FDA 21 CFR',  'note' => 'ABD Gıda ile Temas'],
            ['code' => 'EN 71-3',     'note' => 'Oyuncak Güvenliği'],
        ],

        /* Boşken "belge talebi" notu gösterilir. Doldurulduğunda indirme
         * bağlantıları listelenir. Kalıp:
         *   ['code' => 'ISO 9001', 'note' => '2015', 'file' => 'assets/belge/iso9001.pdf'], */
        'documents' => [],
        'documents_empty_note' => 'Sertifika ve uygunluk belgesi talepleriniz için bize ulaşın.',
        'download_label' => 'Belgeyi indir',
    ],

    /* =============================================================== İLETİŞİM */
    'contact' => [
        'eyebrow' => 'İLETİŞİM & NUMUNE',
        'title'   => ['PROJENİZİ', 'BAŞLATALIM'],
        'text'    => 'Renk eşleme, numune, teknik veri sayfası (TDS) ve güvenlik bilgi formu (MSDS) talepleriniz için formu doldurun; ekibimiz değerlendirip size dönüş yapar.',

        'form_title' => 'HIZLI RENK & NUMUNE TALEP FORMU',

        'fields' => [
            'company' => [
                'label'       => 'Firma Adı',
                'placeholder' => 'Örn: Anadolu Plastik A.Ş.',
            ],
            'name' => [
                'label'       => 'Yetkili Ad Soyad',
                'placeholder' => 'Adınız Soyadınız',
            ],
            'email' => [
                'label'       => 'E-posta',
                'placeholder' => 'ad@sirket.com',
            ],
            'phone' => [
                'label'       => 'Telefon',
                'placeholder' => '+90 5xx xxx xx xx',
            ],
            'polymer' => [
                'label'   => 'Ana Polimer',
                'options' => [
                    'PE (LDPE / HDPE / LLDPE)',
                    'PP (Homo / Kopolimer)',
                    'ABS / SAN / PS',
                    'PET / PBT',
                    'PA6 / PA66 / PC',
                    'TPU / EVA / PVC',
                ],
            ],
            'process' => [
                'label'   => 'Üretim Prosesi',
                'options' => [
                    'Enjeksiyon',
                    'Film Üfleme',
                    'Levha / Profil Ekstrüzyon',
                    'Şişirme (Blow Molding)',
                    'İplik / Elyaf',
                ],
            ],
            'color' => [
                'label'       => 'RAL / Pantone Kodu',
                'placeholder' => 'Örn: RAL 9005 / Pantone 186C',
            ],
            'message' => [
                'label'       => 'Teknik Notlar & Katkı Talebi',
                'placeholder' => 'Gıda teması, UV dayanımı, hedef kullanım oranı veya proses sıcaklığı gibi bilgileri yazabilirsiniz.',
            ],
        ],

        // {privacy} yer tutucusu aydınlatma metni bağlantısıyla değiştirilir
        'consent'       => 'KVKK kapsamında {privacy} okudum ve iletişim bilgilerimin talebimin değerlendirilmesi amacıyla işlenmesine onay veriyorum.',
        'consent_label' => 'aydınlatma metnini',
        'consent_href'  => 'gizlilik.php',

        'info' => [
            'address' => 'Üretim Tesisi & Ofis',
            'email'   => 'E-posta',
            'phone'   => 'Telefon',
            'hours'   => 'Çalışma Saatleri',
        ],

        'submit' => 'TALEBİ GÖNDER',

        // JavaScript ile gönderim sırasında kullanılan mesajlar
        'strings' => [
            'sending' => 'Gönderiliyor…',
            'ok'      => 'Talebiniz alındı. Ekibimiz en kısa sürede size dönüş yapacak.',
            'error'   => 'Talep gönderilemedi. Lütfen doğrudan e-posta ile ulaşın.',
        ],
    ],

    /* ================================================================= FOOTER */
    'footer' => [
        'sector' => 'Masterbatch & Polymer Additives',
        'rights' => 'Tüm hakları saklıdır.',
        'links'  => [
            ['label' => 'KVKK & Gizlilik', 'href' => 'gizlilik.php'],
            ['label' => 'Numune Talebi',   'href' => '#contact'],
        ],
    ],
];
