# deringungor

Derin Güngör — kişisel portfolyo sitesi. Düz HTML/CSS, Cloudflare Workers üzerinde yayınlanır (her push'ta otomatik).

Tüm sayfalar ana dizinde, klasör yok (yalnızca `images/`). Adresler `.html` olmadan çalışır: `cv.html` → deringungor…/cv

| Dosya | Sayfa |
|---|---|
| index.html | Ana sayfa (slayt + haberler) |
| projects.html | Proje listesi |
| project-one.html … | Tek proje sayfaları |
| research.html | Araştırma listesi |
| flow-and-form.html | Tek araştırma sayfası |
| cv.html | CV |
| 404.html | Bulunamadı sayfası |
| style.css | Tasarım |
| site.js | Saatler + slayt |
| images/ | Görseller: `images/<proje>-cover.jpg`, `images/<proje>-01.jpg` |

## Yeni proje
1. `project-one.html`'i kopyala, adını değiştir (ör. `zero-house.html` → adres `/zero-house`).
2. Başlığı, alt bilgiyi, metni düzenle; görselleri `images/zero-house-cover.jpg` olarak yükle ve `<!-- <img ...> -->` satırlarının yorum işaretlerini kaldır.
3. `projects.html`'e kart, istersen `index.html`'e slayt ekle (slayt sayısını güncelle).

## Haber
`index.html` içindeki `<section class="haberler">` listesinin en üstüne yeni `<li>` ekle.
