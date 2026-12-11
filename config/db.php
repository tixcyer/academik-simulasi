<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'siakad_ucdn_demo';
$mysqli = null;
$dbStatus = [
    'connected' => false,
    'message'   => 'MySQL XAMPP belum aktif.'
];
function runDatabaseSeed($conn, $dbName) {
    $sqlFile = __DIR__ . '/../database/database_seed_demo.sql';
    if (file_exists($sqlFile)) {
        $sqlRaw = file_get_contents($sqlFile);
        $conn->multi_query($sqlRaw);
        while ($conn->more_results() && $conn->next_result()) {;}
    }
    $conn->select_db($dbName);
}
try {
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
    $mysqli->set_charset('utf8mb4');
    $dbExists = $mysqli->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$DB_NAME'");
    $needSeed = ($dbExists && $dbExists->num_rows === 0);
    if ($needSeed) {
        runDatabaseSeed($mysqli, $DB_NAME);
    } else {
        $mysqli->select_db($DB_NAME);
    }
    $dbStatus['connected'] = true;
    $dbStatus['message']   = "Terhubung ke Database Akademik ($DB_NAME)";
} catch (Throwable $e) {
    $dbStatus['connected'] = false;
    $dbStatus['message']   = "Koneksi database menunggu MySQL XAMPP aktif.";
}
function konversiNilai($tugas, $uts, $uas) {
    $akhir = round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);
    if ($akhir >= 85) return ['akhir' => $akhir, 'huruf' => 'A',  'bobot' => 4.00];
    if ($akhir >= 80) return ['akhir' => $akhir, 'huruf' => 'A-', 'bobot' => 3.75];
    if ($akhir >= 75) return ['akhir' => $akhir, 'huruf' => 'B+', 'bobot' => 3.50];
    if ($akhir >= 70) return ['akhir' => $akhir, 'huruf' => 'B',  'bobot' => 3.00];
    if ($akhir >= 65) return ['akhir' => $akhir, 'huruf' => 'B-', 'bobot' => 2.75];
    if ($akhir >= 60) return ['akhir' => $akhir, 'huruf' => 'C+', 'bobot' => 2.50];
    if ($akhir >= 55) return ['akhir' => $akhir, 'huruf' => 'C',  'bobot' => 2.00];
    if ($akhir >= 40) return ['akhir' => $akhir, 'huruf' => 'D',  'bobot' => 1.00];
    return ['akhir' => $akhir, 'huruf' => 'E', 'bobot' => 0.00];
}
function hitungUlangIpsIpk($conn, $mahasiswaId) {
    $stmt = $conn->prepare("
        SELECT SUM(mk.sks) AS tot_sks, SUM(mk.sks * kd.bobot_nilai) AS tot_mutu
        FROM demo_krs_detail kd
        JOIN demo_krs krs ON kd.krs_id = krs.id
        JOIN demo_kelas k ON kd.kelas_id = k.id
        JOIN demo_mata_kuliah mk ON k.mk_id = mk.id
        WHERE krs.mahasiswa_id = ?
    ");
    $stmt->bind_param('s', $mahasiswaId);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $totSks = (int)($res['tot_sks'] ?? 0);
    $totMutu = (float)($res['tot_mutu'] ?? 0);
    $ips = $totSks > 0 ? round($totMutu / $totSks, 2) : 0.00;
    $cek = $conn->prepare("SELECT id, sks_kumulatif, ipk FROM demo_khs_transkrip WHERE mahasiswa_id = ? LIMIT 1");
    $cek->bind_param('s', $mahasiswaId);
    $cek->execute();
    $existing = $cek->get_result()->fetch_assoc();
    if ($existing) {
        $sksKum = max($totSks, (int)$existing['sks_kumulatif']);
        $ipkBaru = $totSks > 0 ? round((($ips + (float)$existing['ipk']) / 2), 2) : (float)$existing['ipk'];
        if ($sksKum === $totSks) { $ipkBaru = $ips; }
        $upd = $conn->prepare("UPDATE demo_khs_transkrip SET sks_semester = ?, ips = ?, sks_kumulatif = ?, ipk = ? WHERE id = ?");
        $upd->bind_param('idids', $totSks, $ips, $sksKum, $ipkBaru, $existing['id']);
        $upd->execute();
    } else {
        $newId = 'KHS-' . strtoupper(substr(uniqid(), -6));
        $taId = 'TA-20252';
        $ins = $conn->prepare("INSERT INTO demo_khs_transkrip (id, mahasiswa_id, tahun_akademik_id, sks_semester, ips, sks_kumulatif, ipk) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->bind_param('sssidid', $newId, $mahasiswaId, $taId, $totSks, $ips, $totSks, $ips);
        $ins->execute();
    }
}
function getLogoUCDNSVG($width = 270, $height = 64) {
    return '<svg width="'.$width.'" height="'.$height.'" viewBox="0 0 270 64" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo UCDN">
      <path d="M32 4L56 13V30C56 44.5 45.8 55.6 32 60C18.2 55.6 8 44.5 8 30V13L32 4Z" fill="#0F2942" stroke="#D97706" stroke-width="2.5"/>
      <path d="M19 24C23.5 22.5 28 23.5 32 26.5C36 23.5 40.5 22.5 45 24V40C40.5 38.5 36 39.5 32 42.5C28 39.5 23.5 38.5 19 40V24Z" fill="#FFFFFF"/>
      <circle cx="32" cy="18" r="3" fill="#F59E0B"/>
      <text x="68" y="26" font-family="Arial, sans-serif" font-size="16" font-weight="bold" fill="#0F2942">SIAKAD UCDN</text>
      <text x="68" y="41" font-family="Arial, sans-serif" font-size="9.5" fill="#475569">Universitas Cakrawala Digital Nusantara</text>
      <text x="68" y="54" font-family="Arial, sans-serif" font-size="8.5" font-weight="bold" fill="#D97706">SISTEM INFORMASI AKADEMIK TERPADU</text>
    </svg>';
}