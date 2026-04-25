-- =============================================
-- DATABASE SUNBLOOD
-- Import file ini di phpMyAdmin
-- =============================================

CREATE DATABASE IF NOT EXISTS sunblood CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sunblood;

-- Tabel stok darah rumah sakit
CREATE TABLE IF NOT EXISTS rumah_sakit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    gambar VARCHAR(300),
    kontak VARCHAR(300) DEFAULT '#',
    update_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stok_darah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rs_id INT NOT NULL,
    goldar VARCHAR(5) NOT NULL,
    jumlah INT DEFAULT 0,
    FOREIGN KEY (rs_id) REFERENCES rumah_sakit(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel permintaan darurat
CREATE TABLE IF NOT EXISTS permintaan_darurat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pasien VARCHAR(200) NOT NULL,
    usia INT,
    gender VARCHAR(20),
    diagnosis TEXT,
    goldar VARCHAR(5) NOT NULL,
    jumlah INT DEFAULT 1,
    deadline DATETIME,
    status ENUM('DARURAT','NORMAL','TERENCANA') DEFAULT 'NORMAL',
    nama_rs VARCHAR(200),
    alamat TEXT,
    kontak VARCHAR(20),
    nama_kontak VARCHAR(200),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel feedback
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesan TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel admin/petugas
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- DATA AWAL
-- =============================================

-- Data rumah sakit
INSERT INTO rumah_sakit (nama, gambar, kontak, update_at) VALUES
('Rumah Sakit Umum Dr. Kariadi', '../assets/imgs/kariadi.jpg', '#', '2025-08-10 14:33:00'),
('Rumah Sakit Elizabeth', '../assets/imgs/elizabeth.jpg', '#', '2025-08-10 14:35:00'),
('Rumah Sakit Telogorejo', '../assets/imgs/telogorejo.jpg', '#', '2025-08-10 14:37:00'),
('Rumah Sakit Hermina', '../assets/imgs/hermina.jpg', '#', '2025-08-10 14:40:00');

-- Stok darah RS Kariadi (id=1)
INSERT INTO stok_darah (rs_id, goldar, jumlah) VALUES
(1,'A+',10),(1,'A-',17),(1,'B+',11),(1,'B-',5),(1,'AB+',10),(1,'AB-',3),(1,'O+',23),(1,'O-',20);

-- Stok darah RS Elizabeth (id=2)
INSERT INTO stok_darah (rs_id, goldar, jumlah) VALUES
(2,'A+',15),(2,'A-',7),(2,'B+',20),(2,'B-',6),(2,'AB+',5),(2,'AB-',1),(2,'O+',18),(2,'O-',9);

-- Stok darah RS Telogorejo (id=3)
INSERT INTO stok_darah (rs_id, goldar, jumlah) VALUES
(3,'A+',12),(3,'A-',4),(3,'B+',9),(3,'B-',2),(3,'AB+',8),(3,'AB-',0),(3,'O+',25),(3,'O-',13);

-- Stok darah RS Hermina (id=4)
INSERT INTO stok_darah (rs_id, goldar, jumlah) VALUES
(4,'A+',9),(4,'A-',5),(4,'B+',16),(4,'B-',4),(4,'AB+',7),(4,'AB-',2),(4,'O+',21),(4,'O-',14);

-- Admin default (password: admin123)
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- =============================================
-- Untuk mengubah password admin, jalankan:
-- UPDATE admin SET password = PASSWORD_HASH_BARU WHERE username = 'admin';
-- =============================================
