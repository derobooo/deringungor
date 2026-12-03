# deringungor

Derin Güngör — kişisel portfolyo sitesi. Düz HTML/CSS, Cloudflare Workers üzerinde yayınlanır (her push'ta otomatik).

## Yapı

```
public/
  index.html                 ana sayfa (slayt + haberler)
  projects/index.html        proje listesi
  projects/<proje>/index.html  tek proje sayfası
  research/index.html        araştırma listesi
  research/<yazi>/index.html   tek araştırma sayfası
  cv/index.html              CV
  404.html                   bulunamadı sayfası
  style.css                  tüm tasarım
  js/site.js                 saatler + slayt
  images/                    görseller (images/<proje>/cover.jpg)
wrangler.jsonc               Cloudflare ayarı (public/ klasörünü yayınlar)
```

## Yeni proje eklemek

1. `public/projects/project-one/` klasörünü kopyala, adını değiştir (ör. `zero-house`).
2. İçindeki `index.html`'de başlığı, alt bilgiyi ve metni düzenle.
3. Görselleri `public/images/zero-house/` içine koy, `<!-- <img ...> -->` satırlarının yorum işaretini kaldır.
4. `public/projects/index.html`'e bir kart, istersen `public/index.html`'e bir slayt ekle (slayt sayısını da güncelle).

## Haber eklemek

`public/index.html` içindeki `<section class="haberler">` listesine en üste yeni bir `<li>` ekle.
