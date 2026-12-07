CREATE DATABASE IF NOT EXISTS db_bantuan_umkm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_bantuan_umkm;

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS umkm (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_usaha VARCHAR(150) NOT NULL,
  nama_pemilik VARCHAR(120) NOT NULL,
  nik VARCHAR(32) NOT NULL,
  alamat TEXT NOT NULL,
  omzet_bulanan DECIMAL(15,2) NOT NULL DEFAULT 0,
  pendapatan_bersih DECIMAL(15,2) NOT NULL DEFAULT 0,
  lama_usaha INT NOT NULL DEFAULT 0,
  jumlah_karyawan INT NOT NULL DEFAULT 0,
  modal_usaha DECIMAL(15,2) NOT NULL DEFAULT 0,
  kepemilikan_tempat ENUM('Milik sendiri','Sewa') NOT NULL,
  pernah_menerima_bantuan ENUM('Ya','Tidak') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_umkm_nama (nama_usaha),
  INDEX idx_umkm_nik (nik)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dataset (
  id INT AUTO_INCREMENT PRIMARY KEY,
  omzet_bulanan DECIMAL(15,2) NOT NULL,
  pendapatan_bersih DECIMAL(15,2) NOT NULL,
  lama_usaha INT NOT NULL,
  jumlah_karyawan INT NOT NULL,
  modal_usaha DECIMAL(15,2) NOT NULL,
  kepemilikan_tempat ENUM('Milik sendiri','Sewa') NOT NULL,
  pernah_menerima_bantuan ENUM('Ya','Tidak') NOT NULL,
  label ENUM('Layak','Tidak Layak') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hasil_prediksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  umkm_id INT NOT NULL,
  nilai_k INT NOT NULL,
  hasil ENUM('Layak','Tidak Layak') NOT NULL,
  confidence DECIMAL(5,2) NOT NULL DEFAULT 0,
  detail_json LONGTEXT NOT NULL,
  admin_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_prediksi_umkm FOREIGN KEY (umkm_id) REFERENCES umkm(id) ON DELETE CASCADE,
  CONSTRAINT fk_prediksi_admin FOREIGN KEY (admin_id) REFERENCES admin(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Dataset sintetis untuk uji fungsi aplikasi saja, bukan data penerima bantuan nyata.
INSERT INTO dataset (omzet_bulanan,pendapatan_bersih,lama_usaha,jumlah_karyawan,modal_usaha,kepemilikan_tempat,pernah_menerima_bantuan,label) VALUES
(2500000,700000,12,1,3000000,'Sewa','Tidak','Layak'),
(3200000,900000,18,1,4000000,'Sewa','Tidak','Layak'),
(4000000,1100000,24,2,5000000,'Milik sendiri','Tidak','Layak'),
(2800000,800000,10,1,2500000,'Sewa','Ya','Layak'),
(5000000,1400000,30,2,6500000,'Sewa','Tidak','Layak'),
(6000000,1800000,36,3,8000000,'Milik sendiri','Tidak','Tidak Layak'),
(9000000,3000000,48,5,15000000,'Milik sendiri','Tidak','Tidak Layak'),
(7500000,2500000,42,4,12000000,'Sewa','Ya','Tidak Layak'),
(12000000,4500000,60,7,20000000,'Milik sendiri','Tidak','Tidak Layak'),
(5500000,1600000,28,3,7000000,'Milik sendiri','Ya','Tidak Layak'),
(3500000,1000000,16,2,3500000,'Sewa','Tidak','Layak'),
(8200000,2700000,50,5,14000000,'Sewa','Tidak','Tidak Layak'),
(2200000,600000,8,1,2000000,'Sewa','Tidak','Layak'),
(4800000,1300000,32,2,6000000,'Milik sendiri','Ya','Tidak Layak'),
(3000000,850000,20,1,3200000,'Milik sendiri','Tidak','Layak'),
(10000000,3500000,54,6,18000000,'Milik sendiri','Ya','Tidak Layak');

-- Contoh calon UMKM agar menu prediksi dapat langsung diuji.
INSERT INTO umkm (nama_usaha,nama_pemilik,nik,alamat,omzet_bulanan,pendapatan_bersih,lama_usaha,jumlah_karyawan,modal_usaha,kepemilikan_tempat,pernah_menerima_bantuan) VALUES
('Warung Berkah','Siti Rahma','1272010101010001','Kecamatan Siantar Barat, Pematangsiantar',3000000,850000,14,1,3500000,'Sewa','Tidak'),
('Keripik Maju Jaya','Andi Saputra','1272010202020002','Kecamatan Siantar Martoba, Pematangsiantar',8500000,2800000,48,4,13000000,'Milik sendiri','Tidak');
