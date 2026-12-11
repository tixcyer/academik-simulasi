CREATE DATABASE IF NOT EXISTS siakad_ucdn_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE siakad_ucdn_demo;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS demo_khs_transkrip;
DROP TABLE IF EXISTS demo_tugas;
DROP TABLE IF EXISTS demo_krs_detail;
DROP TABLE IF EXISTS demo_krs;
DROP TABLE IF EXISTS demo_kelas;
DROP TABLE IF EXISTS demo_mata_kuliah;
DROP TABLE IF EXISTS demo_calon_mahasiswa;
DROP TABLE IF EXISTS demo_mahasiswa;
DROP TABLE IF EXISTS demo_dosen;
DROP TABLE IF EXISTS demo_users;
DROP TABLE IF EXISTS demo_tahun_akademik;
DROP TABLE IF EXISTS demo_prodi;
DROP TABLE IF EXISTS demo_fakultas;
DROP TABLE IF EXISTS demo_institusi;
SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE demo_institusi (
    id VARCHAR(20) PRIMARY KEY,
    kode_pt VARCHAR(20) NOT NULL,
    nama_universitas VARCHAR(150) NOT NULL,
    singkatan VARCHAR(30) NOT NULL,
    akreditasi VARCHAR(50) NOT NULL,
    tahun_berdiri INT NOT NULL,
    alamat TEXT NOT NULL,
    email_resmi VARCHAR(100) NOT NULL,
    telepon VARCHAR(30) NOT NULL,
    website_demo VARCHAR(120) NOT NULL
);
INSERT INTO demo_institusi VALUES (
    'INST-01', '990001',
    'Universitas Cakrawala Digital Nusantara (UCDN)',
    'UCDN',
    'Unggul (BAN-PT)',
    2010,
    'Jl. Cakrawala Pendidikan No. 88, Kawasan EduTech Mandiri, Kota Nusantara 10000',
    'info@ucdn.ac.id',
    '(021) 555-0199',
    'http://localhost/academic'
);
CREATE TABLE demo_fakultas (
    id VARCHAR(20) PRIMARY KEY,
    kode_fakultas VARCHAR(20) UNIQUE NOT NULL,
    nama_fakultas VARCHAR(150) NOT NULL,
    dekan_demo VARCHAR(150) NOT NULL
);
CREATE TABLE demo_prodi (
    id VARCHAR(20) PRIMARY KEY,
    fakultas_id VARCHAR(20) NOT NULL,
    kode_prodi VARCHAR(20) UNIQUE NOT NULL,
    kode_nim VARCHAR(10) UNIQUE NOT NULL,
    nama_prodi VARCHAR(150) NOT NULL,
    jenjang VARCHAR(10) NOT NULL,
    FOREIGN KEY (fakultas_id) REFERENCES demo_fakultas(id) ON DELETE CASCADE ON UPDATE CASCADE
);
INSERT INTO demo_fakultas VALUES
('FAK-01', 'FTIK',  'Fakultas Teknologi Informasi dan Komputer',        'Prof. Dr. Satrio Wibowo, M.Kom.'),
('FAK-02', 'FRIST', 'Fakultas Rekayasa Industri dan Sains Terapan',     'Dr. Ir. Pramudya Utama, M.T.'),
('FAK-03', 'FEBKD', 'Fakultas Ekonomi, Bisnis, dan Keuangan Digital',   'Dr. Melati Kusumawardani, S.E., M.M.'),
('FAK-04', 'FIKDK', 'Fakultas Ilmu Komunikasi dan Desain Kreatif',      'Dr. Reza Mahendra, S.Sos., M.Sn.'),
('FAK-05', 'FKBS',  'Fakultas Kesehatan dan Bio-Sains',                 'dr. Andini Larasati, M.Kes.'),
('FAK-06', 'FHKPH', 'Fakultas Hukum, Kebijakan Publik, dan Humaniora',  'Prof. Dr. Bayu Segara, S.H., LL.M.');
INSERT INTO demo_prodi VALUES
('PRODI-01', 'FAK-01', 'TI-S1',  '0101', 'Teknik Informatika', 'S1'),
('PRODI-02', 'FAK-01', 'SI-S1',  '0102', 'Sistem Informasi', 'S1'),
('PRODI-03', 'FAK-02', 'TE-S1',  '0201', 'Teknik Elektro', 'S1'),
('PRODI-04', 'FAK-02', 'TIN-S1', '0202', 'Teknik Industri', 'S1'),
('PRODI-05', 'FAK-03', 'MNJ-S1', '0301', 'Manajemen Bisnis Digital', 'S1'),
('PRODI-06', 'FAK-03', 'AKT-S1', '0302', 'Akuntansi Terapan', 'S1'),
('PRODI-07', 'FAK-04', 'IKM-S1', '0401', 'Ilmu Komunikasi', 'S1'),
('PRODI-08', 'FAK-04', 'DKV-S1', '0402', 'Desain Komunikasi Visual', 'S1'),
('PRODI-09', 'FAK-05', 'GZI-S1', '0501', 'Ilmu Gizi', 'S1'),
('PRODI-10', 'FAK-05', 'KMS-S1', '0502', 'Kesehatan Masyarakat', 'S1'),
('PRODI-11', 'FAK-06', 'IHK-S1', '0601', 'Ilmu Hukum', 'S1'),
('PRODI-12', 'FAK-06', 'IAP-S1', '0602', 'Ilmu Administrasi Publik', 'S1');
CREATE TABLE demo_tahun_akademik (
    id VARCHAR(20) PRIMARY KEY,
    kode_ta VARCHAR(10) UNIQUE NOT NULL,
    nama_ta VARCHAR(50) NOT NULL,
    status_ta VARCHAR(30) NOT NULL
);
INSERT INTO demo_tahun_akademik VALUES
('TA-20251', '20251', '2025/2026 Ganjil', 'SELESAI'),
('TA-20252', '20252', '2025/2026 Genap',  'AKTIF'),
('TA-20261', '20261', '2026/2027 Ganjil', 'PENDAFTARAN PMB');
CREATE TABLE demo_users (
    id VARCHAR(20) PRIMARY KEY,
    role VARCHAR(30) NOT NULL,
    nama_lengkap VARCHAR(150) NOT NULL,
    unit_keterangan VARCHAR(120) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    telepon VARCHAR(30) NOT NULL,
    alamat TEXT NOT NULL,
    password_demo VARCHAR(100) NOT NULL
);
INSERT INTO demo_users VALUES
('USR-SA-001',  'SUPER_ADMIN',     'Raka Pratama',                   'Pusat Teknologi Informasi',      'superadmin.raka@ucdn.ac.id', '0812-0000-0001', 'Jl. Server Utama Blok A1 No. 1, Kota Nusantara',      '123456'),
('USR-AA-001',  'ADMIN_AKADEMIK',  'Nadia Kusuma',                   'Biro Administrasi Akademik',     'admin.nadia@ucdn.ac.id',     '0812-0000-0002', 'Jl. Administrasi Kampus Blok B2 No. 4, Kota Nusantara', '123456'),
('USR-ST-001',  'STAF_AKADEMIK',   'Dimas Saputra',                  'Layanan Akademik FTIK (FAK-01)', 'staf.dimas@ucdn.ac.id',      '0812-0000-0003', 'Jl. Pelayanan Terpadu Blok C3 No. 7, Kota Nusantara', '123456'),
('USR-ST-002',  'STAF_AKADEMIK',   'Sinta Maharani',                 'Layanan Akademik FEBKD (FAK-03)','staf.sinta@ucdn.ac.id',      '0812-0000-0004', 'Jl. Pelayanan Terpadu Blok C3 No. 9, Kota Nusantara', '123456'),
('USR-DSN-001', 'DOSEN',           'Dr. Ardiansyah Nugroho, M.Kom.','Dosen Teknik Informatika',       'ardiansyah.dsn@ucdn.ac.id', '0812-0000-0101', 'Perum. Dosen Blok D1 No. 10, Kota Nusantara',         '123456'),
('USR-DSN-002', 'DOSEN',           'Lestari Wulandari, S.Kom., M.T.','Dosen Sistem Informasi',        'lestari.dsn@ucdn.ac.id',   '0812-0000-0102', 'Perum. Dosen Blok D1 No. 12, Kota Nusantara',         '123456'),
('USR-DSN-003', 'DOSEN',           'Ir. Bagus Setiawan, M.T.',       'Dosen Teknik Elektro',           'bagus.dsn@ucdn.ac.id',       '0812-0000-0103', 'Perum. Dosen Blok D2 No. 5, Kota Nusantara',          '123456'),
('USR-DSN-004', 'DOSEN',           'Dr. Clarissa Wijaya, S.E., M.Ak.','Dosen Akuntansi Terapan',      'clarissa.dsn@ucdn.ac.id',  '0812-0000-0104', 'Perum. Dosen Blok D3 No. 8, Kota Nusantara',          '123456'),
('USR-DSN-005', 'DOSEN',           'Galih Permana, S.I.Kom., M.Ds.', 'Dosen DKV',                      'galih.dsn@ucdn.ac.id',       '0812-0000-0105', 'Perum. Dosen Blok D4 No. 3, Kota Nusantara',          '123456'),
('USR-DSN-006', 'DOSEN',           'dr. Ratna Puspitasari, M.Gizi',  'Dosen Ilmu Gizi',                'ratna.dsn@ucdn.ac.id',       '0812-0000-0106', 'Perum. Dosen Blok D5 No. 2, Kota Nusantara',          '123456'),
('USR-DSN-007', 'DOSEN',           'Dr. Hendra Gunawan, S.H., M.H.', 'Dosen Ilmu Hukum',               'hendra.dsn@ucdn.ac.id',      '0812-0000-0107', 'Perum. Dosen Blok D6 No. 11, Kota Nusantara',         '123456'),
('USR-MHS-001', 'MAHASISWA',       'Alya Ramadhani',                 'Mahasiswa S1 Teknik Informatika','20240101001@mhs.ucdn.ac.id', '0812-0000-1001', 'Jl. Melati No. 14, Kota Nusantara',                   '123456'),
('USR-MHS-002', 'MAHASISWA',       'Bima Prakoso',                   'Mahasiswa S1 Sistem Informasi',  '20240102002@mhs.ucdn.ac.id', '0812-0000-1002', 'Jl. Anggrek No. 22, Kota Nusantara',                  '123456'),
('USR-MHS-003', 'MAHASISWA',       'Citra Lestari Putri',            'Mahasiswa S1 Akuntansi Terapan', '20220302003@mhs.ucdn.ac.id', '0812-0000-1003', 'Jl. Kenanga No. 9, Kota Nusantara',                   '123456'),
('USR-MHS-004', 'MAHASISWA',       'Daffa Kurniawan',                'Mahasiswa S1 Teknik Elektro',    '20240201004@mhs.ucdn.ac.id', '0812-0000-1004', 'Jl. Flamboyan No. 31, Kota Nusantara',                '123456'),
('USR-MHS-005', 'MAHASISWA',       'Elsa Oktaviani',                 'Mahasiswa S1 DKV',               '20240402005@mhs.ucdn.ac.id', '0812-0000-1005', 'Jl. Cempaka No. 5, Kota Nusantara',                   '123456'),
('USR-CMB-001', 'CALON_MAHASISWA', 'Farhan Hidayat',                 'Calon Mahasiswa Gel. 1 2026',    'farhan.pmb@ucdn.ac.id',      '0812-0000-2001', 'Jl. Merpati No. 18, Kota Nusantara',                  '123456'),
('USR-CMB-002', 'CALON_MAHASISWA', 'Gita Permatasari',               'Calon Mahasiswa Gel. 1 2026',    'gita.pmb@ucdn.ac.id',        '0812-0000-2002', 'Jl. Rajawali No. 27, Kota Nusantara',                 '123456');
CREATE TABLE demo_dosen (
    id VARCHAR(20) PRIMARY KEY,
    user_id VARCHAR(20) UNIQUE NOT NULL,
    prodi_id VARCHAR(20) NOT NULL,
    nidn_demo VARCHAR(20) UNIQUE NOT NULL,
    jenis_nomor VARCHAR(15) NOT NULL,
    jabatan_akademik VARCHAR(60) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES demo_users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (prodi_id) REFERENCES demo_prodi(id) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE demo_mahasiswa (
    id VARCHAR(20) PRIMARY KEY,
    user_id VARCHAR(20) UNIQUE NOT NULL,
    prodi_id VARCHAR(20) NOT NULL,
    dosen_pa_id VARCHAR(20) NOT NULL,
    nim VARCHAR(20) UNIQUE NOT NULL,
    angkatan INT NOT NULL,
    semester_aktif INT NOT NULL,
    status_kelulusan VARCHAR(40) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES demo_users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (prodi_id) REFERENCES demo_prodi(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (dosen_pa_id) REFERENCES demo_dosen(id) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE demo_calon_mahasiswa (
    id VARCHAR(20) PRIMARY KEY,
    user_id VARCHAR(20) UNIQUE NOT NULL,
    no_pendaftaran VARCHAR(30) UNIQUE NOT NULL,
    prodi_pilihan_1 VARCHAR(20) NOT NULL,
    prodi_pilihan_2 VARCHAR(20) NOT NULL,
    skor_tes_demo DECIMAL(5,2) NOT NULL,
    status_seleksi VARCHAR(40) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES demo_users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (prodi_pilihan_1) REFERENCES demo_prodi(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (prodi_pilihan_2) REFERENCES demo_prodi(id) ON DELETE CASCADE ON UPDATE CASCADE
);
INSERT INTO demo_dosen VALUES
('DSN-001', 'USR-DSN-001', 'PRODI-01', '9901018501', 'NIDN', 'Lektor Kepala'),
('DSN-002', 'USR-DSN-002', 'PRODI-02', '9901028802', 'NIDN', 'Lektor'),
('DSN-003', 'USR-DSN-003', 'PRODI-03', '9902018203', 'NIDK', 'Asisten Ahli'),
('DSN-004', 'USR-DSN-004', 'PRODI-06', '9903028604', 'NIDN', 'Lektor Kepala'),
('DSN-005', 'USR-DSN-005', 'PRODI-08', '9904029005', 'NIDN', 'Lektor'),
('DSN-006', 'USR-DSN-006', 'PRODI-09', '9905018706', 'NIDK', 'Asisten Ahli'),
('DSN-007', 'USR-DSN-007', 'PRODI-11', '9906018407', 'NIDN', 'Lektor Kepala');
INSERT INTO demo_mahasiswa VALUES
('MHS-001', 'USR-MHS-001', 'PRODI-01', 'DSN-001', '20240101001', 2024, 4, 'AKTIF'),
('MHS-002', 'USR-MHS-002', 'PRODI-02', 'DSN-002', '20240102002', 2024, 4, 'AKTIF'),
('MHS-003', 'USR-MHS-003', 'PRODI-06', 'DSN-004', '20220302003', 2022, 8, 'LULUS'),
('MHS-004', 'USR-MHS-004', 'PRODI-03', 'DSN-003', '20240201004', 2024, 4, 'AKTIF'),
('MHS-005', 'USR-MHS-005', 'PRODI-08', 'DSN-005', '20240402005', 2024, 4, 'CUTI');
INSERT INTO demo_calon_mahasiswa VALUES
('CMB-001', 'USR-CMB-001', 'PMB-2026-0001', 'PRODI-01', 'PRODI-02', 88.50, 'LULUS SELEKSI'),
('CMB-002', 'USR-CMB-002', 'PMB-2026-0002', 'PRODI-09', 'PRODI-10', 81.00, 'VERIFIKASI BERKAS');
CREATE TABLE demo_mata_kuliah (
    id VARCHAR(20) PRIMARY KEY,
    prodi_id VARCHAR(20) NOT NULL,
    kode_mk VARCHAR(20) UNIQUE NOT NULL,
    nama_mk VARCHAR(150) NOT NULL,
    sks INT NOT NULL,
    semester_paket INT NOT NULL,
    FOREIGN KEY (prodi_id) REFERENCES demo_prodi(id) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE demo_kelas (
    id VARCHAR(20) PRIMARY KEY,
    tahun_akademik_id VARCHAR(20) NOT NULL,
    mk_id VARCHAR(20) NOT NULL,
    dosen_id VARCHAR(20) NOT NULL,
    nama_kelas VARCHAR(20) NOT NULL,
    hari VARCHAR(15) NOT NULL,
    jam_mulai VARCHAR(10) NOT NULL,
    jam_selesai VARCHAR(10) NOT NULL,
    ruangan VARCHAR(50) NOT NULL,
    FOREIGN KEY (tahun_akademik_id) REFERENCES demo_tahun_akademik(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (mk_id) REFERENCES demo_mata_kuliah(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (dosen_id) REFERENCES demo_dosen(id) ON DELETE CASCADE ON UPDATE CASCADE
);
INSERT INTO demo_mata_kuliah VALUES
('MK-TI401', 'PRODI-01', 'TI401', 'Basis Data Lanjut', 3, 4),
('MK-TI402', 'PRODI-01', 'TI402', 'Pemrograman Web & API', 4, 4),
('MK-SI401', 'PRODI-02', 'SI401', 'Analisis & Perancangan Sistem', 3, 4),
('MK-AK801', 'PRODI-06', 'AK801', 'Skripsi / Tugas Akhir Akuntansi', 6, 8),
('MK-TE401', 'PRODI-03', 'TE401', 'Sistem Kendali Digital', 3, 4);
INSERT INTO demo_kelas VALUES
('KLS-01', 'TA-20252', 'MK-TI401', 'DSN-001', 'TI-4A',  'Senin',  '08:00', '10:30', 'Lab-Komputer-01'),
('KLS-02', 'TA-20252', 'MK-TI402', 'DSN-001', 'TI-4A',  'Rabu',   '13:00', '16:20', 'Lab-Rekayasa-02'),
('KLS-03', 'TA-20252', 'MK-SI401', 'DSN-002', 'SI-4A',  'Selasa', '09:00', '11:30', 'R-FTIK-204'),
('KLS-04', 'TA-20252', 'MK-AK801', 'DSN-004', 'AKT-8A', 'Kamis',  '10:00', '12:00', 'R-FEBKD-301'),
('KLS-05', 'TA-20252', 'MK-TE401', 'DSN-003', 'TE-4A',  'Jumat',  '08:30', '11:00', 'Lab-Elektro-01');
CREATE TABLE demo_krs (
    id VARCHAR(20) PRIMARY KEY,
    mahasiswa_id VARCHAR(20) NOT NULL,
    tahun_akademik_id VARCHAR(20) NOT NULL,
    status_persetujuan VARCHAR(30) NOT NULL,
    tanggal_ajuan VARCHAR(20) NOT NULL,
    FOREIGN KEY (mahasiswa_id) REFERENCES demo_mahasiswa(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (tahun_akademik_id) REFERENCES demo_tahun_akademik(id) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE demo_krs_detail (
    id VARCHAR(20) PRIMARY KEY,
    krs_id VARCHAR(20) NOT NULL,
    kelas_id VARCHAR(20) NOT NULL,
    hadir_pertemuan INT NOT NULL,
    total_pertemuan INT NOT NULL DEFAULT 14,
    nilai_tugas DECIMAL(5,2) NOT NULL,
    nilai_uts DECIMAL(5,2) NOT NULL,
    nilai_uas DECIMAL(5,2) NOT NULL,
    nilai_akhir DECIMAL(5,2) NOT NULL,
    nilai_huruf VARCHAR(5) NOT NULL,
    bobot_nilai DECIMAL(3,2) NOT NULL,
    skor_evaluasi_dosen DECIMAL(3,2) NOT NULL,
    FOREIGN KEY (krs_id) REFERENCES demo_krs(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES demo_kelas(id) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE demo_tugas (
    id VARCHAR(20) PRIMARY KEY,
    kelas_id VARCHAR(20) NOT NULL,
    judul_tugas VARCHAR(150) NOT NULL,
    deskripsi_tugas TEXT NOT NULL,
    batas_kumpul VARCHAR(30) NOT NULL,
    FOREIGN KEY (kelas_id) REFERENCES demo_kelas(id) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE demo_khs_transkrip (
    id VARCHAR(20) PRIMARY KEY,
    mahasiswa_id VARCHAR(20) NOT NULL,
    tahun_akademik_id VARCHAR(20) NOT NULL,
    sks_semester INT NOT NULL,
    ips DECIMAL(3,2) NOT NULL,
    sks_kumulatif INT NOT NULL,
    ipk DECIMAL(3,2) NOT NULL,
    FOREIGN KEY (mahasiswa_id) REFERENCES demo_mahasiswa(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (tahun_akademik_id) REFERENCES demo_tahun_akademik(id) ON DELETE CASCADE ON UPDATE CASCADE
);
INSERT INTO demo_krs VALUES
('KRS-001', 'MHS-001', 'TA-20252', 'DISETUJUI PA', '2026-02-02'),
('KRS-002', 'MHS-002', 'TA-20252', 'DISETUJUI PA', '2026-02-03'),
('KRS-003', 'MHS-003', 'TA-20252', 'DISETUJUI PA', '2026-02-01'),
('KRS-004', 'MHS-004', 'TA-20252', 'DISETUJUI PA', '2026-02-04');
INSERT INTO demo_krs_detail VALUES
('KRSD-01', 'KRS-001', 'KLS-01', 14, 14, 92.00, 88.00, 90.00, 90.00, 'A',  4.00, 4.90),
('KRSD-02', 'KRS-001', 'KLS-02', 13, 14, 95.00, 86.00, 89.00, 89.70, 'A',  4.00, 4.85),
('KRSD-03', 'KRS-001', 'KLS-03', 14, 14, 84.00, 80.00, 82.00, 82.00, 'A-', 3.75, 4.80),
('KRSD-04', 'KRS-002', 'KLS-03', 14, 14, 88.00, 85.00, 86.00, 86.20, 'A',  4.00, 4.88),
('KRSD-05', 'KRS-003', 'KLS-04', 14, 14, 92.00, 90.00, 92.00, 91.50, 'A',  4.00, 4.95),
('KRSD-06', 'KRS-004', 'KLS-05', 12, 14, 80.00, 78.00, 81.00, 79.70, 'B+', 3.50, 4.70);
INSERT INTO demo_tugas VALUES
('TGS-01', 'KLS-01', 'Perancangan ERD & Normalisasi Database',            'Membuat skema relasional akademik 3NF.',        '2026-05-15 23:59'),
('TGS-02', 'KLS-02', 'Implementasi REST API SIAKAD',                      'Membangun endpoint JSON data mahasiswa.',       '2026-05-20 23:59'),
('TGS-03', 'KLS-03', 'Pemodelan Use Case & Sequence Diagram Akademik',    'Dokumentasi alur KRS dan validasi Dosen PA.',   '2026-05-18 23:59'),
('TGS-04', 'KLS-04', 'Laporan Akhir & Sidang Yudisium',                   'Naskah skripsi audit sistem informasi digital.','2026-06-10 15:00'),
('TGS-05', 'KLS-05', 'Pengendali PID Digital Berbasis Mikrokontroler',    'Pengujian respon sistem kendali digital.',      '2026-05-22 23:59');
INSERT INTO demo_khs_transkrip VALUES
('KHS-20252-001', 'MHS-001', 'TA-20252', 10, 3.93, 74,  3.89),
('KHS-20252-002', 'MHS-002', 'TA-20252',  3, 4.00, 68,  3.76),
('KHS-20252-003', 'MHS-003', 'TA-20252',  6, 4.00, 144, 3.84),
('KHS-20252-004', 'MHS-004', 'TA-20252',  3, 3.50, 70,  3.62);