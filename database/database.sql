-- =====================================================
-- DATABASE APOTEK MEDIKA (MySQL / MariaDB)
-- File: database/database.sql
-- Cara pakai: phpMyAdmin -> Import -> pilih file ini -> Go
-- (File ini menghapus & membuat ulang database apotek_medika)
-- =====================================================

DROP DATABASE IF EXISTS apotek_medika;
CREATE DATABASE apotek_medika
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE apotek_medika;

-- =====================================================
-- 1. TABEL INDUK: users (akun petugas)
-- =====================================================
CREATE TABLE users (
  id_user   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama      VARCHAR(100) NOT NULL,
  username  VARCHAR(50)  NOT NULL,
  password  VARCHAR(255) NOT NULL,
  role      ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  PRIMARY KEY (id_user),
  UNIQUE KEY uk_users_username (username)
) ENGINE=InnoDB;

-- =====================================================
-- 2. TABEL INDUK: obat (master item apotek)
-- =====================================================
CREATE TABLE obat (
  id_obat     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode_obat   VARCHAR(20)  NOT NULL,
  nama_obat   VARCHAR(100) NOT NULL,
  satuan      VARCHAR(30)  NOT NULL,
  kategori    VARCHAR(50)  DEFAULT NULL,
  harga_jual  DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok        INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id_obat),
  UNIQUE KEY uk_obat_kode (kode_obat)
) ENGINE=InnoDB;

-- =====================================================
-- 3. TABEL HEADER: transaksi
--    users (1) ---> (N) transaksi
-- =====================================================
CREATE TABLE transaksi (
  id_transaksi       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tanggal_transaksi  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_user            INT UNSIGNED NOT NULL,
  total              DECIMAL(14,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (id_transaksi),
  KEY idx_transaksi_user (id_user),
  CONSTRAINT fk_transaksi_users
    FOREIGN KEY (id_user) REFERENCES users (id_user)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =====================================================
-- 4. TABEL RINCIAN: detail_transaksi
--    transaksi (1) ---> (N) detail_transaksi
--    obat      (1) ---> (N) detail_transaksi
-- =====================================================
CREATE TABLE detail_transaksi (
  id_detail     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_transaksi  INT UNSIGNED NOT NULL,
  id_obat       INT UNSIGNED NOT NULL,
  jumlah        INT UNSIGNED NOT NULL,
  subtotal      DECIMAL(14,2) NOT NULL,
  PRIMARY KEY (id_detail),
  KEY idx_detail_transaksi (id_transaksi),
  KEY idx_detail_obat (id_obat),
  CONSTRAINT fk_detail_transaksi
    FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_detail_obat
    FOREIGN KEY (id_obat) REFERENCES obat (id_obat)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =====================================================
-- DATA AWAL (DUMMY)
-- Urutan: users & obat -> transaksi -> detail_transaksi
-- Password: admin -> admin123 | siti -> petugas123
-- (disimpan sebagai hash bcrypt, dicek dengan password_verify() PHP)
-- =====================================================
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$O0g8hpF69sqAvjj0ORFhcuc0ZdDRbrFL3C7hKztiAoPKvMaooxeGS', 'admin'),
('Siti Rahayu',   'siti',  '$2y$10$U./H6TkJ0BQfDg9OiaHkMOvseEKNwPLt79bXOXz/R8TWG4DtBV6dW', 'petugas');

INSERT INTO obat (kode_obat, nama_obat, satuan, kategori, harga_jual, stok) VALUES
('OBT001', 'Paracetamol 500 mg', 'Strip', 'Analgesik',    5000.00,  98),
('OBT002', 'Amoxicillin 500 mg', 'Strip', 'Antibiotik',  12000.00,  49),
('OBT003', 'Vitamin C 500 mg',   'Botol', 'Vitamin',     25000.00,  39),
('OBT004', 'OBH Combi',          'Botol', 'Batuk',       15000.00,  28),
('OBT005', 'Antasida DOEN',      'Strip', 'Lambung',      3000.00,  80),
('OBT006', 'Ibuprofen 400 mg',   'Strip', 'Analgesik',    7500.00,  60),
('OBT007', 'Cetirizine 10 mg',   'Strip', 'Antihistamin', 9000.00,  45),
('OBT008', 'Betadine 15 ml',     'Botol', 'Antiseptik',  11000.00,   8);

-- Dua transaksi contoh (stok di atas sudah memperhitungkan transaksi ini)
INSERT INTO transaksi (tanggal_transaksi, id_user, total) VALUES
(NOW(), 1, 22000.00),
(NOW(), 2, 55000.00);

INSERT INTO detail_transaksi (id_transaksi, id_obat, jumlah, subtotal) VALUES
(1, 1, 2, 10000.00),   -- 2 x Paracetamol
(1, 2, 1, 12000.00),   -- 1 x Amoxicillin
(2, 3, 1, 25000.00),   -- 1 x Vitamin C
(2, 4, 2, 30000.00);   -- 2 x OBH Combi