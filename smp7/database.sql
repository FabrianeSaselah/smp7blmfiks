-- ===================================
-- DATABASE SMPN 7 MANADO
-- db_smp7
-- ===================================

CREATE DATABASE IF NOT EXISTS db_smp7;
USE db_smp7;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: pengumuman
CREATE TABLE IF NOT EXISTS pengumuman (
    id_pengumuman INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: pengaduan
CREATE TABLE IF NOT EXISTS pengaduan (
    id_pengaduan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    jenis_pengaduan VARCHAR(50) DEFAULT 'Umum',
    isi_pengaduan TEXT NOT NULL,
    status ENUM('Baru','Dibaca','Ditindaklanjuti') DEFAULT 'Baru',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin account
-- Username: admin | Password: admin123
INSERT INTO admin (username, password, nama_lengkap) VALUES 
('admin', 'admin123', 'Administrator');

-- Sample pengumuman
INSERT INTO pengumuman (judul, isi, tanggal) VALUES 
('Penerimaan Peserta Didik Baru (PPDB) 2025/2026', 'Dengan hormat, kami memberitahukan bahwa pendaftaran PPDB SMP Negeri 7 Manado Tahun Ajaran 2025/2026 telah dibuka. Pendaftaran dapat dilakukan secara online melalui website resmi atau langsung ke sekretariat sekolah. Kuota yang tersedia sebanyak 240 siswa untuk 8 rombongan belajar.', '2025-05-10'),
('Jadwal Ujian Tengah Semester (UTS) Genap', 'Diberitahukan kepada seluruh siswa-siswi SMP Negeri 7 Manado bahwa Ujian Tengah Semester Genap Tahun Ajaran 2024/2025 akan dilaksanakan pada tanggal 20-27 Mei 2025. Mohon mempersiapkan diri dengan baik. Jadwal lengkap dapat dilihat di papan pengumuman sekolah.', '2025-05-08'),
('Kegiatan Perkemahan Pramuka Tingkat Kota', 'SMP Negeri 7 Manado akan mengikuti kegiatan Perkemahan Pramuka Tingkat Kota Manado yang akan dilaksanakan pada tanggal 3-5 Juni 2025 di Bumi Perkemahan Tomohon. Siswa yang ingin mendaftar dapat menghubungi pembina Pramuka atau datang langsung ke ruang OSIS.', '2025-05-05');

-- Sample pengaduan
INSERT INTO pengaduan (nama, kelas, jenis_pengaduan, isi_pengaduan, status) VALUES
('Alicia Sangkoy', '8A', 'Fasilitas', 'AC di ruang kelas 8A sudah rusak selama 2 minggu dan sangat mengganggu proses belajar mengajar, mohon segera diperbaiki.', 'Ditindaklanjuti'),
('Reinhard Taroreh', '9B', 'Kebersihan', 'Toilet pria di lantai 2 sering tidak bersih dan air tidak mengalir dengan lancar. Mohon perhatiannya.', 'Dibaca'),
('Viona Wenas', '7C', 'Keamanan', 'Ada kendaraan tidak dikenal yang parkir di area sekolah setiap hari. Mohon keamanan ditingkatkan.', 'Baru');
