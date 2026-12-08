# Panduan Upload & Deploy ke `cloud.uym.ac.id`

Aplikasi Laravel CV Builder ini sudah dikonfigurasi agar **tanpa database** (stateless) dan aset frontend (`public/build/`) sudah terkompilasi, sehingga sangat mudah di-upload ke shared hosting / cPanel / cloud server kampus seperti `cloud.uym.ac.id`.

## Persyaratan Server
- PHP `>= 8.3` (ekstensi standar Laravel + `mbstring`, `dom`, `gd` untuk gambar di DomPDF)
- Tidak memerlukan Node.js di server (aset sudah di-build ke `public/build/`)
- Tidak memerlukan MySQL/PostgreSQL (session menggunakan `cookie`, cache menggunakan `file`)

## Langkah Upload (cPanel / File Manager / FTP / Git)

1. **Siapkan File Upload**
   - Upload seluruh folder proyek (kecuali `node_modules/` dan `.git/`) ke direktori aplikasi Anda di server.
   - Pastikan folder `vendor/` dan `public/build/` ikut ter-upload jika server tidak memiliki akses SSH untuk menjalankan Composer/NPM.

2. **Konfigurasi `.env` di Server**
   Salin `.env.example` menjadi `.env` (atau edit `.env` yang ada) lalu sesuaikan:
   ```env
   APP_NAME="CVForge - Pembuat CV Otomatis"
   APP_ENV=production
   APP_KEY=base64:...(isi dari .env lokal atau jalankan php artisan key:generate)
   APP_DEBUG=false
   APP_URL=https://cloud.uym.ac.id/nama-folder-atau-subdomain-anda

   SESSION_DRIVER=cookie
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

3. **Arahkan Document Root ke Folder `public/`**
   - **Cara Terbaik (Subdomain / Addon Domain / VirtualHost)**: Arahkan Document Root langsung ke folder `public/`.
   - **Cara Alternatif (Jika hosting memaksa root di folder utama proyek)**: File `.htaccess` di root proyek sudah disediakan untuk otomatis meneruskan semua request ke `public/` sekaligus memblokir akses langsung ke `.env` dan file sensitif lainnya.

4. **Izin Folder (Permissions)**
   Pastikan folder berikut writable (`775` atau `755` sesuai konfigurasi server):
   - `storage/` (dan seluruh subfoldernya)
   - `bootstrap/cache/`

5. **Optimasi (Opsional jika punya akses SSH)**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## Verifikasi Setelah Upload
1. Buka URL aplikasi di browser — pastikan halaman CV Builder muncul dengan styling penuh (tanpa broken CSS/JS).
2. Klik tombol **Isi Contoh Data** → pastikan Live Preview A4 langsung terisi.
3. Klik **Download PDF** → pastikan file `CV-*.pdf` berhasil terunduh dan dapat dibuka.
