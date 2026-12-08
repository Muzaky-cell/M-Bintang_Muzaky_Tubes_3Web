CREATE DATABASE IF NOT EXISTS db_cimong_store;
USE db_cimong_store;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Password default: 12345 (di-hash dengan PHP password_hash BCRYPT)
INSERT INTO users (username, password, nama_lengkap) VALUES
('admin', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQ1jQ6n6a9p6M1v0xW8a4j8K1p/a0e', 'Admin Cimong')
ON DUPLICATE KEY UPDATE username = username;

CREATE TABLE IF NOT EXISTS akun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO akun (judul, gambar, deskripsi) VALUES
('Gusion (KOF)', 'image/gskof.jpg', 'Ex Immo 120 bintang, Skin 500+ (Gusion KOF, Beatrix Prime, Yu-Zhong Prime, Claude Prime, Granger Prime dll)'),
('Xavier (Gojo)', 'image/gojo.jpg', 'Ex Immo 109 bintang, Skin 300+ (Xavier Gojo, Epic Limit Shop, Collector 3, dll)'),
('Julian (Megumi)', 'image/megumi.jpg', 'Ex Immo 500 bintang, Skin 800+ (Gusion Legend, Fanny Aspirant, CC 7 Collector Sultan, dll)');
