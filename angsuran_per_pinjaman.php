<?php
require 'config.php';

$USER = [
  'displayname' => 'UPK DAPM Mandiri Sejahtera',
  'avatar'      => '/assets/img/avatar-default.svg'
];

/* DATA PINJAMAN */
$q = mysqli_query($conn, "
  SELECT 
    p.id_pinjaman,
    p.jumlah_pinjaman,
    p.tenor,
    p.status,
    a.nama
  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  ORDER BY p.id_pinjaman DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Angsuran per Pinjaman</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

<style>
html,body{background:#eef2f7}
.content-header{display:none}
.card.white{
  background:#fff;border-radius:10px;
  box-shadow:0 12px 26px rgba(2,6,23,.08)
}
</style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<!-- NAVBAR -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
    </li>
  </ul>
</nav>

<!-- SIDEBAR (PAKAI SIDEBAR YANG SAMA) -->
<?php include 'sidebar.php'; ?>

<!-- CONTENT -->
<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<div class="card white">
  <div class="card-header">
    <b>Angsuran per Pinjaman</b><br>
    <small class="text-muted">
      Pilih pinjaman untuk melihat detail cicilan
    </small>
  </div>

  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Nama Anggota</th>
          <th class="text-right">Jumlah Pinjaman</th>
          <th class="text-center">Tenor</th>
          <th class="text-center">Status</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if(mysqli_num_rows($q)==0): ?>
        <tr>
          <td colspan="5" class="text-center text-muted p-3">
            Belum ada data pinjaman
          </td>
        </tr>
      <?php endif; ?>

      <?php while($p=mysqli_fetch_assoc($q)): ?>
        <tr>
          <td><?= htmlspecialchars($p['nama']) ?></td>
          <td class="text-right">
            Rp <?= number_format($p['jumlah_pinjaman'],0,',','.') ?>
          </td>
          <td class="text-center"><?= $p['tenor'] ?> bulan</td>
          <td class="text-center">
            <span class="badge <?= $p['status']=='aktif'?'badge-success':'badge-secondary' ?>">
              <?= ucfirst($p['status']) ?>
            </span>
          </td>
          <td class="text-center">
            <a href="angsuran_detail.php?id_pinjaman=<?= $p['id_pinjaman'] ?>"
               class="btn btn-success btn-sm">
              Detail Angsuran
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</div>
</section>
</div>

<footer class="main-footer">
  <strong>© <?= date('Y'); ?> PT. Asta Brata Teknologi</strong>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
</body>
</html>
