# Kaynak fotoğraflar

Bu klasör, sitenin kullandığı görsellerin **işlenmemiş kaynaklarını** tutar.
Buradaki dosyalar siteye doğrudan girmez; `araclar/gorsel-isle.php` bunları
kırpar, boyutlandırır ve WebP + JPEG olarak `assets/img/` içine üretir.

Bu klasör `.htaccess` ile web erişimine kapatılmıştır — kaynak dosyalar
ziyaretçilere servis edilmez.

## Beklenen dosya adları

| Dosya adı | Nerede kullanılıyor | Önerilen |
|---|---|---|
| `hero-01.jpg` | Hero 1. slayt | Yatay, en az 2400 px genişlik |
| `hero-02.jpg` | Hero 2. slayt | Yatay, en az 2400 px genişlik |
| `hero-03.jpg` | Hero 3. slayt | Yatay, en az 2400 px genişlik |
| `about.jpg` | Hakkımızda bölümü | Yatay, en az 1600 px genişlik |

Uzantı `.jpg`, `.jpeg`, `.png` veya `.webp` olabilir. Dosya adı önemli,
uzantı değil.

## İşleme

```bash
php araclar/gorsel-isle.php           # hepsini işle
php araclar/gorsel-isle.php hero_1    # yalnızca birini işle
```

Araç her görsel için şunları üretir:

- **Yatay kırpım** (16:9 hero, 2:1 hakkımızda): iki genişlikte WebP + JPEG
- **Dikey kırpım** (yalnızca hero, 9:16): iki genişlikte WebP + JPEG

Dikey kırpım, telefon dikey tutulduğunda yatay görselin kenarlarından
%70'inin kesilmesini önler. Şablon, ekran dikeyse otomatik olarak dikey
sürümü sunar.

## Yeni fotoğraf eklerken

1. Fotoğrafı bu klasöre yukarıdaki adla kopyalayın
2. `php araclar/gorsel-isle.php` çalıştırın
3. Sayfayı yenileyin

Ölçüleri, oranları veya kaliteyi değiştirmek için `inc/images.php` dosyasını
düzenleyin — şablonlar da aynı dosyayı okuduğu için tutarsızlık oluşmaz.

## Lisans

Kullandığınız her görselin kaynağını ve lisansını `../KAYNAKLAR.md` dosyasına
işleyin. Özellikle ticari kullanım için hangi lisans kapsamında olduğunu
belgelemek, ileride doğabilecek sorunları önler.
