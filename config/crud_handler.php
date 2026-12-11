<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crud_action']) && $dbStatus['connected']) {
    $act = $_POST['crud_action'];
    $redirectTab = $_POST['redirect_tab'] ?? 'kampus';
    try {
        // --- 0. RESET DATABASE AWAL ---
        if ($act === 'reset_seed') {
            runDatabaseSeed($mysqli, $DB_NAME);
            $_SESSION['flash_msg']  = 'Seluruh data database berhasil dikembalikan ke kondisi awal.';
            $_SESSION['flash_type'] = 'success';
        }
        // --- 1. UPDATE IDENTITAS KAMPUS ---
        elseif ($act === 'update_institusi') {
            $stmt = $mysqli->prepare("UPDATE demo_institusi SET kode_pt=?, nama_universitas=?, singkatan=?, akreditasi=?, tahun_berdiri=?, alamat=?, email_resmi=?, telepon=? WHERE id=?");
            $tahun = (int)$_POST['tahun_berdiri'];
            $stmt->bind_param('ssssissss', $_POST['kode_pt'], $_POST['nama_universitas'], $_POST['singkatan'], $_POST['akreditasi'], $tahun, $_POST['alamat'], $_POST['email_resmi'], $_POST['telepon'], $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Identitas Perguruan Tinggi berhasil diperbarui.';
        }
        // --- 2. CRUD FAKULTAS ---
        elseif ($act === 'save_fakultas') {
            $id = trim($_POST['id']);
            if ($id === '') {
                $newId = 'FAK-' . strtoupper(substr(uniqid(), -4));
                $stmt = $mysqli->prepare("INSERT INTO demo_fakultas (id, kode_fakultas, nama_fakultas, dekan_demo) VALUES (?, ?, ?, ?)");
                $stmt->bind_param('ssss', $newId, $_POST['kode_fakultas'], $_POST['nama_fakultas'], $_POST['dekan_demo']);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Fakultas baru berhasil ditambahkan.';
            } else {
                $stmt = $mysqli->prepare("UPDATE demo_fakultas SET kode_fakultas=?, nama_fakultas=?, dekan_demo=? WHERE id=?");
                $stmt->bind_param('ssss', $_POST['kode_fakultas'], $_POST['nama_fakultas'], $_POST['dekan_demo'], $id);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Data Fakultas berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_fakultas') {
            $stmt = $mysqli->prepare("DELETE FROM demo_fakultas WHERE id=?");
            $stmt->bind_param('s', $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Fakultas berhasil dihapus.';
        }
        // --- 3. CRUD PROGRAM STUDI ---
        elseif ($act === 'save_prodi') {
            $id = trim($_POST['id']);
            if ($id === '') {
                $newId = 'PRODI-' . strtoupper(substr(uniqid(), -4));
                $stmt = $mysqli->prepare("INSERT INTO demo_prodi (id, fakultas_id, kode_prodi, kode_nim, nama_prodi, jenjang) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('ssssss', $newId, $_POST['fakultas_id'], $_POST['kode_prodi'], $_POST['kode_nim'], $_POST['nama_prodi'], $_POST['jenjang']);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Program Studi baru berhasil ditambahkan.';
            } else {
                $stmt = $mysqli->prepare("UPDATE demo_prodi SET fakultas_id=?, kode_prodi=?, kode_nim=?, nama_prodi=?, jenjang=? WHERE id=?");
                $stmt->bind_param('ssssss', $_POST['fakultas_id'], $_POST['kode_prodi'], $_POST['kode_nim'], $_POST['nama_prodi'], $_POST['jenjang'], $id);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Program Studi berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_prodi') {
            $stmt = $mysqli->prepare("DELETE FROM demo_prodi WHERE id=?");
            $stmt->bind_param('s', $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Program Studi berhasil dihapus.';
        }
        // --- 4. CRUD USERS ---
        elseif ($act === 'save_user') {
            $id = trim($_POST['id']);
            $pass = trim($_POST['password_demo']) !== '' ? trim($_POST['password_demo']) : '123456';
            if ($id === '') {
                $newId = 'USR-' . strtoupper(substr(uniqid(), -5));
                $stmt = $mysqli->prepare("INSERT INTO demo_users (id, role, nama_lengkap, unit_keterangan, email, telepon, alamat, password_demo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('ssssssss', $newId, $_POST['role'], $_POST['nama_lengkap'], $_POST['unit_keterangan'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $pass);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Akun pengguna baru berhasil ditambahkan.';
            } else {
                $stmt = $mysqli->prepare("UPDATE demo_users SET role=?, nama_lengkap=?, unit_keterangan=?, email=?, telepon=?, alamat=?, password_demo=? WHERE id=?");
                $stmt->bind_param('ssssssss', $_POST['role'], $_POST['nama_lengkap'], $_POST['unit_keterangan'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $pass, $id);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Data akun pengguna berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_user') {
            $stmt = $mysqli->prepare("DELETE FROM demo_users WHERE id=?");
            $stmt->bind_param('s', $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Akun pengguna berhasil dihapus.';
        }
        // --- 5. CRUD DOSEN ---
        elseif ($act === 'save_dosen') {
            $id = trim($_POST['id']);
            if ($id === '') {
                $userId = 'USR-DSN-' . strtoupper(substr(uniqid(), -4));
                $dosenId = 'DSN-' . strtoupper(substr(uniqid(), -4));
                $unit = 'Dosen Homebase ' . $_POST['prodi_id'];
                $pass = '123456';
                $role = 'DOSEN';
                $uStmt = $mysqli->prepare("INSERT INTO demo_users (id, role, nama_lengkap, unit_keterangan, email, telepon, alamat, password_demo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $uStmt->bind_param('ssssssss', $userId, $role, $_POST['nama_lengkap'], $unit, $_POST['email'], $_POST['telepon'], $_POST['alamat'], $pass);
                $uStmt->execute();
                $dStmt = $mysqli->prepare("INSERT INTO demo_dosen (id, user_id, prodi_id, nidn_demo, jenis_nomor, jabatan_akademik) VALUES (?, ?, ?, ?, ?, ?)");
                $dStmt->bind_param('ssssss', $dosenId, $userId, $_POST['prodi_id'], $_POST['nidn_demo'], $_POST['jenis_nomor'], $_POST['jabatan_akademik']);
                $dStmt->execute();
                $_SESSION['flash_msg'] = 'Data Dosen beserta akun loginnya berhasil ditambahkan.';
            } else {
                $dStmt = $mysqli->prepare("UPDATE demo_dosen SET prodi_id=?, nidn_demo=?, jenis_nomor=?, jabatan_akademik=? WHERE id=?");
                $dStmt->bind_param('sssss', $_POST['prodi_id'], $_POST['nidn_demo'], $_POST['jenis_nomor'], $_POST['jabatan_akademik'], $id);
                $dStmt->execute();
                $uStmt = $mysqli->prepare("UPDATE demo_users SET nama_lengkap=?, email=?, telepon=?, alamat=? WHERE id=?");
                $uStmt->bind_param('sssss', $_POST['nama_lengkap'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $_POST['user_id']);
                $uStmt->execute();
                $_SESSION['flash_msg'] = 'Data Dosen berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_dosen') {
            $uId = $_POST['user_id'] ?? '';
            if ($uId !== '') {
                $stmt = $mysqli->prepare("DELETE FROM demo_users WHERE id=?");
                $stmt->bind_param('s', $uId);
                $stmt->execute();
            } else {
                $stmt = $mysqli->prepare("DELETE FROM demo_dosen WHERE id=?");
                $stmt->bind_param('s', $_POST['id']);
                $stmt->execute();
            }
            $_SESSION['flash_msg'] = 'Data Dosen berhasil dihapus.';
        }
        // --- 6. CRUD MAHASISWA ---
        elseif ($act === 'save_mahasiswa') {
            $id = trim($_POST['id']);
            $angkatan = (int)$_POST['angkatan'];
            $sem = (int)$_POST['semester_aktif'];
            if ($id === '') {
                $userId = 'USR-MHS-' . strtoupper(substr(uniqid(), -4));
                $mhsId = 'MHS-' . strtoupper(substr(uniqid(), -4));
                $unit = 'Mahasiswa ' . $_POST['prodi_id'];
                $pass = '123456';
                $role = 'MAHASISWA';
                $uStmt = $mysqli->prepare("INSERT INTO demo_users (id, role, nama_lengkap, unit_keterangan, email, telepon, alamat, password_demo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $uStmt->bind_param('ssssssss', $userId, $role, $_POST['nama_lengkap'], $unit, $_POST['email'], $_POST['telepon'], $_POST['alamat'], $pass);
                $uStmt->execute();
                $mStmt = $mysqli->prepare("INSERT INTO demo_mahasiswa (id, user_id, prodi_id, dosen_pa_id, nim, angkatan, semester_aktif, status_kelulusan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $mStmt->bind_param('sssssiis', $mhsId, $userId, $_POST['prodi_id'], $_POST['dosen_pa_id'], $_POST['nim'], $angkatan, $sem, $_POST['status_kelulusan']);
                $mStmt->execute();
                // Buat record KHS awal otomatis
                hitungUlangIpsIpk($mysqli, $mhsId);
                $_SESSION['flash_msg'] = 'Data Mahasiswa baru berhasil ditambahkan.';
            } else {
                $mStmt = $mysqli->prepare("UPDATE demo_mahasiswa SET prodi_id=?, dosen_pa_id=?, nim=?, angkatan=?, semester_aktif=?, status_kelulusan=? WHERE id=?");
                $mStmt->bind_param('sssiiss', $_POST['prodi_id'], $_POST['dosen_pa_id'], $_POST['nim'], $angkatan, $sem, $_POST['status_kelulusan'], $id);
                $mStmt->execute();
                $uStmt = $mysqli->prepare("UPDATE demo_users SET nama_lengkap=?, email=?, telepon=?, alamat=? WHERE id=?");
                $uStmt->bind_param('sssss', $_POST['nama_lengkap'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $_POST['user_id']);
                $uStmt->execute();
                $_SESSION['flash_msg'] = 'Data Mahasiswa berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_mahasiswa') {
            $uId = $_POST['user_id'] ?? '';
            if ($uId !== '') {
                $stmt = $mysqli->prepare("DELETE FROM demo_users WHERE id=?");
                $stmt->bind_param('s', $uId);
                $stmt->execute();
            } else {
                $stmt = $mysqli->prepare("DELETE FROM demo_mahasiswa WHERE id=?");
                $stmt->bind_param('s', $_POST['id']);
                $stmt->execute();
            }
            $_SESSION['flash_msg'] = 'Data Mahasiswa berhasil dihapus.';
        }
        // --- 7. CRUD CALON MAHASISWA (PMB) ---
        elseif ($act === 'save_camaba') {
            $id = trim($_POST['id']);
            $skor = (float)$_POST['skor_tes_demo'];
            if ($id === '') {
                $userId = 'USR-CMB-' . strtoupper(substr(uniqid(), -4));
                $cmbId = 'CMB-' . strtoupper(substr(uniqid(), -4));
                $unit = 'Calon Mahasiswa Baru';
                $pass = '123456';
                $role = 'CALON_MAHASISWA';
                $uStmt = $mysqli->prepare("INSERT INTO demo_users (id, role, nama_lengkap, unit_keterangan, email, telepon, alamat, password_demo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $uStmt->bind_param('ssssssss', $userId, $role, $_POST['nama_lengkap'], $unit, $_POST['email'], $_POST['telepon'], $_POST['alamat'], $pass);
                $uStmt->execute();
                $cStmt = $mysqli->prepare("INSERT INTO demo_calon_mahasiswa (id, user_id, no_pendaftaran, prodi_pilihan_1, prodi_pilihan_2, skor_tes_demo, status_seleksi) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $cStmt->bind_param('sssssds', $cmbId, $userId, $_POST['no_pendaftaran'], $_POST['prodi_pilihan_1'], $_POST['prodi_pilihan_2'], $skor, $_POST['status_seleksi']);
                $cStmt->execute();
                $_SESSION['flash_msg'] = 'Data Calon Mahasiswa PMB berhasil ditambahkan.';
            } else {
                $cStmt = $mysqli->prepare("UPDATE demo_calon_mahasiswa SET no_pendaftaran=?, prodi_pilihan_1=?, prodi_pilihan_2=?, skor_tes_demo=?, status_seleksi=? WHERE id=?");
                $cStmt->bind_param('sssdds', $_POST['no_pendaftaran'], $_POST['prodi_pilihan_1'], $_POST['prodi_pilihan_2'], $skor, $_POST['status_seleksi'], $id);
                $cStmt->execute();
                $uStmt = $mysqli->prepare("UPDATE demo_users SET nama_lengkap=?, email=?, telepon=?, alamat=? WHERE id=?");
                $uStmt->bind_param('sssss', $_POST['nama_lengkap'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $_POST['user_id']);
                $uStmt->execute();
                $_SESSION['flash_msg'] = 'Data Calon Mahasiswa PMB berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_camaba') {
            $uId = $_POST['user_id'] ?? '';
            if ($uId !== '') {
                $stmt = $mysqli->prepare("DELETE FROM demo_users WHERE id=?");
                $stmt->bind_param('s', $uId);
                $stmt->execute();
            }
            $_SESSION['flash_msg'] = 'Data Calon Mahasiswa berhasil dihapus.';
        }
        // --- 8. CRUD MATA KULIAH & JADWAL KELAS ---
        elseif ($act === 'save_kelas') {
            $kelasId = trim($_POST['id']);
            $sks = (int)$_POST['sks'];
            $sem = (int)$_POST['semester_paket'];
            if ($kelasId === '') {
                $mkId = 'MK-' . strtoupper(substr(uniqid(), -5));
                $newKlsId = 'KLS-' . strtoupper(substr(uniqid(), -4));
                $taId = 'TA-20252';
                $mkStmt = $mysqli->prepare("INSERT INTO demo_mata_kuliah (id, prodi_id, kode_mk, nama_mk, sks, semester_paket) VALUES (?, ?, ?, ?, ?, ?)");
                $mkStmt->bind_param('ssssii', $mkId, $_POST['prodi_id'], $_POST['kode_mk'], $_POST['nama_mk'], $sks, $sem);
                $mkStmt->execute();
                $kStmt = $mysqli->prepare("INSERT INTO demo_kelas (id, tahun_akademik_id, mk_id, dosen_id, nama_kelas, hari, jam_mulai, jam_selesai, ruangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $kStmt->bind_param('sssssssss', $newKlsId, $taId, $mkId, $_POST['dosen_id'], $_POST['nama_kelas'], $_POST['hari'], $_POST['jam_mulai'], $_POST['jam_selesai'], $_POST['ruangan']);
                $kStmt->execute();
                $_SESSION['flash_msg'] = 'Mata Kuliah dan Jadwal Kelas baru berhasil ditambahkan.';
            } else {
                $mkStmt = $mysqli->prepare("UPDATE demo_mata_kuliah SET prodi_id=?, kode_mk=?, nama_mk=?, sks=?, semester_paket=? WHERE id=?");
                $mkStmt->bind_param('sssiis', $_POST['prodi_id'], $_POST['kode_mk'], $_POST['nama_mk'], $sks, $sem, $_POST['mk_id']);
                $mkStmt->execute();
                $kStmt = $mysqli->prepare("UPDATE demo_kelas SET dosen_id=?, nama_kelas=?, hari=?, jam_mulai=?, jam_selesai=?, ruangan=? WHERE id=?");
                $kStmt->bind_param('sssssss', $_POST['dosen_id'], $_POST['nama_kelas'], $_POST['hari'], $_POST['jam_mulai'], $_POST['jam_selesai'], $_POST['ruangan'], $kelasId);
                $kStmt->execute();
                $_SESSION['flash_msg'] = 'Jadwal Kelas & Mata Kuliah berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_kelas') {
            $stmt = $mysqli->prepare("DELETE FROM demo_kelas WHERE id=?");
            $stmt->bind_param('s', $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Jadwal Kelas berhasil dihapus.';
        }
        // --- 9. CRUD TUGAS KULIAH ---
        elseif ($act === 'save_tugas') {
            $id = trim($_POST['id']);
            if ($id === '') {
                $newId = 'TGS-' . strtoupper(substr(uniqid(), -4));
                $stmt = $mysqli->prepare("INSERT INTO demo_tugas (id, kelas_id, judul_tugas, deskripsi_tugas, batas_kumpul) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param('sssss', $newId, $_POST['kelas_id'], $_POST['judul_tugas'], $_POST['deskripsi_tugas'], $_POST['batas_kumpul']);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Tugas kuliah baru berhasil ditambahkan.';
            } else {
                $stmt = $mysqli->prepare("UPDATE demo_tugas SET kelas_id=?, judul_tugas=?, deskripsi_tugas=?, batas_kumpul=? WHERE id=?");
                $stmt->bind_param('sssss', $_POST['kelas_id'], $_POST['judul_tugas'], $_POST['deskripsi_tugas'], $_POST['batas_kumpul'], $id);
                $stmt->execute();
                $_SESSION['flash_msg'] = 'Data Tugas kuliah berhasil diperbarui.';
            }
        }
        elseif ($act === 'delete_tugas') {
            $stmt = $mysqli->prepare("DELETE FROM demo_tugas WHERE id=?");
            $stmt->bind_param('s', $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Tugas kuliah berhasil dihapus.';
        }
        // --- 10. CRUD KRS, NILAI, PRESENSI & EVALUASI DOSEN ---
        elseif ($act === 'save_krs_nilai') {
            $krsdId = trim($_POST['id']);
            $hadir = (int)$_POST['hadir_pertemuan'];
            $totalPert = 14;
            $tgs = (float)$_POST['nilai_tugas'];
            $uts = (float)$_POST['nilai_uts'];
            $uas = (float)$_POST['nilai_uas'];
            $edom = (float)$_POST['skor_evaluasi_dosen'];
            $konv = konversiNilai($tgs, $uts, $uas);
            if ($krsdId === '') {
                $mhsId = $_POST['mahasiswa_id'];
                // Cari atau buat header KRS mahasiswa untuk TA-20252
                $cekKrs = $mysqli->prepare("SELECT id FROM demo_krs WHERE mahasiswa_id = ? AND tahun_akademik_id = 'TA-20252' LIMIT 1");
                $cekKrs->bind_param('s', $mhsId);
                $cekKrs->execute();
                $krsRow = $cekKrs->get_result()->fetch_assoc();
                if ($krsRow) {
                    $krsId = $krsRow['id'];
                    $updStatus = $mysqli->prepare("UPDATE demo_krs SET status_persetujuan = ? WHERE id = ?");
                    $updStatus->bind_param('ss', $_POST['status_persetujuan'], $krsId);
                    $updStatus->execute();
                } else {
                    $krsId = 'KRS-' . strtoupper(substr(uniqid(), -5));
                    $tgl = date('Y-m-d');
                    $taId = 'TA-20252';
                    $insKrs = $mysqli->prepare("INSERT INTO demo_krs (id, mahasiswa_id, tahun_akademik_id, status_persetujuan, tanggal_ajuan) VALUES (?, ?, ?, ?, ?)");
                    $insKrs->bind_param('sssss', $krsId, $mhsId, $taId, $_POST['status_persetujuan'], $tgl);
                    $insKrs->execute();
                }
                $newKrsdId = 'KRSD-' . strtoupper(substr(uniqid(), -5));
                $insDet = $mysqli->prepare("INSERT INTO demo_krs_detail (id, krs_id, kelas_id, hadir_pertemuan, total_pertemuan, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, nilai_huruf, bobot_nilai, skor_evaluasi_dosen) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insDet->bind_param('sssiiddddsdd', $newKrsdId, $krsId, $_POST['kelas_id'], $hadir, $totalPert, $tgs, $uts, $uas, $konv['akhir'], $konv['huruf'], $konv['bobot'], $edom);
                $insDet->execute();
                hitungUlangIpsIpk($mysqli, $mhsId);
                $_SESSION['flash_msg'] = 'Mata kuliah KRS & Nilai berhasil ditambahkan (IPS/IPK otomatis diperbarui).';
            } else {
                $updDet = $mysqli->prepare("UPDATE demo_krs_detail SET kelas_id=?, hadir_pertemuan=?, nilai_tugas=?, nilai_uts=?, nilai_uas=?, nilai_akhir=?, nilai_huruf=?, bobot_nilai=?, skor_evaluasi_dosen=? WHERE id=?");
                $updDet->bind_param('siddddsdds', $_POST['kelas_id'], $hadir, $tgs, $uts, $uas, $konv['akhir'], $konv['huruf'], $konv['bobot'], $edom, $krsdId);
                $updDet->execute();
                if (!empty($_POST['krs_id']) && !empty($_POST['status_persetujuan'])) {
                    $updKrs = $mysqli->prepare("UPDATE demo_krs SET status_persetujuan=? WHERE id=?");
                    $updKrs->bind_param('ss', $_POST['status_persetujuan'], $_POST['krs_id']);
                    $updKrs->execute();
                }
                if (!empty($_POST['mahasiswa_id'])) {
                    hitungUlangIpsIpk($mysqli, $_POST['mahasiswa_id']);
                }
                $_SESSION['flash_msg'] = 'Nilai, Presensi & Evaluasi berhasil diperbarui (IPS/IPK otomatis dihitung ulang).';
            }
        }
        elseif ($act === 'delete_krs_nilai') {
            $mhsId = $_POST['mahasiswa_id'] ?? '';
            $stmt = $mysqli->prepare("DELETE FROM demo_krs_detail WHERE id=?");
            $stmt->bind_param('s', $_POST['id']);
            $stmt->execute();
            if ($mhsId !== '') {
                hitungUlangIpsIpk($mysqli, $mhsId);
            }
            $_SESSION['flash_msg'] = 'Item KRS & Nilai berhasil dihapus.';
        }
        // --- 11. UPDATE REKAP KHS & TRANSKRIP MANUAL ---
        elseif ($act === 'save_khs') {
            $stmt = $mysqli->prepare("UPDATE demo_khs_transkrip SET sks_semester=?, ips=?, sks_kumulatif=?, ipk=? WHERE id=?");
            $sksSem = (int)$_POST['sks_semester'];
            $ips = (float)$_POST['ips'];
            $sksKum = (int)$_POST['sks_kumulatif'];
            $ipk = (float)$_POST['ipk'];
            $stmt->bind_param('idids', $sksSem, $ips, $sksKum, $ipk, $_POST['id']);
            $stmt->execute();
            $_SESSION['flash_msg'] = 'Rekap KHS & Transkrip berhasil diperbarui.';
        }
        if (!isset($_SESSION['flash_type'])) {
            $_SESSION['flash_type'] = 'success';
        }
    } catch (Throwable $e) {
        $_SESSION['flash_msg']  = 'Operasi gagal: ' . $e->getMessage();
        $_SESSION['flash_type'] = 'error';
    }
    header('Location: index.php?tab=' . urlencode($redirectTab));
    exit;
}