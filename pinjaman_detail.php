<?php
require 'config.php';

if (!isset($_GET['id'])) {
  header('Location: pinjaman.php');
  exit;
}

$id = (int)$_GET['id'];

/* HITUNG ANGSURAN DARI DATABASE */
$q = mysqli_query($conn, "
  SELECT 
    COUNT(*) AS total_angsuran,
    IFNULL(SUM(jumlah_bayar),0) AS total_dibayar
  FROM angsuran
  WHERE id_pinjaman = '$id'
");
$data = mysqli_fetch_assoc($q);

$total_angsuran = (int)$data['total_angsuran'];
$total_dibayar  = (int)$data['total_dibayar'];

/* DATA PINJAMAN */
$q = mysqli_query($conn,"
  SELECT p.*, a.nama
  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  WHERE p.id_pinjaman='$id'
");
$p = mysqli_fetch_assoc($q);
if(!$p){ die('Data tidak ditemukan'); }

$total_pinjaman = (int)$p['jumlah_pinjaman'];
$tenor          = (int)$p['tenor'];

$sisa     = $total_pinjaman - $total_dibayar;
$progress = ($tenor > 0) ? round(($total_angsuran / $tenor) * 100) : 0;
$progress = min(100, $progress);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Detail Pinjaman</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

<style>
body{background:#f1f5f9}
.container-center{max-width:760px;margin:50px auto}
.card{border-radius:14px;box-shadow:0 20px 40px rgba(0,0,0,.12)}
.progress{height:14px}
.section-title{font-weight:700}
</style>
</head>

<body>
<div class="container-center">

<!-- IDENTITAS -->
<div class="card mb-3">
  <div class="card-header section-title"><i class="fas fa-id-card"></i> Identitas Pinjaman</div>
  <div class="card-body">
    <table class="table table-bordered mb-0">
      <tr><th>ID</th><td>#<?= $p['id_pinjaman'] ?></td></tr>
      <tr><th>Nama</th><td><?= htmlspecialchars($p['nama']) ?></td></tr>
      <tr><th>Tenor</th><td><?= $tenor ?> bulan</td></tr>
      <tr><th>Status</th><td><span class="badge badge-success"><?= ucfirst($p['status']) ?></span></td></tr>
    </table>
  </div>
</div>

<!-- PROGRESS -->
<div class="card mb-3">
  <div class="card-header section-title"><i class="fas fa-chart-line"></i> Progress Pinjaman</div>
  <div class="card-body">
    <p><b>Total Pinjaman:</b> Rp <?= number_format($total_pinjaman,0,',','.') ?></p>
    <p><b>Total Dibayar:</b> Rp <?= number_format($total_dibayar,0,',','.') ?></p>
    <p><b>Sisa:</b> Rp <?= number_format($sisa,0,',','.') ?></p>
    <p><b>Angsuran:</b> <?= $total_angsuran ?> dari <?= $tenor ?></p>

    <div class="progress">
      <div class="progress-bar bg-success" style="width:<?= $progress ?>%">
        <?= $progress ?>%
      </div>
    </div>
  </div>
</div>

<!-- TIMELINE -->
<div class="card mb-3">
  <div class="card-header section-title"><i class="fas fa-history"></i> Timeline Pembayaran</div>
  <div class="card-body p-0">
    <table class="table table-striped mb-0 text-center">
      <thead>
        <tr><th>Ke</th><th>Jumlah</th><th>Status</th></tr>
      </thead>
      <tbody>
<?php
$qTimeline = mysqli_query($conn,"
  SELECT * FROM angsuran
  WHERE id_pinjaman = '$id'
  ORDER BY tanggal_bayar ASC
");
$no=1;
while($t=mysqli_fetch_assoc($qTimeline)):
?>
<tr>
  <td><?= $no++ ?></td>
  <td>Rp <?= number_format($t['jumlah_bayar'],0,',','.') ?></td>
  <td><span class="badge badge-success">Lunas</span></td>
</tr>
<?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- AKSI -->
<div class="d-flex justify-content-between">
<?php if($sisa > 0): ?>
  <a href="angsuran_bayar.php?id=<?= $id ?>" class="btn btn-success btn-lg">
    <i class="fas fa-coins"></i> Bayar Angsuran
  </a>
<?php else: ?>
  <div class="alert alert-success mb-0">
    <i class="fas fa-check"></i> Pinjaman Lunas
  </div>
<?php endif; ?>

  <a href="pinjaman.php" class="btn btn-secondary btn-lg">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

</div>
</body>
</html>
