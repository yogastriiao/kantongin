# Product Requirements Document

## Kantongin

**Web pencatatan arus kas dan pengelolaan kantong keuangan pribadi**

| Dokumen | Status | Versi | Tanggal |
|---|---|---:|---|
| Product Requirements Document | Draft siap untuk kickoff | 1.0 | 23 November 2026 |

Dokumen ini menjabarkan produk minimum Kantongin agar tim bisa mulai menyusun ERD, membuat database MySQL, membangun aplikasi PHP Native, dan menyiapkan demo web server Ubuntu. Fokusnya adalah pencatatan manual yang sederhana, saldo yang konsisten, dan bukti implementasi yang bisa ditunjukkan untuk mata kuliah Basis Data, Web Programming, dan Sistem Operasi.

## Ringkasan keputusan produk

| Aspek | Keputusan awal |
|---|---|
| Masalah | Catatan pemasukan dan pengeluaran yang tersebar membuat pengguna sulit melihat saldo per tujuan keuangan. |
| Solusi | Aplikasi web untuk mencatat transaksi manual, mengelompokkan uang ke dalam kantong, dan melihat ringkasan saldo. |
| Target pengguna | Individu yang ingin memisahkan uang berdasarkan tujuan dan memantau arus kas secara sederhana. |
| Platform | Web responsif, diakses melalui browser desktop atau ponsel. |
| Stack yang dituju | PHP Native, MySQL, HTML/CSS/JavaScript; Apache pada Ubuntu Server untuk demo Sistem Operasi. |
| Batas MVP | Tidak terhubung ke bank/e-wallet dan tidak memindahkan uang sungguhan. Kantongin hanya mencatat data yang dimasukkan pengguna. |

> Istilah **keputusan awal** menandai rekomendasi yang dipakai agar tim dapat mulai bekerja. Tim masih dapat mengubahnya sebelum desain database dibekukan.

## 1. Latar belakang dan masalah

Pengguna sering mencatat uang masuk dan keluar di tempat yang berbeda, atau hanya melihat jumlah uang tanpa memisahkan tujuan penggunaannya. Akibatnya, pengguna sulit menjawab pertanyaan praktis: berapa saldo saat ini, uang mana yang disiapkan untuk kebutuhan tertentu, dan ke mana pengeluaran terbesar terjadi.

Kantongin menggabungkan pencatatan transaksi dan pengelompokan dana dalam satu aplikasi sederhana. Pengguna membuat kantong seperti Kebutuhan Harian, Tabungan, atau Dana Darurat, lalu mencatat pemasukan, pengeluaran, dan perpindahan dana antarkantong. Sistem menghitung saldo berdasarkan catatan transaksi agar angka saldo dapat ditelusuri.

## 2. Tujuan, indikator, dan bukan tujuan

### Tujuan MVP

- Pengguna dapat membuat akun dan hanya melihat data miliknya sendiri.
- Pengguna dapat mengelola kantong dan melihat saldo setiap kantong serta total saldo.
- Pengguna dapat mencatat, mengubah, menghapus, dan menelusuri pemasukan dan pengeluaran.
- Pengguna dapat memindahkan saldo antar-kantong tanpa mengubah total saldo keseluruhan.
- Tim dapat mendemonstrasikan skema relasional, validasi, query/view saldo, serta aplikasi yang diakses melalui web server Ubuntu.

### Indikator keberhasilan awal

| Indikator | Target penerimaan MVP |
|---|---|
| Pencatatan transaksi | Satu transaksi valid tersimpan dan tampil pada riwayat setelah form dikirim. |
| Konsistensi saldo | Saldo di dashboard sama dengan hasil perhitungan ledger pada data uji yang sama. |
| Pemisahan akun | Pengguna tidak dapat membaca atau mengubah data pengguna lain melalui URL/form. |
| Demo lintas mata kuliah | Aplikasi berjalan pada lingkungan lokal dan dapat diakses dari client melalui jaringan lab/demo. |
| Kelengkapan data uji | Database demo berisi minimal 5 record relevan sesuai instruksi tugas Basis Data. |

*Target ini adalah kriteria penerimaan project, bukan klaim capaian bisnis atau target penggunaan nyata.*

### Bukan tujuan MVP

- Integrasi otomatis dengan rekening bank, kartu, atau e-wallet.
- Pembayaran, transfer uang sungguhan, pinjaman, investasi, atau rekomendasi finansial.
- Kolaborasi keluarga, shared wallet, multi-role admin, notifikasi push, dan aplikasi mobile native.
- Pelacakan stok/barang atau fitur kasir.

## 3. Pengguna dan kebutuhan

| Pengguna | Kebutuhan utama | Hasil yang diharapkan |
|---|---|---|
| Pemilik akun | Mencatat uang masuk/keluar dengan cepat. | Riwayat transaksi tersusun dan saldo terbarui. |
| Pemilik akun | Memisahkan uang berdasarkan tujuan. | Setiap kantong menunjukkan saldo yang dapat ditelusuri. |
| Pemilik akun | Meninjau kondisi keuangan. | Ringkasan saldo dan transaksi terbaru tersedia di dashboard. |
| Tim project/dosen | Melihat bukti desain dan implementasi. | ERD, relasi, validasi, query, dan demo dapat dijelaskan. |

## 4. Ruang lingkup dan prioritas

| ID | Fitur | Prioritas | Batasan MVP |
|---|---|---|---|
| F-01 | Registrasi, login, logout | Must | Satu akun memiliki ruang data pribadi. |
| F-02 | Dashboard saldo | Must | Total saldo, saldo per kantong, dan transaksi terbaru. |
| F-03 | Kelola kantong | Must | Tambah, ubah, arsip/nonaktifkan; tidak menghapus kantong yang masih punya transaksi. |
| F-04 | Kelola kategori | Must | Kategori pemasukan/pengeluaran; kategori dapat dipakai ulang. |
| F-05 | Catat pemasukan | Must | Nominal, tanggal, kantong tujuan, kategori, catatan opsional. |
| F-06 | Catat pengeluaran | Must | Nominal, tanggal, kantong sumber, kategori, catatan opsional. |
| F-07 | Riwayat dan filter | Must | Filter tipe, kantong, kategori, dan rentang tanggal; urut terbaru lebih dulu. |
| F-08 | Edit/hapus transaksi | Must | Saldo dihitung ulang dari transaksi yang masih aktif. |
| F-09 | Transfer antar-kantong | Should | Pencatatan internal; pasangan asal/tujuan wajib; total saldo tidak berubah. |
| F-10 | Ringkasan per periode | Should | Jumlah pemasukan dan pengeluaran per bulan. |
| F-11 | Ekspor CSV | Could | Bisa ditambahkan setelah alur inti stabil. |

Prioritas **Must** harus selesai sebelum demo MVP. Fitur **Should** diselesaikan bila waktu memungkinkan. Fitur **Could** tidak boleh menghambat alur inti.

## 5. Persyaratan fungsional

- **FR-01 Registrasi:** Sistem menerima nama, email unik, dan kata sandi yang memenuhi validasi. Kata sandi disimpan sebagai hash, tidak sebagai teks biasa.
- **FR-02 Autentikasi:** Pengguna dapat login/logout. Halaman privat mengharuskan sesi login dan sesi dihancurkan saat logout.
- **FR-03 Isolasi data:** Semua query data bisnis dibatasi berdasarkan `user_id` dari sesi login. Sistem tidak mempercayai `user_id` dari input browser.
- **FR-04 Kelola kantong:** Pengguna dapat membuat kantong dengan nama, deskripsi opsional, target opsional, saldo awal, dan status aktif. Nama kantong wajib diisi.
- **FR-05 Kelola kategori:** Pengguna dapat membuat kategori dan menentukan jenisnya: pemasukan atau pengeluaran. Kategori yang sudah digunakan tidak dihapus permanen.
- **FR-06 Catat transaksi:** Transaksi wajib memiliki jenis, nominal positif, tanggal, dan kantong. Kategori dipilih sesuai jenis transaksi. Catatan bersifat opsional.
- **FR-07 Validasi pengeluaran:** Pengeluaran dan transfer tidak boleh menghasilkan saldo kantong negatif pada MVP. Jika saldo tidak cukup, sistem menolak penyimpanan dan memberi pesan yang jelas.
- **FR-08 Transfer:** Transfer mencatat kantong asal, kantong tujuan, nominal, tanggal, dan keterangan opsional. Asal dan tujuan harus berbeda dan keduanya milik pengguna yang login.
- **FR-09 Riwayat:** Pengguna dapat membuka detail, mengedit, dan menghapus transaksi miliknya. Perubahan transaksi memperbarui semua ringkasan saldo terkait.
- **FR-10 Dashboard:** Dashboard menampilkan total saldo, saldo per kantong, jumlah pemasukan/pengeluaran periode berjalan, dan transaksi terbaru.
- **FR-11 Pencarian/filter:** Riwayat dapat disaring berdasarkan tanggal, jenis, kategori, dan kantong. Filter yang aktif ditampilkan agar hasil dapat dipahami.
- **FR-12 Umpan balik:** Aksi berhasil/gagal memberi pesan status. Form mempertahankan input yang aman ketika validasi gagal.

## 6. Alur pengguna utama

### A. Mencatat pengeluaran

1. Pengguna login dan membuka dashboard.
2. Pengguna memilih **Tambah Transaksi** lalu memilih **Pengeluaran**.
3. Pengguna mengisi nominal, tanggal, kantong sumber, kategori, dan catatan opsional.
4. Sistem memvalidasi nominal, kepemilikan kantong, kategori, dan kecukupan saldo.
5. Jika valid, sistem menyimpan transaksi dan menampilkan saldo terbaru serta konfirmasi.

### B. Membuat kantong

1. Pengguna membuka menu Kantong dan memilih **Tambah Kantong**.
2. Pengguna mengisi nama dan saldo awal; target dan deskripsi bersifat opsional.
3. Sistem menyimpan kantong milik akun tersebut dan memperbarui total saldo.

### C. Transfer antarkantong

1. Pengguna memilih Transfer dan menentukan kantong asal serta tujuan.
2. Pengguna mengisi nominal dan tanggal.
3. Sistem memvalidasi saldo asal, kepemilikan kedua kantong, dan bahwa kantong tidak sama.
4. Sistem mencatat transfer secara atomik; saldo asal turun dan saldo tujuan naik sebesar nominal yang sama.

## 7. Aturan bisnis dan perhitungan

| Kode | Aturan |
|---|---|
| BR-01 | Mata uang MVP adalah Rupiah (IDR); nominal disimpan sebagai bilangan bulat dalam satuan rupiah, tanpa pecahan sen. |
| BR-02 | Saldo kantong = saldo awal + total pemasukan - total pengeluaran + transfer masuk - transfer keluar. |
| BR-03 | Total saldo pengguna = jumlah saldo seluruh kantong aktif dan nonaktif milik pengguna. Kantong yang diarsipkan tetap masuk total. |
| BR-04 | Transfer hanya mengubah distribusi antar-kantong, bukan total saldo pengguna. |
| BR-05 | Tanggal transaksi memakai zona waktu Asia/Jakarta untuk tampilan; penyimpanan tanggal mengikuti tipe `DATE`/`DATETIME` yang disepakati di desain teknis. |
| BR-06 | Setiap transaksi dan kantong harus terikat ke satu pemilik akun. |
| BR-07 | Penghapusan kantong yang telah dipakai transaksi ditolak; kantong dapat diarsipkan agar riwayat tetap valid. |
| BR-08 | Perubahan transaksi dan saldo harus konsisten: simpan transaksi/transfer dalam database transaction agar tidak ada catatan setengah jadi. |

Saldo direkomendasikan dihitung dari ledger transaksi melalui query/view, bukan disunting langsung oleh pengguna. Jika implementasi menyimpan saldo ringkasan untuk performa, nilainya harus tetap dapat direkonsiliasi dari ledger.

## 8. Rancangan data tingkat produk

Skema berikut adalah rancangan konseptual untuk diturunkan menjadi ERD dan LRS. Nama tabel/kolom final dapat disesuaikan dengan rancangan tugas Basis Data, tetapi relasi dan aturan kepemilikan harus dipertahankan.

| Entitas | Atribut inti yang disarankan | Relasi/keterangan |
|---|---|---|
| `users` | `id_user`, `name_user`, `email`, `password_hash`, `created_at` | Satu user memiliki banyak kantong, kategori, dan transaksi. |
| `pockets` | `id_pocket`, `id_user`, `name_pocket`, `initial_balance`, `target_amount`, `status`, `created_at` | Kantong milik satu user; saldo berjalan berasal dari saldo awal dan ledger. |
| `categories` | `id_category`, `id_user`, `name_category`, `type`, `status` | Kategori milik user; `type` membatasi kategori pemasukan/pengeluaran. |
| `transactions` | `id_transaction`, `id_user`, `id_pocket`, `id_category`, `type`, `amount`, `transaction_date`, `note` | Ledger untuk pemasukan dan pengeluaran. `amount` harus positif. |
| `transfers` (opsional sebagai tabel terpisah) | `id_transfer`, `id_user`, `source_pocket_id`, `destination_pocket_id`, `amount`, `transfer_date`, `note` | Mewakili transfer satu kali; sumber dan tujuan tervalidasi. Alternatifnya transfer menjadi tipe di `transactions` dengan `transfer_group_id`. |
| `v_pocket_balances` | `id_user`, `id_pocket`, `name_pocket`, `status`, `balance` | View agregasi saldo per kantong; tidak menerima `INSERT`/`UPDATE` langsung. |

Relasi inti: `users` 1:N `pockets`; `users` 1:N `categories`; `users` 1:N `transactions`; `pockets` 1:N `transactions`; `categories` 1:N `transactions`; `transfers` mengacu ke dua baris `pockets`. Foreign key dan pemeriksaan kepemilikan mencegah referensi lintas pengguna.

## 9. Halaman dan kebutuhan antarmuka

| Halaman | Komponen minimum |
|---|---|
| Login/Registrasi | Form ringkas, validasi inline, pesan kesalahan, tautan berpindah halaman. |
| Dashboard | Saldo total, kartu saldo kantong, ringkasan pemasukan/pengeluaran bulan ini, transaksi terbaru, tombol aksi cepat. |
| Kantong | Daftar kantong, saldo, status, tambah/edit/arsip, konfirmasi aksi. |
| Transaksi | Daftar dengan tanggal, tipe, kategori, kantong, nominal; filter dan aksi tambah/edit/hapus. |
| Form transaksi | Pilihan jenis, nominal, tanggal, kantong, kategori yang sesuai jenis, catatan, ringkasan sebelum simpan. |
| Transfer | Kantong asal/tujuan, nominal, tanggal, keterangan, validasi saldo dan tujuan berbeda. |

Prinsip UI: mobile-friendly, label form jelas, angka Rupiah mudah dipindai, status transaksi dibedakan dengan teks dan warna, serta aksi hapus memerlukan konfirmasi.

## 10. Persyaratan kualitas dan keamanan

| Area | Kriteria MVP |
|---|---|
| Keamanan | Gunakan `password_hash`/`password_verify`; prepared statements (PDO/MySQLi); escape output HTML; validasi server-side; token CSRF pada form yang mengubah data; sesi aman. |
| Privasi | Pengguna hanya mengakses data miliknya. Tidak menampilkan informasi akun lain melalui query, error, atau URL. |
| Integritas | Foreign key, unique email, nominal positif, transaksi database untuk operasi transfer dan perubahan terkait. |
| Kegunaan | Navigasi konsisten, responsif pada lebar ponsel dan desktop, validasi menjelaskan cara memperbaiki input. |
| Kinerja | Halaman daftar memakai filter/paginasi saat data banyak; indeks disiapkan untuk `user_id`, tanggal, dan foreign key. |
| Kompatibilitas | Berjalan di browser modern dan PHP/MySQL yang tersedia di lab. Versi final dicatat pada dokumentasi deployment. |
| Ketersediaan demo | Ada data contoh yang dapat di-reset dan langkah menjalankan aplikasi yang terdokumentasi. |

## 11. Batasan teknis dan deployment

- Backend menggunakan PHP Native dengan pemisahan sederhana antara konfigurasi, koneksi database, proses bisnis, dan template tampilan.
- Database menggunakan MySQL atau MariaDB. Tim menetapkan satu versi yang sama untuk pengembangan dan server demo.
- Frontend menggunakan HTML, CSS, dan JavaScript dasar. Framework CSS boleh dipakai untuk mempercepat tampilan jika tidak menambah kompleksitas setup.
- Rahasia konfigurasi database disimpan di luar file publik dan tidak dimasukkan ke repository.
- Untuk tugas Sistem Operasi, aplikasi dipasang pada Ubuntu Server dengan Apache dan PHP; client membuka aplikasi melalui browser di jaringan praktikum.
- Dokumentasi deployment mencakup konfigurasi host/IP, virtual host atau document root, permission, database, dan langkah verifikasi akses dari client.

## 12. Acceptance criteria MVP

- [ ] Pengguna dapat mendaftar, login, dan logout tanpa melihat data akun lain.
- [ ] Pengguna dapat membuat minimal dua kantong dan melihat saldo masing-masing.
- [ ] Transaksi pemasukan meningkatkan saldo kantong dan total saldo sesuai nominal.
- [ ] Transaksi pengeluaran mengurangi saldo; transaksi ditolak bila saldo tidak mencukupi.
- [ ] Transfer menurunkan saldo asal dan menaikkan saldo tujuan dengan nominal sama; total saldo tidak berubah.
- [ ] Riwayat menampilkan transaksi terbaru dan filter tanggal/jenis/kantong bekerja.
- [ ] Edit atau hapus transaksi memperbarui saldo yang ditampilkan.
- [ ] Kantong yang memiliki riwayat transaksi tidak dapat dihapus permanen, tetapi dapat diarsipkan.
- [ ] Semua mutasi penting tervalidasi di server dan menggunakan query parameterized.
- [ ] Aplikasi dapat dijalankan lokal dan diakses dari client browser pada demo Ubuntu Server.

## 13. Risiko dan mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Saldo tidak cocok dengan transaksi | Kepercayaan pada aplikasi turun dan demo gagal. | Jadikan transaksi sebagai sumber saldo; uji skenario pemasukan, pengeluaran, edit, hapus, dan transfer. |
| Scope melebar ke banyak fitur | Fitur inti tidak selesai tepat waktu. | Bekukan Must; pindahkan fitur ekstra ke backlog setelah alur inti stabil. |
| Akses silang data pengguna | Data pribadi terlihat akun lain. | Filter semua query dari sesi, cek kepemilikan di server, dan uji ID yang diganti di URL. |
| Beda konfigurasi lokal dan server | Aplikasi berjalan di laptop tetapi gagal di Ubuntu. | Catat versi/runtime, gunakan konfigurasi terpisah, dan lakukan deployment lebih awal. |
| Transfer tersimpan sebagian | Saldo sumber dan tujuan tidak konsisten. | Gunakan transaksi database dan rollback jika salah satu operasi gagal. |

## 14. Rencana kerja untuk mulai

| Tahap | Output | Definition of Done |
|---|---|---|
| 1. Bekukan kebutuhan | Daftar keputusan dan scope MVP | Tim menyetujui fitur Must, aturan saldo, dan tabel inti. |
| 2. Data design | ERD, LRS, kamus data, constraint | Relasi, PK/FK, tipe transaksi, dan cara hitung saldo ditinjau sebelum SQL dibuat. |
| 3. Fondasi aplikasi | Koneksi DB, layout, autentikasi | Login/logout bekerja; route/halaman privat terlindungi. |
| 4. Fitur kantong dan ledger | CRUD kantong, kategori, transaksi, transfer | Saldo konsisten pada acceptance criteria. |
| 5. Dashboard dan riwayat | Ringkasan, filter, edit/hapus | Pengguna dapat meninjau dan memperbaiki pencatatan. |
| 6. Deployment dan dokumentasi | Ubuntu Server, screenshot, panduan demo | Client lab membuka aplikasi dan tim dapat menjelaskan alur ujung ke ujung. |

## 15. Keputusan yang perlu dikunci tim

| Keputusan | Rekomendasi untuk MVP |
|---|---|
| Apakah transfer antar-kantong masuk MVP? | Ya; sederhana, memperjelas konsep kantong, dan menjadi uji integritas saldo. |
| Apakah saldo boleh negatif? | Tidak pada MVP; tolak pengeluaran/transfer yang melebihi saldo. |
| Apakah saldo dihitung langsung atau disimpan? | Hitung dari saldo awal dan ledger lewat view/query. Tambahkan cache hanya bila ada kebutuhan nyata. |
| Apakah kategori bawaan disediakan? | Ya, seed kategori contoh saat akun/demo disiapkan; pengguna dapat menambah kategori sendiri. |
| Apakah akun dapat berbagi kantong? | Tidak pada MVP; setiap kantong punya satu pemilik. |
| Apa mata uangnya? | IDR saja pada MVP. |

Jika tim menyetujui rekomendasi di atas, langkah teknis pertama adalah menggambar ERD dan menyepakati kolom/constraint sebelum membuat tabel dan halaman CRUD.
