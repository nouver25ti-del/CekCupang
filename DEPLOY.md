# Panduan deploy CekCupang

Panduan ini untuk memasang CekCupang di server sungguhan (VPS atau hosting yang mendukung Laravel).

## 1. Kebutuhan server
- PHP 8.4 atau lebih baru, dengan ekstensi: `mbstring`, `xml`, `curl`, `zip`, `fileinfo`, `pdo_mysql` (atau `pdo_sqlite`), `openssl`, `tokenizer`, `ctype`, `bcmath`.
- Composer 2, MySQL/MariaDB (atau SQLite untuk toko kecil), dan web server Nginx atau Apache.
- Domain dengan HTTPS (Let's Encrypt gratis).

## 2. Sebelum mengunggah (di komputer sendiri)
1. Jalankan tes: `php artisan test` (semua harus hijau).
2. Ganti foto contoh dengan foto milik sendiri: `public/images/hero-cupang.jpg` (hero toko) dan foto jenis di `public/images/jenis/`. Foto berwatermark tidak boleh dipakai.
3. Periksa teks di `config/edukasi.php` (alamat toko, nomor rekening di `resources/views/pesanan/show.blade.php`).

## 3. Pasang di server
```bash
git clone <repo-anda> cekcupang && cd cekcupang      # atau unggah berkas lewat SFTP
composer install --no-dev --optimize-autoloader
cp .env.production.example .env                       # lalu isi nilai bertanda ISI
php artisan key:generate
php artisan migrate --force
```
Arahkan **document root** web server ke folder `public/` (bukan ke folder proyek).

## 4. Buat akun owner (JANGAN jalankan db:seed)
Seeder demo berisi akun berkata sandi lemah. Di produksi seeder itu otomatis dilewati, jadi buat owner dengan:
```bash
php artisan cekcupang:akun email-anda@domain.com --nama="Nama Owner" --peran=owner
```
Perintah ini meminta kata sandi (tidak terlihat saat diketik). Admin toko berikutnya dibuat owner dari menu **Pengguna** setelah masuk di `/login`.

## 5. Izin folder
Folder berikut harus bisa ditulis oleh pengguna web server (misal `www-data`):
```bash
chown -R www-data:www-data storage bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache public/uploads
```
`public/uploads/ikan` dan `public/uploads/bukti` berisi foto ikan dan bukti transfer. Cadangkan juga folder ini.

## 6. Percepat aplikasi
```bash
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Setelah mengubah `.env`, `config/`, route, atau view di server, jalankan `php artisan optimize:clear` lalu cache ulang.

## 7. Contoh Nginx
```nginx
server {
    server_name domain-anda.com;
    root /var/www/cekcupang/public;
    index index.php;
    client_max_body_size 4M;                 # foto ikan dan bukti bayar maksimal 2 MB

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }
    location ~ /\.(?!well-known) { deny all; }   # blokir .env dan file tersembunyi
}
```

## 8. Daftar periksa keamanan
- [ ] `APP_DEBUG=false` dan `APP_ENV=production`.
- [ ] `.env` tidak ada di Git dan tidak bisa diakses dari browser.
- [ ] HTTPS aktif, `APP_URL` memakai `https://`, `SESSION_SECURE_COOKIE=true`.
- [ ] Tidak ada akun `@cekcupang.test` di database produksi.
- [ ] Pengguna database khusus (bukan root).
- [ ] Cadangan database dan `public/uploads` terjadwal (misalnya harian).
- [ ] Nomor rekening pembayaran sudah diganti dengan milik toko.

## 9. Memperbarui versi
```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
```
**Cadangkan database sebelum `migrate`.**
