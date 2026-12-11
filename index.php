<?php
session_start();
// ============================================================================
// 1. KONEKSI DATABASE & SETUP SCHEMA (siakad_ucdn_demo)
// ============================================================================
$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = '';
$dbName = 'siakad_ucdn_demo';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($dbHost, $dbUser, $dbPass);
if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;padding:24px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:20px;'>
        <h3>Koneksi MySQL Gagal</h3>
        <p>Pastikan service <b>MySQL</b> pada XAMPP Control Panel sudah dijalankan (Start).</p>
        <small>Error: " . htmlspecialchars($conn->connect_error) . "</small>
    </div>");
}
$conn->set_charset("utf8mb4");
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbName);
function initDatabaseSchema(mysqli $conn) {
    $queries = [
        "CREATE TABLE IF NOT EXISTS faculties (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) NOT NULL UNIQUE,
            name VARCHAR(120) NOT NULL,
            dean VARCHAR(120) NOT NULL
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS prodis (
            id INT AUTO_INCREMENT PRIMARY KEY,
            faculty_id INT NOT NULL,
            code VARCHAR(20) NOT NULL UNIQUE,
            name VARCHAR(120) NOT NULL,
            degree VARCHAR(10) DEFAULT 'S1',
            FOREIGN KEY (faculty_id) REFERENCES faculties(id) ON DELETE CASCADE
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            role ENUM('ADMIN_AKADEMIK','DOSEN','MAHASISWA') NOT NULL DEFAULT 'MAHASISWA',
            full_name VARCHAR(120) NOT NULL,
            nim_nidn VARCHAR(30) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            faculty_id INT NULL,
            prodi_id INT NULL,
            semester INT NOT NULL DEFAULT 1,
            academic_status ENUM('Aktif','Lulus','Cuti','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
            advisor_name VARCHAR(120) DEFAULT '',
            phone VARCHAR(30) DEFAULT '',
            cohort_year INT DEFAULT 2024,
            address TEXT,
            bio TEXT,
            avatar_url TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            faculty_id INT NOT NULL,
            prodi_id INT NULL,
            semester INT NOT NULL,
            code VARCHAR(20) NOT NULL,
            name VARCHAR(140) NOT NULL,
            sks INT NOT NULL DEFAULT 3,
            lecturer_name VARCHAR(120) NOT NULL,
            schedule_day VARCHAR(20) NOT NULL,
            schedule_time VARCHAR(30) NOT NULL,
            room VARCHAR(40) NOT NULL,
            task_title VARCHAR(160) DEFAULT 'Tugas Terstruktur & Studi Kasus'
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS krs_records (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            course_id INT NOT NULL,
            semester INT NOT NULL,
            krs_status ENUM('DISETUJUI PA','MENUNGGU PA','REVISI') DEFAULT 'DISETUJUI PA',
            attendance_count INT DEFAULT 14,
            attendance_total INT DEFAULT 14,
            task_score DECIMAL(5,2) DEFAULT 88.00,
            uts_score DECIMAL(5,2) DEFAULT 85.00,
            uas_score DECIMAL(5,2) DEFAULT 87.00,
            task_status ENUM('Selesai','Proses','Belum') DEFAULT 'Selesai',
            edom_score DECIMAL(3,2) DEFAULT 4.85,
            edom_note VARCHAR(255) DEFAULT 'Penyampaian materi sangat jelas dan terstruktur.',
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
        ) ENGINE=InnoDB"
    ];
    foreach ($queries as $sql) {
        $conn->query($sql);
    }
    // Seed 6 Fakultas
    $checkFac = $conn->query("SELECT COUNT(*) AS cnt FROM faculties")->fetch_assoc();
    if ((int)$checkFac['cnt'] === 0) {
        $faculties = [
            [1, 'FTI',   'Fakultas Teknologi Informasi & Ilmu Komputer', 'Prof. Dr. Ir. Hendra Wijaya, M.Kom.'],
            [2, 'FEB',   'Fakultas Ekonomi & Bisnis Digital', 'Dr. Ratna Sari Dewi, S.E., M.M.'],
            [3, 'FTK',   'Fakultas Teknik & Rekayasa Industri', 'Dr. Ir. Bambang Sutrisno, M.T.'],
            [4, 'FIK',   'Fakultas Ilmu Kesehatan & Kedokteran', 'dr. Clara Angelina, M.Kes., Sp.PD'],
            [5, 'FH',    'Fakultas Hukum & Ilmu Pemerintahan', 'Prof. Dr. Ahmad Fauzi, S.H., M.H.'],
            [6, 'FISIP', 'Fakultas Ilmu Sosial, Komunikasi & Desain', 'Dr. Melisa Putri, S.Sos., M.I.Kom.']
        ];
        foreach ($faculties as $f) {
            $stmt = $conn->prepare("INSERT INTO faculties (id, code, name, dean) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $f[0], $f[1], $f[2], $f[3]);
            $stmt->execute();
        }
    }
    // Seed Program Studi per Fakultas
    $checkProdi = $conn->query("SELECT COUNT(*) AS cnt FROM prodis")->fetch_assoc();
    if ((int)$checkProdi['cnt'] === 0) {
        $prodis = [
            [1, 1, 'TI',  'Teknik Informatika', 'S1'],
            [2, 1, 'SI',  'Sistem Informasi', 'S1'],
            [3, 1, 'RPL', 'Rekayasa Perangkat Lunak', 'S1'],
            [4, 2, 'MNJ', 'Manajemen Bisnis Digital', 'S1'],
            [5, 2, 'AKT', 'Akuntansi & Perpajakan', 'S1'],
            [6, 3, 'TIN', 'Teknik Industri', 'S1'],
            [7, 3, 'TEL', 'Teknik Elektro & Otomasi', 'S1'],
            [8, 4, 'KEP', 'Ilmu Keperawatan', 'S1'],
            [9, 4, 'GIZ', 'Ilmu Gizi Klinis', 'S1'],
            [10, 5, 'IHK', 'Ilmu Hukum', 'S1'],
            [11, 5, 'HBI', 'Hukum Bisnis & Siber', 'S1'],
            [12, 6, 'IKM', 'Ilmu Komunikasi', 'S1'],
            [13, 6, 'DKV', 'Desain Komunikasi Visual', 'S1']
        ];
        foreach ($prodis as $p) {
            $stmt = $conn->prepare("INSERT INTO prodis (id, faculty_id, code, name, degree) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $p[0], $p[1], $p[2], $p[3], $p[4]);
            $stmt->execute();
        }
    }
    // Seed Users Awal
    $checkUsers = $conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc();
    if ((int)$checkUsers['cnt'] === 0) {
        $users = [
            ['ADMIN_AKADEMIK', 'Nadia Kusuma', 'ADM2026001', 'nadia.admin@ucdn.ac.id', 'admin123', 1, 1, 1, 'Aktif', 'Prof. Dr. Ir. Hendra Wijaya, M.Kom.', '081260001111', 2022, 'Gedung Rektorat Lt. 2, Kampus UCDN', 'Administrator Pusat Sistem Informasi Akademik Terpadu.', 'https://ui-avatars.com/api/?name=Nadia+Kusuma&background=0f294a&color=fff&size=200'],
            ['DOSEN', 'Dr. Rian Pratama, M.Kom.', 'DSN1001', 'rian.pti@ucdn.ac.id', 'dosen123', 1, 1, 1, 'Aktif', 'Prof. Dr. Ir. Hendra Wijaya, M.Kom.', '081261110001', 2019, 'Jl. Teknologi No. 10', 'Dosen Pembimbing Akademik Fakultas Teknologi Informasi.', 'https://ui-avatars.com/api/?name=Rian+Pratama&background=1d4ed8&color=fff&size=200'],
            ['DOSEN', 'Dr. Siska Maharani, M.Cs.', 'DSN1002', 'siska.si@ucdn.ac.id', 'dosen123', 1, 2, 1, 'Aktif', 'Prof. Dr. Ir. Hendra Wijaya, M.Kom.', '081261110002', 2020, 'Jl. Cakrawala No. 4', 'Dosen Rekayasa Sistem & Basis Data.', 'https://ui-avatars.com/api/?name=Siska+Maharani&background=1d4ed8&color=fff&size=200'],
            ['DOSEN', 'Dr. Kevin Wijaya, S.E., M.Ak.', 'DSN2001', 'kevin.feb@ucdn.ac.id', 'dosen123', 2, 4, 1, 'Aktif', 'Dr. Ratna Sari Dewi, S.E., M.M.', '081262220001', 2018, 'Jl. Sudirman No. 21', 'Dosen Pembimbing Akademik Fakultas Ekonomi & Bisnis.', 'https://ui-avatars.com/api/?name=Kevin+Wijaya&background=047857&color=fff&size=200'],
            ['DOSEN', 'Ir. Dimas Saputra, M.T.', 'DSN3001', 'dimas.ftk@ucdn.ac.id', 'dosen123', 3, 6, 1, 'Aktif', 'Dr. Ir. Bambang Sutrisno, M.T.', '081263330001', 2019, 'Jl. Industri No. 8', 'Dosen Pembimbing Akademik Fakultas Teknik.', 'https://ui-avatars.com/api/?name=Dimas+Saputra&background=b45309&color=fff&size=200'],
            ['DOSEN', 'dr. Anisa Rahma, M.Kes.', 'DSN4001', 'anisa.fik@ucdn.ac.id', 'dosen123', 4, 8, 1, 'Aktif', 'dr. Clara Angelina, M.Kes., Sp.PD', '081264440001', 2020, 'Jl. Kesehatan No. 15', 'Dosen Pembimbing Akademik Fakultas Ilmu Kesehatan.', 'https://ui-avatars.com/api/?name=Anisa+Rahma&background=be123c&color=fff&size=200'],
            ['DOSEN', 'Dr. Farhan Hakim, S.H., M.H.', 'DSN5001', 'farhan.fh@ucdn.ac.id', 'dosen123', 5, 10, 1, 'Aktif', 'Prof. Dr. Ahmad Fauzi, S.H., M.H.', '081265550001', 2018, 'Jl. Keadilan No. 3', 'Dosen Pembimbing Akademik Fakultas Hukum.', 'https://ui-avatars.com/api/?name=Farhan+Hakim&background=6d28d9&color=fff&size=200'],
            ['DOSEN', 'Nadia Larasati, M.I.Kom.', 'DSN6001', 'laras.fisip@ucdn.ac.id', 'dosen123', 6, 12, 1, 'Aktif', 'Dr. Melisa Putri, S.Sos., M.I.Kom.', '081266660001', 2021, 'Jl. Media Kreatif No. 9', 'Dosen Pembimbing Akademik FISIP & Desain.', 'https://ui-avatars.com/api/?name=Nadia+Larasati&background=0e7490&color=fff&size=200'],
            ['MAHASISWA', 'Alya Ramadhani', '20240101001', 'alya.20240101001@student.ucdn.ac.id', 'mhs123', 1, 1, 4, 'Aktif', 'Dr. Rian Pratama, M.Kom.', '081370001001', 2024, 'Jl. Melati Indah No. 24, Medan', 'Mahasiswa aktif Teknik Informatika fokus pada Rekayasa Web & Basis Data.', 'https://ui-avatars.com/api/?name=Alya+Ramadhani&background=ea580c&color=fff&size=200'],
            ['MAHASISWA', 'Bima Prakoso', '20240102002', 'bima.20240102002@student.ucdn.ac.id', 'mhs123', 1, 2, 4, 'Aktif', 'Dr. Siska Maharani, M.Cs.', '081370002002', 2024, 'Jl. Setia Budi No. 88, Medan', 'Antusias di bidang Analisis Sistem Bisnis & Enterprise Architecture.', 'https://ui-avatars.com/api/?name=Bima+Prakoso&background=2563eb&color=fff&size=200'],
            ['MAHASISWA', 'Citra Lestari Putri', '20220302003', 'citra.20220302003@student.ucdn.ac.id', 'mhs123', 2, 5, 8, 'Aktif', 'Dr. Kevin Wijaya, S.E., M.Ak.', '081370003003', 2022, 'Jl. Diponegoro No. 14, Medan', 'Mahasiswa tingkat akhir Akuntansi sedang menyusun Tugas Akhir Audit Digital.', 'https://ui-avatars.com/api/?name=Citra+Lestari&background=059669&color=fff&size=200']
        ];
        foreach ($users as $u) {
            $stmt = $conn->prepare("INSERT INTO users (role, full_name, nim_nidn, email, password, faculty_id, prodi_id, semester, academic_status, advisor_name, phone, cohort_year, address, bio, avatar_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssiiisssisss", $u[0], $u[1], $u[2], $u[3], $u[4], $u[5], $u[6], $u[7], $u[8], $u[9], $u[10], $u[11], $u[12], $u[13], $u[14]);
            $stmt->execute();
        }
    }
    // Seed Kurikulum Lengkap UNTUK KE-6 FAKULTAS (Semester 1 s/d 8)
    $checkFac6Courses = $conn->query("SELECT COUNT(*) AS cnt FROM courses WHERE faculty_id = 6")->fetch_assoc();
    if ((int)$checkFac6Courses['cnt'] === 0) {
        $conn->query("SET FOREIGN_KEY_CHECKS = 0");
        $conn->query("TRUNCATE TABLE courses");
        $conn->query("SET FOREIGN_KEY_CHECKS = 1");
        $curriculumByFaculty = [
            1 => [
                'lecturer1' => 'Dr. Rian Pratama, M.Kom.',
                'lecturer2' => 'Dr. Siska Maharani, M.Cs.',
                'roomPrefix' => 'Lab Komp',
                'semesters' => [
                    1 => [['101','Algoritma & Pemrograman Dasar',4,'Implementasi Struktur Kontrol & Array'],['102','Matematika Diskrit & Logika',3,'Pembuktian Logika Proposisi & Graf'],['103','Pengantar Sistem & Teknologi Informasi',3,'Analisis Arsitektur Komputer Modern'],['104','Bahasa Inggris Teknis & Akademik',2,'Presentasi Paper Teknologi Internasional']],
                    2 => [['201','Struktur Data & Analisis Algoritma',4,'Implementasi Tree, Graph & Sorting'],['202','Sistem Basis Data Relasional',3,'Normalisasi 3NF & Query SQL Kompleks'],['203','Arsitektur & Organisasi Komputer',3,'Simulasi Pipeline CPU & Memori'],['204','Statistika & Probabilitas Komputasi',3,'Uji Hipotesis & Regresi Data']],
                    3 => [['301','Pemrograman Berorientasi Objek (OOP)',4,'Desain Class Diagram & Polymorphism'],['302','Jaringan Komputer & Komunikasi Data',3,'Konfigurasi Subnetting VLAN & Routing'],['303','Sistem Operasi & Virtualisasi',3,'Manajemen Proses & Shell Scripting'],['304','Interaksi Manusia & Komputer (UI/UX)',3,'Prototyping Wireframe & Usability Testing']],
                    4 => [['401','Basis Data Lanjut',3,'Optimasi Indexing, Stored Procedure & Trigger'],['402','Pemrograman Web & API',4,'Membangun RESTful API & Portal Terintegrasi'],['403','Analisis & Perancangan Sistem',3,'Pemodelan UML & Spesifikasi Kebutuhan Sistem'],['404','Keamanan Siber & Kriptografi',3,'Implementasi Enkripsi & Audit Kerentanan Web']],
                    5 => [['501','Kecerdasan Buatan & Machine Learning',4,'Model Klasifikasi & Evaluasi Akurasi'],['502','Pemrograman Mobile Multiplatform',3,'Aplikasi Android/iOS Terhubung API'],['503','Manajemen Proyek Teknologi',3,'Perencanaan Sprint Agile & Scrum'],['504','Komputasi Awan (Cloud Computing)',3,'Deployment Container & Load Balancing']],
                    6 => [['601','Data Mining & Big Data Analytics',4,'Clustering & Visualisasi Data Skala Besar'],['602','Audit & Tata Kelola Sistem Informasi',3,'Evaluasi Kontrol Internal COBIT'],['603','Metodologi Penelitian Informatika',3,'Penyusunan Proposal Riset & Tinjauan Pustaka'],['604','Etika Profesi & Hukum Digital',2,'Kepatuhan UU PDP & Hak Kekayaan Intelektual']],
                    7 => [['701','Kerja Praktik / Magang Industri IT',4,'Laporan Implementasi Proyek Magang'],['702','Kapita Selekta Teknologi Terkini',3,'Kajian Tren Arsitektur Enterprise'],['703','Technopreneurship & Inovasi Digital',3,'Pitch Deck & Validasi Startup Teknologi']],
                    8 => [['801','Skripsi / Tugas Akhir Komputasi',6,'Naskah Skripsi, Aplikasi & Sidang Akhir'],['802','Publikasi Jurnal Ilmiah Teknologi',2,'Submit Artikel Jurnal Terakreditasi']]
                ]
            ],
            2 => [
                'lecturer1' => 'Dr. Kevin Wijaya, S.E., M.Ak.',
                'lecturer2' => 'Dr. Ratna Sari Dewi, S.E., M.M.',
                'roomPrefix' => 'Gedung FEB',
                'semesters' => [
                    1 => [['101','Pengantar Ilmu Ekonomi Mikro',3,'Analisis Permintaan, Penawaran & Elastisitas Pasar'],['102','Pengantar Akuntansi Keuangan I',4,'Penyusunan Jurnal Umum, Buku Besar & Neraca'],['103','Pengantar Bisnis & Manajemen Digital',3,'Studi Model Bisnis E-Commerce Modern'],['104','Matematika Ekonomi & Bisnis',3,'Fungsi Linear & Optimasi Keuntungan']],
                    2 => [['201','Pengantar Ilmu Ekonomi Makro',3,'Analisis Inflasi, Kebijakan Moneter & Fiskal'],['202','Akuntansi Keuangan Menengah',4,'Laporan Arus Kas & Penilaian Aset'],['203','Manajemen Pemasaran Digital',3,'Strategi Digital Funnel & Analisis Pasar'],['204','Statistika Ekonomi & Bisnis',3,'Analisis Korelasi & Peramalan Penjualan']],
                    3 => [['301','Akuntansi Biaya & Manajerial',4,'Perhitungan Harga Pokok Produksi (HPP)'],['302','Manajemen Keuangan Korporat',3,'Analisis Rasio Keuangan & Nilai Waktu Uang'],['303','Perpajakan & Regulasi Fiskal',3,'Simulasi Perhitungan PPh & PPN Badan'],['304','Perilaku Organisasi & SDM',3,'Studi Kepemimpinan & Budaya Kerja']],
                    4 => [['401','Sistem Informasi Akuntansi & ERP',4,'Implementasi Siklus Akuntansi Terkomputerisasi'],['402','Manajemen Operasional & Rantai Pasok',3,'Optimasi Persediaan & Logistik Bisnis'],['403','Analisis Laporan Keuangan',3,'Evaluasi Profitabilitas & Solvabilitas Perusahaan'],['404','E-Business & Fintech Strategis',3,'Kajian Ekosistem Pembayaran Digital']],
                    5 => [['501','Auditing & Pemeriksaan Keuangan',4,'Penyusunan Kertas Kerja Audit & Opini'],['502','Manajemen Investasi & Pasar Modal',3,'Valuasi Saham & Portofolio Investasi'],['503','Akuntansi Sektor Publik',3,'Analisis Anggaran Pemerintahan & BLU'],['504','Kewirausahaan & Rencana Bisnis',3,'Penyusunan Business Plan & Proyeksi Kas']],
                    6 => [['601','Akuntansi Internasional & IFRS',3,'Konversi Laporan Keuangan Multinasional'],['602','Manajemen Strategis Korporasi',3,'Analisis SWOT & Keunggulan Kompetitif'],['603','Metodologi Penelitian Ekonomi & Bisnis',3,'Rancangan Kuesioner & Ekonometrika'],['604','Etika Bisnis & Tata Kelola (GCG)',2,'Studi Kasus Kepatuhan Korporat']],
                    7 => [['701','Magang Profesi Akuntansi / Korporat',4,'Laporan Praktik Kerja Kantor Akuntan / Bank'],['702','Seminar Keuangan & Bisnis Kontemporer',3,'Presentasi Isu Ekonomi Global'],['703','Simulasi Bisnis & Konsultasi UMKM',3,'Pendampingan Pembukuan UMKM Digital']],
                    8 => [['801','Skripsi / Tugas Akhir Ekonomi & Akuntansi',6,'Naskah Skripsi & Ujian Komprehensif'],['802','Publikasi Artikel Ilmiah Bisnis',2,'Submit Jurnal Ekonomi & Manajemen']]
                ]
            ],
            3 => [
                'lecturer1' => 'Ir. Dimas Saputra, M.T.',
                'lecturer2' => 'Dr. Ir. Bambang Sutrisno, M.T.',
                'roomPrefix' => 'Lab Teknik',
                'semesters' => [
                    1 => [['101','Kalkulus Rekayasa & Aljabar Linear',4,'Penyelesaian Persamaan Diferensial Teknik'],['102','Fisika Teknik & Mekanika Dasar',3,'Analisis Gaya, Gerak & Kesetimbangan'],['103','Gambar Teknik & Pemodelan CAD',3,'Perancangan Gambar Kerja 2D/3D AutoCAD'],['104','Pengantar Rekayasa Industri & Elektro',3,'Analisis Sistem Produksi & Rangkaian Dasar']],
                    2 => [['201','Rangkaian Listrik & Elektronika',4,'Pengukuran Arus, Tegangan & Simulasi Rangkaian'],['202','Material Teknik & Proses Manufaktur',3,'Uji Kekuatan Material & Pemilihan Bahan'],['203','Statistika Industri & Kontrol Kualitas',3,'Peta Kendali Mutu (Statistical Process Control)'],['204','Mekanika Fluida & Termodinamika',3,'Perhitungan Efisiensi Energi & Perpindahan Panas']],
                    3 => [['301','Ergonomi & Perancangan Sistem Kerja',4,'Pengukuran Waktu Baku & Desain Stasiun Kerja'],['302','Sistem Kendali & Otomasi Industri',3,'Pemrograman Mikrokontroler & Sensor'],['303','Penelitian Operasional (Operations Research)',3,'Optimasi Linear Programming & Transportasi'],['304','Pengukuran Listrik & Instrumentasi',3,'Kalibrasi Alat Ukur Industri']],
                    4 => [['401','Perencanaan & Pengendalian Produksi',4,'Penyusunan Jadwal Induk Produksi (MPS & MRP)'],['402','PLC & Sistem Otomasi Pabrik',3,'Simulasi Ladder Diagram Kendali Konveyor'],['403','Ekonomi Teknik & Analisis Kelayakan',3,'Perhitungan NPV, IRR & Payback Period Proyek'],['404','Keselamatan & Kesehatan Kerja (K3)',3,'Identifikasi Bahaya HIRARC di Lingkungan Pabrik']],
                    5 => [['501','Manajemen Rantai Pasok & Logistik',4,'Optimasi Jaringan Distribusi & Gudang'],['502','Sistem Tenaga Listrik & Energi Terbarukan',3,'Perancangan Panel Surya & Efisiensi Daya'],['503','Simulasi Sistem Industri',3,'Pemodelan Antrean & Aliran Produksi'],['504','Manajemen Kualitas Terpadu (TQM)',3,'Implementasi Lean Six Sigma & Kaizen']],
                    6 => [['601','Perancangan Tata Letak Fasilitas Pabrik',4,'Desain Layout Pabrik & Aliran Material'],['602','Internet of Things (IoT) Industri',3,'Monitoring Sensor Mesin Berbasis Web'],['603','Metodologi Penelitian Rekayasa',3,'Penyusunan Proposal Eksperimen Teknik'],['604','Manajemen Proyek Rekayasa',2,'Penjadwalan Jalur Kritis (CPM/PERT)']],
                    7 => [['701','Kerja Praktik / Magang Pabrik',4,'Laporan Analisis Sistem Produksi Industri'],['702','Kapita Selekta Rekayasa & Manufaktur',3,'Kajian Industri 4.0 & Smart Factory'],['703','Rekayasa Nilai & Pengembangan Produk',3,'Prototyping Inovasi Produk Teknik']],
                    8 => [['801','Tugas Akhir / Skripsi Rekayasa',6,'Perancangan Prototipe & Sidang Sarjana Teknik'],['802','Seminar & Publikasi Rekayasa',2,'Artikel Prosiding Seminar Nasional Teknik']]
                ]
            ],
            4 => [
                'lecturer1' => 'dr. Anisa Rahma, M.Kes.',
                'lecturer2' => 'dr. Clara Angelina, M.Kes., Sp.PD',
                'roomPrefix' => 'Lab Biomedik',
                'semesters' => [
                    1 => [['101','Anatomi & Fisiologi Manusia Dasar',4,'Identifikasi Sistem Organ & Fisiologi Tubuh'],['102','Biokimia & Biologi Seluler Kesehatan',3,'Analisis Metabolisme Sel & Enzim'],['103','Dasar Ilmu Kesehatan Masyarakat',3,'Promosi Kesehatan & Pencegahan Penyakit'],['104','Komunikasi Terapeutik & Etika Medis',3,'Simulasi Konseling Pasien & Etika Profesi']],
                    2 => [['201','Patofisiologi & Mekanisme Penyakit',4,'Analisis Respon Tubuh Terhadap Infeksi'],['202','Mikrobiologi & Parasitologi Klinik',3,'Identifikasi Bakteri & Sterilisasi Alat Medis'],['203','Ilmu Gizi Dasar & Metabolisme',3,'Perhitungan Kebutuhan Kalori & Zat Gizi'],['204','Biostatistika Kesehatan',3,'Pengolahan Data Survei Kesehatan Masyarakat']],
                    3 => [['301','Farmakologi & Terapeutik Dasar',4,'Mekanisme Kerja Obat & Dosis Aman'],['302','Epidemiologi Penyakit Menular & Tidak Menular',3,'Analisis Insidensi & Prevalensi Wabah'],['303','Keterampilan Klinik & Asuhan Dasar',3,'Praktik Pemeriksaan Tanda-Tanda Vital'],['304','Kesehatan Lingkungan & Sanitasi',3,'Audit Kualitas Air & Pengelolaan Limbah Medis']],
                    4 => [['401','Asuhan Klinis & Gizi Medikal Bedah',4,'Penyusunan Rencana Asuhan & Diet Pasien'],['402','Manajemen Pelayanan Rumah Sakit',3,'Alur Rekam Medis & Mutu Layanan Klinik'],['403','Kesehatan Ibu, Anak & Reproduksi',3,'Program Pencegahan Stunting & Gizi Ibu Hamil'],['404','Sistem Informasi Kesehatan Digital',3,'Pengelolaan Rekam Medis Elektronik (RME)']],
                    5 => [['501','Kegawatdaruratan Medis & Bantuan Hidup Dasar',4,'Simulasi Triase & Resusitasi Jantung Paru'],['502','Dietetik Penyakit Degeneratif',3,'Perancangan Menu Diet Diabetes & Hipertensi'],['503','Administrasi & Kebijakan Kesehatan',3,'Evaluasi Program Jaminan Kesehatan Nasional'],['504','Promosi Kesehatan & Pemberdayaan Masyarakat',3,'Kampanye Perilaku Hidup Bersih & Sehat']],
                    6 => [['601','Kesehatan Komunitas & Gerontologi',4,'Asuhan Kesehatan Lansia & Keluarga'],['602','Keamanan Pangan & Manajemen Jasa Boga',3,'Implementasi HACCP di Instalasi Gizi'],['603','Metodologi Penelitian Kesehatan',3,'Penyusunan Protokol Uji Klinik & Etik'],['604','Hukum Kesehatan & Keselamatan Pasien',2,'Analisis Standar Patient Safety Rumah Sakit']],
                    7 => [['701','Praktik Klinik / Magang Rumah Sakit',4,'Laporan Kasus Klinik & Rotasi Bangsal'],['702','Kuliah Kerja Nyata (KKN) Kesehatan',3,'Intervensi Gizi & Sanitasi Desa Binaan'],['703','Seminar Kasus Kesehatan Terpadu',3,'Presentasi Studi Kasus Multidisiplin']],
                    8 => [['801','Skripsi / Karya Tulis Ilmiah Kesehatan',6,'Penelitian Klinik / Komunitas & Sidang Akhir'],['802','Publikasi Jurnal Ilmu Kesehatan',2,'Naskah Artikel Jurnal Kesehatan Nasional']]
                ]
            ],
            5 => [
                'lecturer1' => 'Dr. Farhan Hakim, S.H., M.H.',
                'lecturer2' => 'Prof. Dr. Ahmad Fauzi, S.H., M.H.',
                'roomPrefix' => 'Ruang Hukum',
                'semesters' => [
                    1 => [['101','Pengantar Ilmu Hukum (PIH)',4,'Analisis Sumber Hukum, Norma & Asas Hukum'],['102','Pengantar Hukum Indonesia (PHI)',3,'Pemetaan Sistem Tata Hukum Nasional'],['103','Ilmu Negara & Teori Konstitusi',3,'Perbandingan Bentuk Negara & Pemerintahan'],['104','Sosiologi & Antropologi Hukum',3,'Kajian Hukum Adat & Pluralisme Hukum']],
                    2 => [['201','Hukum Pidana Dasar',4,'Analisis Unsur Tindak Pidana & Pertanggungjawaban'],['202','Hukum Perdata & Perikatan',3,'Penyusunan Kontrak & Analisis Wanprestasi'],['203','Hukum Tata Negara',3,'Kewenangan Lembaga Tinggi Negara & Uji Materi'],['204','Hukum Internasional Publik',3,'Studi Perjanjian Internasional & Yurisdiksi']],
                    3 => [['301','Hukum Administrasi Negara',4,'Analisis Keputusan Tata Usaha Negara (KTUN)'],['302','Hukum Dagang & Perusahaan',3,'Pendirian Badan Usaha PT, CV & Koperasi'],['303','Hukum Agraria & Pertanahan',3,'Pendaftaran Hak Atas Tanah & Penyelesaian Sengketa'],['304','Hukum Hak Asasi Manusia (HAM)',3,'Mekanisme Perlindungan HAM Nasional & Global']],
                    4 => [['401','Hukum Acara Pidana',4,'Simulasi Penyidikan, Penuntutan & Pembelaan'],['402','Hukum Acara Perdata',3,'Penyusunan Surat Gugatan, Jawaban & Eksepsi'],['403','Hukum Siber & Perlindungan Data Pribadi',3,'Analisis Kasus Kejahatan Siber & UU ITE/PDP'],['404','Hukum Ketenagakerjaan & Hubungan Industrial',3,'Penyusunan Perjanjian Kerja Bersama']],
                    5 => [['501','Hukum Bisnis, Perbankan & Investasi',4,'Legal Due Diligence Transaksi Korporat'],['502','Hukum Kekayaan Intelektual (HKI)',3,'Pendaftaran Merek, Paten & Hak Cipta Digital'],['503','Hukum Acara Peradilan Tata Usaha Negara',3,'Praktik Beracara Sengketa Administrasi'],['504','Kriminologi & Viktimologi',3,'Analisis Faktor Kejahatan & Perlindungan Saksi']],
                    6 => [['601','Perancangan Kontrak & Legal Drafting',4,'Penyusunan Naskah Perjanjian Kerja Sama (MoU)'],['602','Alternatif Penyelesaian Sengketa & Arbitrase',3,'Simulasi Mediasi & Arbitrase Dagang'],['603','Metodologi Penelitian Hukum Normatif & Empiris',3,'Penyusunan Proposal Skripsi Ilmu Hukum'],['604','Etika Profesi Hukum & Advokat',2,'Kode Etik Hakim, Jaksa, Advokat & Notaris']],
                    7 => [['701','Praktik Peradilan Semu (Moot Court)',4,'Simulasi Persidangan Lengkap Pidana & Perdata'],['702','Magang Lembaga Hukum / Kantor Advokat',3,'Laporan Pendampingan Bantuan Hukum'],['703','Klinik Hukum & Advokasi Masyarakat',3,'Penyuluhan Hukum & Konsultasi Publik']],
                    8 => [['801','Skripsi / Tugas Akhir Ilmu Hukum',6,'Penulisan Skripsi Hukum & Ujian Meja Hijau'],['802','Publikasi Artikel Jurnal Hukum',2,'Submit Artikel Jurnal Hukum Terakreditasi']]
                ]
            ],
            6 => [
                'lecturer1' => 'Nadia Larasati, M.I.Kom.',
                'lecturer2' => 'Dr. Melisa Putri, S.Sos., M.I.Kom.',
                'roomPrefix' => 'Studio Media',
                'semesters' => [
                    1 => [['101','Pengantar Ilmu Komunikasi',4,'Analisis Model Proses Komunikasi & Efek Media'],['102','Teori Komunikasi & Media Massa',3,'Kajian Teori Agenda Setting & Uses and Gratifications'],['103','Dasar Jurnalistik & Penulisan Kreatif',3,'Penulisan Berita Straight News, Feature & Copywriting'],['104','Sosiologi Komunikasi & Budaya Digital',3,'Analisis Fenomena Media Sosial & Masyarakat Jaringan']],
                    2 => [['201','Komunikasi Interpersonal & Lintas Budaya',3,'Studi Hambatan Komunikasi & Negosiasi Antarbudaya'],['202','Fotografi & Komposisi Visual Dasar',4,'Portofolio Foto Jurnalistik & Pencahayaan Studio'],['203','Public Relations (Humas) & Protokoler',3,'Penyusunan Press Release & Konferensi Pers'],['204','Psikologi Komunikasi',3,'Analisis Persuasi, Persepsi & Opini Publik']],
                    3 => [['301','Produksi Konten Digital & Sinematografi',4,'Produksi Video Dokumenter Pendek & Editing'],['302','Desain Komunikasi Visual & Tipografi',3,'Perancangan Identitas Visual & Tata Letak Publikasi'],['303','Komunikasi Pemasaran Terpadu (IMC)',3,'Perencanaan Kampanye Brand Multiplatform'],['304','Hukum & Etika Media Massa',3,'Analisis Kode Etik Jurnalistik & Regulasi Penyiaran']],
                    4 => [['401','Manajemen Media Digital & Content Strategy',4,'Perencanaan Editorial Kalender & Analitik Audiens'],['402','Periklanan Kreatif & Copywriting',3,'Produksi Naskah Iklan Komersial & Layanan Masyarakat'],['403','Komunikasi Politik & Opini Publik',3,'Analisis Framing Berita & Kampanye Politik'],['404','Public Speaking & Teknik Presentasi',3,'Praktik Siaran, Podcast & Moderasi Acara']],
                    5 => [['501','Manajemen Krisis & Reputasi Korporat',4,'Simulasi Penanganan Krisis Komunikasi Publik'],['502','Branding & Desain Kemasan Kreatif',3,'Perancangan Brand Guideline & Mockup Produk'],['503','Jurnalisme Investigasi & Data',3,'Peliputan Mendalam Berbasis Visualisasi Data'],['504','Sosiologi Pembangunan & Komunikasi Sosial',3,'Strategi Komunikasi Pemberdayaan Komunitas']],
                    6 => [['601','Kampanye Sosial & Digital Advocacy',4,'Peluncuran Proyek Kampanye Perubahan Sosial'],['602','Kajian Budaya Populer & Media Baru',3,'Analisis Semiotika Film & Konten Viral'],['603','Metodologi Penelitian Komunikasi & Media',3,'Analisis Isi (Content Analysis) & Resepsi Audiens'],['604','Kewirausahaan Industri Kreatif',2,'Model Bisnis Agensi Kreatif & Studio Konten']],
                    7 => [['701','Magang Industri Media / Agensi Kreatif',4,'Laporan Produksi Konten & Manajemen Kampanye'],['702','Kapita Selekta Komunikasi & Desain',3,'Diskusi Tren AI Kreatif & Masa Depan Media'],['703','Pameran Karya & Portofolio Profesional',3,'Kurasi Karya Komunikasi & Desain Visual']],
                    8 => [['801','Skripsi / Karya Akhir Komunikasi & Desain',6,'Naskah Riset / Karya Kreatif & Sidang Akhir'],['802','Publikasi Artikel Ilmiah Komunikasi',2,'Submit Artikel Jurnal Ilmu Komunikasi']]
                ]
            ]
        ];
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $times = ['08:00 - 10:30', '10:30 - 12:30', '13:00 - 15:30', '09:00 - 11:30'];
        foreach ($curriculumByFaculty as $facId => $facData) {
            $facRow = $conn->query("SELECT code FROM faculties WHERE id = $facId")->fetch_assoc();
            $facCode = $facRow ? $facRow['code'] : 'MK';
            foreach ($facData['semesters'] as $semNum => $coursesArr) {
                foreach ($coursesArr as $idx => $cItem) {
                    $code = $facCode . $cItem[0];
                    $name = $cItem[1];
                    $sks = $cItem[2];
                    $taskTitle = $cItem[3];
                    $lecturer = ($idx % 2 === 0) ? $facData['lecturer1'] : $facData['lecturer2'];
                    $day = $days[$idx % count($days)];
                    $time = $times[$idx % count($times)];
                    $room = $facData['roomPrefix'] . ' ' . $semNum . '0' . ($idx + 1);
                    $stmt = $conn->prepare("INSERT INTO courses (faculty_id, semester, code, name, sks, lecturer_name, schedule_day, schedule_time, room, task_title) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("iississsss", $facId, $semNum, $code, $name, $sks, $lecturer, $day, $time, $room, $taskTitle);
                    $stmt->execute();
                }
            }
        }
    }
}
initDatabaseSchema($conn);
// ============================================================================
// 2. FUNGSI SINKRONISASI PENUH: FAKULTAS + PRODI + SEMESTER (1-8) -> KRS
// ============================================================================
function syncSemesterPackage(mysqli $conn, int $userId, int $semester, int $facultyId = 1, bool $forceReplaceMismatched = true) {
    if ($facultyId < 1 || $facultyId > 6) {
        $facultyId = 1;
    }
    if ($forceReplaceMismatched) {
        $mismatchRes = $conn->query("SELECT COUNT(*) AS mismatch_cnt
                                     FROM krs_records kr
                                     JOIN courses c ON kr.course_id = c.id
                                     WHERE kr.user_id = $userId AND kr.semester = $semester AND c.faculty_id != $facultyId");
        $mismatchCnt = $mismatchRes ? (int)$mismatchRes->fetch_assoc()['mismatch_cnt'] : 0;
        if ($mismatchCnt > 0) {
            $conn->query("DELETE FROM krs_records WHERE user_id = $userId AND semester = $semester");
        }
    }
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM krs_records kr JOIN courses c ON kr.course_id = c.id WHERE kr.user_id = ? AND kr.semester = ? AND c.faculty_id = ?");
    $stmt->bind_param("iii", $userId, $semester, $facultyId);
    $stmt->execute();
    $cnt = (int)$stmt->get_result()->fetch_assoc()['cnt'];
    if ($cnt === 0) {
        $cRes = $conn->query("SELECT * FROM courses WHERE faculty_id = $facultyId AND semester = $semester ORDER BY id ASC");
        while ($course = $cRes->fetch_assoc()) {
            $cid = (int)$course['id'];
            $att = 14;
            $tScore = rand(84, 94);
            $uScore = rand(82, 91);
            $aScore = rand(84, 93);
            $edom = number_format(rand(475, 498) / 100, 2);
            $ins = $conn->prepare("INSERT INTO krs_records (user_id, course_id, semester, krs_status, attendance_count, attendance_total, task_score, uts_score, uas_score, task_status, edom_score) VALUES (?, ?, ?, 'DISETUJUI PA', ?, 14, ?, ?, ?, 'Selesai', ?)");
            $ins->bind_param("iiiidddd", $userId, $cid, $semester, $att, $tScore, $uScore, $aScore, $edom);
            $ins->execute();
        }
    }
}
function getGradeLetter(float $finalScore): array {
    if ($finalScore >= 85) return ['A', 4.00];
    if ($finalScore >= 80) return ['A-', 3.70];
    if ($finalScore >= 75) return ['B+', 3.30];
    if ($finalScore >= 70) return ['B', 3.00];
    if ($finalScore >= 65) return ['B-', 2.70];
    if ($finalScore >= 60) return ['C+', 2.30];
    if ($finalScore >= 55) return ['C', 2.00];
    if ($finalScore >= 40) return ['D', 1.00];
    return ['E', 0.00];
}
// ============================================================================
// 3. PROSES AKSI (AUTH, SWITCH USER, PROFIL, PASSWORD, CRUD KRS)
// ============================================================================
$flashMsg = $_SESSION['flash_msg'] ?? '';
$flashType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);
function setFlash(string $msg, string $type = 'success') {
    $_SESSION['flash_msg'] = $msg;
    $_SESSION['flash_type'] = $type;
}
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['active_user_id']);
    $_SESSION['show_auth_screen'] = true;
    header("Location: index.php");
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'reset_demo') {
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    $conn->query("TRUNCATE TABLE krs_records");
    $conn->query("TRUNCATE TABLE courses");
    $conn->query("TRUNCATE TABLE users");
    $conn->query("TRUNCATE TABLE prodis");
    $conn->query("TRUNCATE TABLE faculties");
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    initDatabaseSchema($conn);
    unset($_SESSION['active_user_id'], $_SESSION['show_auth_screen']);
    setFlash("Data awal database siakad_ucdn_demo berhasil di-reset ulang!", "success");
    header("Location: index.php?tab=nilai");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'switch_user') {
    $uid = (int)$_POST['switch_user_id'];
    $_SESSION['active_user_id'] = $uid;
    unset($_SESSION['show_auth_screen']);
    $uData = $conn->query("SELECT * FROM users WHERE id = $uid")->fetch_assoc();
    if ($uData) {
        syncSemesterPackage($conn, $uid, (int)$uData['semester'], (int)$uData['faculty_id'], true);
    }
    $currentTab = $_POST['current_tab'] ?? 'profil';
    header("Location: index.php?tab=" . urlencode($currentTab));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_account') {
    $fullName = trim($_POST['full_name'] ?? '');
    $nim = trim($_POST['nim_nidn'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';
    $facultyId = (int)($_POST['faculty_id'] ?? 1);
    $prodiId = (int)($_POST['prodi_id'] ?? 1);
    $semester = max(1, min(8, (int)($_POST['semester'] ?? 1)));
    $advisor = trim($_POST['advisor_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $cohort = (int)($_POST['cohort_year'] ?? 2026);
    $address = trim($_POST['address'] ?? '');
    if ($password !== $confirmPass) {
        $_SESSION['auth_mode'] = 'register';
        setFlash("Konfirmasi password tidak cocok!", "error");
        header("Location: index.php");
        exit;
    }
    $chk = $conn->prepare("SELECT id FROM users WHERE email = ? OR nim_nidn = ?");
    $chk->bind_param("ss", $email, $nim);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        $_SESSION['auth_mode'] = 'register';
        setFlash("Email Akademik atau NIM sudah terdaftar! Silakan gunakan yang lain atau login.", "error");
        header("Location: index.php");
        exit;
    }
    $avatar = "https://ui-avatars.com/api/?name=" . urlencode($fullName) . "&background=0f294a&color=fff&size=200";
    $bio = "Mahasiswa aktif yang mengendalikan sistem akademik secara mandiri.";
    $role = 'MAHASISWA';
    $status = 'Aktif';
    $ins = $conn->prepare("INSERT INTO users (role, full_name, nim_nidn, email, password, faculty_id, prodi_id, semester, academic_status, advisor_name, phone, cohort_year, address, bio, avatar_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $ins->bind_param("sssssiiisssisss", $role, $fullName, $nim, $email, $password, $facultyId, $prodiId, $semester, $status, $advisor, $phone, $cohort, $address, $bio, $avatar);
    if ($ins->execute()) {
        $newUid = $ins->insert_id;
        syncSemesterPackage($conn, $newUid, $semester, $facultyId, true);
        $_SESSION['auth_mode'] = 'login';
        $_SESSION['prefill_login'] = $email;
        setFlash("Pendaftaran akun berhasil! Silakan login menggunakan Email Akademik ($email) atau NIM ($nim) Anda.", "success");
    } else {
        $_SESSION['auth_mode'] = 'register';
        setFlash("Gagal mendaftarkan akun: " . $conn->error, "error");
    }
    header("Location: index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login_account') {
    $identifier = trim($_POST['login_identifier'] ?? '');
    $password = $_POST['login_password'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM users WHERE (email = ? OR nim_nidn = ?) AND password = ? LIMIT 1");
    $stmt->bind_param("sss", $identifier, $identifier, $password);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        $_SESSION['active_user_id'] = (int)$user['id'];
        unset($_SESSION['show_auth_screen'], $_SESSION['auth_mode'], $_SESSION['prefill_login']);
        syncSemesterPackage($conn, (int)$user['id'], (int)$user['semester'], (int)$user['faculty_id'], true);
        setFlash("Selamat datang, " . $user['full_name'] . "! Seluruh paket studi telah disesuaikan dengan Fakultas & Semester Anda.", "success");
        header("Location: index.php?tab=profil");
        exit;
    } else {
        $_SESSION['auth_mode'] = 'login';
        setFlash("Email Akademik / NIM atau Password salah!", "error");
        header("Location: index.php");
        exit;
    }
}
if (!isset($_SESSION['active_user_id']) && empty($_SESSION['show_auth_screen'])) {
    $firstUser = $conn->query("SELECT id FROM users ORDER BY id ASC LIMIT 1")->fetch_assoc();
    if ($firstUser) {
        $_SESSION['active_user_id'] = (int)$firstUser['id'];
    }
}
$activeUser = null;
if (isset($_SESSION['active_user_id'])) {
    $uid = (int)$_SESSION['active_user_id'];
    $activeUser = $conn->query("SELECT u.*, f.name AS faculty_name, f.code AS faculty_code, p.name AS prodi_name, p.code AS prodi_code, p.degree AS prodi_degree
                                FROM users u 
                                LEFT JOIN faculties f ON u.faculty_id = f.id 
                                LEFT JOIN prodis p ON u.prodi_id = p.id 
                                WHERE u.id = $uid")->fetch_assoc();
    if ($activeUser) {
        syncSemesterPackage($conn, $uid, (int)$activeUser['semester'], (int)$activeUser['faculty_id'], true);
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile' && $activeUser) {
    $uid = (int)$activeUser['id'];
    $fullName = trim($_POST['full_name'] ?? $activeUser['full_name']);
    $nim = trim($_POST['nim_nidn'] ?? $activeUser['nim_nidn']);
    $facultyId = (int)($_POST['faculty_id'] ?? $activeUser['faculty_id']);
    $prodiId = (int)($_POST['prodi_id'] ?? $activeUser['prodi_id']);
    $semester = max(1, min(8, (int)($_POST['semester'] ?? $activeUser['semester'])));
    $status = $_POST['academic_status'] ?? 'Aktif';
    $advisor = trim($_POST['advisor_name'] ?? '');
    $email = trim($_POST['email'] ?? $activeUser['email']);
    $phone = trim($_POST['phone'] ?? '');
    $cohort = (int)($_POST['cohort_year'] ?? 2024);
    $address = trim($_POST['address'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $avatarUrl = trim($_POST['avatar_url'] ?? $activeUser['avatar_url']);
    if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $newFileName = 'avatar_' . $uid . '_' . time() . '.' . $ext;
            $dest = __DIR__ . '/uploads/' . $newFileName;
            if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], $dest)) {
                $avatarUrl = 'uploads/' . $newFileName;
            }
        }
    }
    if (empty($avatarUrl)) {
        $avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($fullName) . "&background=0f294a&color=fff&size=200";
    }
    $upd = $conn->prepare("UPDATE users SET full_name=?, nim_nidn=?, faculty_id=?, prodi_id=?, semester=?, academic_status=?, advisor_name=?, email=?, phone=?, cohort_year=?, address=?, bio=?, avatar_url=? WHERE id=?");
    $upd->bind_param("ssiiissssisssi", $fullName, $nim, $facultyId, $prodiId, $semester, $status, $advisor, $email, $phone, $cohort, $address, $bio, $avatarUrl, $uid);
    if ($upd->execute()) {
        $conn->query("DELETE kr FROM krs_records kr JOIN courses c ON kr.course_id = c.id WHERE kr.user_id = $uid AND c.faculty_id != $facultyId");
        syncSemesterPackage($conn, $uid, $semester, $facultyId, true);
        $facInfo = $conn->query("SELECT name FROM faculties WHERE id = $facultyId")->fetch_assoc();
        $prodiInfo = $conn->query("SELECT name FROM prodis WHERE id = $prodiId")->fetch_assoc();
        setFlash("Profil berhasil disimpan! Paket KRS (" . ($facInfo['name'] ?? '') . " - " . ($prodiInfo['name'] ?? '') . " Semester $semester) telah disinkronkan ke seluruh halaman.", "success");
    } else {
        setFlash("Gagal memperbarui profil: " . $conn->error, "error");
    }
    header("Location: index.php?tab=profil");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password' && $activeUser) {
    $uid = (int)$activeUser['id'];
    $oldPass = $_POST['old_password'] ?? '';
    $newPass = $_POST['new_password'] ?? '';
    $confPass = $_POST['confirm_new_password'] ?? '';
    if ($oldPass !== $activeUser['password']) {
        setFlash("Password lama tidak sesuai dengan password akun saat ini!", "error");
    } elseif (strlen($newPass) < 4) {
        setFlash("Password baru minimal 4 karakter!", "error");
    } elseif ($newPass !== $confPass) {
        setFlash("Konfirmasi password baru tidak cocok!", "error");
    } else {
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $newPass, $uid);
        $stmt->execute();
        setFlash("Password akun berhasil diubah! Gunakan password baru saat login berikutnya.", "success");
    }
    header("Location: index.php?tab=profil");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_krs_grade') {
    $recId = (int)($_POST['record_id'] ?? 0);
    $statusKrs = $_POST['krs_status'] ?? 'DISETUJUI PA';
    $hadir = max(0, min(14, (int)($_POST['attendance_count'] ?? 14)));
    $tugas = max(0, min(100, (float)($_POST['task_score'] ?? 85)));
    $uts = max(0, min(100, (float)($_POST['uts_score'] ?? 85)));
    $uas = max(0, min(100, (float)($_POST['uas_score'] ?? 85)));
    $edom = max(1, min(5, (float)($_POST['edom_score'] ?? 4.85)));
    $taskStatus = $_POST['task_status'] ?? 'Selesai';
    $edomNote = trim($_POST['edom_note'] ?? 'Sangat baik dalam membimbing mahasiswa.');
    if ($recId > 0) {
        $stmt = $conn->prepare("UPDATE krs_records SET krs_status=?, attendance_count=?, task_score=?, uts_score=?, uas_score=?, edom_score=?, task_status=?, edom_note=? WHERE id=?");
        $stmt->bind_param("siddddssi", $statusKrs, $hadir, $tugas, $uts, $uas, $edom, $taskStatus, $edomNote, $recId);
        $stmt->execute();
        setFlash("Data KRS, Presensi, Nilai & Evaluasi berhasil diperbarui!", "success");
    } else {
        $targetUserId = (int)($_POST['user_id'] ?? ($activeUser['id'] ?? 1));
        $courseId = (int)($_POST['course_id'] ?? 1);
        $cRow = $conn->query("SELECT semester FROM courses WHERE id = $courseId")->fetch_assoc();
        $sem = $cRow ? (int)$cRow['semester'] : 1;
        $stmt = $conn->prepare("INSERT INTO krs_records (user_id, course_id, semester, krs_status, attendance_count, attendance_total, task_score, uts_score, uas_score, task_status, edom_score, edom_note) VALUES (?, ?, ?, ?, ?, 14, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisidddsds", $targetUserId, $courseId, $sem, $statusKrs, $hadir, $tugas, $uts, $uas, $taskStatus, $edom, $edomNote);
        $stmt->execute();
        setFlash("Mata kuliah baru berhasil ditambahkan ke KRS!", "success");
    }
    $redirectTab = $_POST['redirect_tab'] ?? 'nilai';
    header("Location: index.php?tab=" . urlencode($redirectTab));
    exit;
}
if (isset($_GET['delete_krs'])) {
    $delId = (int)$_GET['delete_krs'];
    $conn->query("DELETE FROM krs_records WHERE id = $delId");
    setFlash("Data KRS mata kuliah berhasil dihapus.", "success");
    header("Location: index.php?tab=" . urlencode($_GET['tab'] ?? 'nilai'));
    exit;
}
// ============================================================================
// 4. AMBIL DATA UNTUK TAMPILAN UI & CETAK
// ============================================================================
$allUsers = $conn->query("SELECT * FROM users ORDER BY FIELD(role,'ADMIN_AKADEMIK','MAHASISWA','DOSEN'), id ASC")->fetch_all(MYSQLI_ASSOC);
$allFaculties = $conn->query("SELECT * FROM faculties ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$allProdis = $conn->query("SELECT p.*, f.name AS faculty_name FROM prodis p JOIN faculties f ON p.faculty_id = f.id ORDER BY p.id ASC")->fetch_all(MYSQLI_ASSOC);
$allAdvisors = $conn->query("SELECT id, full_name, faculty_id FROM users WHERE role = 'DOSEN' ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$statFak = count($allFaculties);
$statProdi = count($allProdis);
$statAkun = count($allUsers);
$statDsn = (int)$conn->query("SELECT COUNT(*) AS c FROM users WHERE role='DOSEN'")->fetch_assoc()['c'];
$statMhs = (int)$conn->query("SELECT COUNT(*) AS c FROM users WHERE role='MAHASISWA'")->fetch_assoc()['c'];
$statKelas = (int)$conn->query("SELECT COUNT(*) AS c FROM courses")->fetch_assoc()['c'];
$activeTab = $_GET['tab'] ?? 'nilai';
$validTabs = ['kampus', 'pengguna', 'jadwal', 'nilai', 'profil', 'sql'];
if (!in_array($activeTab, $validTabs)) {
    $activeTab = 'nilai';
}
$activeUserId = $activeUser ? (int)$activeUser['id'] : 0;
$activeSem = $activeUser ? (int)$activeUser['semester'] : 1;
$activeFacId = $activeUser ? (int)$activeUser['faculty_id'] : 1;
$isStudent = ($activeUser && $activeUser['role'] === 'MAHASISWA');
$krsWhere = $isStudent ? "WHERE kr.user_id = $activeUserId AND kr.semester = $activeSem" : "";
$krsList = $conn->query("SELECT kr.*, u.full_name AS student_name, u.nim_nidn, u.semester AS user_sem, u.faculty_id,
                                f.code AS fac_code, f.name AS fac_name, p.code AS prodi_code, p.name AS prodi_name,
                                c.code AS course_code, c.name AS course_name, c.sks, c.lecturer_name, c.schedule_day, c.schedule_time, c.room, c.task_title
                         FROM krs_records kr
                         JOIN users u ON kr.user_id = u.id
                         JOIN courses c ON kr.course_id = c.id
                         LEFT JOIN faculties f ON u.faculty_id = f.id
                         LEFT JOIN prodis p ON u.prodi_id = p.id
                         $krsWhere
                         ORDER BY kr.semester ASC, kr.id ASC")->fetch_all(MYSQLI_ASSOC);
$transWhere = $isStudent ? "WHERE kr.user_id = $activeUserId" : "";
$transcriptList = $conn->query("SELECT kr.*, u.full_name AS student_name, u.nim_nidn, c.code AS course_code, c.name AS course_name, c.sks, p.code AS prodi_code
                                FROM krs_records kr
                                JOIN users u ON kr.user_id = u.id
                                JOIN courses c ON kr.course_id = c.id
                                LEFT JOIN prodis p ON u.prodi_id = p.id
                                $transWhere
                                ORDER BY kr.semester ASC, c.code ASC")->fetch_all(MYSQLI_ASSOC);
$modalCourseSql = $isStudent
    ? "SELECT * FROM courses WHERE faculty_id = $activeFacId ORDER BY semester ASC, code ASC"
    : "SELECT * FROM courses ORDER BY faculty_id ASC, semester ASC, code ASC";
$modalCourses = $conn->query($modalCourseSql)->fetch_all(MYSQLI_ASSOC);
$tanggalCetak = date('d F Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIAKAD UCDN — Sistem Informasi Akademik Terpadu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    :root {
      --navy-dark: #0f294a;
      --orange-accent: #f97316;
      --bg-page: #f1f5f9;
      --border-color: #e2e8f0;
      --text-dark: #0f172a;
      --text-muted: #64748b;
      --green-btn: #15803d;
      --amber-btn: #d97706;
      --red-btn: #dc2626;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg-page);
      color: var(--text-dark);
      font-size: 14px;
      line-height: 1.5;
    }
    .mono { font-family: 'JetBrains Mono', monospace; }
    .top-header {
      background: #ffffff;
      border-bottom: 1px solid var(--border-color);
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 14px;
    }
    .brand-box { display: flex; align-items: center; gap: 12px; }
    .brand-shield {
      width: 44px; height: 44px; border-radius: 10px;
      background: linear-gradient(135deg, #0f294a 55%, #f97316 55%);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-size: 1.25rem;
      box-shadow: 0 3px 10px rgba(15, 41, 74, 0.2);
    }
    .brand-title { font-size: 1.15rem; font-weight: 800; color: var(--navy-dark); line-height: 1.1; }
    .brand-sub { font-size: 0.78rem; color: var(--text-muted); font-weight: 600; }
    .brand-tag { font-size: 0.65rem; color: var(--orange-accent); font-weight: 800; letter-spacing: 0.05em; }
    .header-controls { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .account-switcher-box {
      display: flex; align-items: center; gap: 8px;
      background: #f8fafc; border: 1px solid #cbd5e1;
      padding: 5px 10px; border-radius: 8px;
    }
    .account-switcher-box label { font-size: 0.78rem; font-weight: 700; color: var(--text-muted); }
    .account-switcher-box select {
      border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 10px;
      font-family: inherit; font-size: 0.8rem; font-weight: 600;
      background: #fff; color: var(--text-dark);
    }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      padding: 7px 14px; border-radius: 7px; font-family: inherit;
      font-size: 0.8rem; font-weight: 700; border: 1px solid transparent;
      cursor: pointer; text-decoration: none; transition: all 0.18s ease;
    }
    .btn:hover { opacity: 0.92; transform: translateY(-1px); }
    .btn-light { background: #fff; border-color: #cbd5e1; color: #334155; }
    .btn-red { background: var(--red-btn); color: #fff; }
    .btn-green { background: var(--green-btn); color: #fff; }
    .btn-amber { background: var(--amber-btn); color: #fff; }
    .btn-navy { background: var(--navy-dark); color: #fff; }
    .btn-sm { padding: 4px 10px; font-size: 0.74rem; border-radius: 5px; }
    .main-navbar {
      background: var(--navy-dark);
      padding: 0 28px;
      display: flex;
      align-items: center;
      gap: 4px;
      overflow-x: auto;
      border-bottom: 3px solid #0b1f3a;
    }
    .nav-tab {
      color: #cbd5e1; text-decoration: none; padding: 13px 16px;
      font-size: 0.82rem; font-weight: 600; white-space: nowrap;
      border-bottom: 3px solid transparent; margin-bottom: -3px;
      transition: all 0.18s ease;
    }
    .nav-tab:hover { color: #ffffff; background: rgba(255, 255, 255, 0.06); }
    .nav-tab.active {
      color: #ffffff; background: rgba(255, 255, 255, 0.1);
      border-bottom-color: var(--orange-accent); font-weight: 700;
    }
    .container { max-width: 1280px; margin: 20px auto; padding: 0 20px; }
    .status-strip {
      background: #ffffff; border: 1px solid var(--border-color);
      border-radius: 10px; padding: 11px 18px;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 10px; margin-bottom: 16px; font-size: 0.82rem;
    }
    .role-pill {
      background: #e2e8f0; color: #1e293b; padding: 2px 8px;
      border-radius: 5px; font-weight: 700; font-size: 0.72rem;
    }
    .stats-row {
      display: grid; grid-template-columns: repeat(4, 1fr);
      gap: 14px; margin-bottom: 18px;
    }
    .stat-card {
      background: #ffffff; border: 1px solid var(--border-color);
      border-radius: 10px; padding: 16px 20px;
    }
    .stat-label { font-size: 0.72rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.03em; }
    .stat-val { font-size: 1.55rem; font-weight: 800; color: var(--navy-dark); margin: 3px 0; }
    .stat-sub { font-size: 0.76rem; font-weight: 600; color: #16a34a; }
    .panel-card {
      background: #ffffff; border: 1px solid var(--border-color);
      border-radius: 12px; padding: 20px; margin-bottom: 20px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .panel-header {
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px; margin-bottom: 16px;
    }
    .panel-title { font-size: 1.05rem; font-weight: 800; color: var(--navy-dark); }
    .table-wrap { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
    th { background: #f8fafc; color: #475569; font-weight: 700; font-size: 0.76rem; }
    tr:hover td { background: #f8fafc; }
    .badge-approved {
      display: inline-block; background: #dcfce7; color: #166534;
      border: 1px solid #86efac; padding: 3px 9px; border-radius: 999px;
      font-size: 0.7rem; font-weight: 800;
    }
    .badge-status {
      display: inline-block; padding: 3px 10px; border-radius: 999px;
      font-size: 0.72rem; font-weight: 800;
    }
    .st-Aktif { background: #dcfce7; color: #166534; }
    .st-Lulus { background: #dbeafe; color: #1e40af; }
    .st-Cuti { background: #fef3c7; color: #92400e; }
    .st-Tidak { background: #fee2e2; color: #991b1b; }
    .flash-banner {
      padding: 12px 16px; border-radius: 9px; margin-bottom: 16px;
      font-size: 0.84rem; font-weight: 600;
      display: flex; align-items: center; justify-content: space-between;
    }
    .flash-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
    .flash-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
    .profile-grid {
      display: grid; grid-template-columns: 310px 1fr;
      gap: 20px; align-items: start;
    }
    .form-row-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .form-group { margin-bottom: 13px; }
    .form-group label {
      display: block; font-size: 0.78rem; font-weight: 700;
      color: #334155; margin-bottom: 5px;
    }
    .form-control {
      width: 100%; padding: 8px 11px; border: 1px solid #cbd5e1;
      border-radius: 7px; font-family: inherit; font-size: 0.83rem;
      background: #fff; color: var(--text-dark);
    }
    .form-control:focus {
      outline: none; border-color: var(--navy-dark);
      box-shadow: 0 0 0 3px rgba(15, 41, 74, 0.12);
    }
    .avatar-card {
      text-align: center; border: 1px solid var(--border-color);
      border-radius: 12px; padding: 20px; background: #f8fafc;
    }
    .avatar-preview {
      width: 118px; height: 118px; border-radius: 50%; object-fit: cover;
      border: 3px solid var(--navy-dark); margin: 0 auto 12px;
      display: block; background: #e2e8f0;
    }
    .auth-container {
      min-height: 100vh; display: flex; align-items: center; justify-content: center;
      padding: 24px; background: linear-gradient(135deg, #0f294a 0%, #1e3a8a 100%);
    }
    .auth-box {
      width: 100%; max-width: 460px; background: #ffffff;
      border-radius: 14px; padding: 28px; box-shadow: 0 20px 45px rgba(0, 0, 0, 0.3);
    }
    .auth-box.wide { max-width: 680px; }
    .modal-bg {
      display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6);
      z-index: 999; align-items: center; justify-content: center; padding: 16px;
    }
    .modal-bg.open { display: flex; }
    .modal-dialog {
      background: #fff; border-radius: 12px; width: 100%; max-width: 540px;
      padding: 22px; box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    }
    pre.sql-viewer {
      background: #0f172a; color: #e2e8f0; padding: 16px; border-radius: 10px;
      font-family: 'JetBrains Mono', monospace; font-size: 0.78rem;
      overflow-x: auto; line-height: 1.6;
    }
    /* ========================================================================
       ELEMEN KHUSUS CETAK RESMI (HIDDEN DI LAYAR, TAMPIL FULL SAAT PRINT)
       ======================================================================== */
    .print-only-block { display: none; }
    .kop-surat {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 3px double #0f294a;
      padding-bottom: 12px;
      margin-bottom: 16px;
    }
    .kop-left { display: flex; align-items: center; gap: 14px; }
    .kop-logo {
      width: 54px; height: 54px; border-radius: 12px;
      background: #0f294a; color: #ffffff;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem; font-weight: 800;
    }
    .kop-univ { font-size: 15px; font-weight: 800; color: #0f294a; letter-spacing: 0.02em; }
    .kop-sub { font-size: 11px; color: #334155; font-weight: 600; }
    .kop-addr { font-size: 10px; color: #64748b; }
    .kop-doc-badge {
      border: 1.5px solid #0f294a;
      padding: 6px 12px;
      border-radius: 6px;
      text-align: right;
      font-size: 10px;
      font-weight: 700;
      color: #0f294a;
    }
    .print-student-meta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px 20px;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 10px 14px;
      margin-bottom: 16px;
      font-size: 11px;
    }
    .print-student-meta div span {
      display: inline-block;
      width: 145px;
      color: #475569;
      font-weight: 600;
    }
    .print-profile-top {
      display: flex;
      align-items: center;
      gap: 18px;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      padding: 14px 18px;
      margin-bottom: 16px;
    }
    .print-profile-photo {
      width: 96px;
      height: 114px;
      object-fit: cover;
      border-radius: 8px;
      border: 2px solid #0f294a;
      background: #e2e8f0;
    }
    .print-biodata-table th {
      width: 34%;
      background: #f8fafc !important;
      color: #334155 !important;
      font-weight: 700;
    }
    .print-biodata-table td {
      color: #0f172a !important;
      font-weight: 500;
    }
    .print-signatures {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      margin-top: 24px;
      padding-top: 10px;
      font-size: 11px;
      text-align: center;
      page-break-inside: avoid;
    }
    .sig-space { height: 58px; }
    @media print {
      @page {
        size: A4 portrait;
        margin: 10mm 12mm;
      }
      body {
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 11px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .top-header,
      .main-navbar,
      .status-strip,
      .stats-row,
      .flash-banner,
      .no-print,
      .modal-bg,
      .screen-only-profile {
        display: none !important;
      }
      .print-only-block {
        display: block !important;
      }
      .container {
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .panel-card {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        padding: 12px 14px !important;
        margin-bottom: 14px !important;
        page-break-inside: avoid;
      }
      .panel-header {
        margin-bottom: 10px !important;
      }
      .panel-title {
        font-size: 13px !important;
        color: #0f294a !important;
      }
      .table-wrap {
        overflow: visible !important;
      }
      table {
        width: 100% !important;
        font-size: 10.5px !important;
        border-collapse: collapse !important;
      }
      th, td {
        padding: 7px 8px !important;
        border-bottom: 1px solid #cbd5e1 !important;
      }
      th {
        background: #f1f5f9 !important;
        color: #334155 !important;
        border-top: 1px solid #cbd5e1 !important;
      }
      .badge-approved {
        background: #dcfce7 !important;
        color: #166534 !important;
        border: 1px solid #86efac !important;
        padding: 2px 7px !important;
        font-size: 9.5px !important;
      }
    }
    @media (max-width: 960px) {
      .stats-row { grid-template-columns: repeat(2, 1fr); }
      .profile-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
      .stats-row, .form-row-2 { grid-template-columns: 1fr; }
      .top-header, .main-navbar { padding-left: 14px; padding-right: 14px; }
    }
  </style>
</head>
<body>
<?php if (!$activeUser || !empty($_SESSION['show_auth_screen'])): 
    $authMode = $_SESSION['auth_mode'] ?? 'login';
    $prefillEmail = $_SESSION['prefill_login'] ?? '';
?>
  <!-- ======================================================================
       HALAMAN LOGIN & DAFTAR AKUN MAHASISWA BARU
       ====================================================================== -->
  <div class="auth-container">
    <div class="auth-box" id="loginView" style="<?= $authMode === 'register' ? 'display:none;' : '' ?>">
      <div class="brand-box" style="margin-bottom:18px;">
        <div class="brand-shield"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
          <div class="brand-title">SIAKAD UCDN</div>
          <div class="brand-sub">Universitas Cakrawala Digital Nusantara</div>
          <div class="brand-tag">LOGIN PORTAL KENDALI MAHASISWA</div>
        </div>
      </div>
      <?php if ($flashMsg): ?>
        <div class="flash-banner <?= $flashType === 'error' ? 'flash-error' : 'flash-success' ?>">
          <span><?= htmlspecialchars($flashMsg) ?></span>
        </div>
      <?php endif; ?>
      <form method="POST" action="index.php">
        <input type="hidden" name="action" value="login_account" />
        <div class="form-group">
          <label>Email Akademik atau NIM</label>
          <input type="text" name="login_identifier" class="form-control" value="<?= htmlspecialchars($prefillEmail) ?>" placeholder="Masukkan email akademik atau NIM" required />
        </div>
        <div class="form-group">
          <label>Password Akun</label>
          <input type="password" name="login_password" class="form-control" placeholder="Masukkan password akun" required />
        </div>
        <button type="submit" class="btn btn-navy" style="width:100%; padding:10px;">
          <i class="fa-solid fa-right-to-bracket"></i> Login &amp; Masuk ke Sistem
        </button>
      </form>
      <div style="margin-top:16px; text-align:center; font-size:0.83rem; color:#475569;">
        Belum punya akun?
        <button type="button" onclick="toggleAuthBox('register')" style="background:none;border:none;color:#ea580c;font-weight:800;cursor:pointer;text-decoration:underline;">
          Daftar Akun Baru
        </button>
      </div>
      <div style="margin-top:10px; text-align:center;">
        <a href="index.php?action=reset_demo" style="font-size:0.75rem; color:#64748b;">Masuk langsung sebagai Demo Admin/Mahasiswa</a>
      </div>
    </div>
    <div class="auth-box wide" id="registerView" style="<?= $authMode === 'register' ? '' : 'display:none;' ?>">
      <div class="brand-box" style="margin-bottom:16px;">
        <div class="brand-shield"><i class="fa-solid fa-user-plus"></i></div>
        <div>
          <div class="brand-title">Pendaftaran Akun Mahasiswa Baru</div>
          <div class="brand-sub">Isi biodata akademik awal Anda, lalu login setelah mendaftar</div>
        </div>
      </div>
      <?php if ($flashMsg && $authMode === 'register'): ?>
        <div class="flash-banner flash-error"><span><?= htmlspecialchars($flashMsg) ?></span></div>
      <?php endif; ?>
      <form method="POST" action="index.php">
        <input type="hidden" name="action" value="register_account" />
        <div class="form-row-2">
          <div class="form-group">
            <label>Nama Lengkap *</label>
            <input type="text" name="full_name" class="form-control" placeholder="Nama lengkap mahasiswa" required />
          </div>
          <div class="form-group">
            <label>Nomor Induk Mahasiswa (NIM) Demo *</label>
            <div style="display:flex; gap:6px;">
              <input type="text" name="nim_nidn" id="regNimInput" class="form-control mono" value="2026010<?= rand(100,999) ?>" required />
              <button type="button" class="btn btn-light btn-sm" onclick="document.getElementById('regNimInput').value='20260'+Math.floor(10000+Math.random()*89999)">Auto</button>
            </div>
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Fakultas (6 Fakultas Berbeda) *</label>
            <select name="faculty_id" id="regFacultySelect" class="form-control" onchange="syncFacultyDropdowns('reg')" required>
              <?php foreach ($allFaculties as $f): ?>
                <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Program Studi (Sesuai Fakultas) *</label>
            <select name="prodi_id" id="regProdiSelect" class="form-control" required></select>
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Dosen Pembimbing Akademik (Sesuai Fakultas) *</label>
            <select name="advisor_name" id="regAdvisorSelect" class="form-control" required></select>
          </div>
          <div class="form-group">
            <label>Semester Aktif (1–8) *</label>
            <select name="semester" class="form-control" required>
              <?php for ($s = 1; $s <= 8; $s++): ?>
                <option value="<?= $s ?>">Semester <?= $s ?> (Paket KRS Semester <?= $s ?>)</option>
              <?php endfor; ?>
            </select>
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Email Akademik *</label>
            <input type="email" name="email" class="form-control" placeholder="nama@student.ucdn.ac.id" required />
          </div>
          <div class="form-group">
            <label>Nomor Telepon / WhatsApp *</label>
            <input type="tel" name="phone" class="form-control" placeholder="081234567890" required />
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Tahun Angkatan *</label>
            <select name="cohort_year" class="form-control">
              <option value="2026" selected>2026</option>
              <option value="2025">2025</option>
              <option value="2024">2024</option>
              <option value="2023">2023</option>
            </select>
          </div>
          <div class="form-group">
            <label>Alamat *</label>
            <input type="text" name="address" class="form-control" placeholder="Alamat tempat tinggal" required />
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Password Akun *</label>
            <input type="password" name="password" class="form-control" placeholder="Buat password" required />
          </div>
          <div class="form-group">
            <label>Konfirmasi Password *</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required />
          </div>
        </div>
        <button type="submit" class="btn btn-green" style="width:100%; padding:10px;">
          <i class="fa-solid fa-check-circle"></i> Daftar Akun &amp; Lanjut ke Login
        </button>
      </form>
      <div style="margin-top:14px; text-align:center; font-size:0.83rem; color:#475569;">
        Sudah punya akun?
        <button type="button" onclick="toggleAuthBox('login')" style="background:none;border:none;color:#0f294a;font-weight:800;cursor:pointer;text-decoration:underline;">
          Kembali ke Halaman Login
        </button>
      </div>
    </div>
  </div>
<?php else: ?>
  <!-- ======================================================================
       PORTAL UTAMA SIAKAD UCDN (6 TAB TERINTEGRASI + CETAK FULL PROFIL & NILAI)
       ====================================================================== -->
  <header class="top-header">
    <div class="brand-box">
      <div class="brand-shield"><i class="fa-solid fa-book-open"></i></div>
      <div>
        <div class="brand-title">SIAKAD UCDN</div>
        <div class="brand-sub">Universitas Cakrawala Digital Nusantara</div>
        <div class="brand-tag">SISTEM INFORMASI AKADEMIK TERPADU</div>
      </div>
    </div>
    <div class="header-controls">
      <form method="POST" action="index.php" class="account-switcher-box">
        <input type="hidden" name="action" value="switch_user" />
        <input type="hidden" name="current_tab" value="<?= htmlspecialchars($activeTab) ?>" />
        <label for="switchUserSelect">Akun Aktif:</label>
        <select name="switch_user_id" id="switchUserSelect" onchange="this.form.submit()">
          <?php foreach ($allUsers as $u): ?>
            <option value="<?= $u['id'] ?>" <?= ((int)$u['id'] === (int)$activeUser['id']) ? 'selected' : '' ?>>
              [<?= $u['role'] ?>] <?= htmlspecialchars($u['full_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
      <a href="index.php?action=reset_demo" class="btn btn-light" onclick="return confirm('Reset semua data kembali ke pengaturan awal demo?')">Reset Data Awal</a>
      <a href="index.php?action=logout" class="btn btn-red">Keluar / Login</a>
    </div>
  </header>
  <nav class="main-navbar">
    <a href="index.php?tab=kampus" class="nav-tab <?= $activeTab === 'kampus' ? 'active' : '' ?>">1. Kampus, Fakultas &amp; Prodi</a>
    <a href="index.php?tab=pengguna" class="nav-tab <?= $activeTab === 'pengguna' ? 'active' : '' ?>">2. Pengguna, Dosen &amp; Mahasiswa</a>
    <a href="index.php?tab=jadwal" class="nav-tab <?= $activeTab === 'jadwal' ? 'active' : '' ?>">3. Jadwal, Presensi &amp; Tugas</a>
    <a href="index.php?tab=nilai" class="nav-tab <?= $activeTab === 'nilai' ? 'active' : '' ?>">4. KRS, Nilai, KHS &amp; Transkrip</a>
    <a href="index.php?tab=profil" class="nav-tab <?= $activeTab === 'profil' ? 'active' : '' ?>">5. Profil User &amp; Keamanan</a>
    <a href="index.php?tab=sql" class="nav-tab <?= $activeTab === 'sql' ? 'active' : '' ?>">6. Struktur Database SQL</a>
  </nav>
  <main class="container">
    <div class="status-strip">
      <div>
        <strong>Status Sistem:</strong> Terhubung (<span class="mono">siakad_ucdn_demo</span>)
        &bull; <strong>Fakultas / Prodi:</strong> <span style="color:#0f294a;font-weight:700;"><?= htmlspecialchars(($activeUser['faculty_code'] ?? '') . ' - ' . ($activeUser['prodi_name'] ?? '-')) ?></span>
        &bull; <strong>Semester Aktif:</strong> <span style="color:#ea580c;font-weight:800;">Semester <?= (int)$activeUser['semester'] ?></span>
        &bull; <strong>Status:</strong> <span class="badge-status st-<?= explode(' ', $activeUser['academic_status'])[0] ?>"><?= htmlspecialchars($activeUser['academic_status']) ?></span>
      </div>
      <div style="display:flex; align-items:center; gap:8px;">
        <img src="<?= htmlspecialchars($activeUser['avatar_url']) ?>" alt="Avatar" style="width:26px;height:26px;border-radius:50%;object-fit:cover;border:1px solid #cbd5e1;" />
        <span><strong>Pengguna:</strong> <?= htmlspecialchars($activeUser['full_name']) ?></span>
        <span class="role-pill"><?= htmlspecialchars($activeUser['role']) ?></span>
      </div>
    </div>
    <?php if ($flashMsg): ?>
      <div class="flash-banner <?= $flashType === 'error' ? 'flash-error' : 'flash-success' ?>">
        <span><i class="fa-solid <?= $flashType === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i> <?= htmlspecialchars($flashMsg) ?></span>
      </div>
    <?php endif; ?>
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">FAKULTAS &amp; PRODI</div>
        <div class="stat-val"><?= $statFak ?> Fak / <?= $statProdi ?> Prodi</div>
        <div class="stat-sub">Kurikulum Spesifik Per Fakultas</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">TOTAL AKUN PENGGUNA</div>
        <div class="stat-val"><?= $statAkun ?> Akun</div>
        <div class="stat-sub">Daftar &amp; Login Aktif</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">DOSEN &amp; MAHASISWA</div>
        <div class="stat-val"><?= $statDsn ?> Dsn / <?= $statMhs ?> Mhs</div>
        <div class="stat-sub">Terhubung Relasional</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">KELAS &amp; KRS AKTIF</div>
        <div class="stat-val"><?= $statKelas ?> MK / <?= count($krsList) ?> KRS</div>
        <div class="stat-sub"><?= htmlspecialchars($activeUser['faculty_code'] ?? 'UCDN') ?> • Semester <?= (int)$activeUser['semester'] ?></div>
      </div>
    </div>
    <!-- ====================================================================
         TAB 1: KAMPUS, FAKULTAS & PRODI
         ==================================================================== -->
    <?php if ($activeTab === 'kampus'): ?>
      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">Daftar 6 Fakultas, Program Studi &amp; Kurikulum Terintegrasi</div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Fakultas</th>
                <th>Dekan Fakultas</th>
                <th>Program Studi</th>
                <th>Kurikulum</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allFaculties as $f): 
                $fid = (int)$f['id'];
                $fProdis = array_filter($allProdis, fn($p) => (int)$p['faculty_id'] === $fid);
                $mkCount = (int)$conn->query("SELECT COUNT(*) AS c FROM courses WHERE faculty_id = $fid")->fetch_assoc()['c'];
              ?>
                <tr>
                  <td class="mono"><strong><?= htmlspecialchars($f['code']) ?></strong></td>
                  <td><strong><?= htmlspecialchars($f['name']) ?></strong></td>
                  <td><?= htmlspecialchars($f['dean']) ?></td>
                  <td>
                    <?php foreach ($fProdis as $fp): ?>
                      <span class="role-pill" style="margin:2px;display:inline-block;"><?= htmlspecialchars($fp['degree'] . ' ' . $fp['name']) ?></span>
                    <?php endforeach; ?>
                  </td>
                  <td><span class="badge-approved"><?= $mkCount ?> Mata Kuliah (Sem. 1–8)</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <!-- ====================================================================
         TAB 2: PENGGUNA, DOSEN & MAHASISWA
         ==================================================================== -->
    <?php elseif ($activeTab === 'pengguna'): ?>
      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">Direktori Pengguna, Dosen Pembimbing &amp; Mahasiswa Terdaftar</div>
          <a href="index.php?action=logout" class="btn btn-green no-print">+ Daftar Akun Mahasiswa Baru</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Foto</th>
                <th>Nama &amp; NIM/NIDN</th>
                <th>Peran</th>
                <th>Fakultas &amp; Prodi</th>
                <th>Sem. / Angkatan</th>
                <th>Status Akademik</th>
                <th>Dosen Pembimbing (DPA)</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $usersFull = $conn->query("SELECT u.*, f.name AS fname, p.name AS pname FROM users u LEFT JOIN faculties f ON u.faculty_id=f.id LEFT JOIN prodis p ON u.prodi_id=p.id ORDER BY u.id ASC")->fetch_all(MYSQLI_ASSOC);
              foreach ($usersFull as $uf): ?>
                <tr>
                  <td><img src="<?= htmlspecialchars($uf['avatar_url']) ?>" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;" /></td>
                  <td>
                    <strong><?= htmlspecialchars($uf['full_name']) ?></strong><br>
                    <span class="mono" style="font-size:0.75rem;color:#64748b;"><?= htmlspecialchars($uf['nim_nidn']) ?></span>
                  </td>
                  <td><span class="role-pill"><?= htmlspecialchars($uf['role']) ?></span></td>
                  <td>
                    <?= htmlspecialchars($uf['fname'] ?? '-') ?><br>
                    <small style="color:#475569;"><?= htmlspecialchars($uf['pname'] ?? '-') ?></small>
                  </td>
                  <td>Sem. <?= (int)$uf['semester'] ?> / <?= (int)$uf['cohort_year'] ?></td>
                  <td><span class="badge-status st-<?= explode(' ', $uf['academic_status'])[0] ?>"><?= htmlspecialchars($uf['academic_status']) ?></span></td>
                  <td><small><?= htmlspecialchars($uf['advisor_name'] ?: '-') ?></small></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <!-- ====================================================================
         TAB 3: JADWAL, PRESENSI & TUGAS
         ==================================================================== -->
    <?php elseif ($activeTab === 'jadwal'): ?>
      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">
            Kelas, Jadwal, Presensi &amp; Tugas — <?= htmlspecialchars($activeUser['prodi_name'] ?? 'Semua Prodi') ?> (Semester <?= (int)$activeUser['semester'] ?>)
          </div>
          <div class="no-print" style="display:flex; gap:8px;">
            <button type="button" class="btn btn-navy btn-sm" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak Jadwal</button>
            <a href="index.php?tab=profil" class="btn btn-light btn-sm">Ubah Fakultas / Semester</a>
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Kode &amp; Mata Kuliah</th>
                <th>Dosen Pengampu</th>
                <th>Jadwal &amp; Ruang Kelas</th>
                <th>Presensi Kehadiran</th>
                <th>Tugas Terstruktur</th>
                <th>Status Tugas</th>
                <th class="no-print">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($krsList as $row): 
                $pct = $row['attendance_total'] > 0 ? round(($row['attendance_count'] / $row['attendance_total']) * 100) : 100;
              ?>
                <tr>
                  <td>
                    <strong class="mono"><?= htmlspecialchars($row['course_code']) ?></strong> — <strong><?= htmlspecialchars($row['course_name']) ?></strong><br>
                    <small style="color:#64748b;"><?= htmlspecialchars($row['student_name']) ?> • <?= htmlspecialchars($row['prodi_name'] ?? '') ?> (Sem. <?= (int)$row['semester'] ?>)</small>
                  </td>
                  <td><?= htmlspecialchars($row['lecturer_name']) ?></td>
                  <td>
                    <strong><?= htmlspecialchars($row['schedule_day']) ?></strong>, <?= htmlspecialchars($row['schedule_time']) ?><br>
                    <span class="role-pill"><?= htmlspecialchars($row['room']) ?></span>
                  </td>
                  <td><strong><?= (int)$row['attendance_count'] ?>/<?= (int)$row['attendance_total'] ?></strong> (<?= $pct ?>%)</td>
                  <td>
                    <?= htmlspecialchars($row['task_title']) ?><br>
                    <small>Nilai Tugas: <strong><?= number_format((float)$row['task_score'], 2) ?></strong></small>
                  </td>
                  <td><span class="badge-approved"><?= htmlspecialchars($row['task_status']) ?></span></td>
                  <td class="no-print">
                    <button type="button" class="btn btn-amber btn-sm" onclick='openEditModal(<?= json_encode($row) ?>, "jadwal")'>Edit</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <!-- ====================================================================
         TAB 4: KRS, NILAI, KHS & TRANSKRIP (FULL CETAK SEPERTI DI GAMBAR)
         ==================================================================== -->
    <?php elseif ($activeTab === 'nilai'): ?>
      <!-- KOP SURAT & IDENTITAS MAHASISWA KHUSUS SAAT CETAK -->
      <div class="print-only-block">
        <div class="kop-surat">
          <div class="kop-left">
            <div class="kop-logo"><i class="fa-solid fa-graduation-cap"></i></div>
            <div>
              <div class="kop-univ">UNIVERSITAS CAKRAWALA DIGITAL NUSANTARA (UCDN)</div>
              <div class="kop-sub">SISTEM INFORMASI AKADEMIK TERPADU (SIAKAD UCDN)</div>
              <div class="kop-addr">Kampus Terpadu UCDN • Website: www.ucdn.ac.id • Email: akademik@ucdn.ac.id</div>
            </div>
          </div>
          <div class="kop-doc-badge">
            DOKUMEN AKADEMIK RESMI<br>
            KHS &amp; TRANSKRIP NILAI
          </div>
        </div>
        <div class="print-student-meta">
          <div><span>Nama Mahasiswa</span>: <strong><?= htmlspecialchars($activeUser['full_name']) ?></strong></div>
          <div><span>Fakultas</span>: <strong><?= htmlspecialchars($activeUser['faculty_name'] ?? '-') ?></strong></div>
          <div><span>NIM / ID Akademik</span>: <strong class="mono"><?= htmlspecialchars($activeUser['nim_nidn']) ?></strong></div>
          <div><span>Program Studi</span>: <strong><?= htmlspecialchars(($activeUser['prodi_degree'] ?? 'S1') . ' ' . ($activeUser['prodi_name'] ?? '-')) ?></strong></div>
          <div><span>Semester / Angkatan</span>: <strong>Semester <?= (int)$activeUser['semester'] ?> / <?= (int)$activeUser['cohort_year'] ?></strong></div>
          <div><span>Dosen Pembimbing (DPA)</span>: <strong><?= htmlspecialchars($activeUser['advisor_name'] ?: '-') ?></strong></div>
        </div>
      </div>
      <!-- PANEL 1: KRS, PRESENSI, NILAI & EVALUASI DOSEN -->
      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">
            KRS, Presensi, Nilai &amp; Evaluasi Dosen — <?= htmlspecialchars($activeUser['prodi_name'] ?? 'Semua Prodi') ?> (Semester <?= (int)$activeUser['semester'] ?>)
          </div>
          <div class="no-print" style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" class="btn btn-navy" onclick="window.print()">
              <i class="fa-solid fa-print"></i> Cetak Nilai, KHS &amp; Transkrip
            </button>
            <button type="button" class="btn btn-green" onclick="openAddModal()">+ Tambah KRS &amp; Input Nilai</button>
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Mahasiswa (NIM)</th>
                <th>Mata Kuliah (Sesuai Fakultas &amp; Prodi)</th>
                <th>SKS</th>
                <th>Status KRS</th>
                <th>Hadir</th>
                <th>Tugas / UTS / UAS</th>
                <th>Akhir (Huruf)</th>
                <th>EDOM</th>
                <th class="no-print">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $semTotalSks = 0;
              $semTotalBobot = 0;
              foreach ($krsList as $row):
                $akhir = ($row['task_score'] * 0.30) + ($row['uts_score'] * 0.30) + ($row['uas_score'] * 0.40);
                [$huruf, $bobot] = getGradeLetter($akhir);
                $semTotalSks += (int)$row['sks'];
                $semTotalBobot += ($bobot * (int)$row['sks']);
              ?>
                <tr>
                  <td>
                    <strong><?= htmlspecialchars($row['student_name']) ?></strong><br>
                    <span class="mono" style="font-size:0.75rem;color:#64748b;"><?= htmlspecialchars($row['nim_nidn']) ?></span>
                  </td>
                  <td>
                    <strong class="mono"><?= htmlspecialchars($row['course_code']) ?></strong> — <?= htmlspecialchars($row['course_name']) ?><br>
                    <small style="color:#64748b;"><?= htmlspecialchars($row['prodi_name'] ?? '') ?> • Dosen: <?= htmlspecialchars($row['lecturer_name']) ?></small>
                  </td>
                  <td><?= (int)$row['sks'] ?></td>
                  <td><span class="badge-approved"><?= htmlspecialchars($row['krs_status']) ?></span></td>
                  <td><?= (int)$row['attendance_count'] ?>/<?= (int)$row['attendance_total'] ?></td>
                  <td><?= number_format((float)$row['task_score'], 2) ?> / <?= number_format((float)$row['uts_score'], 2) ?> / <?= number_format((float)$row['uas_score'], 2) ?></td>
                  <td><strong><?= number_format($akhir, 2) ?> (<?= $huruf ?>)</strong></td>
                  <td><?= number_format((float)$row['edom_score'], 2) ?>/5</td>
                  <td class="no-print" style="white-space:nowrap;">
                    <button type="button" class="btn btn-amber btn-sm" onclick='openEditModal(<?= json_encode($row) ?>, "nilai")'>Edit</button>
                    <a href="index.php?tab=nilai&delete_krs=<?= (int)$row['id'] ?>" class="btn btn-red btn-sm" onclick="return confirm('Hapus mata kuliah ini dari KRS?')">Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php $ips = $semTotalSks > 0 ? ($semTotalBobot / $semTotalSks) : 0; ?>
        <div style="margin-top:14px; padding:12px 16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
          <div><strong>Ringkasan KHS Semester <?= (int)$activeUser['semester'] ?> (<?= htmlspecialchars($activeUser['prodi_name'] ?? '') ?>):</strong> Total SKS = <strong><?= $semTotalSks ?> SKS</strong></div>
          <div><strong>Indeks Prestasi Semester (IPS):</strong> <span style="color:#15803d; font-weight:800; font-size:0.95rem;"><?= number_format($ips, 2) ?></span></div>
        </div>
      </div>
      <!-- PANEL 2: TRANSKRIP AKADEMIK KUMULATIF -->
      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">Transkrip Akademik Kumulatif — <?= htmlspecialchars($activeUser['prodi_name'] ?? '') ?></div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Sem.</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Nilai Akhir</th>
                <th>Grade</th>
                <th>Mutu (SKS x Bobot)</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $cumSks = 0; $cumMutu = 0;
              foreach ($transcriptList as $tr):
                $na = ($tr['task_score'] * 0.30) + ($tr['uts_score'] * 0.30) + ($tr['uas_score'] * 0.40);
                [$gr, $bb] = getGradeLetter($na);
                $mutu = $bb * (int)$tr['sks'];
                $cumSks += (int)$tr['sks'];
                $cumMutu += $mutu;
              ?>
                <tr>
                  <td>Sem. <?= (int)$tr['semester'] ?></td>
                  <td class="mono"><strong><?= htmlspecialchars($tr['course_code']) ?></strong></td>
                  <td><?= htmlspecialchars($tr['course_name']) ?></td>
                  <td><?= (int)$tr['sks'] ?></td>
                  <td><?= number_format($na, 2) ?></td>
                  <td><strong><?= $gr ?></strong></td>
                  <td><?= number_format($mutu, 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php $ipk = $cumSks > 0 ? ($cumMutu / $cumSks) : 0; ?>
        <div style="margin-top:12px; text-align:right; font-size:0.9rem;">
          Total SKS Kumulatif: <strong><?= $cumSks ?> SKS</strong> &nbsp;|&nbsp;
          IPK Kumulatif: <strong style="color:#0f294a; font-size:1.05rem;"><?= number_format($ipk, 2) ?></strong>
        </div>
      </div>
      <!-- KOLOM PENGESAHAN & TANDA TANGAN KHUSUS CETAK NILAI -->
      <div class="print-only-block">
        <div class="print-signatures">
          <div>
            Mengetahui,<br>
            <strong>Dosen Pembimbing Akademik (DPA)</strong>
            <div class="sig-space"></div>
            <u><strong><?= htmlspecialchars($activeUser['advisor_name'] ?: 'Dosen Pembimbing Akademik') ?></strong></u><br>
            Fakultas <?= htmlspecialchars($activeUser['faculty_name'] ?? 'UCDN') ?>
          </div>
          <div>
            Medan, <?= $tanggalCetak ?><br>
            <strong>Mahasiswa Yang Bersangkutan</strong>
            <div class="sig-space"></div>
            <u><strong><?= htmlspecialchars($activeUser['full_name']) ?></strong></u><br>
            NIM: <?= htmlspecialchars($activeUser['nim_nidn']) ?>
          </div>
        </div>
      </div>
    <!-- ====================================================================
         TAB 5: PROFIL USER & KEAMANAN + CETAK PROFIL DATA FULL
         ==================================================================== -->
    <?php elseif ($activeTab === 'profil'): ?>
      <!-- LEMBAR CETAK PROFIL DATA FULL (MUNCUL UTUH SAAT KLIK CETAK PROFIL FULL) -->
      <div class="print-only-block" id="printableProfileSheet">
        <div class="kop-surat">
          <div class="kop-left">
            <div class="kop-logo"><i class="fa-solid fa-id-card"></i></div>
            <div>
              <div class="kop-univ">UNIVERSITAS CAKRAWALA DIGITAL NUSANTARA (UCDN)</div>
              <div class="kop-sub">SISTEM INFORMASI AKADEMIK TERPADU (SIAKAD UCDN)</div>
              <div class="kop-addr">Lembar Biodata &amp; Profil Lengkap Pengguna Sistem Akademik</div>
            </div>
          </div>
          <div class="kop-doc-badge">
            BIODATA LENGKAP<br>
            STATUS: <?= strtoupper(htmlspecialchars($activeUser['academic_status'])) ?>
          </div>
        </div>
        <div class="print-profile-top">
          <img src="<?= htmlspecialchars($activeUser['avatar_url']) ?>" alt="Foto Mahasiswa" id="printProfPhoto" class="print-profile-photo" />
          <div>
            <div style="font-size:16px; font-weight:800; color:#0f294a;" id="printProfNameTop"><?= htmlspecialchars($activeUser['full_name']) ?></div>
            <div class="mono" style="font-size:12px; font-weight:700; color:#ea580c; margin:2px 0 6px;" id="printProfNimTop">NIM / ID: <?= htmlspecialchars($activeUser['nim_nidn']) ?></div>
            <div style="font-size:11px; color:#334155;">
              <strong><?= htmlspecialchars($activeUser['faculty_name'] ?? '-') ?></strong> &bull;
              <?= htmlspecialchars(($activeUser['prodi_degree'] ?? 'S1') . ' ' . ($activeUser['prodi_name'] ?? '-')) ?> &bull;
              Semester <?= (int)$activeUser['semester'] ?>
            </div>
          </div>
        </div>
        <div class="panel-card">
          <div class="panel-header">
            <div class="panel-title">DATA PROFIL LENGKAP &amp; INFORMASI AKADEMIK</div>
          </div>
          <table class="print-biodata-table">
            <tbody>
              <tr>
                <th>Nama Lengkap</th>
                <td id="printProfName"><?= htmlspecialchars($activeUser['full_name']) ?></td>
              </tr>
              <tr>
                <th>Nomor Induk Mahasiswa (NIM) / ID</th>
                <td class="mono" id="printProfNim"><?= htmlspecialchars($activeUser['nim_nidn']) ?></td>
              </tr>
              <tr>
                <th>Peran / Hak Akses Sistem</th>
                <td><?= htmlspecialchars($activeUser['role']) ?></td>
              </tr>
              <tr>
                <th>Fakultas</th>
                <td id="printProfFaculty"><?= htmlspecialchars($activeUser['faculty_name'] ?? '-') ?></td>
              </tr>
              <tr>
                <th>Program Studi</th>
                <td id="printProfProdi"><?= htmlspecialchars(($activeUser['prodi_degree'] ?? 'S1') . ' ' . ($activeUser['prodi_name'] ?? '-')) ?></td>
              </tr>
              <tr>
                <th>Semester Aktif</th>
                <td id="printProfSemester">Semester <?= (int)$activeUser['semester'] ?></td>
              </tr>
              <tr>
                <th>Status Akademik</th>
                <td id="printProfStatus"><?= htmlspecialchars($activeUser['academic_status']) ?></td>
              </tr>
              <tr>
                <th>Dosen Pembimbing Akademik (DPA)</th>
                <td id="printProfAdvisor"><?= htmlspecialchars($activeUser['advisor_name'] ?: '-') ?></td>
              </tr>
              <tr>
                <th>Tahun Angkatan</th>
                <td id="printProfCohort"><?= (int)$activeUser['cohort_year'] ?></td>
              </tr>
              <tr>
                <th>Email Akademik</th>
                <td id="printProfEmail"><?= htmlspecialchars($activeUser['email']) ?></td>
              </tr>
              <tr>
                <th>Nomor Telepon / WhatsApp</th>
                <td id="printProfPhone"><?= htmlspecialchars($activeUser['phone'] ?: '-') ?></td>
              </tr>
              <tr>
                <th>Alamat Lengkap</th>
                <td id="printProfAddress"><?= htmlspecialchars($activeUser['address'] ?: '-') ?></td>
              </tr>
              <tr>
                <th>Catatan / Bio Akademik</th>
                <td id="printProfBio"><?= htmlspecialchars($activeUser['bio'] ?: '-') ?></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="print-signatures">
          <div>
            Disahkan Oleh,<br>
            <strong>Bagian Administrasi Akademik UCDN</strong>
            <div class="sig-space"></div>
            <u><strong>Nadia Kusuma, S.Kom., M.M.</strong></u><br>
            NIP: ADM2026001
          </div>
          <div>
            Medan, <?= $tanggalCetak ?><br>
            <strong>Pemilik Akun / Mahasiswa</strong>
            <div class="sig-space"></div>
            <u><strong id="printProfSigName"><?= htmlspecialchars($activeUser['full_name']) ?></strong></u><br>
            NIM: <span id="printProfSigNim"><?= htmlspecialchars($activeUser['nim_nidn']) ?></span>
          </div>
        </div>
      </div>
      <!-- TAMPILAN LAYAR INTERAKTIF PROFIL USER -->
      <div class="profile-grid screen-only-profile">
        <div>
          <div class="panel-card avatar-card">
            <img src="<?= htmlspecialchars($activeUser['avatar_url']) ?>" alt="Foto Profil User" id="profAvatarPreview" class="avatar-preview" />
            <div style="font-size:1.05rem; font-weight:800; color:var(--navy-dark);"><?= htmlspecialchars($activeUser['full_name']) ?></div>
            <div class="mono" style="font-size:0.8rem; color:#ea580c; font-weight:700; margin:3px 0 8px;"><?= htmlspecialchars($activeUser['nim_nidn']) ?></div>
            <span class="badge-status st-<?= explode(' ', $activeUser['academic_status'])[0] ?>"><?= htmlspecialchars($activeUser['academic_status']) ?></span>
            <div style="margin-top:14px; text-align:left; font-size:0.78rem; color:#475569; border-top:1px solid #e2e8f0; padding-top:10px;">
              <div><strong>Fakultas:</strong> <?= htmlspecialchars($activeUser['faculty_name'] ?? '-') ?></div>
              <div style="margin-top:4px;"><strong>Program Studi:</strong> <?= htmlspecialchars($activeUser['prodi_name'] ?? '-') ?></div>
              <div style="margin-top:4px;"><strong>Semester Aktif:</strong> Semester <?= (int)$activeUser['semester'] ?></div>
              <div style="margin-top:4px;"><strong>DPA:</strong> <?= htmlspecialchars($activeUser['advisor_name'] ?: '-') ?></div>
            </div>
            <button type="button" class="btn btn-navy" style="width:100%; margin-top:14px;" onclick="printFullProfile()">
              <i class="fa-solid fa-print"></i> Cetak Profil Data Full
            </button>
          </div>
          <div class="panel-card">
            <div class="panel-title" style="margin-bottom:12px;"><i class="fa-solid fa-shield-halved" style="color:#15803d;"></i> Keamanan &amp; Ganti Password</div>
            <form method="POST" action="index.php?tab=profil">
              <input type="hidden" name="action" value="change_password" />
              <div class="form-group">
                <label>Password Lama *</label>
                <input type="password" name="old_password" class="form-control" placeholder="Masukkan password saat ini" required />
              </div>
              <div class="form-group">
                <label>Password Baru *</label>
                <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru" required />
              </div>
              <div class="form-group">
                <label>Konfirmasi Password Baru *</label>
                <input type="password" name="confirm_new_password" class="form-control" placeholder="Ulangi password baru" required />
              </div>
              <button type="submit" class="btn btn-navy" style="width:100%;">
                <i class="fa-solid fa-key"></i> Update Password Akun
              </button>
            </form>
          </div>
        </div>
        <div class="panel-card">
          <div class="panel-header">
            <div class="panel-title"><i class="fa-solid fa-id-card" style="color:#ea580c;"></i> Profil Akun User Mahasiswa (Kendali Penuh Sistem)</div>
            <button type="button" class="btn btn-navy" onclick="printFullProfile()">
              <i class="fa-solid fa-print"></i> Cetak Profil Full
            </button>
          </div>
          <form method="POST" action="index.php?tab=profil" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_profile" />
            <div class="form-row-2">
              <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="full_name" id="inpProfName" class="form-control" value="<?= htmlspecialchars($activeUser['full_name']) ?>" required />
              </div>
              <div class="form-group">
                <label>Nomor Induk Mahasiswa (NIM) Demo *</label>
                <div style="display:flex; gap:6px;">
                  <input type="text" name="nim_nidn" id="profNimInput" class="form-control mono" value="<?= htmlspecialchars($activeUser['nim_nidn']) ?>" required />
                  <button type="button" class="btn btn-light btn-sm" onclick="document.getElementById('profNimInput').value='20240'+Math.floor(100000+Math.random()*899999)">Generate</button>
                </div>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label>Fakultas (6 Fakultas Berbeda — Klik untuk ubah Prodi &amp; DPA) *</label>
                <select name="faculty_id" id="profFacultySelect" class="form-control" onchange="syncFacultyDropdowns('prof')" required>
                  <?php foreach ($allFaculties as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= ((int)$f['id'] === (int)$activeUser['faculty_id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($f['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Program Studi (Sesuai Fakultas Terpilih) *</label>
                <select name="prodi_id" id="profProdiSelect" class="form-control" data-selected="<?= (int)$activeUser['prodi_id'] ?>" required></select>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label>Semester Aktif (1–8 Semester — Terhubung ke Paket KRS &amp; Studi) *</label>
                <select name="semester" id="inpProfSemester" class="form-control" required>
                  <?php for ($s = 1; $s <= 8; $s++): ?>
                    <option value="<?= $s ?>" <?= ((int)$activeUser['semester'] === $s) ? 'selected' : '' ?>>
                      Semester <?= $s ?> (Paket KRS Semester <?= $s ?>)
                    </option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Status Akademik *</label>
                <select name="academic_status" id="inpProfStatus" class="form-control" required>
                  <?php foreach (['Aktif', 'Lulus', 'Cuti', 'Tidak Aktif'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($activeUser['academic_status'] === $st) ? 'selected' : '' ?>><?= $st ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label>Dosen Pembimbing Akademik (Sesuai Fakultas) *</label>
                <select name="advisor_name" id="profAdvisorSelect" class="form-control" data-selected="<?= htmlspecialchars($activeUser['advisor_name']) ?>" required></select>
              </div>
              <div class="form-group">
                <label>Tahun Angkatan *</label>
                <select name="cohort_year" id="inpProfCohort" class="form-control" required>
                  <?php for ($yr = 2026; $yr >= 2020; $yr--): ?>
                    <option value="<?= $yr ?>" <?= ((int)$activeUser['cohort_year'] === $yr) ? 'selected' : '' ?>><?= $yr ?></option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label>Email Akademik *</label>
                <input type="email" name="email" id="inpProfEmail" class="form-control" value="<?= htmlspecialchars($activeUser['email']) ?>" required />
              </div>
              <div class="form-group">
                <label>Nomor Telepon / WhatsApp *</label>
                <input type="tel" name="phone" id="inpProfPhone" class="form-control" value="<?= htmlspecialchars($activeUser['phone']) ?>" required />
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label><i class="fa-solid fa-upload"></i> Upload Foto Profil Akun (Dari Perangkat)</label>
                <input type="file" name="avatar_file" id="profAvatarFile" accept="image/*" class="form-control" onchange="previewUploadedPhoto(this)" />
              </div>
              <div class="form-group">
                <label><i class="fa-solid fa-link"></i> Atau Tempel Link URL Foto Profil (Otomatis Berubah)</label>
                <input type="url" name="avatar_url" id="profAvatarUrl" class="form-control" value="<?= htmlspecialchars($activeUser['avatar_url']) ?>" oninput="previewUrlPhoto(this.value)" onpaste="setTimeout(()=>previewUrlPhoto(this.value), 50)" placeholder="https://contoh.com/foto.jpg" />
              </div>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap *</label>
              <textarea name="address" id="inpProfAddress" rows="2" class="form-control" required><?= htmlspecialchars($activeUser['address']) ?></textarea>
            </div>
            <div class="form-group">
              <label>Catatan / Bio Akademik</label>
              <textarea name="bio" id="inpProfBio" rows="2" class="form-control" placeholder="Tuliskan minat riset, konsentrasi studi, atau catatan akademik..."><?= htmlspecialchars($activeUser['bio']) ?></textarea>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <button type="submit" class="btn btn-green" style="padding:10px 20px;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Profil User &amp; Sinkronkan Paket KRS
              </button>
              <button type="button" class="btn btn-navy" style="padding:10px 20px;" onclick="printFullProfile()">
                <i class="fa-solid fa-print"></i> Cetak Profil Data Full
              </button>
            </div>
          </form>
        </div>
      </div>
    <!-- ====================================================================
         TAB 6: STRUKTUR DATABASE SQL
         ==================================================================== -->
    <?php elseif ($activeTab === 'sql'): 
      $sqlSchemaText = <<<SQL
-- DATABASE: siakad_ucdn_demo (Terintegrasi 6 Fakultas, Prodi, Profil User & Paket KRS Semester 1-8)
CREATE DATABASE IF NOT EXISTS siakad_ucdn_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE siakad_ucdn_demo;
CREATE TABLE faculties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    dean VARCHAR(120) NOT NULL
);
CREATE TABLE prodis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    degree VARCHAR(10) DEFAULT 'S1',
    FOREIGN KEY (faculty_id) REFERENCES faculties(id) ON DELETE CASCADE
);
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('ADMIN_AKADEMIK','DOSEN','MAHASISWA') NOT NULL DEFAULT 'MAHASISWA',
    full_name VARCHAR(120) NOT NULL,
    nim_nidn VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    faculty_id INT NULL,
    prodi_id INT NULL,
    semester INT NOT NULL DEFAULT 1,
    academic_status ENUM('Aktif','Lulus','Cuti','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
    advisor_name VARCHAR(120),
    phone VARCHAR(30),
    cohort_year INT DEFAULT 2024,
    address TEXT,
    bio TEXT,
    avatar_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    prodi_id INT NULL,
    semester INT NOT NULL,
    code VARCHAR(20) NOT NULL,
    name VARCHAR(140) NOT NULL,
    sks INT NOT NULL DEFAULT 3,
    lecturer_name VARCHAR(120) NOT NULL,
    schedule_day VARCHAR(20) NOT NULL,
    schedule_time VARCHAR(30) NOT NULL,
    room VARCHAR(40) NOT NULL,
    task_title VARCHAR(160)
);
CREATE TABLE krs_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    semester INT NOT NULL,
    krs_status ENUM('DISETUJUI PA','MENUNGGU PA','REVISI') DEFAULT 'DISETUJUI PA',
    attendance_count INT DEFAULT 14,
    attendance_total INT DEFAULT 14,
    task_score DECIMAL(5,2) DEFAULT 88.00,
    uts_score DECIMAL(5,2) DEFAULT 85.00,
    uas_score DECIMAL(5,2) DEFAULT 87.00,
    task_status ENUM('Selesai','Proses','Belum') DEFAULT 'Selesai',
    edom_score DECIMAL(3,2) DEFAULT 4.85,
    edom_note VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);
SQL;
    ?>
      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">6. Struktur Database SQL (<span class="mono">siakad_ucdn_demo</span>)</div>
          <button type="button" class="btn btn-navy btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('sqlCodeBlock').innerText); alert('Skrip SQL berhasil disalin!');">
            <i class="fa-solid fa-copy"></i> Salin Skrip SQL
          </button>
        </div>
        <pre class="sql-viewer" id="sqlCodeBlock"><?= htmlspecialchars($sqlSchemaText) ?></pre>
      </div>
    <?php endif; ?>
  </main>
  <!-- MODAL TAMBAH / EDIT KRS, PRESENSI, NILAI & EVALUASI -->
  <div class="modal-bg" id="krsModal">
    <div class="modal-dialog">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 id="modalTitle" style="font-size:1.05rem;color:var(--navy-dark);">Edit KRS, Presensi, Nilai &amp; Evaluasi</h3>
        <button type="button" onclick="closeModal()" style="background:none;border:none;font-size:1.2rem;cursor:pointer;">&times;</button>
      </div>
      <form method="POST" action="index.php">
        <input type="hidden" name="action" value="save_krs_grade" />
        <input type="hidden" name="record_id" id="mRecordId" value="0" />
        <input type="hidden" name="redirect_tab" id="mRedirectTab" value="<?= htmlspecialchars($activeTab) ?>" />
        <div id="addOnlyFields" style="display:none;">
          <div class="form-row-2">
            <div class="form-group">
              <label>Mahasiswa</label>
              <select name="user_id" class="form-control">
                <?php foreach ($allUsers as $u): if ($u['role'] === 'MAHASISWA'): ?>
                  <option value="<?= $u['id'] ?>" <?= ((int)$u['id'] === $activeUserId) ? 'selected' : '' ?>><?= htmlspecialchars($u['full_name']) ?> (<?= $u['nim_nidn'] ?>)</option>
                <?php endif; endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Pilih Mata Kuliah (Sesuai Fakultas)</label>
              <select name="course_id" class="form-control">
                <?php foreach ($modalCourses as $ac): ?>
                  <option value="<?= $ac['id'] ?>">[Sem. <?= $ac['semester'] ?>] <?= htmlspecialchars($ac['code'] . ' - ' . $ac['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Status KRS</label>
            <select name="krs_status" id="mKrsStatus" class="form-control">
              <option value="DISETUJUI PA">DISETUJUI PA</option>
              <option value="MENUNGGU PA">MENUNGGU PA</option>
              <option value="REVISI">REVISI</option>
            </select>
          </div>
          <div class="form-group">
            <label>Kehadiran (Dari 14 Pertemuan)</label>
            <input type="number" name="attendance_count" id="mHadir" min="0" max="14" class="form-control" value="14" required />
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Nilai Tugas (0 - 100)</label>
            <input type="number" step="0.01" name="task_score" id="mTugas" min="0" max="100" class="form-control" value="88" required />
          </div>
          <div class="form-group">
            <label>Nilai UTS (0 - 100)</label>
            <input type="number" step="0.01" name="uts_score" id="mUts" min="0" max="100" class="form-control" value="85" required />
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Nilai UAS (0 - 100)</label>
            <input type="number" step="0.01" name="uas_score" id="mUas" min="0" max="100" class="form-control" value="87" required />
          </div>
          <div class="form-group">
            <label>Evaluasi Dosen / EDOM (1.00 - 5.00)</label>
            <input type="number" step="0.01" name="edom_score" id="mEdom" min="1" max="5" class="form-control" value="4.85" required />
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label>Status Tugas</label>
            <select name="task_status" id="mTaskStatus" class="form-control">
              <option value="Selesai">Selesai</option>
              <option value="Proses">Proses</option>
              <option value="Belum">Belum</option>
            </select>
          </div>
          <div class="form-group">
            <label>Catatan Evaluasi Dosen</label>
            <input type="text" name="edom_note" id="mEdomNote" class="form-control" value="Penyampaian materi sangat baik." />
          </div>
        </div>
        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:12px;">
          <button type="button" class="btn btn-light" onclick="closeModal()">Batal</button>
          <button type="submit" class="btn btn-green">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>
<script>
  const PRODIS_DATA = <?= json_encode($allProdis) ?>;
  const ADVISORS_DATA = <?= json_encode($allAdvisors) ?>;
  function toggleAuthBox(mode) {
    const loginView = document.getElementById('loginView');
    const registerView = document.getElementById('registerView');
    if (!loginView || !registerView) return;
    if (mode === 'register') {
      loginView.style.display = 'none';
      registerView.style.display = 'block';
      syncFacultyDropdowns('reg');
    } else {
      registerView.style.display = 'none';
      loginView.style.display = 'block';
    }
  }
  function syncFacultyDropdowns(prefix) {
    const facSelect = document.getElementById(prefix + 'FacultySelect');
    const prodiSelect = document.getElementById(prefix + 'ProdiSelect');
    const advSelect = document.getElementById(prefix + 'AdvisorSelect');
    if (!facSelect || !prodiSelect || !advSelect) return;
    const selectedFacId = parseInt(facSelect.value, 10);
    const prevProdi = prodiSelect.getAttribute('data-selected');
    const prevAdv = advSelect.getAttribute('data-selected');
    const filteredProdis = PRODIS_DATA.filter(p => parseInt(p.faculty_id, 10) === selectedFacId);
    prodiSelect.innerHTML = '';
    filteredProdis.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p.id;
      opt.textContent = `${p.degree} ${p.name} (${p.code})`;
      if (prevProdi && parseInt(prevProdi, 10) === parseInt(p.id, 10)) opt.selected = true;
      prodiSelect.appendChild(opt);
    });
    prodiSelect.removeAttribute('data-selected');
    const filteredAdvisors = ADVISORS_DATA.filter(a => parseInt(a.faculty_id, 10) === selectedFacId);
    advSelect.innerHTML = '';
    if (filteredAdvisors.length === 0) {
      const opt = document.createElement('option');
      opt.value = 'Dosen Wali Fakultas';
      opt.textContent = 'Dosen Wali Fakultas';
      advSelect.appendChild(opt);
    } else {
      filteredAdvisors.forEach(a => {
        const opt = document.createElement('option');
        opt.value = a.full_name;
        opt.textContent = a.full_name;
        if (prevAdv && prevAdv === a.full_name) opt.selected = true;
        advSelect.appendChild(opt);
      });
    }
    advSelect.removeAttribute('data-selected');
  }
  function previewUploadedPhoto(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const img = document.getElementById('profAvatarPreview');
        if (img) img.src = e.target.result;
        const pImg = document.getElementById('printProfPhoto');
        if (pImg) pImg.src = e.target.result;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
  function previewUrlPhoto(url) {
    const trimmed = (url || '').trim();
    const img = document.getElementById('profAvatarPreview');
    if (img && trimmed.startsWith('http')) {
      img.src = trimmed;
    }
    const pImg = document.getElementById('printProfPhoto');
    if (pImg && trimmed.startsWith('http')) {
      pImg.src = trimmed;
    }
  }
  function printFullProfile() {
    const nameEl = document.getElementById('inpProfName');
    const nimEl = document.getElementById('profNimInput');
    const facEl = document.getElementById('profFacultySelect');
    const prodiEl = document.getElementById('profProdiSelect');
    const semEl = document.getElementById('inpProfSemester');
    const stEl = document.getElementById('inpProfStatus');
    const advEl = document.getElementById('profAdvisorSelect');
    const cohEl = document.getElementById('inpProfCohort');
    const emailEl = document.getElementById('inpProfEmail');
    const phoneEl = document.getElementById('inpProfPhone');
    const addrEl = document.getElementById('inpProfAddress');
    const bioEl = document.getElementById('inpProfBio');
    if (nameEl) {
      document.getElementById('printProfName').textContent = nameEl.value;
      document.getElementById('printProfNameTop').textContent = nameEl.value;
      document.getElementById('printProfSigName').textContent = nameEl.value;
    }
    if (nimEl) {
      document.getElementById('printProfNim').textContent = nimEl.value;
      document.getElementById('printProfNimTop').textContent = 'NIM / ID: ' + nimEl.value;
      document.getElementById('printProfSigNim').textContent = nimEl.value;
    }
    if (facEl && facEl.selectedIndex >= 0) {
      document.getElementById('printProfFaculty').textContent = facEl.options[facEl.selectedIndex].text;
    }
    if (prodiEl && prodiEl.selectedIndex >= 0) {
      document.getElementById('printProfProdi').textContent = prodiEl.options[prodiEl.selectedIndex].text;
    }
    if (semEl) {
      document.getElementById('printProfSemester').textContent = 'Semester ' + semEl.value;
    }
    if (stEl) {
      document.getElementById('printProfStatus').textContent = stEl.value;
    }
    if (advEl) {
      document.getElementById('printProfAdvisor').textContent = advEl.value || '-';
    }
    if (cohEl) {
      document.getElementById('printProfCohort').textContent = cohEl.value;
    }
    if (emailEl) {
      document.getElementById('printProfEmail').textContent = emailEl.value;
    }
    if (phoneEl) {
      document.getElementById('printProfPhone').textContent = phoneEl.value || '-';
    }
    if (addrEl) {
      document.getElementById('printProfAddress').textContent = addrEl.value || '-';
    }
    if (bioEl) {
      document.getElementById('printProfBio').textContent = bioEl.value || '-';
    }
    window.print();
  }
  function openEditModal(row, tabName) {
    document.getElementById('modalTitle').textContent = 'Edit KRS, Presensi, Nilai & Evaluasi: ' + row.course_name;
    document.getElementById('addOnlyFields').style.display = 'none';
    document.getElementById('mRecordId').value = row.id;
    document.getElementById('mRedirectTab').value = tabName || 'nilai';
    document.getElementById('mKrsStatus').value = row.krs_status;
    document.getElementById('mHadir').value = row.attendance_count;
    document.getElementById('mTugas').value = row.task_score;
    document.getElementById('mUts').value = row.uts_score;
    document.getElementById('mUas').value = row.uas_score;
    document.getElementById('mEdom').value = row.edom_score;
    document.getElementById('mTaskStatus').value = row.task_status || 'Selesai';
    document.getElementById('mEdomNote').value = row.edom_note || '';
    document.getElementById('krsModal').classList.add('open');
  }
  function openAddModal() {
    document.getElementById('modalTitle').textContent = '+ Tambah KRS & Input Nilai Baru';
    document.getElementById('addOnlyFields').style.display = 'block';
    document.getElementById('mRecordId').value = '0';
    document.getElementById('krsModal').classList.add('open');
  }
  function closeModal() {
    document.getElementById('krsModal').classList.remove('open');
  }
  document.addEventListener('DOMContentLoaded', () => {
    syncFacultyDropdowns('prof');
    syncFacultyDropdowns('reg');
  });
</script>
<!-- === SIAKAD DEMO POPUP START === -->
<style>
  .siakad-demo-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(11, 23, 42, 0.72);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
    z-index: 99999;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.22s ease, visibility 0.22s ease;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
  }
  .siakad-demo-backdrop.open {
    opacity: 1;
    visibility: visible;
  }
  .siakad-demo-modal {
    position: relative;
    width: 100%;
    max-width: 490px;
    background: #FFFFFF;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
    border: 1px solid #E2E8F0;
    transform: translateY(14px) scale(0.97);
    transition: transform 0.22s ease;
  }
  .siakad-demo-backdrop.open .siakad-demo-modal {
    transform: translateY(0) scale(1);
  }
  .siakad-demo-header {
    background: linear-gradient(135deg, #0B1F3A 0%, #163560 100%);
    color: #FFFFFF;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .siakad-demo-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .siakad-demo-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #F59E0B, #EA580C);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    font-weight: 700;
    flex-shrink: 0;
  }
  .siakad-demo-header h3 {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 700;
    color: #FFFFFF;
  }
  .siakad-demo-header p {
    margin: 2px 0 0;
    font-size: 0.76rem;
    color: #CBD5E1;
  }
  .siakad-demo-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF;
    font-size: 1.2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.18s ease;
  }
  .siakad-demo-close:hover {
    background: #DC2626;
    border-color: #DC2626;
  }
  .siakad-demo-body {
    padding: 22px 24px;
    color: #1E293B;
  }
  .siakad-demo-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #065F46;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 999px;
    margin-bottom: 14px;
  }
  .siakad-demo-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
  }
  .siakad-demo-alert {
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    border-left: 4px solid #F59E0B;
    border-radius: 10px;
    padding: 13px 15px;
    margin-bottom: 14px;
    font-size: 0.85rem;
    line-height: 1.55;
    color: #78350F;
  }
  .siakad-demo-alert strong {
    display: block;
    color: #92400E;
    margin-bottom: 4px;
    font-size: 0.88rem;
  }
  .siakad-demo-list {
    margin: 0 0 18px;
    padding-left: 18px;
    font-size: 0.83rem;
    color: #475569;
    line-height: 1.65;
  }
  .siakad-demo-list code {
    background: #F1F5F9;
    color: #0F172A;
    padding: 1px 6px;
    border-radius: 4px;
    font-size: 0.79rem;
  }
  .siakad-demo-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }
  .siakad-demo-btn-ok {
    width: 100%;
    background: linear-gradient(135deg, #0B1F3A 0%, #1D4ED8 100%);
    color: #FFFFFF;
    border: none;
    border-radius: 10px;
    padding: 11px 18px;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.18s ease, transform 0.18s ease;
  }
  .siakad-demo-btn-ok:hover {
    opacity: 0.94;
    transform: translateY(-1px);
  }
</style>
<script>
(function () {
  const PENDING_KEY = 'siakad_ucdn_demo_popup_pending';
  const SEEN_KEY = 'siakad_ucdn_demo_popup_seen';
  // Tandai agar pop-up muncul kembali setelah proses login atau klik Keluar / Login
  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form) return;
    if (form.querySelector('input[type="password"]') || /login|masuk|auth/i.test(form.innerText || '')) {
      sessionStorage.setItem(PENDING_KEY, '1');
      sessionStorage.removeItem(SEEN_KEY);
    }
  }, true);
  document.addEventListener('click', function (e) {
    const trigger = e.target.closest('a, button');
    if (!trigger) return;
    const label = (trigger.textContent || '').trim().toLowerCase();
    if (label.includes('keluar / login') || label === 'login' || label === 'masuk' || label.includes('login ke sistem')) {
      sessionStorage.setItem(PENDING_KEY, '1');
      sessionStorage.removeItem(SEEN_KEY);
    }
  }, true);
  function showSiakadDemoPopup() {
    // Jangan tampilkan di layar form login (hanya tampil setelah berhasil masuk ke sistem)
    const hasPasswordInput = Boolean(document.querySelector('input[type="password"]'));
    const isProfileOrMainTab = Boolean(document.querySelector('select')) || window.location.search.includes('tab=');
    if (hasPasswordInput && !isProfileOrMainTab) return;
    const isPending = sessionStorage.getItem(PENDING_KEY) === '1';
    const alreadySeen = sessionStorage.getItem(SEEN_KEY) === '1';
    if (!isPending && alreadySeen) return;
    sessionStorage.removeItem(PENDING_KEY);
    sessionStorage.setItem(SEEN_KEY, '1');
    // Ambil nama pengguna aktif dari top bar jika tersedia
    let activeUser = 'Pengguna Demo';
    const userBadge = Array.from(document.querySelectorAll('span, div, strong')).find(el =>
      el.children.length === 0 && /^Pengguna:\s*/i.test((el.textContent || '').trim())
    );
    if (userBadge) {
      activeUser = userBadge.textContent.replace(/^Pengguna:\s*/i, '').trim();
    }
    const oldModal = document.getElementById('siakadDemoPopupBackdrop');
    if (oldModal) oldModal.remove();
    const backdrop = document.createElement('div');
    backdrop.id = 'siakadDemoPopupBackdrop';
    backdrop.className = 'siakad-demo-backdrop';
    backdrop.innerHTML = `
      <div class="siakad-demo-modal" role="dialog" aria-modal="true" aria-labelledby="siakadDemoTitle">
        <div class="siakad-demo-header">
          <div class="siakad-demo-header-left">
            <div class="siakad-demo-icon">!</div>
            <div>
              <h3 id="siakadDemoTitle">Pemberitahuan Sistem Demo</h3>
              <p>SIAKAD UCDN &mdash; Universitas Cakrawala Digital Nusantara</p>
            </div>
          </div>
          <button type="button" class="siakad-demo-close" id="siakadDemoCloseBtn" aria-label="Tutup">&times;</button>
        </div>
        <div class="siakad-demo-body">
          <div class="siakad-demo-status">
            <span class="siakad-demo-dot"></span>
            <span>Login Berhasil &bull; Akun Aktif: ${activeUser}</span>
          </div>
          <div class="siakad-demo-alert">
            <strong>Lingkungan Simulasi Akademik (siakad_ucdn_demo)</strong>
            Aplikasi SIAKAD ini berjalan dalam <b>Mode Demo</b> untuk pengujian fitur akademik terpadu (Kampus, Pengguna, Jadwal, KRS/Nilai, dan Profil Keamanan).
          </div>
          <ul class="siakad-demo-list">
            <li>Anda dapat berpindah peran akun melalui dropdown <code>Akun Aktif</code> di pojok kanan atas.</li>
            <li>Perubahan profil, KRS, maupun data akademik tersimpan pada database demo <code>siakad_ucdn_demo</code>.</li>
            <li>Klik tombol <code>Reset Data Awal</code> kapan saja untuk mengembalikan seluruh data ke kondisi bawaan.</li>
          </ul>
          <div class="siakad-demo-footer">
            <button type="button" class="siakad-demo-btn-ok" id="siakadDemoOkBtn">Mengerti &amp; Lanjutkan</button>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(backdrop);
    requestAnimationFrame(() => backdrop.classList.add('open'));
    const closeModal = () => {
      backdrop.classList.remove('open');
      setTimeout(() => backdrop.remove(), 220);
    };
    document.getElementById('siakadDemoCloseBtn')?.addEventListener('click', closeModal);
    document.getElementById('siakadDemoOkBtn')?.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (ev) => {
      if (ev.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', function onEsc(ev) {
      if (ev.key === 'Escape') {
        closeModal();
        document.removeEventListener('keydown', onEsc);
      }
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', showSiakadDemoPopup);
  } else {
    showSiakadDemoPopup();
  }
})();
</script>
<!-- === SIAKAD DEMO POPUP END === -->

<!-- === SIAKAD ADMIN SIGNATURE START === -->
<style>
  .ucdn-admin-ttd-box {
    position: relative;
    width: 190px;
    height: 76px;
    margin: 6px auto 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
  }
  .ucdn-admin-stamp-svg {
    position: absolute;
    left: -14px;
    top: -2px;
    width: 78px;
    height: 78px;
    opacity: 0.88;
    transform: rotate(-12deg);
    z-index: 1;
  }
  .ucdn-admin-sign-svg {
    position: relative;
    z-index: 2;
    width: 175px;
    height: 64px;
    margin-left: 16px;
  }
  @media print {
    .ucdn-admin-ttd-box {
      display: flex !important;
      visibility: visible !important;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    .ucdn-admin-ttd-box svg {
      display: block !important;
      visibility: visible !important;
    }
  }
</style>
<script>
(function () {
  function injectNadiaSignature() {
    if (document.getElementById('ucdnNadiaSignatureVisual')) return;
    // Cari elemen yang memuat teks "Nadia Kusuma" atau "Bagian Administrasi Akademik UCDN"
    const allNodes = Array.from(document.querySelectorAll('div, p, span, strong, b, td'));
    const nadiaNode = allNodes.find(el =>
      el.children.length === 0 && /Nadia Kusuma/i.test((el.textContent || '').trim())
    );
    if (!nadiaNode) return;
    const sigWrapper = document.createElement('div');
    sigWrapper.id = 'ucdnNadiaSignatureVisual';
    sigWrapper.className = 'ucdn-admin-ttd-box';
    sigWrapper.innerHTML = `
      <!-- Stempel Digital Resmi UCDN -->
      <svg class="ucdn-admin-stamp-svg" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
          <path id="ucdnStampTop" d="M 20,60 A 40,40 0 1,1 100,60" />
          <path id="ucdnStampBot" d="M 102,62 A 42,42 0 0,1 18,62" />
        </defs>
        <circle cx="60" cy="60" r="54" fill="none" stroke="#1D4ED8" stroke-width="3" />
        <circle cx="60" cy="60" r="49" fill="none" stroke="#1D4ED8" stroke-width="1.2" stroke-dasharray="3 2" />
        <circle cx="60" cy="60" r="32" fill="none" stroke="#1D4ED8" stroke-width="1.8" />
        <line x1="28" y1="52" x2="92" y2="52" stroke="#1D4ED8" stroke-width="1.3" />
        <line x1="28" y1="68" x2="92" y2="68" stroke="#1D4ED8" stroke-width="1.3" />
        <text fill="#1D4ED8" font-size="8.2" font-weight="700" letter-spacing="1.4" font-family="Segoe UI, Arial, sans-serif">
          <textPath href="#ucdnStampTop" startOffset="50%" text-anchor="middle">ADMINISTRASI AKADEMIK</textPath>
        </text>
        <text x="60" y="63.5" fill="#1D4ED8" font-size="11.5" font-weight="800" text-anchor="middle" letter-spacing="1.5" font-family="Segoe UI, Arial, sans-serif">UCDN</text>
        <text fill="#1D4ED8" font-size="7.4" font-weight="700" letter-spacing="1.2" font-family="Segoe UI, Arial, sans-serif">
          <textPath href="#ucdnStampBot" startOffset="50%" text-anchor="middle">&bull; TERVERIFIKASI &bull;</textPath>
        </text>
      </svg>
      <!-- Tanda Tangan Kaligrafi Nadia Kusuma -->
      <svg class="ucdn-admin-sign-svg" viewBox="0 0 230 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M16 62 C22 18, 36 14, 38 48 C40 66, 54 16, 62 18 C66 20, 56 56, 70 46 C80 39, 86 34, 88 46 C90 54, 102 36, 112 38 C120 40, 118 52, 130 40 C142 28, 152 14, 148 52 C145 72, 134 66, 154 44 C166 31, 174 38, 182 44 C190 49, 200 36, 216 34"
              stroke="#0B1F3A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M32 67 C78 60, 142 58, 208 63"
              stroke="#0B1F3A" stroke-width="1.6" stroke-linecap="round" opacity="0.85" />
        <path d="M62 73 C102 70, 144 69, 178 72"
              stroke="#1D4ED8" stroke-width="1.2" stroke-linecap="round" opacity="0.75" />
      </svg>
    `;
    // Sisipkan tepat di atas elemen nama "Nadia Kusuma, S.Kom., M.M."
    const targetParent = nadiaNode.parentElement;
    if (targetParent) {
      // Hapus jarak kosong berlebihan (<br> atau margin-top besar) di atas nama agar tanda tangan pas
      const prevEl = nadiaNode.previousElementSibling;
      if (prevEl && prevEl.tagName === 'BR') prevEl.remove();
      nadiaNode.style.marginTop = '2px';
      targetParent.insertBefore(sigWrapper, nadiaNode);
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', injectNadiaSignature);
  } else {
    injectNadiaSignature();
  }
  window.addEventListener('beforeprint', injectNadiaSignature);
})();
</script>
<!-- === SIAKAD ADMIN SIGNATURE END === -->


<!-- === SIAKAD FULL RESPONSIVE START === -->
<style>
  *, *::before, *::after {
    box-sizing: border-box;
  }
  html, body {
    width: 100% !important;
    max-width: 100vw !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow-x: hidden !important;
  }
  /* Paksa seluruh kontainer penuh 100% lebar layar */
  .top-header, .main-navbar, .container, main, section, .panel-card {
    width: 100% !important;
    max-width: 100% !important;
  }
  /* Tombol Burger Navbar (tampil jelas di HP & Tablet) */
  .siakad-burger-btn {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #1D4ED8;
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #FFFFFF;
    border-radius: 9px;
    padding: 9px 14px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.35);
  }
  .siakad-burger-icon {
    width: 18px;
    height: 14px;
    display: inline-flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .siakad-burger-icon span {
    display: block;
    width: 100%;
    height: 2.3px;
    background: #FFFFFF;
    border-radius: 2px;
    transition: transform 0.2s ease, opacity 0.2s ease;
  }
  .siakad-burger-btn.active .siakad-burger-icon span:nth-child(1) {
    transform: translateY(5.8px) rotate(45deg);
  }
  .siakad-burger-btn.active .siakad-burger-icon span:nth-child(2) {
    opacity: 0;
  }
  .siakad-burger-btn.active .siakad-burger-icon span:nth-child(3) {
    transform: translateY(-5.8px) rotate(-45deg);
  }
  .siakad-table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin-bottom: 12px;
  }
  .siakad-table-responsive > table {
    width: 100%;
    min-width: 600px;
  }
  /* =========================================================
     TAMPILAN HP & TABLET (<= 1024px)
     ========================================================= */
  @media screen and (max-width: 1024px) {
    .siakad-burger-btn {
      display: inline-flex !important;
    }
    /* Header Full Width tanpa ruang kosong di pinggir */
    .top-header {
      padding: 12px 14px !important;
      margin: 0 !important;
      border-radius: 0 !important;
      display: flex !important;
      flex-direction: column !important;
      gap: 10px !important;
    }
    /* Baris atas header: Logo di kiri, Tombol Burger di pojok kanan */
    .siakad-header-brand-row {
      width: 100% !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 10px !important;
    }
    /* Kontrol Akun Aktif + Tombol Reset & Keluar penuh sebaris rapi */
    .top-header > div:last-child {
      width: 100% !important;
      display: flex !important;
      flex-wrap: wrap !important;
      gap: 8px !important;
    }
    .top-header select {
      flex: 1 1 100% !important;
      width: 100% !important;
    }
    .top-header button:not(.siakad-burger-btn),
    .top-header a {
      flex: 1 1 48% !important;
      text-align: center !important;
      justify-content: center !important;
    }
    /* Main Navbar disembunyikan default, muncul saat Burger diklik */
    .main-navbar {
      display: none !important;
      flex-direction: column !important;
      align-items: stretch !important;
      padding: 10px 14px 14px !important;
      margin: 0 !important;
      border-radius: 0 !important;
      gap: 6px !important;
    }
    .main-navbar.siakad-nav-open {
      display: flex !important;
    }
    .main-navbar a,
    .main-navbar button {
      width: 100% !important;
      text-align: left !important;
      justify-content: flex-start !important;
      padding: 11px 14px !important;
      border-radius: 8px !important;
    }
    /* Konten utama mentok penuh kanan-kiri (tanpa kotak putih mengambang sempit) */
    main.container {
      padding: 12px 10px 28px !important;
      margin: 0 !important;
    }
    .status-strip {
      width: 100% !important;
      padding: 10px 12px !important;
      margin-bottom: 12px !important;
    }
    .stats-row {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 10px !important;
      margin-bottom: 14px !important;
    }
    .panel-card {
      padding: 14px 12px !important;
      border-radius: 12px !important;
    }
    /* Grid form & layout 2 kolom otomatis jadi 1 kolom penuh */
    [style*="grid-template-columns"] {
      grid-template-columns: 1fr !important;
      gap: 12px !important;
    }
  }
  @media screen and (max-width: 420px) {
    .stats-row {
      grid-template-columns: 1fr !important;
    }
  }
</style>
<script>
(function () {
  function setupSiakadMobileHeader() {
    // 1. Bungkus semua tabel agar bisa digeser horizontal di HP
    document.querySelectorAll('table').forEach((tbl) => {
      if (tbl.closest('.siakad-table-responsive')) return;
      const wrap = document.createElement('div');
      wrap.className = 'siakad-table-responsive';
      tbl.parentNode.insertBefore(wrap, tbl);
      wrap.appendChild(tbl);
    });
    const header = document.querySelector('.top-header');
    const navbar = document.querySelector('.main-navbar');
    if (!header || !navbar || document.getElementById('siakadBurgerBtn')) return;
    // 2. Pastikan blok logo & judul di kiri punya wrapper agar tombol burger bisa sejajar di kanan atas
    const brandBlock = header.firstElementChild;
    if (brandBlock) {
      brandBlock.classList.add('siakad-header-brand-row');
      const burgerBtn = document.createElement('button');
      burgerBtn.type = 'button';
      burgerBtn.id = 'siakadBurgerBtn';
      burgerBtn.className = 'siakad-burger-btn';
      burgerBtn.setAttribute('aria-label', 'Buka Menu');
      burgerBtn.setAttribute('aria-expanded', 'false');
      burgerBtn.innerHTML = `
        <span class="siakad-burger-icon">
          <span></span><span></span><span></span>
        </span>
        <span>Menu</span>
      `;
      brandBlock.appendChild(burgerBtn);
      burgerBtn.addEventListener('click', function () {
        const isOpen = navbar.classList.toggle('siakad-nav-open');
        burgerBtn.classList.toggle('active', isOpen);
        burgerBtn.setAttribute('aria-expanded', String(isOpen));
      });
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupSiakadMobileHeader);
  } else {
    setupSiakadMobileHeader();
  }
})();
</script>
<!-- === SIAKAD FULL RESPONSIVE END === -->
</body>
</html>