# Kantongin

Frontend halaman Home untuk aplikasi pencatatan keuangan pribadi berdasarkan `Kantongin_PRD.md`. Saat ini halaman berisi pengenalan produk, ilustrasi dashboard dengan **data contoh**, fitur utama, cara kerja, dan batasan produk. Belum ada autentikasi, database, atau pencatatan transaksi.

## Menjalankan

Butuh PHP 8 atau versi lebih baru. Dari direktori proyek:

```sh
php -S localhost:8000
```

Buka `http://localhost:8000`. Halaman memakai Bootstrap 5.3.3 dan Google Fonts dari CDN, sehingga koneksi internet diperlukan untuk gaya tersebut. CSS lokal berada di `assets/style.css`.
