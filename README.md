# regen.agronex.new

**AGRONEX REGEN** — *Regenerating Land. Sustaining Life.*  
An Integrated Regenerative Agriculture Ecosystem by **AGRONEX Nusantara**.

## Highlight Fitur
- **Pendekatan Pertanian Regeneratif (`/regen`)**: 5 Fondasi Ekosistem, transisi bertahap (*Konvensional → Hybrid → Regeneratif*), kearifan lokal, dan pembeda sistem.
- **Impact Observatory & Peta Interaktif 21 Titik GPS (`/dampak`)**: Peta Leaflet OpenStreetMap + Satelit dengan 21 koordinat validasi Jawa Barat, data pilot tervalidasi (Garut & Sumedang), slider *Before–After*, dan 16 slide galeri dokumentasi foto lapangan WebP.
- **Arsip Dokumen Visual & PDF Asli**:
  - **`/haki`**: 3 Surat Pencatatan Ciptaan resmi DJKI Kementerian Hukum RI (BSrE) + thumbnail halaman pertama.
  - **`/buku`**: 3 buku PDF lengkap (146 halaman) dengan cover otomatis halaman pertama PDF.
  - **`/abstrak`**: 11 draft abstrak penelitian JTRDCS lengkap dengan pratinjau PDF.
- **Ekosistem Teknologi & Simulasi Modul (`/teknologi`, `/modul/{soilsense,water,enviro,energy}`, `/aplikasi`)**: Simulasi interaktif 4 modul AIoT, *Terra AI 3-Mode Switcher*, dan *Regenerative System Explorer*.
- **Auto Demo Lintas Halaman (`▶ Auto Demo`)**: Mode tayangan otomatis menyusuri seluruh 13 menu & halaman situs.
- **Tim, SDGs & Formulir Kolaborasi (`/tim`)**: Profil tim dengan logo resmi SDGs (7, 8, 12, 13) dan formulir kemitraan terhubung ke MySQL (`agronexregen`).

## Menjalankan Secara Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```
