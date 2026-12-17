<?php
declare(strict_types=1);

/**
 * ==========================================================================
 * gizlilik.php — KVKK aydınlatma metni
 * --------------------------------------------------------------------------
 * ÖNEMLİ: Aşağıdaki metin bir ŞABLONDUR, hukuki danışmanlık ürünü değildir.
 * Köşeli parantez içindeki alanlar sizin bilgilerinizle doldurulmalıdır.
 * Yayına almadan önce bir hukuk danışmanına gözden geçirtin.
 *
 * Köşeli parantezler kasıtlı olarak görünür bırakıldı: metin eksikken
 * yanlışlıkla yayına alınmasını engeller.
 * ==========================================================================
 */

require_once __DIR__ . '/inc/helpers.php';

set_lang('tr');

$siteName = trim((string) config('company.name') . ' ' . (string) config('company.suffix'));

partial('head');
?>
<section class="section section--flush">
  <div class="shell prose">
    <span class="eyebrow">KVKK</span>
    <h1 class="h2">Kişisel Verilerin Korunması Aydınlatma Metni</h1>

    <p class="lead">
      Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca,
      veri sorumlusu <strong>[ŞİRKET RESMİ UNVANI]</strong> ("Şirket") tarafından
      kişisel verilerinizin nasıl işlendiğine ilişkin olarak hazırlanmıştır.
    </p>

    <h2>1. Veri Sorumlusu</h2>
    <p>
      Veri sorumlusu: <strong>[ŞİRKET RESMİ UNVANI]</strong><br>
      Adres: <?= e((string) config('contact.address')) ?><br>
      E-posta: <a href="mailto:<?= e((string) config('contact.email')) ?>"><?= e((string) config('contact.email')) ?></a><br>
      Vergi dairesi / numarası: <strong>[VERGİ DAİRESİ / VERGİ NO]</strong><br>
      MERSİS numarası: <strong>[MERSİS NO]</strong>
    </p>

    <h2>2. İşlenen Kişisel Veriler</h2>
    <p>Numune ve teklif talep formu aracılığıyla aşağıdaki verileriniz işlenmektedir:</p>
    <ul>
      <li><strong>Kimlik verisi:</strong> ad, soyad</li>
      <li><strong>İletişim verisi:</strong> e-posta adresi, telefon numarası, firma adı</li>
      <li><strong>Talep verisi:</strong> polimer tipi, üretim prosesi, renk kodu ve formda yazdığınız teknik notlar</li>
      <li><strong>Teknik veri:</strong> form gönderimi sırasında sunucu kayıtlarında oluşan IP adresi ve zaman bilgisi</li>
    </ul>

    <h2>3. İşleme Amaçları</h2>
    <ul>
      <li>Numune, renk eşleme ve teklif taleplerinizin değerlendirilmesi ve yanıtlanması</li>
      <li>Teknik veri sayfası (TDS) ve güvenlik bilgi formu (MSDS) taleplerinin karşılanması</li>
      <li>Talep etmeniz hâlinde tarafınızla ticari iletişim kurulması</li>
      <li>Hukuki yükümlülüklerin yerine getirilmesi ve olası uyuşmazlıklarda delil oluşturulması</li>
    </ul>

    <h2>4. Hukuki Sebep</h2>
    <p>
      Verileriniz; KVKK m.5/2-c (sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması),
      KVKK m.5/2-ç (hukuki yükümlülüğün yerine getirilmesi) ve KVKK m.5/2-f (meşru menfaat)
      hukuki sebeplerine dayanılarak, formda verdiğiniz açık rızanızla birlikte işlenir.
    </p>

    <h2>5. Aktarım</h2>
    <p>
      Verileriniz; e-posta altyapısı ve barındırma hizmeti aldığımız
      <strong>[HOSTING / E-POSTA SAĞLAYICI ADI]</strong> ile, yalnızca hizmetin
      gerektirdiği ölçüde paylaşılır. Yurt dışına aktarım yapılması hâlinde
      KVKK m.9 kapsamındaki şartlar sağlanır.
    </p>

    <h2>6. Saklama Süresi</h2>
    <p>
      Talep verileri, talebin sonuçlandırılmasından itibaren
      <strong>[SAKLAMA SÜRESİ, örn. 2 yıl]</strong> saklanır; sürenin sonunda
      silinir, yok edilir veya anonim hâle getirilir.
    </p>

    <h2>7. KVKK m.11 Kapsamındaki Haklarınız</h2>
    <p>Şirkete başvurarak aşağıdaki haklarınızı kullanabilirsiniz:</p>
    <ul>
      <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme</li>
      <li>İşlenmişse buna ilişkin bilgi talep etme</li>
      <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme</li>
      <li>Yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri öğrenme</li>
      <li>Eksik veya yanlış işlenmişse düzeltilmesini isteme</li>
      <li>Silinmesini veya yok edilmesini isteme</li>
      <li>Otomatik sistemlerle yapılan analizler sonucu aleyhinize bir sonucun ortaya çıkmasına itiraz etme</li>
      <li>Kanuna aykırı işleme sebebiyle zarara uğramanız hâlinde zararın giderilmesini talep etme</li>
    </ul>
    <p>
      Başvurularınızı
      <a href="mailto:<?= e((string) config('contact.email')) ?>"><?= e((string) config('contact.email')) ?></a>
      adresine iletebilirsiniz. Talebiniz en geç 30 gün içinde yanıtlanır.
    </p>

    <h2>8. Çerezler</h2>
    <p>
      Bu web sitesi <strong>[ÇEREZ KULLANIMI: zorunlu çerezler dışında çerez
      kullanılmamaktadır / analitik çerez kullanılmaktadır]</strong>.
      Analitik veya pazarlama çerezi kullanıyorsanız, bu bölümü ve gerekli
      çerez bildirimini güncellemeniz gerekir.
    </p>

    <p class="prose__meta">Son güncelleme: <strong>[TARİH]</strong></p>

    <p class="prose__back"><a class="quality-foot__link" href="<?= e(url('')) ?>">&larr; Ana sayfaya dön</a></p>
  </div>
</section>
<?php
partial('foot');
