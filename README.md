# CROMERA — Kurumsal Web Sitesi

Kurulum gerektirmeyen, **derleme adımı olmayan** (npm, webpack, Tailwind build yok)
statik kurumsal site. PHP tabanlı şablon parçalarıyla yönetilir.

- **Diller:** Türkçe (`/`) ve İngilizce (`/en/`) — ayrı sayfalar, `hreflang` ile bağlı
- **Form:** PHP `mail()` ile numune talep formu (JavaScript olmadan da çalışır)
- **Tasarım:** Koyu obsidyen + bronz kurumsal kimlik, saf CSS design system
- **Bağımlılık:** Yok. Sadece PHP 8.0+ ve Apache (veya PHP çalıştıran herhangi bir host)

---

## 1. Dosya yapısı

```
/
├── index.php                  Türkçe ana sayfa (~15 satır: sadece bölüm sırası)
├── en/index.php               İngilizce ana sayfa
├── gizlilik.php               KVKK aydınlatma metni (ŞABLON — doldurulmalı)
├── en/privacy.php             Privacy notice (TEMPLATE — must be completed)
├── tesekkur.php               Form gönderimi sonrası (JS yoksa)
├── en/thanks.php              Thank-you page (no-JS fallback)
├── send-sample.php            Form işleyicisi
├── sitemap.php                Site haritası (adresler otomatik üretilir)
├── robots.txt                 Arama motoru yönergeleri
├── .htaccess                  Apache: sıkıştırma, önbellek, güvenlik başlıkları
│
├── inc/
│   ├── config.php             ★ Firma bilgileri, e-posta, adres, görsel yolları
│   ├── helpers.php            Yardımcı fonksiyonlar (e(), url(), icon() …)
│   ├── icons.php              Satır içi SVG ikon kütüphanesi
│   ├── content-tr.php         ★ Türkçe metinlerin tamamı
│   ├── content-en.php         ★ İngilizce metinlerin tamamı
│   └── images.php             ★ Görsel tanımları (boyut, oran, kalite)
│
├── partials/                  Şablon parçaları (god component yok)
│   ├── head.php               <head>, meta, menüler, <main> açılışı
│   ├── sidebar.php            Sol dikey menü
│   ├── topbar.php             Üst gezinme çubuğu
│   ├── mobile-menu.php        Mobil menü perdesi
│   ├── section-hero.php       Bölümler — her biri ayrı dosya
│   ├── section-about.php
│   ├── section-products.php
│   ├── section-technology.php
│   ├── section-quality.php
│   ├── section-contact.php
│   ├── card-product.php       Tekrar kullanılan kart bileşenleri
│   ├── card-spec.php
│   ├── card-standard.php
│   ├── footer.php
│   └── foot.php               </main>, footer, betikler
│
└── assets/
    ├── css/
    │   ├── tokens.css         ★ Renk, yazı tipi, ölçü değişkenleri
    │   ├── base.css           Reset, tipografi, animasyon altyapısı
    │   ├── layout.css         İskelet: menüler, ana alan, footer
    │   ├── components.css     Buton, kart, form kontrolleri
    │   └── sections.css       Bölümlere özel stiller
    ├── js/
    │   ├── main.js            Giriş noktası
    │   └── modules/
    │       ├── nav.js         Üst bar, aktif bölüm, mobil menü
    │       ├── slider.js      Hero slaytları
    │       ├── reveal.js      Görünüme girme animasyonu
    │       ├── form.js        Formun AJAX gönderimi
    │       └── logo-preview.js Yönetim çubuğu (yalnızca ?admin=1)
    └── img/
        ├── KAYNAKLAR.md             ★ Görsel kaynak/lisans kaydı
        ├── logo-cromera-light.png   ★ Koyu zemin için açık varyant — site bunu kullanır
        ├── logo-cromera-dark.png    Açık zemin için orijinal (fatura, evrak, sunum)
        ├── logo-mark.png            Yalnızca amblem, orijinal (sosyal medya)
        ├── favicon-32.png           Tarayıcı sekmesi
        └── favicon-180.png          Apple dokunma simgesi

└── araclar/
    ├── logo-donustur.php          Logo dönüştürücü (komut satırından çalışır)
    └── logo-onizleme.png          Üretilen önizleme levhası (yayına almadan silin)
```

★ işaretli dosyalar, düzenli olarak dokunacağınız dosyalardır.

---

## 2. Yerel önizleme

Site PHP ile servis edilmelidir (ES modülleri `file://` üzerinden çalışmaz).

```bash
cd /proje/klasörü
php -S localhost:8000
```

Ardından tarayıcıda `http://localhost:8000` adresini açın.
Yönetim araçlarını görmek için: `http://localhost:8000/?admin=1`

---

## 3. Günlük düzenlemeler

### İletişim bilgilerini değiştirmek
`inc/config.php` → `contact` dizisi. Telefon ve WhatsApp alanları boş bırakılırsa
o satırlar sitede hiç görünmez (kırık bağlantı oluşmaz).

### Metinleri değiştirmek
- Türkçe: `inc/content-tr.php`
- İngilizce: `inc/content-en.php`

**İki dosyanın yapısı birebir aynı olmalıdır.** Bir anahtar eklerken diğerine de ekleyin.

### Bölüm eklemek / çıkarmak
`index.php` içindeki `partial('section-…')` satırını silin veya yenisini ekleyin.
Bölümler birbirinden bağımsızdır; birini kaldırmak diğerlerini etkilemez.

### Zemindeki dekoratif öğeler
`inc/config.php` → `decor` dizisi. Üçünü de kapatırsanız tamamen düz bir zemin
elde edilir.

| Anahtar | Ne yapar | Şu anki durum |
|---|---|---|
| `arch_lines` | Sayfa boyunca inen 4 dikey mimari çizgi | **kapalı** |
| `corner_frame` | Hero bölümünün sağ üstündeki bronz köşe çerçevesi | açık |
| `section_dividers` | Bölümler arası ince yatay ayırıcı çizgiler | açık |

> `arch_lines` eski tasarımdan geliyordu. `section_dividers` ile birlikte
> kesişince zeminde "ekose" gibi bir doku oluşturuyordu; bu yüzden kapatıldı.
> CSS kuralları silinmedi, anahtarı `true` yapmanız yeterli.

### Renk ve tipografiyi değiştirmek
`assets/css/tokens.css` → tüm site bu değişkenlerden beslenir.
Örneğin bronz tonu değiştirmek için `--c-bronze` değerini düzenleyin.

### Logo değiştirmek

Site **açık varyantı** kullanır (`logo-cromera-light.png`), çünkü zemin koyudur
(#1b1b1b) ve orijinal logodaki siyah yazılar zeminde kaybolur.

**Logo güncellendiğinde:** yeni şeffaf PNG'yi `araclar/logo-kaynak.png`
olarak kaydedip şu komutu çalıştırın:

```bash
php araclar/logo-donustur.php
```

Araç otomatik olarak şunları üretir ve `inc/config.php` içindeki yolları
elle değiştirmenize gerek kalmaz:

| Dosya | Ne işe yarar |
|---|---|
| `logo-cromera-light.png` | **Site bunu kullanır** — yazılar krem, amblem orijinal |
| `logo-cromera-dark.png` | Tamamen orijinal (açık zemin: fatura, sunum, evrak) |
| `logo-mark.png` | Yalnızca amblem, orijinal — sosyal medya profili |
| `favicon-32.png` / `favicon-180.png` | Sekme simgesi ve Apple dokunma simgesi |

Araç logoyu üç bant olarak ele alır:

```
  [ 1 ]  amblem (burgu)        ← DOKUNULMAZ, orijinal kalır
  [ 2 ]  CROMERA yazısı        ← koyu mürekkep kreme çevrilir
  [ 3 ]  L'Art de la Couleur   ← koyu mürekkep kreme çevrilir
```

Amblem bilinçli olarak korunur: burgunun siyah ve gümüş kanatları markanın
kimliğidir, beyaza çevrilince bütünlük bozuluyor. Site zemini koyu olduğu için
sorun yalnızca siyah **yazılarda** yaşanıyordu.

Araç, yalnızca **nötr ve koyu** pikselleri krem tonuna (`#F4F1EA`) çevirir;
renkli gradyan dokunulmadan kalır ve alfa kanalı korunduğu için yazı
kenarlarındaki yumuşak geçiş bozulmaz.

Amblem bölgesinin gerçekten değişmediğini şöyle doğrulayabilirsiniz:
`logo-cromera-light.png` ile `logo-cromera-dark.png` dosyalarını karşılaştırın —
yazıların başladığı satırın üzerindeki pikseller birebir aynıdır.

Bir şeyi değiştirmek isterseniz `araclar/logo-donustur.php` dosyasının başındaki
sabitleri düzenleyin: `CREAM` (krem tonu), `MAX_LUMA` / `MAX_SAT` (hangi pikseller
çevrilecek), `LOGO_WIDTH` (çıktı genişliği).

> `?admin=1` ile açılan çubuktaki "Logo Önizle" düğmesi **yalnızca önizlemedir**,
> kalıcı değildir ve sunucuya hiçbir şey yüklemez.

### Görselleri değiştirmek

Görsellerin tanımı `inc/images.php` dosyasındadır — hem şablonlar hem de
işleme aracı bu dosyayı okur, böylece üretilen dosya adları ile şablonların
beklediği adlar birbirinden ayrı düşemez.

**Fotoğraf değiştirmek 2 adım:**

```bash
# 1) Fotoğrafı kaynak klasörüne koyun (adlar sabit, uzantı serbest)
#    assets/img/kaynak/hero-01.jpg   → Hero 1. slayt
#    assets/img/kaynak/hero-02.jpg   → Hero 2. slayt
#    assets/img/kaynak/hero-03.jpg   → Hero 3. slayt
#    assets/img/kaynak/about.jpg     → Hakkımızda

# 2) Aracı çalıştırın
php araclar/gorsel-isle.php
```

Araç her fotoğrafı kırpar, boyutlandırır ve WebP + JPEG üretir. Şablonlar
bunları `<picture>` ile sunar:

- **WebP** — aynı kalitede JPEG'den ~%30 küçük, güncel tarayıcıların tamamı destekler
- **JPEG** — çok eski cihazlar için yedek
- **İki genişlik** — `srcset`/`sizes` sayesinde telefon 1920px'lik dosyayı değil,
  ihtiyacı olan küçük sürümü indirir
- **Dikey kırpım** — hero tam ekran yükseklikte olduğu için telefon dikey
  tutulduğunda yatay görselin kenarlarından ~%70'i kesilirdi. Araç 9:16 dikey
  sürüm de üretir; şablon `max-aspect-ratio: 1/1` sorgusuyla otomatik seçer.

Fotoğrafların karartma oranı `assets/css/tokens.css` içindeki
`--hero-brightness` değeridir (varsayılan `.38`). Kendi fotoğraflarınız koyu
çıkarsa bu değeri düşürün.

> **Önemli:** Şu anki dört görsel Unsplash'ten alınmış **stok fotoğraflardır
> ve sizin tesisinizi göstermez.** Kendi fotoğraflarınızla değiştirin.
> Ayrıntı ve lisans kaydı: `assets/img/KAYNAKLAR.md`

---

## 4. Formun çalışması

Form `send-sample.php` dosyasına gönderilir. İki modda çalışır:

| Durum | Davranış |
|---|---|
| JavaScript açık | `fetch` ile gönderilir, sayfa yenilenmez, mesaj formun yanında çıkar |
| JavaScript kapalı | Normal POST, `tesekkur.php` sayfasına yönlendirir |

**Alıcı adresi:** `inc/config.php` → `form.recipient`
**Konu öneki:** `inc/config.php` → `form.subject_prefix`

### Koruma katmanları
1. **Bot tuzağı (honeypot):** Gizli `website` alanı doldurulursa istek yok sayılır.
2. **Zamanlama kontrolü:** Form 2 saniyeden kısa sürede doldurulursa bot sayılır.
3. **Gönderim sınırı:** Oturum varsa aynı oturumdan 45 saniyede bir gönderim.
4. **Başlık enjeksiyonu temizliği:** E-posta başlıklarına giren alanlardan satır sonları silinir.
5. **Uzunluk sınırları ve e-posta biçim doğrulaması.**

> Oturum (`session`) desteği zorunlu değildir. Sunucunuzda session kapalıysa
> diğer korumalar çalışmaya devam eder.

### Form çalışmıyorsa
Bazı paylaşımlı sunucular `mail()` fonksiyonunu kısıtlar.

1. Hosting firmanızdan **SMTP bilgileri** isteyin (sunucu, port, kullanıcı, şifre).
2. `send-sample.php` içindeki `mail(...)` çağrısını PHPMailer ile değiştirin.
3. `error_log` kayıtlarını kontrol edin: `[cromera]` önekli satırlar formun
   neden gönderilemediğini söyler.

### E-postanın spam'e düşmemesi için
Gönderen adresi `no-reply@sizin-alanadiniz.com` olarak ayarlanmıştır.
Alan adınız için **SPF ve DKIM** kayıtlarını hosting panelinizden mutlaka tanımlayın.

---

## 5. Yayına alma

1. Tüm dosyaları hosting hesabınızın kök dizinine (`public_html`) yükleyin.
2. `inc/config.php` içindeki bilgileri doldurun.
3. `.htaccess` içindeki **HTTPS yönlendirmesini** açın (SSL kurulduktan sonra).
4. `robots.txt` içindeki `Sitemap:` satırını açıp alan adını yazın.
5. Formu kendiniz test edin; e-postanın ulaştığını doğrulayın.

> **Not:** Dosyaları yüklerken `inc/` ve `partials/` klasörlerini atlamayın;
> site bunlar olmadan çalışmaz. `.htaccess` gibi nokta ile başlayan dosyalar
> bazı FTP programlarında gizlidir — görünür yapmayı unutmayın.

---

## 6. ⚠️ YAYIN ÖNCESİ KONTROL LİSTESİ

Aşağıdaki maddeler **doğrulanmadan yayına alınmamalıdır.** Sitedeki bazı ifadeler
şablon olarak yazılmıştır ve firmanızın gerçek durumunu yansıtmayabilir.

### Zorunlu düzeltmeler
- [ ] **Telefon numarası** ekleyin (`inc/config.php` → `contact.phone`).
      Türkiye'de B2B alıcı önce arar; şu an sitede telefon yok.
- [ ] **KVKK metnini tamamlayın** (`gizlilik.php` ve `en/privacy.php`).
      Köşeli parantezli tüm alanları doldurup bir hukuk danışmanına inceletin.
      Form kişisel veri topladığı için bu yasal bir zorunluluktur.
- [x] **Logo eklendi** — `logo-cromera-light.png`, koyu zemin için üretilmiş açık varyant.
      Logo güncellenirse: yeni PNG'yi `araclar/logo-kaynak.png` yapıp
      `php araclar/logo-donustur.php` komutunu çalıştırın.
- [ ] **Görselleri değiştirin.** Şu anki dört görsel Unsplash'ten alınmış
      **stok fotoğraflardır ve sizin tesisinizi göstermez.** Fotoğraflarınızı
      `assets/img/kaynak/` klasörüne koyup `php araclar/gorsel-isle.php`
      komutunu çalıştırın. Lisans kaydı: `assets/img/KAYNAKLAR.md`
- [ ] **SPF / DKIM** kayıtlarını tanımlayın (form e-postası için).
- [ ] Formu kendiniz test edin.

### Doğrulanması gereken beyanlar
Bu ifadeler `inc/content-tr.php` / `content-en.php` içinde yer alıyor.
**Gerçek değilse silin veya değiştirin:**

- [ ] `about.paragraphs[0]` — "Kayseri'de kurulu tesisimizde … üretiyoruz" (konum düzeltildi, diğer beyanları doğrulayın)
- [ ] `technology.items[*].method` — spektrofotometrik kontrol, filtre basınç testi,
      MFI/kül/nem analizi, çift vidalı ekstrüzyon yöntemleri
- [ ] `quality.standards` — listelenen altı düzenleme **bilgilendirme amaçlıdır**,
      "belgemiz var" iddiası içermez. Elinizde belge varsa
      `quality.documents` dizisine ekleyin; indirme bağlantılarına dönüşür.
- [ ] `hero.slides[1]` — "CIEDE2000 tolerans değerlendirmesiyle lot bazlı renk onayı"
- [ ] `contact.text` — "ekibimiz değerlendirip size dönüş yapar" hizmet taahhüdü

### Bilinçli olarak boş bırakılan alanlar
- [ ] `about.stats` — istatistik satırı boş olduğu için sitede **görünmüyor**.
      Doğrulanabilir veriniz hazır olduğunda doldurun; satır otomatik görünür.
      Kalıp: `['value' => 'ΔE < 0,5', 'label' => 'Renk Toleransı']`
- [ ] `quality.documents` — boşken "belge talebi" notu gösterilir.

---

## 7. Eski sürüme göre düzeltilenler

| # | Sorun | Durum |
|---|---|---|
| 1 | Form hiçbir yere gönderilmiyordu, sahte başarı mesajı gösteriyordu | Gerçek `mail()` gönderimi + doğrulama + spam koruması |
| 2 | Form alanlarının `name` niteliği yoktu (veri kaybı) | Tüm alanlara eklendi |
| 3 | Formda e-posta alanı yoktu (yanıt verilemiyordu) | Eklendi ve zorunlu |
| 4 | KVKK onayı yoktu | Zorunlu onay kutusu + aydınlatma sayfası |
| 5 | Logo stüdyosu tüm ziyaretçilere açıktı | `?admin=1` arkasına alındı, önizlemeye indirgendi |
| 6 | "PNG Yükle / Değiştir" yazısı ve logoya tıklayınca dosya seçici | Kaldırıldı |
| 7 | Mobil menü arka planı şeffaftı (`bg-[#151515]/98` Tailwind'de üretilmiyor) | `rgba(21,21,21,.98)` ile düzeltildi |
| 8 | Kartların hover kalkma efekti hiç çalışmıyordu (CSS özgüllük çakışması) | `translate` / `transform` ayrıştırıldı |
| 9 | `duration-400` ölü sınıftı (Tailwind'de yok) | Geçiş süreleri token'lara bağlandı |
| 10 | Hero butonu hep `#contact`'a gidiyordu, metni başka yeri vaat ediyordu | Her slaydın kendi hedefi var |
| 11 | Slayt sayacı "03" sabit yazılıydı | Diziden otomatik sayılıyor |
| 12 | Çapa bağlantıları navbar'ın altında kalıyordu | `scroll-padding-top` eklendi |
| 13 | Dil değiştirme yarım çalışıyordu, mobilde hiç yoktu | TR/EN ayrı sayfalar, `hreflang`, mobilde de bağlantı |
| 14 | `<html lang>` hiç güncellenmiyordu | Her sayfa kendi dilini bildiriyor |
| 15 | JS çalışmazsa tüm bölümler görünmez oluyordu | Gizleme `html.js` sınıfına bağlı |
| 16 | Form etiketleri alanlara bağlı değildi (`for`/`id`) | Tümü bağlandı |
| 17 | Mobil menüde kaydırma kilidi, Escape, odak tuzağı yoktu | Eklendi (`inert` ile) |
| 18 | Erişilebilirlik: slaytlar için ARIA, "içeriğe atla", klavye desteği | Eklendi |
| 19 | SEO: meta description, OG, canonical, favicon, JSON-LD, sitemap | Eklendi |
| 20 | Tailwind Play CDN (üretim için önerilmez, yavaş) | Kaldırıldı; ~40 KB saf CSS |
| 21 | 900 satırlık tek dosya | 30+ odaklı dosya, her biri tek iş yapıyor |
| 22 | Logolar tarayıcıda canvas ile çiziliyordu (font bağımlı, tutarsız) | Gerçek SVG dosyası |
| 23 | `session_start()` zorunluydu (sunucuda kapalıysa form çöker) | Opsiyonel hâle getirildi |
| 24 | Saat dilimi belirsizdi (e-posta saatleri kayabilir) | `Europe/Istanbul` sabitlendi |

---

## 8. Sorun giderme

**Sayfa boş görünüyor / içerik gelmiyor**
`inc/` ve `partials/` klasörlerinin yüklendiğinden emin olun.

**Stiller uygulanmıyor**
`assets/css/` yolunu kontrol edin. Site bir alt klasördeyse `base_path()` bunu
otomatik algılar; yine de `DOCUMENT_ROOT` doğru olmalıdır.

**Menü bağlantıları çalışmıyor**
Bölüm kimlikleri (`home`, `about`, `products`, `technology`, `quality`, `contact`)
`partials/section-*.php` içindeki `id` nitelikleriyle eşleşmelidir.

**Form gönderilmiyor**
`error_log` dosyasında `[cromera]` önekli satırları arayın. Sunucu `mail()`
fonksiyonunu kısıtlıyorsa SMTP'ye geçmeniz gerekir (bkz. bölüm 4).

**Türkçe karakterler bozuk**
Dosyalar UTF-8 kodlamasında kaydedilmelidir. `.htaccess` içinde
`AddDefaultCharset UTF-8` satırı bulunur.
