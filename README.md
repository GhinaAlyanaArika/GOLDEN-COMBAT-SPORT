# Golden Combat Sports

Website sekolah beladiri Silat anak: halaman publik, pendaftaran, login, dashboard orang tua, dan panel admin.
Dibangun dengan **Laravel 12** (PHP 8.2+), database SQLite, Tailwind CSS dan Alpine.js lewat CDN.

> Aplikasi ini berjalan di server PHP. **Tidak bisa dibuka lewat GitHub Pages**, karena GitHub Pages hanya menyajikan
> file statis (HTML/CSS/JS). Lihat bagian "Menjalankan secara online" di bawah.

## Kebutuhan

- PHP 8.2 atau lebih baru (ekstensi `sqlite3`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- [Composer](https://getcomposer.org)
- Koneksi internet saat dibuka (Tailwind, Alpine, font, dan beberapa foto dimuat dari CDN)

`npm` **tidak diperlukan** untuk halaman utama.

## Cara menjalankan di komputer

```bash
# 1. Pasang dependensi
composer install

# 2. Salin pengaturan lalu buat kunci aplikasi
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate

# 3. Buat file database SQLite kosong
touch database/database.sqlite  # Windows: type nul > database\database.sqlite

# 4. Buat tabel dan isi akun contoh
php artisan migrate
php artisan db:seed --class=UserRoleSeeder

# 5. Jalankan
php artisan serve
```

Buka http://127.0.0.1:8000

`php artisan migrate --seed` saja **tidak** membuat akun admin dan orang tua, karena `DatabaseSeeder` belum memanggil
`UserRoleSeeder`. Gunakan perintah `db:seed --class=UserRoleSeeder` di atas.

## Akun contoh (hanya untuk pengembangan)

Email dan kata sandi akun contoh ada di `database/seeders/UserRoleSeeder.php`.
**Ganti kata sandinya sebelum website dibuka untuk umum**, dan jangan memakai akun `test@example.com` dari
`DatabaseSeeder` di server sungguhan.

## Menjalankan secara online

| Kebutuhan | Cara |
|---|---|
| Demo sementara untuk dosen | Jalankan `php artisan serve`, lalu bagikan lewat tunnel (misalnya `cloudflared tunnel --url http://localhost:8000`). Link aktif selama laptop menyala |
| Link permanen | Hosting yang mendukung PHP 8.2 (cPanel, VPS, Render, Railway, atau layanan lain). Arahkan folder web ke `public/` |
| Etalase tampilan saja | GitHub Pages dengan versi HTML statis (tanpa login dan database) |

Untuk produksi: set `APP_ENV=production`, `APP_DEBUG=false`, buat `APP_KEY` baru, dan pakai database yang sesuai.

## Yang tidak boleh masuk repo

`vendor/`, `node_modules/`, `.env`, `database/database.sqlite`, `storage/logs`, file `.exe`, dan file `.zip`.
Semuanya sudah diatur di `.gitignore`. Unggah **kode** lewat `git push`, bukan file zip.
