<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * helpers.php — ortak yardımcı fonksiyonlar
 * --------------------------------------------------------------------------
 * Şablonlarda kullanılan tüm kısayollar burada tanımlıdır. Amacı, PHP
 * dosyalarının içinde karmaşık ifadeler yerine okunur tek satırlar bırakmak.
 * ==========================================================================
 */

// Site Türkiye'de: e-posta zaman damgaları ve telif yılı yerel saatle doğru olsun.
// Sunucu saat dilimi farklıysa (çoğu paylaşımlı sunucu UTC'dir) bu satır düzeltir.
date_default_timezone_set('Europe/Istanbul');

/** Yapılandırmayı bir kez okur ve önbelleğe alır. */
function config(?string $key = null, mixed $default = null): mixed
{
    static $data = null;

    if ($data === null) {
        $data = require __DIR__ . '/config.php';
    }

    if ($key === null) {
        return $data;
    }

    $value = $data;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

/** İçerik dosyasını yükler (dil başına bir kez). */
function content(string $lang): array
{
    static $cache = [];

    if (!isset($cache[$lang])) {
        $file = __DIR__ . '/content-' . ($lang === 'en' ? 'en' : 'tr') . '.php';
        $cache[$lang] = require $file;
    }

    return $cache[$lang];
}

/** HTML çıktısı için güvenli kaçış. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Projenin web köküne göre göreli taban yolu.
 *
 * Site alan adının kökünde çalışıyorsa '' döner; bir alt klasörde
 * (örn. /cromera) çalışıyorsa '/cromera' döner. Böylece tüm bağlantılar
 * hem kökte hem alt klasörde doğru çalışır.
 */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(dirname(__DIR__));

    $base = '';
    if ($docRoot && $appRoot && str_starts_with($appRoot, $docRoot)) {
        $base = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
    }

    return $base = rtrim($base, '/');
}

/** Site içi bağlantı: url('en/') → /en/ */
function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

/** Varlık (CSS, JS, görsel) bağlantısı: asset('css/base.css') */
function asset(string $path): string
{
    return base_path() . '/assets/' . ltrim($path, '/');
}

/**
 * Görsel kaynağı.
 * http(s) ile başlıyorsa olduğu gibi, aksi halde site köküne göre çözümlenir.
 */
function media(string $value): string
{
    if ($value === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    return url($value);
}

/** Görsel tanımlarını (inc/images.php) bir kez okur. */
function images_specs(): array
{
    static $specs = null;

    if ($specs === null) {
        $specs = require __DIR__ . '/images.php';
    }

    return $specs;
}

/**
 * Belirli bir görselin tek bir dosyasının yolu.
 *
 * @param string $key         inc/images.php içindeki anahtar (hero_1, about…)
 * @param string $orientation 'landscape' veya 'portrait'
 * @param int|null $width     Genişlik; null ise en büyüğü seçilir
 * @param string $ext         'webp' veya 'jpg'
 */
function image_file(string $key, string $orientation = 'landscape', ?int $width = null, string $ext = 'jpg'): string
{
    $spec = images_specs()[$key] ?? null;

    if ($spec === null || !isset($spec[$orientation])) {
        return '';
    }

    $widths = $spec[$orientation]['widths'];
    $width ??= max($widths);
    $suffix = $orientation === 'portrait' ? 'p' : '';

    return url("assets/img/{$spec['base']}-{$width}{$suffix}.{$ext}");
}

/**
 * Duyarlı <picture> etiketi üretir.
 *
 * Tarayıcıya üç seçenek sunulur:
 *   1. Ekran dikeyse (telefon) → dikey kırpım, WebP
 *   2. Ekran dikeyse, WebP yoksa → dikey kırpım, JPEG
 *   3. Diğer durumlarda → yatay kırpım, WebP; o da yoksa JPEG
 *
 * srcset + sizes sayesinde telefon 1920px'lik dosyayı değil, ihtiyacı olan
 * küçük sürümü indirir.
 *
 * @param array $options ['eager' => bool, 'class' => string]
 */
function picture(string $key, string $alt, array $options = []): string
{
    $spec = images_specs()[$key] ?? null;

    if ($spec === null) {
        return '';
    }

    $eager = (bool) ($options['eager'] ?? false);
    $class = (string) ($options['class'] ?? '');
    $sizes = (string) ($spec['sizes'] ?? '100vw');

    $srcset = static function (array $widths, string $suffix, string $ext) use ($spec): string {
        $parts = [];
        foreach ($widths as $width) {
            $path = url("assets/img/{$spec['base']}-{$width}{$suffix}.{$ext}");
            $parts[] = e($path) . ' ' . $width . 'w';
        }

        return implode(', ', $parts);
    };

    $html = '<picture>';

    // 1-2. Dikey ekranlar için sanat yönetimi (art direction)
    if (isset($spec['portrait'])) {
        $portrait = $spec['portrait'];
        $html .= '<source media="(max-aspect-ratio: 1/1)" type="image/webp"'
               . ' srcset="' . $srcset($portrait['widths'], 'p', 'webp') . '"'
               . ' sizes="' . e($sizes) . '">';
        $html .= '<source media="(max-aspect-ratio: 1/1)" type="image/jpeg"'
               . ' srcset="' . $srcset($portrait['widths'], 'p', 'jpg') . '"'
               . ' sizes="' . e($sizes) . '">';
    }

    // 3. Yatay ekranlar
    $landscape = $spec['landscape'];
    $html .= '<source type="image/webp"'
           . ' srcset="' . $srcset($landscape['widths'], '', 'webp') . '"'
           . ' sizes="' . e($sizes) . '">';

    // Yedek <img>: srcset desteklemeyen çok eski tarayıcılar için
    $smallest = min($landscape['widths']);
    $attrs = [
        'src="' . e(image_file($key, 'landscape', $smallest, 'jpg')) . '"',
        'srcset="' . $srcset($landscape['widths'], '', 'jpg') . '"',
        'sizes="' . e($sizes) . '"',
        'alt="' . e($alt) . '"',
        'width="' . (int) $landscape['w'] . '"',
        'height="' . (int) $landscape['h'] . '"',
        'decoding="async"',
    ];

    if ($class !== '') {
        $attrs[] = 'class="' . e($class) . '"';
    }

    // İlk ekran görseli hemen yüklenmeli; diğerleri tembel
    $attrs[] = $eager ? 'fetchpriority="high"' : 'loading="lazy"';

    $html .= '<img ' . implode(' ', $attrs) . '>';
    $html .= '</picture>';

    return $html;
}

/**
 * Yönetim modu açık mı?
 * ?admin=1 ya da config'de anahtar tanımlıysa ?admin=ANAHTAR
 */
function is_admin(): bool
{
    $given = $_GET['admin'] ?? null;
    if ($given === null) {
        return false;
    }

    $key = (string) config('admin_key', '');

    return $key === '' ? $given === '1' : hash_equals($key, (string) $given);
}

/** İkon kütüphanesi (yalnızca <svg> iç gövdesi). */
function icon_paths(): array
{
    static $icons = null;
    if ($icons === null) {
        $icons = require __DIR__ . '/icons.php';
    }
    return $icons;
}

/**
 * Satır içi SVG ikon üretir.
 *
 * @param string $name  icons.php içindeki anahtar
 * @param string $class SVG'ye uygulanacak sınıf
 * @param string $label Ekran okuyucu etiketi; boşsa ikon dekoratif sayılır
 */
function icon(string $name, string $class = '', string $label = ''): string
{
    $paths = icon_paths();
    if (!isset($paths[$name])) {
        return '';
    }

    $attrs = 'viewBox="0 0 24 24" focusable="false"';
    if ($class !== '') {
        $attrs .= ' class="' . e($class) . '"';
    }
    $attrs .= $label === ''
        ? ' aria-hidden="true"'
        : ' role="img" aria-label="' . e($label) . '"';

    return '<svg ' . $attrs . '>' . $paths[$name] . '</svg>';
}

/** Aktif dili ayarlar (her sayfanın en başında bir kez çağrılır). */
function set_lang(string $lang): void
{
    $GLOBALS['__cromera_lang'] = $lang === 'en' ? 'en' : 'tr';
}

/** Aktif dil kodu. */
function current_lang(): string
{
    return $GLOBALS['__cromera_lang'] ?? 'tr';
}

/** Protokol ve alan adını ekleyerek tam URL üretir (canonical, Open Graph). */
function absolute_url(string $path): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host   = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');

    return ($secure ? 'https' : 'http') . '://' . $host . $path;
}

/**
 * Şablon parçası yükler. İçerik ($c) ve dil ($lang) her parçaya otomatik
 * aktarılır; ek veri ikinci parametreyle geçirilir.
 *
 * @param string $name partials/ içindeki dosya adı (uzantısız)
 * @param array  $vars parçaya aktarılacak ek değişkenler
 */
function partial(string $name, array $vars = []): void
{
    $__file = dirname(__DIR__) . '/partials/' . $name . '.php';

    if (!is_file($__file)) {
        throw new RuntimeException('Şablon bulunamadı: ' . $name);
    }

    $lang = current_lang();
    $c    = content($lang);

    extract($vars, EXTR_SKIP);
    require $__file;
}

/** Sayıyı iki haneye tamamlar: 1 → "01" */
function pad2(int $number): string
{
    return str_pad((string) $number, 2, '0', STR_PAD_LEFT);
}

/** Telif satırı — yıl her zaman günceldir. */
function copyright_years(): string
{
    $start = 2024; // TODO: kuruluş yılınızı yazın
    $now = (int) date('Y');

    return $start >= $now ? (string) $now : $start . '–' . $now;
}

/** Telefon numarasını tel: bağlantısı için sadeleştirir. */
function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}
