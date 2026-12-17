<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * araclar/logo-donustur.php — logoyu site için hazırlar
 * --------------------------------------------------------------------------
 * Kaynak logodan (şeffaf PNG) sitenin kullanacağı dosyaları üretir:
 *
 *   logo-cromera-light.png  Koyu zemin için: YAZILAR krem, AMBLEM orijinal
 *   logo-cromera-dark.png   Tamamen orijinal (açık zemin: fatura, sunum, evrak)
 *   logo-mark.png           Yalnızca amblem, orijinal (sosyal medya profili)
 *   favicon-180.png         Apple dokunma simgesi
 *   favicon-32.png          Tarayıcı sekmesi simgesi
 *
 * NASIL ÇALIŞIR
 * --------------------------------------------------------------------------
 * Logo dikey olarak üç banttan oluşur:
 *
 *      [ 1 ]  amblem (burgu)        ← DOKUNULMAZ
 *      [ 2 ]  CROMERA yazısı        ← koyu mürekkep kreme çevrilir
 *      [ 3 ]  L'Art de la Couleur   ← koyu mürekkep kreme çevrilir
 *
 * Site zemini koyu (#1b1b1b) olduğu için siyah yazılar zeminde kaybolur.
 * Bu yüzden 2 ve 3 numaralı bantlardaki nötr-siyah pikseller krem tonuna
 * çevrilir. Amblem (1. bant) olduğu gibi bırakılır: burgunun siyah ve gümüş
 * kanatları markanın kimliğidir, beyaza çevrilince bütünlük bozuluyor.
 *
 * Alfa kanalına hiç dokunulmaz; bu sayede yazı kenarlarındaki yumuşak geçiş
 * korunur. Yalnızca renk değerleri değişir.
 *
 * KULLANIM (yalnızca komut satırından çalışır, tarayıcıdan değil):
 *     php araclar/logo-donustur.php
 *     php araclar/logo-donustur.php araclar/baska-logo.png
 *
 * Kaynak dosya bilinçli olarak assets/ DIŞINDA tutulur: 4 MB'lık kaynak
 * görselin herkesin indirebileceği bir adreste durmasına gerek yok.
 * araclar/ klasörü .htaccess ile web erişimine kapatılmıştır.
 * ==========================================================================
 */

// Tarayıcıdan çalıştırılamaz: bu bir geliştirme aracıdır.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Bu araç yalnızca komut satırından çalıştırılabilir.\n");
}

if (!extension_loaded('gd')) {
    exit("HATA: PHP GD eklentisi gerekli.\n");
}

/* --------------------------------------------------------------------------
   Ayarlar
   -------------------------------------------------------------------------- */
$root    = dirname(__DIR__);
$source  = $argv[1] ?? $root . '/araclar/logo-kaynak.png';
$outDir  = $root . '/assets/img';
$preview = $root . '/araclar/logo-onizleme.png';

/** Yazıların yeni rengi (tokens.css --c-text ile uyumlu) */
const CREAM = [244, 241, 234];

/** Favicon zemini — amblem orijinal kaldığı için açık zemin gerekir */
const FAVICON_BG = [244, 241, 234];

/** "Nötr koyu mürekkep" sayılma sınırları */
const MAX_LUMA = 115;   // bu parlaklığın üzerindekilere dokunulmaz
const MAX_SAT  = 20;    // bu doygunluğun üzerindekiler renkli sayılır

const LOGO_WIDTH = 760; // site için üretilen genişlik (en büyük kullanım 180px'in ~4 katı)
const MARK_WIDTH = 400;
const ALPHA_CUT  = 120; // bu alfanın üzerindekiler tamamen saydam sayılır

/** Yazı bölgesinin amblemden ayrıldığı boşluğa bırakılan ek pay (px) */
const GAP_MARGIN = 2;

/* --------------------------------------------------------------------------
   Yardımcılar
   -------------------------------------------------------------------------- */

function loadPng(string $path): GdImage
{
    if (!is_file($path)) {
        exit("HATA: Kaynak dosya bulunamadı: {$path}\n");
    }

    $image = @imagecreatefrompng($path);
    if ($image === false) {
        exit("HATA: PNG okunamadı: {$path}\n");
    }

    imagealphablending($image, false);
    imagesavealpha($image, true);

    return $image;
}

/** Saydam kenar boşluklarını atarak içeriğin sınır kutusunu bulur. */
function contentBox(GdImage $im, int $yFrom = 0, int $yTo = PHP_INT_MAX): array
{
    $w = imagesx($im);
    $h = imagesy($im);
    $yTo = min($yTo, $h - 1);

    $minX = $w; $minY = $h; $maxX = -1; $maxY = -1;

    for ($y = $yFrom; $y <= $yTo; $y++) {
        for ($x = 0; $x < $w; $x++) {
            if (((imagecolorat($im, $x, $y) >> 24) & 0x7F) >= ALPHA_CUT) {
                continue;
            }
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }

    if ($maxX < 0) {
        return ['x' => 0, 'y' => 0, 'w' => 0, 'h' => 0];
    }

    return ['x' => $minX, 'y' => $minY, 'w' => $maxX - $minX + 1, 'h' => $maxY - $minY + 1];
}

/** Kırpar. */
function crop(GdImage $src, int $x, int $y, int $w, int $h): GdImage
{
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopy($dst, $src, 0, 0, $x, $y, $w, $h);

    return $dst;
}

/** Genişliğe göre orantılı ölçekler. */
function scaleToWidth(GdImage $src, int $targetW): GdImage
{
    $sw = imagesx($src);
    $sh = imagesy($src);
    $th = (int) round($sh * $targetW / $sw);

    $dst = imagecreatetruecolor($targetW, max(1, $th));
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $th, $sw, $sh);

    return $dst;
}

/**
 * Nötr ve koyu pikselleri kreme çevirir.
 *
 * @param int $yFrom Bu satırdan İTİBAREN çevrilir. Amblem bölgesini korumak
 *                   için yazıların başladığı satır verilir.
 */
function recolorInk(GdImage $im, int $yFrom = 0): array
{
    $w = imagesx($im);
    $h = imagesy($im);
    $changed = 0;
    $keptColored = 0;

    for ($y = max(0, $yFrom); $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($im, $x, $y);
            $alpha = ($rgb >> 24) & 0x7F;

            if ($alpha >= ALPHA_CUT) {
                continue;
            }

            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            $max = max($r, $g, $b);
            $min = min($r, $g, $b);

            if ($max >= MAX_LUMA) {
                continue; // yeterince açık
            }

            if (($max - $min) > MAX_SAT) {
                $keptColored++;
                continue; // renkli gradyanın koyu uçları
            }

            imagesetpixel($im, $x, $y, imagecolorallocatealpha($im, CREAM[0], CREAM[1], CREAM[2], $alpha));
            $changed++;
        }
    }

    return ['changed' => $changed, 'keptColored' => $keptColored];
}

/** Yuvarlak köşeli dikdörtgen. */
function roundedRect(GdImage $im, int $x, int $y, int $w, int $h, int $r, int $color): void
{
    imagefilledrectangle($im, $x + $r, $y, $x + $w - $r, $y + $h, $color);
    imagefilledrectangle($im, $x, $y + $r, $x + $w, $y + $h - $r, $color);
    imagefilledellipse($im, $x + $r, $y + $r, $r * 2, $r * 2, $color);
    imagefilledellipse($im, $x + $w - $r, $y + $r, $r * 2, $r * 2, $color);
    imagefilledellipse($im, $x + $r, $y + $h - $r, $r * 2, $r * 2, $color);
    imagefilledellipse($im, $x + $w - $r, $y + $h - $r, $r * 2, $r * 2, $color);
}

/** Saydam zeminde PNG kaydeder ve bilgi döndürür. */
function savePng(GdImage $im, string $path): array
{
    imagealphablending($im, false);
    imagesavealpha($im, true);
    imagepng($im, $path, 9);

    return ['bytes' => (int) filesize($path), 'w' => imagesx($im), 'h' => imagesy($im)];
}

/* --------------------------------------------------------------------------
   1. Kaynağı oku ve bantları çöz
   -------------------------------------------------------------------------- */
$src  = loadPng($source);
$srcW = imagesx($src);
$srcH = imagesy($src);

echo "Kaynak: {$source}\n";
echo "Ölçü  : {$srcW} × {$srcH}\n\n";

$full = contentBox($src);
if ($full['w'] === 0) {
    exit("HATA: Görselde opak piksel bulunamadı.\n");
}

// Amblem ile yazı arasındaki ilk boş satırı bul
$markBottom = null;
for ($y = (int) ($full['y'] + $full['h'] * 0.3); $y < $full['y'] + $full['h'] - 1; $y++) {
    $opaque = 0;
    for ($x = $full['x']; $x < $full['x'] + $full['w']; $x++) {
        if (((imagecolorat($src, $x, $y) >> 24) & 0x7F) < ALPHA_CUT) {
            $opaque++;
        }
    }
    if ($opaque === 0) {
        $markBottom = $y - 1;
        break;
    }
}

$mark = $markBottom !== null
    ? contentBox($src, $full['y'], $markBottom)
    : ['x' => $full['x'], 'y' => $full['y'], 'w' => $full['w'], 'h' => $full['h']];

// Yazıların başladığı satır (kırpılmış koordinatta)
$textTop = $markBottom !== null
    ? max(0, ($markBottom - $full['y']) + GAP_MARGIN)
    : 0;

echo "İçerik sınırı : {$full['w']} × {$full['h']}  (sol üst: {$full['x']},{$full['y']})\n";
echo "Amblem sınırı : {$mark['w']} × {$mark['h']}  (sol üst: {$mark['x']},{$mark['y']})\n";
echo "Amblem/yazı geçişi: y=" . ($markBottom ?? 'bulunamadı') . "  → kırpılmışta y={$textTop}\n";
echo "Amblem bölgesi korunuyor, yalnızca y={$textTop} altı çevrilecek.\n\n";

/* --------------------------------------------------------------------------
   2. Tam logo — açık ve koyu varyant
   -------------------------------------------------------------------------- */
$cropped = crop($src, $full['x'], $full['y'], $full['w'], $full['h']);

// Koyu varyant (açık zeminler için): tamamen orijinal
$darkVariant = scaleToWidth($cropped, LOGO_WIDTH);
$darkInfo = savePng($darkVariant, $outDir . '/logo-cromera-dark.png');

/**
 * Site varyantı: verilen genişlikte ölçekler ve YALNIZCA yazı bölgesini çevirir.
 * Ölçekleme sonrası eşik yeniden hesaplanır, çünkü satır numarası da ölçeklenir.
 */
$siteVariant = static function (int $width) use ($cropped, $full, $textTop): GdImage {
    $image = scaleToWidth($cropped, $width);
    $scale = $width / $full['w'];
    recolorInk($image, (int) round($textTop * $scale));

    return $image;
};

$lightVariant = $siteVariant(LOGO_WIDTH);
$lightInfo = savePng($lightVariant, $outDir . '/logo-cromera-light.png');

// Çevrilen piksel sayısını raporlamak için aynı işlemi sayaçla tekrarla
$stats = recolorInk(scaleToWidth($cropped, LOGO_WIDTH), (int) round($textTop * (LOGO_WIDTH / $full['w'])));

echo "SİTE VARYANTI (yazılar krem, amblem orijinal)\n";
echo "  çevrilen piksel : {$stats['changed']}\n";
echo "  korunan koyu renkli : {$stats['keptColored']}\n";
echo "  logo-cromera-light.png  {$lightInfo['w']}×{$lightInfo['h']}  " . round($lightInfo['bytes'] / 1024) . " KB\n";
echo "  logo-cromera-dark.png   {$darkInfo['w']}×{$darkInfo['h']}  " . round($darkInfo['bytes'] / 1024) . " KB  (tamamen orijinal)\n\n";

/* --------------------------------------------------------------------------
   3. Amblem — orijinal, dar alanlar için
   -------------------------------------------------------------------------- */
$markImage = crop($src, $mark['x'], $mark['y'], $mark['w'], $mark['h']);
$markOut   = scaleToWidth($markImage, MARK_WIDTH);
$markInfo  = savePng($markOut, $outDir . '/logo-mark.png');

echo "AMBLEM (orijinal, çevrilmedi)\n";
echo "  logo-mark.png  {$markInfo['w']}×{$markInfo['h']}  " . round($markInfo['bytes'] / 1024) . " KB\n\n";

/* --------------------------------------------------------------------------
   4. Favicon — amblem AÇIK zemin üzerinde
   --------------------------------------------------------------------------
   Amblem orijinal kaldığı için koyu zemin üzerinde siyah kanatları kaybolur.
   Bu yüzden favicon'un zemini krem yapıldı; küçük boyutta kontrast da yüksek.
   -------------------------------------------------------------------------- */
function makeFavicon(GdImage $mark, int $size): GdImage
{
    $icon = imagecreatetruecolor($size, $size);
    imagealphablending($icon, true);
    imagesavealpha($icon, true);

    $transparent = imagecolorallocatealpha($icon, 0, 0, 0, 127);
    imagefilledrectangle($icon, 0, 0, $size, $size, $transparent);

    $bg = imagecolorallocate($icon, FAVICON_BG[0], FAVICON_BG[1], FAVICON_BG[2]);
    roundedRect($icon, 0, 0, $size, $size, (int) round($size * 0.18), $bg);

    // Amblem kare içine orantılı yerleştirilir (%76 alan)
    $inner = (int) round($size * 0.76);
    $mw = imagesx($mark);
    $mh = imagesy($mark);
    $scale = min($inner / $mw, $inner / $mh);
    $dw = (int) round($mw * $scale);
    $dh = (int) round($mh * $scale);
    $dx = (int) round(($size - $dw) / 2);
    $dy = (int) round(($size - $dh) / 2);

    imagecopyresampled($icon, $mark, $dx, $dy, 0, 0, $dw, $dh, $mw, $mh);

    return $icon;
}

$fav180Image = makeFavicon($markOut, 180);
$fav32Image  = makeFavicon($markOut, 32);

$fav180 = savePng($fav180Image, $outDir . '/favicon-180.png');
$fav32  = savePng($fav32Image,  $outDir . '/favicon-32.png');

echo "FAVICON (krem zemin + orijinal amblem)\n";
echo "  favicon-180.png  {$fav180['w']}×{$fav180['h']}  " . round($fav180['bytes'] / 1024) . " KB\n";
echo "  favicon-32.png   {$fav32['w']}×{$fav32['h']}  " . $fav32['bytes'] . " bayt\n\n";

/* --------------------------------------------------------------------------
   5. Önizleme levhası
   -------------------------------------------------------------------------- */
$pw = 1180;
$ph = 840;
$plate = imagecreatetruecolor($pw, $ph);
imagefilledrectangle($plate, 0, 0, $pw, $ph, imagecolorallocate($plate, 27, 27, 27));

$white  = imagecolorallocate($plate, 244, 241, 234);
$bronze = imagecolorallocate($plate, 177, 151, 119);
$dim    = imagecolorallocate($plate, 120, 120, 120);

$paste = static function (GdImage $plate, GdImage $img, int $x, int $y): array {
    $w = imagesx($img);
    $h = imagesy($img);
    imagecopyresampled($plate, $img, $x, $y, 0, 0, $w, $h, $w, $h);

    return [$w, $h];
};

// --- Üst sıra: önce / sonra ---
imagestring($plate, 5, 40, 26, "ONCE: orijinal logo koyu zeminde", $white);
imagestring($plate, 2, 40, 48, "Siyah CROMERA yazisi ve slogan zeminde kayboluyor", $dim);
$paste($plate, scaleToWidth($cropped, 320), 40, 74);

imagestring($plate, 5, 470, 26, "SONRA: yazilar krem, amblem orijinal", $bronze);
imagestring($plate, 2, 470, 48, "Yalnizca yazi bantlari cevrildi - burgu dokunulmadi", $dim);
$paste($plate, $siteVariant(320), 470, 74);

// Amblem karşılaştırması (küçük)
imagestring($plate, 2, 830, 26, "Amblem: degismedi", $dim);
$paste($plate, scaleToWidth($markImage, 150), 830, 74);
$paste($plate, scaleToWidth($markImage, 150), 990, 74);

// --- Alt sıra: sitedeki gerçek boyutlar ---
imagestring($plate, 5, 40, 400, "SITEDEKI GERCEK BOYUTLAR", $white);
imageline($plate, 40, 420, $pw - 40, 420, $bronze);

imagestring($plate, 2, 40, 440, "Sol menu - 170px", $dim);
$paste($plate, $siteVariant(170), 40, 458);

imagestring($plate, 2, 260, 440, "Ust bar / footer - 140px", $dim);
$paste($plate, $siteVariant(140), 260, 458);

imagestring($plate, 2, 450, 440, "Amblem - 90px (orijinal)", $dim);
$paste($plate, scaleToWidth($markImage, 90), 450, 458);

imagestring($plate, 2, 600, 440, "Favicon (buyutulmus)", $dim);
$paste($plate, $fav180Image, 600, 458);

imagestring($plate, 2, 810, 440, "32px", $dim);
$fav32Big = imagecreatetruecolor(96, 96);
imagealphablending($fav32Big, true);
imagesavealpha($fav32Big, true);
imagefilledrectangle($fav32Big, 0, 0, 96, 96, imagecolorallocatealpha($fav32Big, 0, 0, 0, 127));
imagecopyresampled($fav32Big, $fav32Image, 0, 0, 0, 0, 96, 96, 32, 32);
$paste($plate, $fav32Big, 810, 458);

imagestring($plate, 2, 40, 800, "araclar/logo-onizleme.png - yayina almadan once silinebilir.", $dim);

imagepng($plate, $preview, 9);
echo "ÖNİZLEME\n  {$preview}  {$pw}×{$ph}  " . round(filesize($preview) / 1024) . " KB\n\n";

echo "Tamamlandı.\n";
