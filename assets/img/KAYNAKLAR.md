# Görsel Kaynakları ve Lisansları

Bu dosya, sitede kullanılan her görselin nereden geldiğini ve hangi lisans
kapsamında olduğunu belgeler. Yeni bir görsel eklediğinizde buraya da satır
ekleyin — özellikle ticari kullanımda lisans belgesi ileride işinize yarar.

---

## ⚠️ ŞU ANKİ DURUM: GEÇİCİ STOK GÖRSELLER

Aşağıdaki dört görsel **sizin tesisinizi göstermez.** Tasarımın nasıl
göründüğünü değerlendirebilmeniz için geçici olarak yerleştirilmiştir ve
**yayına almadan önce kendi fotoğraflarınızla değiştirilmelidir.**

Kendi fotoğraflarınızla değiştirmek için:

1. Fotoğrafı `assets/img/kaynak/` klasörüne koyun
   (adlar: `hero-01`, `hero-02`, `hero-03`, `about`)
2. `php araclar/gorsel-isle.php` çalıştırın
3. Bu dosyayı güncelleyin

| Kaynak dosya | Kullanım yeri | Kaynak | Lisans |
|---|---|---|---|
| `hero-01.jpg` | Hero 1. slayt | Unsplash | Unsplash License |
| `hero-02.png` (spektro) | Hero 2. slayt | Proje sağladı | ⚠️ kaynak/lisans doğrulanmalı |
| `hero-03.jpg` (granul) | Hero 3. slayt | Proje sağladı | ⚠️ kaynak/lisans doğrulanmalı |
| `about.jpg` | Hakkımızda | Unsplash | Unsplash License |

**Unsplash License özeti:** Ticari ve ticari olmayan projelerde ücretsiz
kullanılabilir, atıf zorunlu değildir. Görselin kendisini satmak veya
Unsplash'e benzer bir stok görsel servisi kurmak yasaktır. Kaynak:
<https://unsplash.com/license>

> Lisans metni zaman zaman güncellenir. Yayına almadan önce kontrol edin.

---

## Kendi fotoğraflarınız eklendiğinde

Aşağıdaki tabloyu doldurun. Kendi çektiğiniz fotoğraflar için lisans
sorunu yoktur — sadece "Kendi çekimimiz" yazmanız yeterlidir.

| Kaynak dosya | Kullanım yeri | Kaynak | Lisans |
|---|---|---|---|
| `hero-01.jpg` | Hero 1. slayt | | |
| `hero-02.jpg` | Hero 2. slayt | | |
| `hero-03.jpg` | Hero 3. slayt | | |
| `about.jpg` | Hakkımızda | | |

---

## Fotoğraf çekerken dikkat edilecekler

- **Yatay çekin.** Site yatay kırpım kullanıyor (hero 16:9, hakkımızda 2:1).
  Dikey kırpım da otomatik üretilir ama kaynağın yatay olması gerekir.
- **En az 2400 px genişlik** olsun; daha küçükse hero büyük ekranlarda
  bulanık görünür.
- **Ortada önemli bir özne olsun.** Kırpma ortadan yapılır; fotoğrafın
  kenarlarındaki detaylar kesilebilir.
- Aşırı flaş ve doğrudan güneşten kaçının; pencere kenarı veya açık hava
  gölgesi en iyi sonucu verir.
- Fotoğraflar hero'da `--hero-brightness` oranında karartılır (varsayılan
  `.38`). Fotoğrafınız zaten koyuysa `assets/css/tokens.css` içinden bu
  değeri düşürün.

## Üçüncü taraf görsel kullanırsanız

Lisansın **ticari kullanıma** izin verdiğinden emin olun. Sık kullanılanlar:

| Kaynak | Lisans | Atıf |
|---|---|---|
| Unsplash | Unsplash License | Gerekmez |
| Pexels | Pexels License | Gerekmez |
| Pixabay | Pixabay License | Gerekmez |
| Freepik (ücretsiz) | Freepik License | **Gerekir** |
| Google Görseller | — | **Kullanılamaz** |

Emin değilseniz o görseli kullanmayın.
