<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * araclar/gorsel-isle.php — fotoğrafları web için hazırlar
 * --------------------------------------------------------------------------
 * assets/img/kaynak/ klasöründeki kaynak fotoğrafları okur, inc/images.php
 * içindeki tanımlara göre kırpar ve birden fazla boyutta WebP + JPEG üretir.
 *
 * KULLANIM (yalnızca komut satırından):
 *     php araclar/gorsel-isle.php
 *     php araclar/gorsel-isle.php hero_1        (tek bir görseli işle)
 *
 * NEDEN WEBP + JPEG
 *   WebP aynı kalitede JPEG'den ~%30 küçüktür ve günümüz tarayıcılarının
 *   tamamı destekler. JPEG yalnızca çok eski cihazlar için yedek olarak
 *   üretilir; şablon <picture> ile tarayıcıya seçim bırakır.
 *
 * NEDEN BİRDEN FAZLA GENİŞLİK
 *   1920px'lik bir görseli 400px genişliğindeki telefona indirmek mobil
 *   veri israfıdır. srcset/sizes sayesinde telefon küçük sürümü indirir.
 * ==========================================================================
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Bu araç yalnızca komut satırından çalıştırılabilir.\n");
}

if (!extension_loaded('gd')) {
    exit("HATA: PHP GD eklentisi gerekli.\n");
}

$root      = dirname(__DIR__);
$sourceDir = $root . '/assets/img/kaynak';
$outDir    = $root . '/assets/img';
$only      = $argv[1] ?? null;

$specs = require $root . '/inc/images.php';

/** Desteklenen kaynak uzantıları */
const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

/* --------------------------------------------------------------------------
   Yardımcılar
   -------------------------------------------------------------------------- */

/** Kaynak dosyayı bulur (uzantı serbest). */
function findSource(string $dir, string $name): ?string
{
    foreach (EXTENSIONS as $ext) {
        foreach ([$ext, strtoupper($ext)] as $variant) {
            $path = "{$dir}/{$name}.{$variant}";
            if (is_file($path)) {
                return $path;
            }
        }
    }

    return null;
}

/** Uzantıya göre görsel yükler. */
function loadImage(string $path): GdImage
{
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    $image = match ($ext) {
        'jpg', 'jpeg' => @imagecreatefromjpeg($path),
        'png'         => @imagecreatefrompng($path),
        'webp'        => @imagecreatefromwebp($path),
        default       => false,
    };

    if ($image === false) {
        exit("HATA: Görsel okunamadı: {$path}\n");
    }

    imagealphablending($image, true);
    imagesavealpha($image, true);

    return $image;
}

/**
 * Görseli hedef orana göre ORTADAN kırpar.
 * Kaynak oranı hedeften farklıysa fazlalık her iki yandan eşit kesilir.
 */
function cropToRatio(GdImage $src, int $ratioW, int $ratioH): GdImage
{
    $w = imagesx($src);
    $h = imagesy($src);

    $targetRatio = $ratioW / $ratioH;
    $sourceRatio = $w / $h;

    if ($sourceRatio > $targetRatio) {
        // Kaynak fazla geniş: sağdan ve soldan kırp
        $cropW = (int) round($h * $targetRatio);
        $cropH = $h;
    } else {
        // Kaynak fazla uzun: üstten ve alttan kırp
        $cropW = $w;
        $cropH = (int) round($w / $targetRatio);
    }

    $x = (int) round(($w - $cropW) / 2);
    $y = (int) round(($h - $cropH) / 2);

    $dst = imagecreatetruecolor($cropW, $cropH);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopy($dst, $src, 0, 0, $x, $y, $cropW, $cropH);

    return $dst;
}

/** Belirtilen genişliğe orantılı ölçekler. */
function resizeToWidth(GdImage $src, int $width): GdImage
{
    $w = imagesx($src);
    $h = imagesy($src);
    $newH = (int) round($h * $width / $w);

    $dst = imagecreatetruecolor($width, $newH);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $newH, $w, $h);

    return $dst;
}

/** WebP + JPEG olarak kaydeder, dosya boyutlarını döndürür. */
function saveVariants(GdImage $image, string $basePath, int $quality): array
{
    $webpPath = $basePath . '.webp';
    $jpgPath  = $basePath . '.jpg';

    imagewebp($image, $webpPath, $quality);
    imagejpeg($image, $jpgPath, $quality + 4);

    return [
        'webp' => (int) filesize($webpPath),
        'jpg'  => (int) filesize($jpgPath),
    ];
}

/** Okunur boyut biçimi. */
function kb(int $bytes): string
{
    return $bytes >= 1024 * 1024
        ? round($bytes / 1024 / 1024, 1) . ' MB'
        : round($bytes / 1024) . ' KB';
}

/* --------------------------------------------------------------------------
   İşlem
   -------------------------------------------------------------------------- */
if (!is_dir($sourceDir)) {
    mkdir($sourceDir, 0755, true);
}

echo "Kaynak klasörü : {$sourceDir}\n";
echo "Çıktı klasörü  : {$outDir}\n\n";

$missing = [];
$processed = 0;
$totalBytes = 0;

foreach ($specs as $key => $spec) {
    if ($only !== null && $only !== $key) {
        continue;
    }

    $sourcePath = findSource($sourceDir, $spec['source']);

    if ($sourcePath === null) {
        $missing[] = "{$key}  →  beklenen: kaynak/{$spec['source']}.(jpg|jpeg|png|webp)";
        continue;
    }

    $src = loadImage($sourcePath);
    $srcW = imagesx($src);
    $srcH = imagesy($src);

    echo "■ {$key}\n";
    echo "  kaynak: " . basename($sourcePath) . "  ({$srcW}×{$srcH})\n";

    // Kırpılacak oranlar: yatay her zaman, dikey varsa
    $variants = ['landscape' => $spec['landscape']];
    if (isset($spec['portrait'])) {
        $variants['portrait'] = $spec['portrait'];
    }

    foreach ($variants as $orientation => $variant) {
        [$ratioW, $ratioH] = $variant['ratio'];
        $suffix = $orientation === 'portrait' ? 'p' : '';

        $cropped = cropToRatio($src, $ratioW, $ratioH);

        foreach ($variant['widths'] as $width) {
            $resized = resizeToWidth($cropped, $width);
            $base = "{$outDir}/{$spec['base']}-{$width}{$suffix}";
            $sizes = saveVariants($resized, $base, $spec['quality']);

            $totalBytes += $sizes['webp'] + $sizes['jpg'];

            printf(
                "    %-9s %5d×%-5d  webp %-9s  jpg %s\n",
                $orientation,
                $width,
                imagesy($resized),
                kb($sizes['webp']),
                kb($sizes['jpg'])
            );

            imagedestroy($resized);
        }

        imagedestroy($cropped);
    }

    imagedestroy($src);
    $processed++;
    echo "\n";
}

/* --------------------------------------------------------------------------
   Özet
   -------------------------------------------------------------------------- */
if ($missing !== []) {
    echo "EKSİK KAYNAKLAR\n";
    foreach ($missing as $line) {
        echo "  • {$line}\n";
    }
    echo "\n  Bu görseller için mevcut dosyalar korunacak; site çalışmaya devam eder.\n\n";
}

if ($processed > 0) {
    echo "İşlenen görsel : {$processed}\n";
    echo "Üretilen toplam boyut : " . kb($totalBytes) . "\n";
    echo "\nNot: Sayfa yalnızca GEREKEN sürümü indirir; bu toplam, tüm\n";
    echo "varyantların diskte kapladığı alandır.\n";
}
