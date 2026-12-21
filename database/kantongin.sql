-- Kantongin PRD v1.0 | MySQL 8.4
-- Import sekali ke database baru. Database lama tidak dihapus.
-- Akun demo: alex@example.test / Kantongin123!
-- Akun demo kedua: demo@example.test / Kantongin123!

CREATE DATABASE db_kantongin_prd
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_kantongin_prd;

CREATE TABLE users (
    id_user CHAR(36) PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pockets (
    id_pocket CHAR(36) PRIMARY KEY,
    id_user CHAR(36) NOT NULL,
    name_pocket VARCHAR(100) NOT NULL,
    description TEXT NULL,
    color VARCHAR(20) NULL,
    icon VARCHAR(50) NULL,
    is_main BOOLEAN NOT NULL DEFAULT FALSE,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- Nilai NULL boleh berulang; hanya satu main pocket aktif per user.
    main_user CHAR(36) GENERATED ALWAYS AS (
        CASE WHEN is_main = 1 AND status = 'active' THEN id_user ELSE NULL END
    ) STORED,
    UNIQUE KEY uq_pocket_main_user (main_user),
    UNIQUE KEY uq_pocket_owner (id_user, id_pocket),
    CONSTRAINT fk_pockets_user FOREIGN KEY (id_user) REFERENCES users (id_user),
    CONSTRAINT chk_pocket_status CHECK (status IN ('active', 'archived')),
    CONSTRAINT chk_pocket_main CHECK (is_main IN (0, 1) AND (is_main = 0 OR status = 'active'))
) ENGINE=InnoDB;

CREATE TABLE categories (
    id_category CHAR(36) PRIMARY KEY,
    name_category VARCHAR(100) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_category_name_type (name_category, type)
) ENGINE=InnoDB;

CREATE TABLE transactions (
    id_transaction CHAR(36) PRIMARY KEY,
    id_user CHAR(36) NOT NULL,
    id_pocket CHAR(36) NOT NULL,
    id_category CHAR(36) NULL,
    type ENUM('income', 'expense', 'initial_balance') NOT NULL,
    amount DECIMAL(18,2) NOT NULL,
    description TEXT NULL,
    transaction_date DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_transactions_user FOREIGN KEY (id_user) REFERENCES users (id_user),
    CONSTRAINT fk_transactions_pocket_owner FOREIGN KEY (id_user, id_pocket) REFERENCES pockets (id_user, id_pocket),
    CONSTRAINT fk_transactions_category FOREIGN KEY (id_category) REFERENCES categories (id_category),
    CONSTRAINT chk_transaction_amount CHECK (amount > 0),
    CONSTRAINT chk_transaction_category CHECK (
        (type = 'initial_balance' AND id_category IS NULL)
        OR (type IN ('income', 'expense') AND id_category IS NOT NULL)
    ),
    INDEX idx_transactions_user_date (id_user, transaction_date),
    INDEX idx_transactions_pocket_date (id_pocket, transaction_date)
) ENGINE=InnoDB;

-- Saldo dihitung dari ledger. Transaksi yang dihapus tidak dihitung.
CREATE VIEW v_pocket_balances AS
SELECT
    p.id_pocket,
    p.id_user,
    p.name_pocket,
    p.is_main,
    p.status,
    COALESCE(SUM(CASE
        WHEN t.type IN ('initial_balance', 'income') THEN t.amount
        WHEN t.type = 'expense' THEN -t.amount
        ELSE 0
    END), 0) AS balance
FROM pockets p
LEFT JOIN transactions t
    ON t.id_pocket = p.id_pocket AND t.id_user = p.id_user AND t.deleted_at IS NULL
GROUP BY p.id_pocket, p.id_user, p.name_pocket, p.is_main, p.status;

START TRANSACTION;

INSERT INTO users (id_user, name, email, password) VALUES
    ('10000000-0000-4000-8000-000000000001', 'Alex Pratama', 'alex@example.test', '$2y$10$QTPimDD.E868sTchvb4/muxGWISoNRA5tdCeXzOjBotLiLySRWPXW'),
    ('10000000-0000-4000-8000-000000000002', 'Demo User', 'demo@example.test', '$2y$10$QTPimDD.E868sTchvb4/muxGWISoNRA5tdCeXzOjBotLiLySRWPXW');

INSERT INTO pockets (id_pocket, id_user, name_pocket, description, color, icon, is_main, status) VALUES
    ('20000000-0000-4000-8000-000000000001', '10000000-0000-4000-8000-000000000001', 'Kebutuhan Harian', 'Makan, transportasi, dan kebutuhan rutin.', 'mint', 'coffee', 1, 'active'),
    ('20000000-0000-4000-8000-000000000002', '10000000-0000-4000-8000-000000000001', 'Tabungan', 'Dana untuk rencana masa depan.', 'lavender', 'star', 0, 'active'),
    ('20000000-0000-4000-8000-000000000003', '10000000-0000-4000-8000-000000000001', 'Dana Darurat', 'Cadangan saat ada kebutuhan mendadak.', 'peach', 'shield', 0, 'active'),
    ('20000000-0000-4000-8000-000000000004', '10000000-0000-4000-8000-000000000002', 'Default Pocket', NULL, 'mint', 'wallet', 1, 'active');

INSERT INTO categories (id_category, name_category, type) VALUES
    ('30000000-0000-4000-8000-000000000001', 'Salary', 'income'),
    ('30000000-0000-4000-8000-000000000002', 'Freelance', 'income'),
    ('30000000-0000-4000-8000-000000000003', 'Bonus', 'income'),
    ('30000000-0000-4000-8000-000000000004', 'Gift', 'income'),
    ('30000000-0000-4000-8000-000000000005', 'Other Income', 'income'),
    ('30000000-0000-4000-8000-000000000006', 'Food & Beverage', 'expense'),
    ('30000000-0000-4000-8000-000000000007', 'Transportation', 'expense'),
    ('30000000-0000-4000-8000-000000000008', 'Shopping', 'expense'),
    ('30000000-0000-4000-8000-000000000009', 'Education', 'expense'),
    ('30000000-0000-4000-8000-000000000010', 'Bills', 'expense'),
    ('30000000-0000-4000-8000-000000000011', 'Entertainment', 'expense'),
    ('30000000-0000-4000-8000-000000000012', 'Health', 'expense'),
    ('30000000-0000-4000-8000-000000000013', 'Other Expense', 'expense');

INSERT INTO transactions (id_transaction, id_user, id_pocket, id_category, type, amount, description, transaction_date) VALUES
    ('40000000-0000-4000-8000-000000000001', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000001', NULL, 'initial_balance', 860000, 'Saldo awal kebutuhan harian', '2026-11-30 08:00:00'),
    ('40000000-0000-4000-8000-000000000002', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000002', NULL, 'initial_balance', 3400000, 'Saldo awal tabungan', '2026-11-30 08:00:00'),
    ('40000000-0000-4000-8000-000000000003', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000003', NULL, 'initial_balance', 4200000, 'Saldo awal dana darurat', '2026-11-30 08:00:00'),
    ('40000000-0000-4000-8000-000000000004', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000001', '30000000-0000-4000-8000-000000000010', 'expense', 350000, 'Tagihan internet', '2026-12-08 09:00:00'),
    ('40000000-0000-4000-8000-000000000005', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000002', '30000000-0000-4000-8000-000000000009', 'expense', 450000, 'Kursus online', '2026-12-12 09:00:00'),
    ('40000000-0000-4000-8000-000000000006', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000001', '30000000-0000-4000-8000-000000000007', 'expense', 185000, 'Transportasi', '2026-12-15 09:00:00'),
    ('40000000-0000-4000-8000-000000000007', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000002', '30000000-0000-4000-8000-000000000002', 'income', 1750000, 'Proyek desain', '2026-12-17 09:00:00'),
    ('40000000-0000-4000-8000-000000000008', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000001', '30000000-0000-4000-8000-000000000006', 'expense', 325000, 'Belanja mingguan', '2026-12-19 09:00:00'),
    ('40000000-0000-4000-8000-000000000009', '10000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000001', '30000000-0000-4000-8000-000000000001', 'income', 6500000, 'Gaji bulanan', '2026-12-20 09:00:00');

COMMIT;

-- Pemeriksaan hasil contoh:
-- Alex: saldo total 15.400.000; income Desember 8.250.000;
-- expense Desember 1.310.000; net cash flow 6.940.000.
SELECT name_pocket, balance FROM v_pocket_balances ORDER BY id_user, name_pocket;

