<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * content-en.php — English page content
 * --------------------------------------------------------------------------
 * STRUCTURE MUST MIRROR content-tr.php EXACTLY. If you add a key here,
 * add it there too (and vice versa).
 * ==========================================================================
 */

return [

    'lang'      => 'en',
    'html_lang' => 'en',

    /* ------------------------------------------------------------------ SEO */
    'meta' => [
        'title'       => 'Cromera Masterbatch | Colour & Additive Masterbatch Manufacturing',
        'description' => 'Colour masterbatch, white and black concentrates, UV, antioxidant, slip and engineering additive systems for the plastics industry. Contact us for samples and colour matching.',
    ],

    /* ----------------------------------------------------- Language switch link */
    'lang_switch' => [
        'label'    => 'TR',
        'href'     => '',          // kök dizin = Türkçe sayfa
        'hreflang' => 'tr',
        'title'    => "Türkçe'ye geç",
    ],

    /* ------------------------------------------------------------ Navigation */
    'nav' => [
        ['id' => 'home',       'label' => 'HOME'],
        ['id' => 'about',      'label' => 'ABOUT'],
        ['id' => 'products',   'label' => 'PRODUCTS'],
        ['id' => 'technology', 'label' => 'TECHNOLOGY'],
        ['id' => 'quality',    'label' => 'QUALITY'],
        ['id' => 'contact',    'label' => 'CONTACT'],
    ],

    /* -------------------------------------------------------- Accessibility */
    'a11y' => [
        'skip'       => 'Skip to content',
        'menu_open'  => 'Open menu',
        'menu_close' => 'Close menu',
        'menu_label' => 'Main menu',
        'prev_slide' => 'Previous slide',
        'next_slide' => 'Next slide',
        'logo_home'  => 'Cromera home',
    ],

    /* ------------------------------------------------- Sidebar quick actions */
    'sidebar' => [
        'sample' => 'Request a Sample',
        'lab'    => 'Technology & R&D',
        'certs'  => 'Quality & Standards',
        'mail'   => 'Send an E-mail',
    ],

    /* ==================================================================== HERO */
    'hero' => [
        'label'  => 'Introduction slides',
        'slides' => [
            [
                'image'     => 'hero_1',
                'alt'       => 'Masterbatch production line',
                'eyebrow'   => 'MIMARSINAN OIZ • KAYSERI, TÜRKİYE',
                'title'     => 'INDUSTRIAL POWER & R&D',
                'text'      => 'High-concentration colour and additive masterbatch formulations for PE, PP, ABS, PET and engineering plastics.',
                'cta_label' => 'REQUEST A SAMPLE →',
                'cta_href'  => '#contact',
            ],
            [
                'image'     => 'hero_2',
                'alt'       => 'Colour measurement laboratory',
                'eyebrow'   => 'COLOUR SCIENCE • SPECTROPHOTOMETRIC CONTROL',
                'title'     => 'MEASURABLE COLOUR CONSISTENCY',
                'text'      => 'Batch-level colour approval through L*a*b* target locking and CIEDE2000 tolerance evaluation — repeatable, documented results.',
                'cta_label' => 'SEE THE TECHNOLOGY →',
                'cta_href'  => '#technology',
            ],
            [
                'image'     => 'hero_3',
                'alt'       => 'Polymer granules and pigment dispersion',
                'eyebrow'   => 'DISPERSION • FILTER PRESSURE VALUE',
                'title'     => 'FLAWLESS DISPERSION IN THIN FILM',
                'text'      => 'Pigment dispersion and low filter pressure values optimised for thin film, fibre and high-speed injection lines.',
                'cta_label' => 'PRODUCT PORTFOLIO →',
                'cta_href'  => '#products',
            ],
        ],
    ],

    /* =================================================================== ABOUT */
    'about' => [
        'eyebrow' => 'ABOUT US',
        'title'   => ['CROMERA', 'MASTERBATCH'],

        'paragraphs' => [
            'At our facility in the Kayseri Mimarsinan Organized Industrial Zone, we manufacture colour masterbatches, white and black concentrates, and functional polymer additive systems for the plastics industry.',
            'Every formulation is developed around the customer\'s polymer, process and end-use conditions. From pigment selection to carrier resin, all components are chosen with regard to heat stability, dispersion quality and colour fastness.',
        ],

        'badge' => [
            'title' => "L'ART DE LA COULEUR",
            'sub'   => 'Polymer Chemistry & Colour Engineering',
        ],

        'image' => [
            'key' => 'about',
            'alt' => 'Extrusion and R&D work',
        ],

        /* Statistics row — empty by default, so it is not rendered.
         * Fill in only verified figures, e.g.:
         *   ['value' => 'ΔE < 0.5', 'label' => 'Colour Tolerance'], */
        'stats' => [],
    ],

    /* ================================================================ PRODUCTS */
    'products' => [
        'eyebrow' => 'OUR PORTFOLIO',
        'title'   => ['MASTERBATCH', 'SOLUTIONS'],
        'aside'   => 'High-concentration formulations for injection moulding, blown film, sheet, pipe, fibre and blow moulding processes.',

        'items' => [
            [
                'icon'  => 'color',
                'bg'    => 'prod_color',
                'title' => 'COLOUR MASTERBATCH',
                'text'  => 'Organic and inorganic pigment combinations matched to RAL, Pantone or a physical sample; heat and light fastness selected according to process conditions.',
            ],
            [
                'icon'  => 'white',
                'bg'    => 'prod_white',
                'title' => 'WHITE MASTERBATCH',
                'text'  => 'Strong opacity through high-loading rutile TiO₂; dispersion targets aimed at preventing gels and specks in thin films.',
            ],
            [
                'icon'  => 'black',
                'bg'    => 'prod_black',
                'title' => 'BLACK & NIR MASTERBATCH',
                'text'  => 'High-jetness carbon black series and NIR-transparent black formulations that remain detectable in recycling sorting lines.',
            ],
            [
                'icon'  => 'uv',
                'bg'    => 'prod_uv',
                'title' => 'UV & ANTIOXIDANT',
                'text'  => 'HALS and UV absorber based photostabiliser systems for greenhouse films, outdoor applications and pipe lines.',
            ],
            [
                'icon'  => 'slip',
                'bg'    => 'prod_slip',
                'title' => 'SLIP, ANTI-BLOCK & PPA',
                'text'  => 'Additive packages that lower the coefficient of friction, prevent film blocking and improve extrusion throughput on high-speed packaging lines.',
            ],
            [
                'icon'  => 'engineering',
                'bg'    => 'prod_eng',
                'title' => 'ENGINEERING & EFFECT',
                'text'  => 'High-temperature resistant formulations for PA6, PA66, PC, PET and ABS; pearlescent (mica), metallic and antistatic solutions.',
            ],
        ],
    ],

    /* ============================================================== TECHNOLOGY */
    'technology' => [
        'eyebrow' => 'TECHNOLOGY & R&D APPROACH',
        'title'   => ['MEASURABLE', 'COLOUR SCIENCE'],

        'items' => [
            [
                'label'     => 'COLOUR MEASUREMENT',
                'method'    => 'Spectrophotometric control',
                'text'      => 'Batch-level colour approval with L*a*b* target locking and CIEDE2000 tolerance evaluation under D65/10° optical geometry.',
                'equipment' => '', // e.g. 'Konica Minolta CM-36dG'
            ],
            [
                'label'     => 'DISPERSION',
                'method'    => 'Filter pressure test',
                'text'      => 'Assessment of agglomeration and blockage risk in thin film and fibre lines through filter pressure value measurement.',
                'equipment' => '',
            ],
            [
                'label'     => 'RHEOLOGY & THERMAL',
                'method'    => 'MFI, ash and moisture analysis',
                'text'      => 'Process safety and batch repeatability checked through melt flow index, ash content and moisture measurement.',
                'equipment' => '',
            ],
            [
                'label'     => 'PRODUCTION',
                'method'    => 'Twin-screw extrusion',
                'text'      => 'Gravimetric feeding and pelletising control on high-shear twin-screw extruder lines.',
                'equipment' => '',
            ],
        ],
    ],

    /* ================================================================= QUALITY
     * INFORMATIONAL section: it lists the regulations buyers ask about.
     * It does NOT claim that certificates are held. */
    'quality' => [
        'eyebrow' => 'STANDARDS & COMPLIANCE',
        'title'   => ['REGULATIONS BUYERS', 'ASK ABOUT'],
        'intro'   => 'Below are the regulations most frequently raised in masterbatch sourcing, with what they cover. We review the requirements your product is subject to and build the formulation accordingly.',

        'standards' => [
            ['code' => 'ISO 9001',   'note' => 'Quality Management'],
            ['code' => 'REACH',      'note' => 'EU Chemicals Regulation'],
            ['code' => 'RoHS',       'note' => 'Hazardous Substances'],
            ['code' => 'EU 10/2011', 'note' => 'Food Contact'],
            ['code' => 'FDA 21 CFR', 'note' => 'US Food Contact'],
            ['code' => 'EN 71-3',    'note' => 'Toy Safety'],
        ],

        /* When empty, a "request documents" note is shown instead. Format:
         *   ['code' => 'ISO 9001', 'note' => '2015', 'file' => 'assets/belge/iso9001.pdf'], */
        'documents' => [],
        'documents_empty_note' => 'Contact us for certificates and declarations of conformity.',
        'download_label' => 'Download document',
    ],

    /* ================================================================= CONTACT */
    'contact' => [
        'eyebrow' => 'CONTACT & SAMPLES',
        'title'   => ['START YOUR', 'PROJECT'],
        'text'    => 'For colour matching, samples, technical data sheets (TDS) and material safety data sheets (MSDS), fill in the form and our team will get back to you.',

        'form_title' => 'QUICK COLOUR & SAMPLE REQUEST',

        'fields' => [
            'company' => [
                'label'       => 'Company',
                'placeholder' => 'e.g. Anadolu Plastik A.Ş.',
            ],
            'name' => [
                'label'       => 'Contact Person',
                'placeholder' => 'Your full name',
            ],
            'email' => [
                'label'       => 'E-mail',
                'placeholder' => 'name@company.com',
            ],
            'phone' => [
                'label'       => 'Phone',
                'placeholder' => '+90 5xx xxx xx xx',
            ],
            'polymer' => [
                'label'   => 'Base Polymer',
                'options' => [
                    'PE (LDPE / HDPE / LLDPE)',
                    'PP (Homopolymer / Copolymer)',
                    'ABS / SAN / PS',
                    'PET / PBT',
                    'PA6 / PA66 / PC',
                    'TPU / EVA / PVC',
                ],
            ],
            'process' => [
                'label'   => 'Process',
                'options' => [
                    'Injection Moulding',
                    'Blown Film',
                    'Sheet / Profile Extrusion',
                    'Blow Moulding',
                    'Fibre / Filament',
                ],
            ],
            'color' => [
                'label'       => 'RAL / Pantone Code',
                'placeholder' => 'e.g. RAL 9005 / Pantone 186C',
            ],
            'message' => [
                'label'       => 'Technical Notes & Additive Request',
                'placeholder' => 'Tell us about food contact, UV requirements, target let-down ratio or process temperature.',
            ],
        ],

        'consent'       => 'I have read the {privacy} and consent to my contact details being processed for the purpose of evaluating my request.',
        'consent_label' => 'privacy notice',
        'consent_href'  => 'en/privacy.php',

        'info' => [
            'address' => 'Facility & Office',
            'email'   => 'E-mail',
            'phone'   => 'Phone',
            'hours'   => 'Working Hours',
        ],

        'submit' => 'SEND REQUEST',

        'strings' => [
            'sending' => 'Sending…',
            'ok'      => 'Your request has been received. Our team will get back to you shortly.',
            'error'   => 'The request could not be sent. Please contact us by e-mail instead.',
        ],
    ],

    /* ================================================================== FOOTER */
    'footer' => [
        'sector' => 'Masterbatch & Polymer Additives',
        'rights' => 'All rights reserved.',
        'links'  => [
            ['label' => 'Privacy Notice', 'href' => 'en/privacy.php'],
            ['label' => 'Request Sample', 'href' => '#contact'],
        ],
    ],
];
