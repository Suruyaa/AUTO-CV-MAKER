# Desain Aplikasi Laravel CV Builder Otomatis

Tanggal: 2026-12-08  
Workspace: `d:\Web Gacor`  
Target Deploy: `cloud.uym.ac.id`

## 1. Tujuan & Ruang Lingkup
Membangun aplikasi web berbasis Laravel untuk pembuatan Curriculum Vitae (CV) secara otomatis, cepat, dan tanpa perlu registrasi/login. Pengguna dapat langsung mengisi data, melihat pratinjau kertas A4 secara real-time, mengganti template/warna/font secara instan, menyimpan draft otomatis di browser (`localStorage`), mengisi contoh data 1-klik, mengunggah foto profil, serta mengunduh hasil akhir dalam bentuk PDF A4 yang rapi melalui server-side rendering (`barryvdh/laravel-dompdf`).

## 2. Arsitektur & Alur Data
- **Frontend**: Laravel Blade modular + Tailwind CSS v4 (Vite) + Alpine.js.
  - Tidak memerlukan koneksi database untuk penggunaan sehari-hari (stateless).
  - Session menggunakan driver `cookie` dan cache menggunakan `file` agar langsung siap jalan di shared/cloud hosting seperti `cloud.uym.ac.id` tanpa perlu konfigurasi DB.
- **Auto-Save**: State CV disimpan otomatis ke `localStorage` dengan key `cv_builder_state_v1`.
- **Upload Foto**: Gambar diproses di browser menggunakan HTML5 Canvas (auto-resize maksimal 400x400px, kompresi JPEG) menjadi Data URL base64 agar ringan di `localStorage` dan cepat saat dikirim ke server untuk PDF.
- **Export PDF**:
  - Endpoint `POST /cv/export-pdf` menerima payload JSON/form data CV.
  - Divalidasi oleh `App\Http\Requests\ExportCvRequest`.
  - Diproses dan dinormalisasi oleh `App\Services\CvPdfService`.
  - Dirender menggunakan `Barryvdh\DomPDF\Facade\Pdf` dengan view `pdf.templates.{template}` ukuran kertas A4 portrait.

## 3. Struktur File Modular
```text
app/
├── Http/
│   ├── Controllers/CvController.php
│   └── Requests/ExportCvRequest.php
└── Services/
    ├── CvPdfService.php
    └── CvSampleDataService.php
resources/
├── views/
│   ├── layouts/app.blade.php
│   ├── cv/
│   │   ├── builder.blade.php
│   │   ├── partials/
│   │   │   ├── navbar.blade.php
│   │   │   ├── editor-tabs.blade.php
│   │   │   ├── preview-pane.blade.php
│   │   │   └── tabs/
│   │   │       ├── personal.blade.php
│   │   │       ├── experience.blade.php
│   │   │       ├── education.blade.php
│   │   │       ├── skills.blade.php
│   │   │       ├── extras.blade.php
│   │   │       └── design.blade.php
│   │   └── templates/
│   │       ├── ats-classic.blade.php
│   │       ├── modern-two-column.blade.php
│   │       └── minimalist-executive.blade.php
│   └── pdf/
│       └── templates/
│           ├── ats-classic.blade.php
│           ├── modern-two-column.blade.php
│           └── minimalist-executive.blade.php
├── js/
│   ├── app.js
│   └── cv/
│       ├── store.js
│       ├── image-helper.js
│       └── pdf-export.js
└── css/
    └── app.css
```

## 4. Tiga Template CV
1. `ats-classic`: Single-column, bersih, ramah ATS/HRD, garis pemisah tegas.
2. `modern-two-column`: Dua kolom dengan sidebar kiri berwarna aksen untuk profil, kontak, keahlian, dan bahasa; kolom kanan untuk ringkasan, pengalaman, pendidikan, dan proyek.
3. `minimalist-executive`: Gaya eksekutif minimalis dengan header elegan, garis aksen halus, dan tipografi lega.

## 5. Pengujian
Feature test (`tests/Feature/CvBuilderTest.php`) memverifikasi:
- Halaman utama `GET /` merespons `200 OK`.
- Endpoint sample data `GET /cv/sample` mengembalikan JSON valid.
- Endpoint `POST /cv/export-pdf` menolak template tidak valid (`422`).
- Endpoint `POST /cv/export-pdf` berhasil menghasilkan PDF valid (`application/pdf`, diawali `%PDF`) untuk ketiga template (`ats-classic`, `modern-two-column`, `minimalist-executive`).
