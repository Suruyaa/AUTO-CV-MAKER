# CVForge — Pembuat CV Otomatis (Laravel + Alpine.js + DomPDF)

Aplikasi web pembuatan Curriculum Vitae (CV) otomatis berbasis **Laravel** yang siap langsung digunakan **tanpa login**, dilengkapi **Live Preview A4 real-time**, **Auto-Save di browser (`localStorage`)**, **1-klik Isi Contoh Data**, **Upload Foto Profil**, **3 Template CV profesional**, serta **Export PDF server-side (DomPDF)**.

## Fitur Utama
- **Tanpa Login & Tanpa Database**: Langsung pakai, draft tersimpan otomatis di `localStorage`.
- **3 Template Siap Pakai**:
  - **ATS Classic** — Single-column bersih, ramah sistem ATS & HRD.
  - **Modern Two-Column** — Sidebar aksen elegan + kolom pengalaman lega.
  - **Minimalist Executive** — Tipografi rapi dengan garis aksen minimalis.
- **Kustomisasi Instan**: Pilih warna aksen (6 preset + custom color picker) dan gaya font.
- **Upload Foto Profil**: Otomatis di-crop persegi dan dikompres di browser agar ringan di PDF.
- **Export PDF A4**: Server-side rendering via `barryvdh/laravel-dompdf` dengan layout A4 rapi.
- **Siap Deploy ke `cloud.uym.ac.id`**: Aset `public/build/` sudah terkompilasi, session menggunakan `cookie`, cache menggunakan `file`, dan dilengkapi `.htaccess` root.

## Menjalankan Secara Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

## Menjalankan Automated Test
```bash
php artisan test
```

## Panduan Upload ke `cloud.uym.ac.id`
Lihat panduan lengkap di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
