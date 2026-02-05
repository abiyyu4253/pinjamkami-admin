<?php
require 'config.php';

$USER = [
  'displayname' => 'Pinjamkami.com',
  'avatar'      => '/assets/img/avatar-default.svg'
];

/* ================= QUERY PINJAMAN (STATUS OTOMATIS) ================= */
$q = mysqli_query($conn, "
  SELECT
    p.id_pinjaman,
    p.jumlah_pinjaman,
    p.tenor,
    a.nama,

    /* total bayar dibatasi */
    LEAST(
      COALESCE(SUM(ag.jumlah_bayar),0),
      p.jumlah_pinjaman
    ) AS total_bayar,

    /* sisa tidak boleh minus */
    GREATEST(
      p.jumlah_pinjaman - COALESCE(SUM(ag.jumlah_bayar),0),
      0
    ) AS sisa,

    /* status dihitung otomatis */
    CASE
      WHEN COALESCE(SUM(ag.jumlah_bayar),0) >= p.jumlah_pinjaman
        THEN 'lunas'
      ELSE 'aktif'
    END AS status_laporan

  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  LEFT JOIN angsuran ag ON ag.id_pinjaman = p.id_pinjaman
  GROUP BY p.id_pinjaman
  ORDER BY p.id_pinjaman DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Data Pinjaman</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

<style>
:root{
  --sidebar-bg: linear-gradient(180deg,#2b2f33 0%, #212427 100%);
  --green:#22c55e; --page:#eef2f7; --card:#fff; --brd:#e6ebf2;
}
html,body{background:var(--page)!important}
.content-header{display:none}
.main-footer{background:transparent;border:0;color:#667085}
.main-sidebar .brand-link,
.main-sidebar .sidebar{background:var(--sidebar-bg)}
.nav-sidebar .nav-link.active{
  background:var(--green)!important;color:#fff!important;font-weight:700;border-radius:10px
}
.card.white{
  background:var(--card);border:1px solid var(--brd);border-radius:10px;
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
      <a class="nav-link" data-widget="pushmenu"><i class="fas fa-bars"></i></a>
    </li>
  </ul>
  <ul class="navbar-nav ml-auto">
    <li class="nav-item"><a class="nav-link" id="btnLogout"><i class="fas fa-sign-out-alt"></i></a></li>
  </ul>
</nav>

<!-- SIDEBAR -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="#" class="brand-link">
    <span class="brand-text font-weight-light"><?= $USER['displayname'] ?></span>
  </a>
  <div class="sidebar">
    <nav>
      <ul class="nav nav-pills nav-sidebar flex-column">
        <li class="nav-item">
          <a href="dashboard_adminlte.php" class="nav-link">
            <i class="fas fa-chart-line nav-icon"></i><p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="pinjaman.php" class="nav-link active">
            <i class="fas fa-hand-holding-usd nav-icon"></i><p>Pinjaman</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="angsuran.php" class="nav-link">
            <i class="fas fa-hand-holding-usd nav-icon"></i><p>Angsuran</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="laporan.php" class="nav-link">
            <i class="fas fa-file-alt nav-icon"></i><p>Laporan</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>

<!-- CONTENT -->
<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<div class="card white">
<div class="card-header"><b>Data Pinjaman</b></div>
<div class="card-body p-0">
<table class="table table-hover mb-0">
<thead>
<tr>
  <th>Nama</th>
  <th class="text-right">Jumlah</th>
  <th class="text-center">Tenor</th>
  <th class="text-center">Status</th>
  <th class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
<?php while($p=mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?= htmlspecialchars($p['nama']) ?></td>
  <td class="text-right">Rp <?= number_format($p['jumlah_pinjaman'],0,',','.') ?></td>
  <td class="text-center"><?= $p['tenor'] ?> bulan</td>
  <td class="text-center">
    <span class="badge <?= $p['status_laporan']=='aktif'?'badge-success':'badge-secondary' ?>">
      <?= strtoupper($p['status_laporan']) ?>
    </span>
  </td>
  <td class="text-center">
    <a href="pinjaman_detail.php?id=<?= $p['id_pinjaman'] ?>" class="btn btn-info btn-sm">
      Detail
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
<strong>© <?= date('Y'); ?>, made with ♥ by Pinjamkami.com</strong>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>

</body>
</html>
