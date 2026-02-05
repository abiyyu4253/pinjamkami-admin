<?php
require 'config.php';

/* ================= VALIDASI ================= */
if (!isset($_GET['id_pinjaman']) || !ctype_digit($_GET['id_pinjaman'])) {
  die('ID pinjaman tidak valid');
}
$id_pinjaman = $_GET['id_pinjaman'];

/* ================= DATA PINJAMAN ================= */
$pinjaman = mysqli_query($conn, "
  SELECT p.*, a.nama
  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  WHERE p.id_pinjaman = '$id_pinjaman'
");
$p = mysqli_fetch_assoc($pinjaman);

if (!$p) {
  die('Data pinjaman tidak ditemukan');
}

/* ================= DATA ANGSURAN ================= */
$angsuran = mysqli_query($conn, "
  SELECT * FROM angsuran
  WHERE id_pinjaman = '$id_pinjaman'
  ORDER BY tanggal_bayar ASC
");

/* ================= HITUNG TOTAL ================= */
$total_bayar = 0;
while ($a = mysqli_fetch_assoc($angsuran)) {
  $total_bayar += $a['jumlah_bayar'];
}
mysqli_data_seek($angsuran, 0);

$sisa = $p['jumlah_pinjaman'] - $total_bayar;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Detail Angsuran</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{
  font-family: Arial, Helvetica, sans-serif;
  background:#f4f6f9;
  padding:20px;
}
.container{
  max-width:900px;
  margin:auto;
}
.card{
  background:#fff;
  border-radius:10px;
  padding:20px;
  margin-bottom:20px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
}
h2,h3{margin-top:0}
.badge{
  padding:6px 14px;
  border-radius:20px;
  font-size:14px;
  color:#fff;
  font-weight:bold;
}
.badge-aktif{background:#22c55e}
.badge-lunas{background:#6b7280}
table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  padding:10px;
  border-bottom:1px solid #e5e7eb;
}
th{text-align:left}
.text-right{text-align:right}
.btn{
  display:inline-block;
  padding:10px 16px;
  background:#2563eb;
  color:#fff;
  text-decoration:none;
  border-radius:6px;
}
.btn-secondary{background:#6b7280}
</style>
</head>

<body>
<div class="container">

<!-- ================= INFO PINJAMAN ================= -->
<div class="card">
  <h2>Informasi Pinjaman</h2>
  <p><b>Nama Anggota:</b> <?= htmlspecialchars($p['nama']) ?></p>
  <p><b>Jumlah Pinjaman:</b> Rp <?= number_format($p['jumlah_pinjaman'],0,',','.') ?></p>
  <p><b>Tenor:</b> <?= $p['tenor'] ?> bulan</p>
  <p><b>Total Dibayar:</b> Rp <?= number_format($total_bayar,0,',','.') ?></p>
  <p><b>Sisa Pinjaman:</b> Rp <?= number_format(max($sisa,0),0,',','.') ?></p>
  <p>
    <b>Status:</b>
    <span class="badge <?= $p['status']=='aktif'?'badge-aktif':'badge-lunas' ?>">
      <?= ucfirst($p['status']) ?>
    </span>
  </p>
</div>

<!-- ================= DETAIL ANGSURAN ================= -->
<div class="card">
  <h3>Detail Angsuran</h3>

  <table>
    <tr>
      <th width="60">No</th>
      <th>Tanggal Bayar</th>
      <th class="text-right">Jumlah Bayar</th>
    </tr>

    <?php if(mysqli_num_rows($angsuran)==0): ?>
      <tr>
        <td colspan="3" style="text-align:center;color:#6b7280">
          Belum ada angsuran
        </td>
      </tr>
    <?php endif; ?>

    <?php $no=1; while($a=mysqli_fetch_assoc($angsuran)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= date('d-m-Y', strtotime($a['tanggal_bayar'])) ?></td>
      <td class="text-right">
        Rp <?= number_format($a['jumlah_bayar'],0,',','.') ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<a href="angsuran.php" class="btn btn-secondary">← Kembali ke Data Angsuran</a>

</div>
</body>
</html>
