# Kantongin

Laravel 13, Blade, Tailwind CSS, dan Vite berdasarkan `PRD_Kantongin.md`. Autentikasi, dashboard, pembacaan pocket, dan pengelolaan transaksi terhubung ke MySQL. Form pengelolaan pocket masih berupa pratinjau.

## Jalankan

Gunakan terminal Laragon dengan PHP 8.3+, Composer, Node.js, dan MySQL aktif. Import `database/kantongin.sql` sekali untuk membuat `db_kantongin_prd` beserta data contoh. Untuk instalasi baru:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm.cmd ci
npm.cmd run build
php artisan serve
```

Buka `http://localhost:8000`. Untuk pengembangan CSS/JS, jalankan `npm.cmd run dev` di terminal kedua. Jika memakai virtual host Laragon, arahkan document root ke folder `public`.

## Halaman

- Home: ringkasan saldo, grafik, insight, transaksi terbaru dari MySQL.
- Pocket: daftar pocket, detail, dan form pratinjau pocket baru.
- Transaksi: tambah, detail, edit, hapus secara soft delete, pencarian, filter, urutan, dan pagination server. Validasi mencegah saldo negatif pada setiap urutan tanggal transaksi.
- Kategori: daftar kategori bawaan PRD.
- Login, register, dan logout: autentikasi Laravel. Register membuat Default Pocket dengan saldo nol.

Akun contoh: `alex@example.test`, password `Kantongin123!`.

Navigasi utama hanya Home dan Pocket, sesuai PRD. Halaman lain dibuka dari tombol terkait.

- `routes/web.php`: rute halaman.
- `app/Http/Controllers/DemoController.php`: membaca data keuangan milik akun aktif.
- `app/Http/Controllers/AuthController.php`: login, register, dan logout.
- `app/Http/Controllers/TransactionController.php`: pengelolaan transaksi, validasi kategori dan saldo, serta riwayat.
- `resources/views/`: halaman Blade dan layout.
- `resources/css/app.css`: Tailwind CSS dan gaya khusus.
- `resources/js/app.js`: interaksi ringan.
