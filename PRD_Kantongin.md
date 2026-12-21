# Product Requirements Document (PRD)
# KANTONGIN — Personal Finance & Pocket Management

**Version:** 1.0  
**Platform:** Responsive Web Application  
**Technology:** Laravel (PHP), HTML, CSS, JavaScript, MySQL  
**Status:** Development Planning  
**Approach:** MVP First

---

## 1. Product Overview

### 1.1 Deskripsi Produk

**Kantongin** adalah aplikasi web untuk mencatat pemasukan dan pengeluaran, memisahkan dana ke dalam beberapa **pocket** (kantong keuangan), serta membaca pola dan siklus keuangan melalui dashboard analitik.

Pengguna dapat membuat pocket untuk kebutuhan sehari-hari, pendidikan, tabungan, dan dana darurat. Setiap transaksi terhubung dengan satu pocket dan diklasifikasikan berdasarkan kategori.

### 1.2 Product Vision

Membantu pengguna memahami bagaimana uang masuk, digunakan, dan tersisa dalam setiap periode, lewat pengalaman pengelolaan keuangan yang sederhana, intuitif, dan informatif.

### 1.3 Objectives

1. Mempermudah pencatatan pemasukan dan pengeluaran.
2. Mengelompokkan dana dalam pocket yang berbeda.
3. Menampilkan saldo berjalan dan arus kas berdasarkan periode.
4. Memvisualisasikan kategori dan tren pengeluaran.
5. Membantu pengguna mengevaluasi siklus keuangan bulanannya.

## 2. Target Users & Problems

**Target:** Mahasiswa, pekerja muda, freelancer, dan individu yang ingin mengelola keuangan pribadi.

| Problem | Solution |
|---|---|
| Uang berbagai kebutuhan tercampur | Pocket terpisah |
| Tidak tahu ke mana uang digunakan | Transaksi dan kategori |
| Sulit memonitor kondisi keuangan | Dashboard dan grafik |
| Sulit membandingkan antarperiode | Cash-flow analytics |
| Pencatatan manual tidak konsisten | Form transaksi sederhana |

## 3. Technology Stack

| Layer | Technology | Purpose |
|---|---|---|
| Backend | Laravel + PHP | Routing, business logic, validation, authorization |
| Template | Laravel Blade + HTML | Render tampilan |
| Styling | Tailwind CSS + CSS | Responsive design |
| Interactivity | JavaScript + Alpine.js | Modal, dropdown, filter |
| Visualization | Chart.js | Grafik keuangan |
| Database | MySQL | Data relasional |
| Tooling | Composer, npm, Vite | Dependency & asset management |
| Web Server | Apache / Nginx | Menjalankan aplikasi |

**Architecture:** Monolithic MVC. Gunakan Model + Controller + Form Request + Policy, dengan Service untuk kalkulasi saldo dan analitik.

## 4. Navigation & User Flow

Hanya **dua navigasi utama: Home dan Pocket**. Pencatatan transaksi dibuka melalui tombol **Add Transaction** di Home atau detail Pocket.

```text
KANTONGIN
├── Authentication
│   ├── Register
│   ├── Login
│   └── Logout
└── Main Application
    ├── Home
    │   ├── Financial Overview
    │   ├── Main Pocket
    │   ├── Income & Expense Summary
    │   ├── Cash Flow Chart
    │   ├── Expense Breakdown
    │   ├── Financial Insights
    │   ├── Recent Transactions
    │   └── Add Transaction
    └── Pocket
        ├── All Pockets
        ├── Create Pocket
        ├── Pocket Detail
        ├── Edit Pocket
        ├── Set Main Pocket
        ├── Pocket Transactions
        └── Archive Pocket
```

## 5. Functional Requirements

### FR-01 — Authentication (P0)

- Register dengan nama, email unik, password.
- Login dan logout.
- Password menggunakan hashing Laravel.
- Sesi dan route privat dilindungi middleware.
- Sesudah registrasi, sistem membuat **Default Pocket** dengan saldo awal Rp0 dan menetapkannya sebagai Main Pocket.
- Seluruh ID entitas utama menggunakan UUID.
- User hanya dapat mengakses data miliknya.

**Acceptance criteria:** registrasi berhasil, satu Default Pocket tersedia, dan akses lintas pengguna ditolak.

### FR-02 — Home Dashboard (P0)

| Component | Description |
|---|---|
| Total Balance | Akumulasi saldo pocket aktif |
| Total Income | Pemasukan selama periode terpilih |
| Total Expense | Pengeluaran selama periode terpilih |
| Net Cash Flow | Income − Expense selama periode |
| Main Pocket | Pocket utama yang dipilih user |
| Cash Flow Chart | Perbandingan pemasukan dan pengeluaran |
| Expense Breakdown | Distribusi expense per kategori |
| Recent Transactions | Transaksi terbaru |
| Financial Insights | Insight berbasis aturan sederhana |

**Behavior:** Default filter adalah bulan berjalan. Grafik dan metrik Income/Expense mengikuti filter periode; Total Balance tetap menunjukkan saldo berjalan (bukan saldo periode). Recent Transactions dapat dibuka untuk detail.

### FR-03 — Pocket Management (P0)

- Lihat semua pocket, buat pocket, edit metadata, pilih Main Pocket, buka detail dan riwayat transaksi, archive pocket.
- Atribut: UUID, user, name, description, color, icon, is_main, status, timestamps.
- Minimal satu pocket aktif per user; tepat satu Main Pocket aktif.
- Pocket archived tidak menerima transaksi baru.
- Pocket bertransaksi tidak dihapus secara permanen lewat UI.
- Saldo awal dibuat sebagai transaksi `initial_balance` agar dapat diaudit.
- Saldo awal tidak dihitung sebagai income untuk analitik cash flow.
- Untuk menjaga integritas, penggantian Main Pocket harus atomik (database transaction).

### FR-04 — Transactions (P0)

**Tipe internal:** `income`, `expense`, `initial_balance`.

**Field:** UUID, user_id, pocket_id, category_id (nullable khusus opening balance), type, amount, description, transaction_date, timestamps, deleted_at.

- Tambah, edit, soft-delete, cari, filter dan urutkan transaksi.
- Amount harus lebih besar dari 0 (dengan tipe DECIMAL, bukan float).
- Income menambah saldo; expense mengurangi saldo.
- Expense tidak boleh menyebabkan saldo negatif, termasuk setelah edit/delete transaksi lama.
- Kategori harus cocok dengan tipe transaksi.
- Transaction date boleh historis; saldo harus tetap konsisten pada urutan kronologis.
- **Transfer antar-pocket tidak termasuk MVP.**

### FR-05 — Categories (P0)

| Income | Expense |
|---|---|
| Salary | Food & Beverage |
| Freelance | Transportation |
| Bonus | Shopping |
| Gift | Education |
| Other Income | Bills |
| | Entertainment |
| | Health |
| | Other Expense |

**Pocket** adalah wadah uang; **category** menjelaskan sumber atau tujuan transaksi. Kategori memiliki tipe `income` atau `expense`. Kategori default disediakan melalui seeder.

### FR-06 — Financial Cycle Analytics (P1)

1. **Net Cash Flow:** `SUM(income) - SUM(expense)`.
2. **Expense Distribution:** `expense_category / total_expense * 100%` (hanya jika total expense > 0).
3. **Monthly Comparison:** bandingkan pemasukan/pengeluaran dengan bulan sebelumnya.
4. **Spending Trend:** tren harian, mingguan, dan bulanan.
5. **Rule-Based Insights:** kategori terbesar, cash flow positif/negatif, pengeluaran dibanding periode sebelumnya.

Contoh insight: *“Food & Beverage merupakan kategori pengeluaran terbesar bulan ini.”*

**Scope:** analisis historis transaksi; belum termasuk prediksi atau AI advisory.

### FR-07 — Search, Filter & History (P1)

- Filter tanggal, pocket, tipe transaksi, kategori, serta kata kunci deskripsi.
- Sorting: terbaru, terlama, nominal terbesar, nominal terkecil.
- Pagination server-side.
- Semua query wajib dibatasi kepemilikan user.

## 6. UI/UX Requirements

**Direction:** Modern fintech dashboard; clean, minimal, responsive.

**Design tokens (awal):** Emerald Green sebagai primary, background neutral, dark slate text, green untuk income, red untuk expense, font Inter atau Plus Jakarta Sans.

### Home

```text
┌─────────────┬────────────────────────────────────┐
│ KANTONGIN   │ Welcome Back!                      │
│ Home        │ [Total Balance]                    │
│ Pocket      │ [Income] [Expense]                 │
│             │ [Main Pocket]                      │
│             │ [Cash Flow Chart]                  │
│             │ [Expense Breakdown]                │
│             │ [Financial Insights]               │
│             │ Recent Transactions                │
│             │ [+ Add Transaction]                │
└─────────────┴────────────────────────────────────┘
```

### Pocket

Grid kartu pocket berisi nama, ikon, saldo, dan penanda Main Pocket. Klik kartu membuka detail dan transaksi; tombol Create Pocket membuka form.

### Add Transaction

Form: type, amount, pocket (default Main Pocket), category (mengikuti type), transaction date, description optional. Simpan → validasi → transaksi tersimpan → dashboard dan saldo diperbarui.

**UX states:** empty state, loading, validation error, success feedback, confirmation untuk penghapusan. UI mobile menggunakan layout satu kolom dan navigasi ringkas.

## 7. Data Model & Database Requirements

Semua primary key menggunakan `CHAR(36)` UUID; foreign key sebaiknya bernama sama dengan primary key terkait sesuai konvensi skema yang dipilih.

### `users`

| Column | Type | Constraint |
|---|---|---|
| id_user | CHAR(36) | PK |
| name | VARCHAR(150) | NOT NULL |
| email | VARCHAR(255) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| created_at, updated_at | TIMESTAMP | |

### `pockets`

| Column | Type | Constraint |
|---|---|---|
| id_pocket | CHAR(36) | PK |
| id_user | CHAR(36) | FK → users |
| name_pocket | VARCHAR(100) | NOT NULL |
| description | TEXT | NULL |
| color | VARCHAR(20) | NULL |
| icon | VARCHAR(50) | NULL |
| is_main | BOOLEAN | DEFAULT FALSE |
| status | VARCHAR(20) | active/archived |
| created_at, updated_at | TIMESTAMP | |

### `categories`

| Column | Type | Constraint |
|---|---|---|
| id_category | CHAR(36) | PK |
| name_category | VARCHAR(100) | NOT NULL |
| type | ENUM('income','expense') | NOT NULL |
| created_at, updated_at | TIMESTAMP | |

### `transactions`

| Column | Type | Constraint |
|---|---|---|
| id_transaction | CHAR(36) | PK |
| id_user | CHAR(36) | FK → users |
| id_pocket | CHAR(36) | FK → pockets |
| id_category | CHAR(36) | FK → categories, NULL for opening balance |
| type | ENUM('income','expense','initial_balance') | NOT NULL |
| amount | DECIMAL(18,2) | > 0 |
| description | TEXT | NULL |
| transaction_date | DATETIME | NOT NULL |
| created_at, updated_at | TIMESTAMP | |
| deleted_at | TIMESTAMP | NULL |

**Relasi:** users 1:N pockets; users 1:N transactions; pockets 1:N transactions; categories 1:N transactions.

**Saldo pocket:** `SUM(initial_balance) + SUM(income) - SUM(expense)` untuk transaksi yang tidak dihapus.

**Integritas penting:** operasi yang memodifikasi saldo wajib dilakukan atomik; pada transaksi bersamaan, lock row pocket (`SELECT ... FOR UPDATE` / Eloquent `lockForUpdate`) agar validasi saldo tidak race. Untuk menjaga aturan *tepat satu* Main Pocket per user, gunakan transaksi atomik dan constraint/strategi database yang teruji. Aturan saldo nonnegatif perlu diuji pula terhadap transaksi backdated.

## 8. Laravel Code Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── PocketController.php
│   │   ├── TransactionController.php
│   │   └── CategoryController.php
│   └── Requests/
├── Models/
│   ├── User.php
│   ├── Pocket.php
│   ├── Transaction.php
│   └── Category.php
├── Policies/
└── Services/
    ├── PocketService.php
    ├── TransactionService.php
    └── FinancialAnalyticsService.php
resources/
├── views/
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   ├── pockets/
│   ├── transactions/
│   └── components/
├── css/
└── js/
database/
├── migrations/
├── seeders/
└── factories/
routes/web.php
```

### Routes

| Method | Route | Action |
|---|---|---|
| GET | `/login` | Halaman login |
| POST | `/login` | Login |
| GET | `/register` | Halaman register |
| POST | `/register` | Register |
| POST | `/logout` | Logout |
| GET | `/dashboard` | Home |
| GET | `/pockets` | Daftar pocket |
| POST | `/pockets` | Tambah pocket |
| GET | `/pockets/{id}` | Detail pocket |
| PATCH | `/pockets/{id}` | Edit pocket |
| PATCH | `/pockets/{id}/main` | Set Main Pocket |
| PATCH | `/pockets/{id}/archive` | Archive pocket |
| GET | `/transactions` | Riwayat |
| POST | `/transactions` | Tambah transaksi |
| PATCH | `/transactions/{id}` | Edit transaksi |
| DELETE | `/transactions/{id}` | Soft-delete transaksi |
| GET | `/analytics/cash-flow` | Data grafik cash flow |
| GET | `/analytics/categories` | Data breakdown kategori |

Semua route privat menggunakan `auth` middleware dan Laravel Policies (ID pada URL tidak dianggap bukti kepemilikan).

## 9. Non-Functional Requirements

- **Security:** hashing password, CSRF, validation, policies, session security, rate limiting login.
- **Performance:** pagination, foreign-key/date index, aggregate query, hindari N+1.
- **Reliability:** foreign key constraints, atomic updates, error logging.
- **Usability:** mobile-friendly, state yang jelas, navigasi sederhana.
- **Maintainability:** migration, Form Request, service layer, unit/feature tests.
- **Performance target (uji):** p95 waktu respons server dashboard di bawah 1 detik pada dataset dan lingkungan pengujian yang didefinisikan, bukan jaminan universal.

## 10. User Stories & Acceptance Criteria

| ID | User Story | Acceptance Criteria |
|---|---|---|
| US-01 | Register | Akun dan default pocket dibuat |
| US-02 | Lihat saldo | Total saldo sesuai transaksi |
| US-03 | Buat pocket | Pocket tersimpan untuk user terkait |
| US-04 | Pilih main pocket | Tepat satu Main Pocket aktif |
| US-05 | Catat expense | Saldo berkurang sesuai nominal |
| US-06 | Catat income | Saldo bertambah sesuai nominal |
| US-07 | Lihat cash flow | Grafik sesuai periode |
| US-08 | Breakdown kategori | Total dan persentase valid |
| US-09 | Filter riwayat | Hasil sesuai filter dan user |
| US-10 | Edit transaksi | Seluruh saldo dan laporan konsisten |
| US-11 | Insight keuangan | Menampilkan temuan berbasis data |
| US-12 | Akses mobile | Fitur utama dapat digunakan di mobile |

## 11. QA & Testing

### Functional Tests

- Register/login/logout dan default pocket.
- CRUD pocket, Main Pocket, archive.
- Add/edit/delete income/expense.
- Dashboard dan saldo valid sesudah setiap perubahan.
- Filter, sorting, pagination.

### Edge Cases

- User belum memiliki transaksi.
- Nilai transaksi nol/negatif.
- Expense melebihi saldo.
- Kategori salah tipe.
- Edit/delete transaksi lampau menyebabkan saldo historis negatif.
- Main Pocket akan diarsipkan.
- Dua expense masuk bersamaan pada satu pocket.
- Akses pocket/transaksi milik user lain.
- Total expense nol (pembagian 0).
- Transaksi soft-deleted tidak dihitung.

### Automated Tests

Laravel Feature Tests untuk alur pengguna/authorization, dan Unit Tests untuk kalkulasi dan analitik. Semua skenario kritis wajib lulus sebelum rilis.

## 12. Roadmap

| Phase | Priority | Deliverables |
|---|---|---|
| 1. Foundation | P0 | Laravel setup, MySQL, migrations, auth, default pocket, layout |
| 2. Core Finance | P0 | Pocket CRUD, transactions, categories, saldo, summary |
| 3. Analytics | P1 | Cash flow, breakdown, monthly comparison, insights, filters |
| 4. Polish & Release | P1 | Responsive, UX states, tests, security review, deployment |

## 13. Out of Scope (MVP)

Transfer antar-pocket, integrasi bank/e-wallet, payment gateway, AI prediction/advisor, multi-currency, kolaborasi pocket, investment tracking, dan sinkronisasi transaksi otomatis.

## 14. Success Metrics

| Metric | Target |
|---|---|
| Default pocket creation | 100% registrasi sukses |
| Balance accuracy | 100% test cases valid |
| Dashboard consistency | 100% cocok dengan ledger transaksi |
| User data isolation | 0 akses lintas user dalam test |
| Core test suite | 100% skenario kritis lulus |
| Mobile usability | Semua fitur P0 dapat digunakan |

## 15. Definition of Done

MVP selesai jika autentikasi, pocket, transaksi, saldo, dashboard, visualisasi dasar, riwayat, isolasi data pengguna, tampilan responsive, dan pengujian fitur kritis berjalan dengan baik pada environment deployment yang ditentukan.

## 16. Future Enhancements

Budget limit per pocket, savings goals, recurring transactions, financial health score, ekspor laporan PDF/Excel, notifikasi spending, advanced financial analytics, dan AI-assisted analysis.

---

**Implementation principle:** Transaksi adalah *source of truth* untuk saldo; jangan mengandalkan kolom `current_balance` yang dapat berubah independen tanpa ledger.
