-- 1. DDL: Create Database
CREATE DATABASE db_wisata;
USE db_wisata;

-- 2. DDL: Tabel Users (Primary Key & Auto Increment)
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
);

-- 3. DDL: Tabel Tempat Wisata
CREATE TABLE tempat_wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,
    nama_tempat VARCHAR(100) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1501785888041-af3ef285b470'
);

-- 4. DDL: Tabel Reviews (Foreign Key & Cascade)
CREATE TABLE reviews (
    id_review INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_wisata INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    komentar TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    CONSTRAINT fk_wisata FOREIGN KEY (id_wisata) REFERENCES tempat_wisata(id_wisata) ON DELETE CASCADE
);

-- 5. MATERI: STORED PROCEDURE
DELIMITER //
CREATE PROCEDURE TambahReview(
    IN p_id_user INT,
    IN p_id_wisata INT,
    IN p_rating INT,
    IN p_komentar TEXT
)
BEGIN
    INSERT INTO reviews (id_user, id_wisata, rating, komentar) 
    VALUES (p_id_user, p_id_wisata, p_rating, p_komentar);
END //
DELIMITER ;

-- 6. MATERI: TRIGGER (Log Aktivitas)
CREATE TABLE log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    deskripsi VARCHAR(255),
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELIMITER //
CREATE TRIGGER trg_setelah_review
AFTER INSERT ON reviews
FOR EACH ROW
BEGIN
    INSERT INTO log_aktivitas (deskripsi) 
    VALUES (CONCAT('Review baru ditambahkan oleh User ID: ', NEW.id_user));
END //
DELIMITER ;

-- 7. DML: Data Dummy
INSERT INTO users (username, password, role) VALUES 
('admin', 'admin123', 'admin'),
('user1', 'user123', 'user');

INSERT INTO tempat_wisata (nama_tempat, lokasi, deskripsi) VALUES 
('Raja Ampat', 'Papua Barat', 'Surga bawah laut di ujung timur Indonesia.'),
('Candi Borobudur', 'Magelang', 'Candi Buddha terbesar dengan arsitektur megah.');

USE db_wisata;

-- Hapus data lama agar bersih
TRUNCATE TABLE tempat_wisata;

-- Tambah Data Wisata Indonesia yang Banyak (DML)
INSERT INTO tempat_wisata (nama_tempat, lokasi, deskripsi, gambar) VALUES 
('Pulau Padar', 'Labuan Bajo, NTT', 'Bukit ikonik dengan pemandangan tiga pantai berwarna unik.', 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf'),
('Kawah Ijen', 'Banyuwangi, Jawa Timur', 'Fenomena api biru yang langka di kawah belerang terbesar.', 'https://images.unsplash.com/photo-1596395819057-e37f55a8516d'),
('Tanah Lot', 'Tabanan, Bali', 'Pura megah di atas batu karang pinggir laut saat matahari terbenam.', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4'),
('Nusa Penida', 'Klungkung, Bali', 'Tebing karang berbentuk T-Rex yang bersentuhan langsung dengan laut biru.', 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2'),
('Gunung Bromo', 'Probolinggo, Jawa Timur', 'Lautan pasir luas dengan kawah aktif yang menakjubkan.', 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272'),
('Borobudur', 'Magelang, Jawa Tengah', 'Candi Buddha terbesar dunia dengan ribuan relief sejarah.', 'https://images.unsplash.com/photo-1596402184320-417d7178b2cd');

USE db_wisata;

-- Menambahkan kolom akses transportasi
ALTER TABLE tempat_wisata 
ADD COLUMN akses_udara VARCHAR(100) DEFAULT '-',
ADD COLUMN akses_darat VARCHAR(100) DEFAULT '-',
ADD COLUMN akses_laut VARCHAR(100) DEFAULT '-';

-- Update data contoh dengan estimasi akses
UPDATE tempat_wisata SET 
akses_udara = 'Bandara Komodo (1 Jam)', 
akses_darat = 'Sewa Mobil/Motor Lokal', 
akses_laut = 'Kapal Pinisi / Speedboat'
WHERE nama_tempat = 'Pulau Padar';

UPDATE tempat_wisata SET 
akses_udara = 'Bandara Juanda (3 Jam)', 
akses_darat = 'Jeep 4x4 Offroad', 
akses_laut = '-'
WHERE nama_tempat = 'Gunung Bromo';

USE db_wisata;

-- MATERI VIEW: Memudahkan Admin melihat ulasan lengkap dengan nama user & tempat
CREATE OR REPLACE VIEW view_ulasan_lengkap AS
SELECT 
    r.id_review, 
    u.username, 
    w.nama_tempat, 
    r.rating, 
    r.komentar, 
    r.tanggal
FROM reviews r
JOIN users u ON r.id_user = u.id_user
JOIN tempat_wisata w ON r.id_wisata = w.id_wisata;

USE db_wisata;

-- Tambah User Baru sesuai permintaan
INSERT INTO users (username, password, role) VALUES 
('adiva', 'adiva123', 'user'),
('pandu', 'pandu123', 'user'),
('okta', 'okta123', 'user');