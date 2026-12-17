<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * send-sample.php — numune talep formu işleyicisi
 * --------------------------------------------------------------------------
 * İki modda çalışır:
 *   1) JavaScript varsa  → fetch ile çağrılır, JSON yanıt döner, sayfa yenilenmez.
 *   2) JavaScript yoksa  → normal POST, teşekkür sayfasına yönlendirir.
 *
 * Güvenlik önlemleri:
 *   - Bot tuzağı (honeypot): gizli "website" alanı doldurulursa istek yok sayılır.
 *   - Oturum tabanlı gönderim sınırı: aynı oturumdan 45 saniyede bir gönderim.
 *   - Başlık enjeksiyonu temizliği: e-posta başlığına giren alanlardan
 *     satır sonu karakterleri ve URL kodlu karşılıkları silinir.
 *   - Uzunluk sınırları ve e-posta biçim doğrulaması.
 *
 * ÖNEMLİ: Bazı paylaşımlı sunucular PHP mail() fonksiyonunu kısıtlar. Form
 * çalışmıyorsa hosting firmanızdan SMTP bilgilerini isteyip bu dosyayı
 * PHPMailer ile SMTP gönderimine çevirmek gerekir (README'ye bakın).
 * ==========================================================================
 */

require_once __DIR__ . '/inc/helpers.php';

$wantsJson = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'fetch'
    || str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');

$lang    = ($_POST['lang'] ?? 'tr') === 'en' ? 'en' : 'tr';
$strings = content($lang)['contact']['strings'];

$messages = [
    'ok'       => $strings['ok'],
    'error'    => $strings['error'],
    'invalid'  => $lang === 'en'
        ? 'Please fill in the required fields correctly.'
        : 'Lütfen zorunlu alanları doğru şekilde doldurun.',
    'throttle' => $lang === 'en'
        ? 'You have just sent a request. Please wait a moment before trying again.'
        : 'Az önce bir talep gönderdiniz. Lütfen kısa bir süre bekleyip tekrar deneyin.',
];

/**
 * Yanıtı üretir ve betiği sonlandırır.
 */
function finish(bool $ok, string $message, bool $wantsJson, string $lang): void
{
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $target = $lang === 'en' ? 'en/thanks.php' : 'tesekkur.php';
    if (!$ok) {
        $target .= $lang === 'en' ? '?status=error' : '?durum=hata';
    }

    header('Location: ' . url($target), true, 303);
    exit;
}

/** Metni kısaltır (mbstring kurulu olmasa da UTF-8 karakterini bozmaz). */
function limit(string $value, int $max): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $max);
    }

    // mbstring yoksa: karakter bazlı kesmeyi dene
    if (preg_match('/^.{0,' . $max . '}/us', $value, $matches) === 1) {
        return $matches[0];
    }

    return substr($value, 0, $max);
}

/** Form alanını temizler: satır sonları ve kontrol karakterleri kaldırılır. */
function field(string $key, int $max): string
{
    $value = trim((string) ($_POST[$key] ?? ''));

    // Başlık enjeksiyonu: ham ve URL kodlu satır sonlarını boşluğa çevir
    $value = str_replace(["\r", "\n", '%0a', '%0d', '%0A', '%0D'], ' ', $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';

    return limit(trim($value), $max);
}

/* --------------------------------------------------------------------------
   1. Yalnızca POST kabul edilir
   -------------------------------------------------------------------------- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    finish(false, $messages['error'], $wantsJson, $lang);
}

/* --------------------------------------------------------------------------
   2. Bot tuzağı — doldurulmuşsa bota başarılı gibi görünüp sessizce yut
   -------------------------------------------------------------------------- */
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    error_log('[cromera] Form reddedildi: bot tuzağı dolu.');
    finish(true, $messages['ok'], $wantsJson, $lang);
}

/* --------------------------------------------------------------------------
   3. Zamanlama kontrolü ve gönderim sıklığı sınırı
   --------------------------------------------------------------------------
   Oturum (session) desteği ZORUNLU DEĞİLDİR. Bazı paylaşımlı sunucularda
   session eklentisi kapalıdır ve session_start() çağrısı ölümcül hata verir;
   bu da formun tamamen çökmesi anlamına gelir. Bu yüzden oturum yalnızca
   varsa kullanılır, asıl koruma gizli zaman damgası alanıdır.
   -------------------------------------------------------------------------- */
$now = time();

// 3a. Form 2 saniyeden kısa sürede doldurulduysa bot kabul edilir
$formTime = (int) ($_POST['form_time'] ?? 0);

if ($formTime > 0 && ($now - $formTime) < 2) {
    error_log('[cromera] Form reddedildi: 2 saniyeden kısa sürede gönderildi.');
    finish(true, $messages['ok'], $wantsJson, $lang); // bota başarılı görün
}

// 3b. Oturum varsa aynı oturumdan 45 saniyede bir gönderime izin ver
if (function_exists('session_start')
    && session_status() === PHP_SESSION_NONE
    && !headers_sent()) {
    @session_start();
}

if (session_status() === PHP_SESSION_ACTIVE) {
    $last = (int) ($_SESSION['last_form_at'] ?? 0);

    if ($last > 0 && ($now - $last) < 45) {
        finish(false, $messages['throttle'], $wantsJson, $lang);
    }
}

/* --------------------------------------------------------------------------
   4. Alanları topla ve doğrula
   -------------------------------------------------------------------------- */
$company = field('company', 120);
$name    = field('name', 120);
$email   = field('email', 160);
$phone   = field('phone', 40);
$polymer = field('polymer', 60);
$process = field('process', 60);
$color   = field('color', 80);
$note    = limit(trim((string) ($_POST['message'] ?? '')), 2000);
$note    = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $note) ?? '';
$consent = ($_POST['consent'] ?? '') === '1';

$valid = $company !== ''
      && $name !== ''
      && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
      && $consent;

if (!$valid) {
    error_log('[cromera] Form reddedildi: doğrulama başarısız (firma=' . $company . ').');
    finish(false, $messages['invalid'], $wantsJson, $lang);
}

/* --------------------------------------------------------------------------
   5. E-postayı oluştur
   -------------------------------------------------------------------------- */
$siteName  = trim((string) config('company.name') . ' ' . (string) config('company.suffix'));
$recipient = (string) config('form.recipient');
$subject   = (string) config('form.subject_prefix') . ' ' . $company . ' — ' . $name;

$body = implode("\n", [
    'NUMUNE / RENK TALEBİ',
    str_repeat('=', 46),
    'Firma        : ' . $company,
    'Yetkili      : ' . $name,
    'E-posta      : ' . $email,
    'Telefon      : ' . ($phone   !== '' ? $phone   : '-'),
    'Polimer      : ' . ($polymer !== '' ? $polymer : '-'),
    'Proses       : ' . ($process !== '' ? $process : '-'),
    'Renk kodu    : ' . ($color   !== '' ? $color   : '-'),
    'Dil          : ' . strtoupper($lang),
    'Gönderim IP  : ' . (string) ($_SERVER['REMOTE_ADDR'] ?? '-'),
    'Tarih        : ' . date('d.m.Y H:i'),
    str_repeat('-', 46),
    'Teknik notlar:',
    $note !== '' ? $note : '-',
    str_repeat('=', 46),
    'Bu mesaj ' . $siteName . ' web sitesindeki talep formundan gönderilmiştir.',
]);

// Gönderen adresi kendi alan adınızda olmalı; aksi hâlde SPF/DKIM
// doğrulaması başarısız olur ve mesaj spam klasörüne düşer.
$domain = substr(strrchr($recipient, '@') ?: '@localhost', 1);
$from   = 'no-reply@' . $domain;

$headers = implode("\r\n", [
    'From: ' . $siteName . ' <' . $from . '>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: PHP/' . phpversion(),
]);

// Türkçe karakterli konu satırı için kodlama
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

/* --------------------------------------------------------------------------
   6. Gönder
   -------------------------------------------------------------------------- */
$sent = false;

try {
    $sent = mail($recipient, $encodedSubject, $body, $headers);
} catch (Throwable $exception) {
    error_log('[cromera] mail() hatası: ' . $exception->getMessage());
}

if ($sent) {
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['last_form_at'] = $now;
    }

    finish(true, $messages['ok'], $wantsJson, $lang);
}

error_log('[cromera] Form gönderilemedi. Alıcı: ' . $recipient . ' | Firma: ' . $company);
finish(false, $messages['error'], $wantsJson, $lang);
