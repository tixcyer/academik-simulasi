<?php
require_once __DIR__ . '/config/db.php';
$jenis = strtoupper($_GET['jenis'] ?? 'KHS');
$mhsId = $_GET['mhs'] ?? 'MHS-001';
$mhs = $mysqli->query("SELECT m.*, u.nama_lengkap, u.email, u.alamat, p.nama_prodi, f.nama_fakultas, ud.nama_lengkap AS nama_dosen_pa, d.nidn_demo FROM demo_mahasiswa m JOIN demo_users u ON m.user_id=u.id JOIN demo_prodi p ON m.prodi_id=p.id JOIN demo_fakultas f ON p.fakultas_id=f.id JOIN demo_dosen d ON m.dosen_pa_id=d.id JOIN demo_users ud ON d.user_id=ud.id WHERE m.id='".$mysqli->real_escape_string($mhsId)."'")->fetch_assoc();
$khs = $mysqli->query("SELECT * FROM demo_khs_transkrip WHERE mahasiswa_id='".$mysqli->real_escape_string($mhsId)."' LIMIT 1")->fetch_assoc();
$items = $mysqli->query("SELECT kd.*, mk.kode_mk, mk.nama_mk, mk.sks, k.nama_kelas, k.hari, k.jam_mulai, k.jam_selesai, ud.nama_lengkap AS nama_dosen FROM demo_krs_detail kd JOIN demo_krs krs ON kd.krs_id=krs.id JOIN demo_kelas k ON kd.kelas_id=k.id JOIN demo_mata_kuliah mk ON k.mk_id=mk.id JOIN demo_dosen d ON k.dosen_id=d.id JOIN demo_users ud ON d.user_id=ud.id WHERE krs.mahasiswa_id='".$mysqli->real_escape_string($mhsId)."'")->fetch_all(MYSQLI_ASSOC);
$judulMap = [
    'KRS'       => 'KARTU RENCANA STUDI (KRS)',
    'KHS'       => 'KARTU HASIL STUDI (KHS)',
    'TRANSKRIP' => 'TRANSKRIP NILAI AKADEMIK'
];
$judulDok = $judulMap[$jenis] ?? $judulMap['KHS'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title><?= $judulDok ?></title>
  <style>
    body { font-family: Arial, sans-serif; color: #111; margin: 0; padding: 20px; background: #e2e8f0; }
    .sheet {
      position: relative; max-width: 820px; margin: 0 auto; background: #fff; padding: 34px 40px;
      border: 1px solid #cbd5e1; box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .kop { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px double #0f2942; padding-bottom: 12px; margin-bottom: 16px; }
    .kop-right { text-align: right; font-size: 11px; color: #334155; }
    .doc-banner { background: #0f2942; color: #fff; text-align: center; font-weight: bold; padding: 7px; font-size: 13px; margin-bottom: 16px; }
    .bio { width: 100%; font-size: 12.5px; margin-bottom: 16px; border-collapse: collapse; }
    .bio td { padding: 4px 6px; }
    table.data { width: 100%; border-collapse: collapse; font-size: 12.5px; margin-bottom: 16px; }
    table.data th, table.data td { border: 1px solid #334155; padding: 7px 9px; }
    table.data th { background: #f1f5f9; }
    .no-print { text-align: center; margin-bottom: 14px; }
    .no-print button { background: #0f2942; color: #fff; border: none; padding: 9px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    @media print {
      body { background: #fff; padding: 0; }
      .sheet { box-shadow: none; border: none; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>
<div class="no-print">
  <button onclick="window.print()">&#128424; Cetak / Simpan PDF</button>
</div>
<div class="sheet">
  <div class="kop">
    <div><?= getLogoUCDNSVG(260, 62) ?></div>
    <div class="kop-right">
      <strong>Kode PT: 990001</strong><br>
      Jl. Cakrawala Pendidikan No. 88, Kota Nusantara<br>
      Email: info@ucdn.ac.id
    </div>
  </div>
  <div class="doc-banner"><?= $judulDok ?></div>
  <?php if ($mhs): ?>
  <table class="bio">
    <tr><td style="width:150px;"><strong>Nama Mahasiswa</strong></td><td>: <?= htmlspecialchars($mhs['nama_lengkap']) ?></td><td style="width:150px;"><strong>NIM</strong></td><td>: <?= $mhs['nim'] ?></td></tr>
    <tr><td><strong>Fakultas</strong></td><td>: <?= htmlspecialchars($mhs['nama_fakultas']) ?></td><td><strong>Tahun Akademik</strong></td><td>: 2025/2026 Genap</td></tr>
    <tr><td><strong>Program Studi</strong></td><td>: <?= htmlspecialchars($mhs['nama_prodi']) ?></td><td><strong>Dosen PA</strong></td><td>: <?= htmlspecialchars($mhs['nama_dosen_pa']) ?></td></tr>
    <tr><td><strong>Status Akademik</strong></td><td>: <strong><?= $mhs['status_kelulusan'] ?></strong></td><td><strong>Nomor Dokumen</strong></td><td>: UCDN/<?= $jenis ?>/20252/<?= $mhs['nim'] ?></td></tr>
  </table>
  <table class="data">
    <thead>
      <tr>
        <th>No</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th>
        <?php if ($jenis === 'KRS'): ?>
          <th>Kelas &amp; Jadwal</th><th>Dosen Pengampu</th>
        <?php else: ?>
          <th>Nilai Akhir</th><th>Huruf</th><th>Bobot</th><th>Mutu</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; $totSks=0; $totMutu=0; foreach ($items as $it):
        $mutu = $it['sks'] * $it['bobot_nilai'];
        $totSks += $it['sks'];
        $totMutu += $mutu;
      ?>
        <tr>
          <td style="text-align:center;"><?= $no++ ?></td>
          <td><?= $it['kode_mk'] ?></td>
          <td><?= htmlspecialchars($it['nama_mk']) ?></td>
          <td style="text-align:center;"><?= $it['sks'] ?></td>
          <?php if ($jenis === 'KRS'): ?>
            <td><?= $it['nama_kelas'] ?> (<?= $it['hari'] ?>, <?= $it['jam_mulai'] ?>-<?= $it['jam_selesai'] ?>)</td>
            <td><?= htmlspecialchars($it['nama_dosen']) ?></td>
          <?php else: ?>
            <td style="text-align:center;"><?= $it['nilai_akhir'] ?></td>
            <td style="text-align:center;"><strong><?= $it['nilai_huruf'] ?></strong></td>
            <td style="text-align:center;"><?= $it['bobot_nilai'] ?></td>
            <td style="text-align:center;"><?= number_format($mutu, 2) ?></td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if ($khs): ?>
    <p style="font-size:12.5px;">
      <strong>Total SKS Semester:</strong> <?= $totSks ?> SKS |
      <strong>IPS:</strong> <?= $khs['ips'] ?> |
      <strong>SKS Kumulatif:</strong> <?= $khs['sks_kumulatif'] ?> SKS |
      <strong>IPK:</strong> <?= $khs['ipk'] ?>
    </p>
  <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>