<?php
require 'config.php';

/* ================= JATUH TEMPO ================= */
$qJatuhTempo = mysqli_query($conn,"
  SELECT COUNT(*) AS total
  FROM pinjaman
  WHERE status='aktif'
  AND DATE_ADD(tanggal_pinjam, INTERVAL tenor MONTH) < CURDATE()
");
$jt = mysqli_fetch_assoc($qJatuhTempo) ?: ['total' => 0];

/* ================= USER ================= */
$USER = [
  'displayname' => 'admin',
  'uname'       => 'UPK',
  'avatar'      => '/assets/img/avatar-default.svg'
];
/* ================= TOTAL ANGGOTA AKTIF ================= */
$qAnggotaAktif = mysqli_query($conn, "
  SELECT id_anggota, nama
  FROM anggota
  WHERE status = 'aktif'
  ORDER BY nama ASC
");
/* ================= ANGGOTA AKTIF ================= */
$qAnggotaCount = mysqli_query($conn,"
  SELECT COUNT(*) AS total
  FROM anggota
  WHERE status='aktif'
");
$anggota = mysqli_fetch_assoc($qAnggotaCount);

/* ================= REKAP ANGSURAN ================= */
$qAngsuran = mysqli_query($conn,"
  SELECT 
    COUNT(*) AS total_transaksi,
    COALESCE(SUM(jumlah_bayar),0) AS total_uang,
    MAX(tanggal_bayar) AS terakhir
  FROM angsuran
");
$angs = mysqli_fetch_assoc($qAngsuran) ?: [
  'total_transaksi' => 0,
  'total_uang' => 0,
  'terakhir' => null
];

$qPinjaman = mysqli_query($conn,"
  SELECT
    SUM(CASE 
      WHEN COALESCE(b.total_bayar,0) < p.jumlah_pinjaman 
      THEN 1 ELSE 0 END) AS aktif,

    SUM(CASE 
      WHEN COALESCE(b.total_bayar,0) >= p.jumlah_pinjaman 
      THEN 1 ELSE 0 END) AS lunas,

    COALESCE(SUM(CASE 
      WHEN COALESCE(b.total_bayar,0) < p.jumlah_pinjaman 
      THEN (p.jumlah_pinjaman - COALESCE(b.total_bayar,0)) 
      ELSE 0 END),0) AS total_aktif

  FROM pinjaman p
  LEFT JOIN (
    SELECT id_pinjaman, SUM(jumlah_bayar) AS total_bayar
    FROM angsuran
    GROUP BY id_pinjaman
  ) b ON b.id_pinjaman = p.id_pinjaman
");

$pinj = mysqli_fetch_assoc($qPinjaman) ?: [
  'aktif' => 0,
  'lunas' => 0,
  'total_aktif' => 0
];

?>


<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UPK DAPM — Dashboard</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css" />

  <style>
    :root {
      --sidebar-bg: linear-gradient(180deg, #2b2f33 0%, #212427 100%);
      --green: #22c55e;
      --muted: #6b7280;
      --soft: #94a3b8;
      --ok: #16a34a;
      --page: #eef2f7;
      --card: #fff;
      --brd: #e6ebf2;
      --title: #213244;
    }

    /* ===== Hilangkan gradasi/bayangan ===== */
    html,
    body {
      background: var(--page) !important;
      color: var(--title)
    }

    .main-header.navbar,
    .navbar,
    .content-header,
    .content-wrapper {
      background: transparent !important;
      background-image: none !important;
      box-shadow: none !important;
      border: 0 !important;
    }

    .content-header {
      padding: 0;
      margin: 0;
      height: auto;
    }

    .main-footer {
      background: transparent !important;
      border: 0 !important;
      color: #667085 !important
    }

    /* ===== Sidebar ===== */
    .main-sidebar {
      background: transparent
    }

    .main-sidebar .brand-link {
      background: var(--sidebar-bg);
      color: #e5e7eb
    }

    .main-sidebar .sidebar {
      background: var(--sidebar-bg)
    }

    .nav-sidebar .nav-link {
      border-radius: 10px
    }

    .nav-sidebar .nav-link.active {
      background: var(--green) !important;
      color: #fff !important;
      font-weight: 700
    }

    .nav-sidebar .nav-header {
      color: #94a3b8
    }

    .user-panel .image img {
      background: #0b1015
    }

    .user-panel .info a {
      color: #e5e7eb
    }

    /* ===== KPI cards ===== */
    #kpiRow {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      grid-gap: 18px
    }

    .n-card {
      background: var(--card);
      border: 1px solid var(--brd);
      border-radius: 16px;
      padding: 18px;
      box-shadow: 0 12px 26px rgba(2, 6, 23, .08), 0 2px 8px rgba(2, 6, 23, .05);
      text-decoration: none;
      color: var(--title)
    }

    .n-head {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 10px
    }

    .n-caption {
      font-weight: 800;
      color: #6b7280;
      font-size: 13px
    }

    .n-right {
      font-weight: 700;
      color: #94a3b8;
      font-size: 13px
    }

    .n-value {
      font-weight: 900;
      font-size: 20px;
      line-height: 1
    }

    .n-sub {
      font-weight: 800;
      font-size: 14px;
      color: var(--ok);
      margin-top: 6px
    }

    .n-alert {
      font-weight: 800;
      font-size: 14px;
      color: #f59e0b
    }

    /* CARD NORMAL (AMAN) */
    .card.white {
      background: var(--card);
      border: 1px solid var(--brd);
      border-radius: 10px;
      box-shadow: 0 12px 26px rgba(2, 6, 23, .08);
    }

    /* RAPIKAN BODY */
    .card.white .card-body {
      padding: 16px;
    }

    /* TOMBOL FULL WIDTH */
    .card.white .btn {
      width: 100%;
    }


    /* Legend bulat */
    .legend li {
      list-style: none;
      margin: 6px 0;
      display: flex;
      align-items: center;
      gap: 10px
    }

    .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%
    }

    /* Floating gear */
    .fab {
      position: fixed;
      right: 18px;
      bottom: 18px;
      z-index: 99999;
      pointer-events: auto;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      border: 1px solid var(--brd);
      box-shadow: 0 10px 24px rgba(2, 6, 23, .12);
      z-index: 2050
    }

    /* ===== SHEET KPI (turun dari atas) ===== */
    .sheet-top {
      position: fixed;
      left: 0;
      right: 0;
      top: 0;
      height: 100vh;
      background: #fff;
      z-index: 2100;
      transform: translateY(-104%);
      transition: transform .35s ease;
      display: flex;
      flex-direction: column;
      box-shadow: 0 24px 48px rgba(2, 6, 23, .25)
    }

    .sheet-top.open {
      transform: translateY(0)
    }

    .sheet-head {
      background: #f3f5f8;
      border-bottom: 1px solid var(--brd);
      padding: 14px 18px;
      position: sticky;
      top: 0;
      z-index: 1
    }

    .sheet-title {
      font-weight: 900;
      margin: 0;
      font-size: 22px
    }

    .sheet-body {
      padding: 16px 18px;
      overflow: auto;
      flex: 1
    }

    .sheet-foot {
      position: sticky;
      bottom: 0;
      background: #fff;
      border-top: 1px solid var(--brd);
      padding: 12px 18px;
      display: flex;
      gap: 10px;
      justify-content: flex-end
    }

    .pill-tabs {
      display: flex;
      gap: 12px;
      justify-content: center;
      margin-bottom: 12px
    }

    .pill {
      padding: 8px 14px;
      border-radius: 999px;
      border: 1px solid var(--brd);
      cursor: pointer;
      font-weight: 700;
      background: #fff
    }

    .pill.active {
      background: #ef4444;
      color: #fff;
      border-color: #ef4444
    }

    .pill.green.active {
      background: #22c55e;
      border-color: #22c55e
    }

    .pill.blue.active {
      background: #3b82f6;
      border-color: #3b82f6
    }

    .tab-pane {
      display: none
    }

    .tab-pane.active {
      display: block
    }

    table.table-slim {
      width: 100%;
      background: #fff;
      border-collapse: separate;
      border-spacing: 0;
      border: 1px solid var(--brd);
      border-radius: 10px;
      overflow: hidden
    }

    .table-slim th,
    .table-slim td {
      padding: 12px 14px;
      border-bottom: 1px solid #edf0f4;
      font-size: 14px
    }

    .table-slim thead th {
      background: #f8fafc;
      font-weight: 800
    }

    .badge-soft {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 999px;
      background: #fde2e7;
      color: #b91c1c;
      font-weight: 800;
      font-size: 12px;
      cursor: pointer
    }

    /* ===== PANEL GEAR ===== */
    .ui-panel {
      position: fixed;
      inset: 0;
      z-index: 2150;
      display: none;
    }

    .ui-panel.open {
      display: block;
    }

    .ui-panel .shade {
      position: absolute;
      inset: 0;
      background: rgba(15, 23, 42, .42);
      backdrop-filter: saturate(160%) blur(2px);
    }

    .ui-panel .sheet {
      position: absolute;
      right: 18px;
      top: 18px;
      bottom: 18px;
      width: 360px;
      max-width: 96%;
      background: #fff;
      border-radius: 12px;
      border: 1px solid var(--brd);
      box-shadow: 0 24px 60px rgba(2, 6, 23, .22);
      display: flex;
      flex-direction: column;
      overflow: auto;
      padding: 16px;
    }

    .ui-h {
      font-weight: 800;
      margin: 2px 0 2px
    }

    .ui-muted {
      color: #6b7280;
      margin: 0 0 12px
    }

    .btn-choice .btn.active {
      background: #213244;
      color: #fff
    }

    /* ===== Sweet Logout Modal ===== */
    .swal-modal {
      position: fixed;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(15, 23, 42, .35);
      z-index: 99999;
      /* PALING ATAS */
      pointer-events: auto;
    }

    .swal-modal.open {
      display: flex;
    }

    .swal-card {
      width: 560px;
      max-width: 92vw;
      background: #fff;
      border: 1px solid #e6ebf2;
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(2, 6, 23, .18);
      padding: 24px;
      text-align: center;
      color: #213244;
    }

    .swal-icon {
      width: 84px;
      height: 84px;
      border-radius: 50%;
      margin: 0 auto 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 4px solid #bfe8fb;
      color: #06b6d4;
      font-weight: 800;
      font-size: 40px;
    }

    .swal-title {
      font-size: 32px;
      font-weight: 900;
      margin: 4px 0 8px;
    }

    .swal-text {
      color: #6b7280;
      margin: 0 0 16px;
      font-size: 18px;
      line-height: 1.4;
    }

    .swal-actions {
      display: flex;
      gap: 10px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-blue {
      background: linear-gradient(180deg, #4f8ef7 0%, #2563eb 100%);
      color: #fff;
      border: 0;
      border-radius: 10px;
      padding: 10px 24px;
      font-weight: 800;
    }

    #dashGrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
      align-items: start;
      /* INI PENTING */
    }

    #dashGrid .card.white {
      height: 100%;
    }

    .n-card:hover {
      transform: translateY(-4px);
      transition: .25s;
    }

    .card.white {
      background: #ffffff;
    }

    .n-value {
      font-size: 26px;
    }

    /* ================= DARK MODE FIX ================= */
    body.dark-mode {
      background: #0f172a !important;
      color: #e5e7eb;
    }

    /* content */
    body.dark-mode .content-wrapper {
      background: #0f172a !important;
    }

    /* KPI cards */
    body.dark-mode .n-card {
      background: #1e293b !important;
      border-color: #334155 !important;
      color: #e5e7eb !important;
    }

    body.dark-mode .n-caption,
    body.dark-mode .n-right {
      color: #94a3b8 !important;
    }

    /* white cards (angsuran, chart) */
    body.dark-mode .card.white {
      background: #1e293b !important;
      border-color: #334155 !important;
      color: #e5e7eb !important;
    }

    body.dark-mode .card.white .card-header {
      background: #1e293b !important;
      border-bottom: 1px solid #334155 !important;
    }

    /* chart container */
    body.dark-mode canvas {
      background: transparent !important;
    }

    /* sheet KPI (slide dari atas) */
    body.dark-mode .sheet-top {
      background: #0f172a !important;
      color: #e5e7eb;
    }

    /* panel gear */
    body.dark-mode .ui-panel .sheet {
      background: #1e293b !important;
      color: #e5e7eb;
      border-color: #334155;
    }

    /* modal logout */
    body.dark-mode .swal-card {
      background: #1e293b !important;
      color: #e5e7eb;
      border-color: #334155;
    }

    /* footer */
    body.dark-mode .main-footer {
      color: #94a3b8 !important;
    }

    /* buttons */
    body.dark-mode .btn-light {
      background: #334155 !important;
      border-color: #475569 !important;
      color: #e5e7eb !important;
    }

    #dashGrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
      align-items: stretch;
      /* PENTING */
    }

    #dashGrid .card.white {
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .card.white .card-body {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .card.white .btn {
      margin-top: auto;
    }

    /* FIX JARAK KOSONG ATAS */
    .content-header {
      padding: 0;
      margin: 0;
      height: auto;
    }

    .content-wrapper {
      padding-top: 16px !important;
    }

    #dashboardContent,
    #kpiRow {
      margin-top: 0 !important;
    }

    /* GRID DASHBOARD */
    #dashGrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      align-items: stretch;
    }

    /* CARD */
    #dashGrid .card.white {
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    /* BODY CARD */
    #dashGrid .card.white .card-body {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    /* TOMBOL SELALU DI BAWAH */
    #dashGrid .card.white .btn {
      margin-top: auto;
    }

    .card.white h4,
    .card.white h5 {
      font-weight: 800;
      margin-bottom: 12px;
    }

    .card.white ul {
      padding-left: 18px;
      margin-bottom: 16px;
    }

    .card.white ul li {
      margin-bottom: 6px;
      color: #334155;
    }

    <style>html,
    body {
      background: #eef2f7
    }

    .n-card {
      background: #fff;
      border-radius: 16px;
      padding: 18px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, .08)
    }

    .n-head {
      display: flex;
      justify-content: space-between
    }

    .n-caption {
      font-weight: 700;
      color: #6b7280
    }

    .n-value {
      font-size: 26px;
      font-weight: 900
    }

    .n-sub {
      color: #16a34a;
      font-weight: 700
    }

    .card.white {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, .08)
    }

    .card.white .card-header {
      background: transparent;
      font-weight: 800
    }

    .card.white .card-body {
      display: flex;
      flex-direction: column;
      height: 100%
    }

    .card.white .btn {
      margin-top: auto
    }

    /* 🔥 GRID UTAMA (INI KUNCI) */
    #dashboardGrid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      align-items: stretch;
    }

    /* baris bawah */
    .rekap-card {
      grid-column: span 2
    }

    .status-card {
      grid-column: span 1
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"
            aria-label="Toggle sidebar"><i class="fas fa-bars"></i></a></li>
      </ul>
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="#" id="btnNotif" title="Notifikasi"><i
              class="fa-regular fa-bell"></i></a></li>
        <li class="nav-item"><a class="nav-link" href="#" id="btnMsg" title="Pesan"><i
              class="fa-regular fa-message"></i></a></li>
        <li class="nav-item"><a class="nav-link" href="#" id="btnDown" title="Unduh"><i
              class="fa-solid fa-download"></i></a></li>
        <li class="nav-item"><a class="nav-link" href="#" title="Logout" id="btnLogout"><i
              class="fas fa-sign-out-alt"></i></a></li>
      </ul>
    </nav>

    <!-- SIDEBAR -->
    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

      <!-- Brand -->
      <a href="dashboard_adminlte.php" class="brand-link">
        <span class="brand-text font-weight-light">
          Pinjamkami.com
        </span>
      </a>

      <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="<?= htmlspecialchars($USER['avatar']) ?>" class="img-circle elevation-2" alt="User">
          </div>
          <div class="info">
            <a href="#" class="d-block">
              <?= htmlspecialchars($USER['displayname']) ?>
            </a>
          </div>
        </div>

        <!-- MENU -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

            <!-- DASHBOARD -->
            <li class="nav-item">
              <a href="dashboard_adminlte.php" class="nav-link active">
                <i class="nav-icon fas fa-chart-line"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="pinjaman.php" class="nav-link">
                <i class="nav-icon fas fa-hand-holding-usd"></i>
                <p>Pinjaman</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="angsuran.php" class="nav-link">
                <i class="nav-icon fas fa-hand-holding-usd"></i>
                <p>Angsuran</p>
              </a>
            </li>


            <!-- LAPORAN -->
            <li class="nav-item">
              <a href="laporan.php" class="nav-link">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>Laporan</p>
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

          <div id="dashboardGrid">

            <!-- KPI -->
            <div class="n-card" style="cursor:pointer" id="openAnggota" data-toggle="modal"
              data-target="#totalAnggotaModal">
              <div class="n-head">
                <div class="n-caption">Total Anggota</div>
                <div>Terdaftar</div>
              </div>
              <div class="n-value"><?= $anggota['total'] ?> Orang
              </div>
              <div class="n-sub">Anggota aktif</div>

            </div>

            <div class="n-card" style="cursor:pointer" id="openPinjaman" data-toggle="modal"
              data-target="#pinjamanModal">

              <div class="n-head">
                <div class="n-caption">Pinjaman Aktif</div>
                <div>Berjalan</div>
              </div>
              <div class="n-value"><?= (int)$pinj['aktif'] ?> Pinjaman</div>
              <div class="n-sub"><?= (int)$pinj['lunas'] ?> sudah lunas</div>


            </div>



            <div class="n-card" style="cursor:pointer" id="openJatuhTempo" data-toggle="modal"
              data-target="#jatuhTempoModal">
              <div class="n-head">
                <div class="n-caption">Jatuh Tempo</div>
                <div>Perlu Perhatian</div>
              </div>
              <div class="n-value"><?= $jt['total'] ?> Pinjaman</div>
              <div class="n-alert">Lewat tanggal tenggang</div>
            </div>


            <!-- BARIS BAWAH -->
            <div class="card white rekap-card">
              <div class="card-header">Rekap Angsuran</div>
              <div class="card-body">
                <p><b>Total Uang Masuk</b></p>
                <h4 class="text-success">Rp <?= number_format($angs['total_uang'],0,',','.') ?></h4>
                <ul>
                  <li>Total Transaksi: <b><?= $angs['total_transaksi'] ?></b></li>
                  <li>Angsuran Terakhir: <b><?= date('d-m-Y',strtotime($angs['terakhir'])) ?></b></li>
                </ul>
                <a href="angsuran.php" class="btn btn-outline-secondary">Lihat Data Angsuran</a>
              </div>
            </div>

            <div class="card white status-card">
              <div class="card-header">Status Pinjaman</div>
              <div class="card-body">
                <ul>
                  <li>Pinjaman Aktif: <b><?= $pinj['aktif'] ?></b></li>
                  <li>Pinjaman Lunas: <b><?= $pinj['lunas'] ?></b></li>
                </ul>
                <p><b>Total Piutang Aktif</b></p>
                <h5 class="text-danger">
                  Rp <?= number_format((float)$pinj['total_aktif'],0,',','.') ?>
                </h5>

                <a href="pinjaman.php" class="btn btn-outline-secondary">Lihat Data Pinjaman</a>
              </div>
            </div>

          </div>

        </div>
      </section>
    </div>

    <!-- Floating Gear -->
    <a href="#" class="fab" id="openUIPanel" title="Pengaturan"><i class="fa-solid fa-gear"></i></a>
  </div>

  <!-- ================== MODALS NAVBAR ================== -->
  <div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-regular fa-bell mr-2"></i>Notifikasi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center">Tidak ada notifikasi baru<span
                class="badge badge-secondary">0</span></li>
          </ul>
        </div>
        <div class="modal-footer"><button class="btn btn-light border" data-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-regular fa-message mr-2"></i>Pesan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div class="text-muted">Belum ada pesan.</div>
        </div>
        <div class="modal-footer"><button class="btn btn-light border" data-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="dlModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-solid fa-download mr-2"></i>Unduhan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <a href="#" class="btn btn-sm btn-success disabled">Export Dashboard (CSV)</a>
          <div class="small text-muted mt-2">Contoh tombol. Integrasikan ke laporan nyata nanti.</div>
        </div>
        <div class="modal-footer"><button class="btn btn-light border" data-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="totalAnggotaModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Total Anggota Aktif</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>

        <div class="modal-body">

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th width="60">No</th>
                <th>Nama Anggota</th>
              </tr>
            </thead>
            <tbody>

              <?php if(mysqli_num_rows($qAnggotaAktif)==0): ?>
              <tr>
                <td colspan="2" class="text-center text-muted">
                  Belum ada anggota aktif
                </td>
              </tr>
              <?php endif; ?>

              <?php $no=1; while($a=mysqli_fetch_assoc($qAnggotaAktif)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($a['nama']) ?></td>
              </tr>
              <?php endwhile; ?>

            </tbody>
          </table>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            Close
          </button>
        </div>

      </div>
    </div>
  </div>


  <div class="modal fade" id="jatuhTempoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Pinjaman Jatuh Tempo</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <?php
                  $qJatuhTempo = mysqli_query($conn,"
                    SELECT p.*, a.nama,
                    DATE_ADD(p.tanggal_pinjam, INTERVAL p.tenor MONTH) AS jatuh_tempo
                    FROM pinjaman p
                    JOIN anggota a ON a.id_anggota = p.id_anggota
                    WHERE p.status = 'aktif'
                    AND DATE_ADD(p.tanggal_pinjam, INTERVAL p.tenor MONTH) < CURDATE()
                  ");
                  ?>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th width="60">No</th>
                <th>Nama Anggota</th>
                <th>Jatuh Tempo</th>
                <th>Jumlah</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no=1; while($j=mysqli_fetch_assoc($qJatuhTempo)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $j['nama'] ?></td>
                <td><?= date('d-m-Y',strtotime($j['jatuh_tempo'])) ?></td>
                <td>Rp <?= number_format($j['jumlah_pinjaman'],0,',','.') ?></td>
                <td><span class="badge badge-danger">TELAT</span></td>
              </tr>
              <?php endwhile ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="pinjamanModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Data Pinjaman</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <?php
                        $qPinjamanAll = mysqli_query($conn,"
  SELECT 
    p.id_pinjaman,
    a.nama,
    p.tanggal_pinjam,
    p.jumlah_pinjaman,

    COALESCE(SUM(ag.jumlah_bayar),0) AS total_bayar,

    CASE
      WHEN COALESCE(SUM(ag.jumlah_bayar),0) >= p.jumlah_pinjaman
        THEN 'lunas'
      ELSE 'aktif'
    END AS status_pinjaman

  FROM pinjaman p
  JOIN anggota a ON a.id_anggota = p.id_anggota
  LEFT JOIN angsuran ag ON ag.id_pinjaman = p.id_pinjaman
  GROUP BY p.id_pinjaman
  ORDER BY p.tanggal_pinjam DESC
");

                        ?>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th width="60">No</th>
                <th>Nama Anggota</th>
                <th>Tanggal Pinjam</th>
                <th>Jumlah</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no=1; while($p=mysqli_fetch_assoc($qPinjamanAll)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= date('d-m-Y',strtotime($p['tanggal_pinjam'])) ?></td>
                <td>Rp <?= number_format($p['jumlah_pinjaman'],0,',','.') ?></td>
                <td>
                  <?php if($p['status_pinjaman']=='aktif'): ?>
                  <span class="badge badge-success">AKTIF</span>
                  <?php else: ?>
                  <span class="badge badge-secondary">LUNAS</span>
                  <?php endif; ?>
                </td>

              </tr>
              <?php endwhile ?>
            </tbody>
          </table>

          <!-- KETERANGAN -->
          <div class="mt-2">
            <span class="badge badge-success">AKTIF</span> = masih berjalan &nbsp;
            <span class="badge badge-secondary">LUNAS</span> = sudah selesai
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- ================== SHEETS KPI ================== -->
  <div id="sheetPA" class="sheet-top" aria-hidden="true">
    <div class="sheet-head d-flex justify-content-between align-items-center">
      <h3 class="sheet-title mb-0">Pinjaman Aktif</h3>
      <button class="btn btn-sm btn-light border" data-close-sheet="#sheetPA"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="sheet-body">
      <div class="pill-tabs" data-tabs>
        <button class="pill green active" data-target="#paKel">Kelompok</button>
        <button class="pill" data-target="#paInd">Individu</button>
      </div>
      <div id="paKel" class="tab-pane active">
        <table class="table-slim">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:180px">Tanggal Cair</th>
              <th>Nama Kelompok</th>
              <th style="width:160px">Alokasi</th>
              <th style="width:140px">Saldo</th>
              <th style="width:120px">Anggota</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>—</td>
              <td>—</td>
              <td><a href="#" class="badge-soft">LOAN ID. —</a></td>
              <td>—</td>
              <td>—</td>
            </tr>
            <tr>
              <td>2</td>
              <td>—</td>
              <td>—</td>
              <td><a href="#" class="badge-soft">LOAN ID. —</a></td>
              <td>—</td>
              <td>—</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div id="paInd" class="tab-pane">
        <table class="table-slim">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:180px">Tanggal Cair</th>
              <th>Nama</th>
              <th style="width:160px">Alokasi</th>
              <th style="width:140px">Saldo</th>
              <th style="width:120px">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>—</td>
              <td>—</td>
              <td><a href="#" class="badge-soft">LOAN ID. —</a></td>
              <td>—</td>
              <td>—</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="sheet-foot">
      <button class="btn btn-primary disabled">PRINT</button>
      <button class="btn btn-success disabled">EXCEL</button>
      <button class="btn btn-danger" data-close-sheet="#sheetPA">TUTUP</button>
    </div>
  </div>

  <div id="sheetPP" class="sheet-top" aria-hidden="true">
    <div class="sheet-head d-flex justify-content-between align-items-center">
      <h3 class="sheet-title mb-0">Proposal</h3>
      <button class="btn btn-sm btn-light border" data-close-sheet="#sheetPP"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="sheet-body">
      <div class="pill-tabs" data-tabs>
        <button class="pill blue active" data-target="#ppProp">Proposal</button>
        <button class="pill" data-target="#ppVer">Verifikasi</button>
        <button class="pill" data-target="#ppWait">Waiting</button>
      </div>
      <div id="ppProp" class="tab-pane active">
        <table class="table-slim">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:200px">Tanggal Proposal</th>
              <th>Nama Kelompok</th>
              <th style="width:160px">Alokasi</th>
              <th style="width:120px">Anggota</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>—</td>
              <td>—</td>
              <td><a href="#" class="badge-soft">LOAN ID. —</a></td>
              <td>—</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div id="ppVer" class="tab-pane">
        <table class="table-slim">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:200px">Tanggal</th>
              <th>Nama Kelompok</th>
              <th style="width:160px">Alokasi</th>
              <th style="width:120px">Anggota</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>—</td>
              <td>—</td>
              <td><a href="#" class="badge-soft">LOAN ID. —</a></td>
              <td>—</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div id="ppWait" class="tab-pane">
        <table class="table-slim">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:200px">Tanggal</th>
              <th>Nama Kelompok</th>
              <th style="width:160px">Alokasi</th>
              <th style="width:120px">Anggota</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>—</td>
              <td>—</td>
              <td><a href="#" class="badge-soft">LOAN ID. —</a></td>
              <td>—</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="sheet-foot">
      <button class="btn btn-primary disabled">PRINT</button>
      <button class="btn btn-success disabled">EXCEL</button>
      <button class="btn btn-danger" data-close-sheet="#sheetPP">TUTUP</button>
    </div>
  </div>

  <div id="sheetJT" class="sheet-top" aria-hidden="true">
    <div class="sheet-head d-flex justify-content-between align-items-center">
      <h3 class="sheet-title mb-0">Jatuh Tempo</h3>
      <button class="btn btn-sm btn-light border" data-close-sheet="#sheetJT"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="sheet-body">
      <table class="table-slim">
        <thead>
          <tr>
            <th style="width:60px">No</th>
            <th style="width:180px">Tanggal</th>
            <th>Nama Kelompok</th>
            <th style="width:160px">Tagihan</th>
            <th style="width:140px">Sisa</th>
            <th style="width:120px">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>—</td>
            <td>—</td>
            <td>—</td>
            <td>—</td>
            <td><span class="badge-soft">BELUM</span></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="sheet-foot">
      <button class="btn btn-primary disabled">PRINT</button>
      <button class="btn btn-success disabled">EXCEL</button>
      <button class="btn btn-danger" data-close-sheet="#sheetJT">TUTUP</button>
    </div>
  </div>

  <!-- ================== PANEL GEAR ================== -->
  <div id="uiPanel" class="ui-panel">
    <div class="shade"></div>
    <aside class="sheet" role="dialog" aria-modal="true" tabindex="-1">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Pengaturan Tampilan</h5>
        <button class="btn btn-sm btn-light border" data-ui-close title="Tutup"><i
            class="fa-solid fa-xmark"></i></button>
      </div>

      <div class="mb-3">
        <div class="font-weight-bold mb-2">Warna Sidebar</div>
        <div class="d-flex align-items-center flex-wrap" id="colorRow">
          <button type="button" class="btn btn-sm mr-2 mb-2" data-color="black"
            style="background:#111827;color:#fff">Hitam</button>
          <button type="button" class="btn btn-sm mr-2 mb-2" data-color="blue"
            style="background:#2563eb;color:#fff">Biru</button>
          <button type="button" class="btn btn-sm mr-2 mb-2" data-color="green"
            style="background:#22c55e;color:#fff">Hijau</button>
          <button type="button" class="btn btn-sm mr-2 mb-2" data-color="yellow"
            style="background:#f59e0b;color:#fff">Kuning</button>
          <button type="button" class="btn btn-sm mr-2 mb-2" data-color="red"
            style="background:#ef4444;color:#fff">Merah</button>
        </div>
      </div>

      <div class="custom-control custom-switch mb-2">
        <input type="checkbox" class="custom-control-input" id="swNavFixed">
        <label class="custom-control-label" for="swNavFixed">Navbar Fixed</label>
      </div>
      <div class="custom-control custom-switch mb-2">
        <input type="checkbox" class="custom-control-input" id="swMini">
        <label class="custom-control-label" for="swMini">Sidebar Mini</label>
      </div>
      <div class="custom-control custom-switch mb-0">
        <input type="checkbox" class="custom-control-input" id="swDark">
        <label class="custom-control-label" for="swDark">Mode Malam</label>
      </div>
    </aside>
  </div>

  <!-- ================== LOGOUT MODAL ================== -->
  <div id="logoutModalSweet" class="swal-modal" aria-hidden="true">

    <div class="swal-card">
      <div class="swal-icon">i</div>
      <div class="swal-title">Logout</div>
      <div class="swal-text">Dengan klik tombol logout maka anda tidak bisa membuka halaman ini lagi sebelum melakukan
        login ulang, Logout?</div>
      <div class="swal-actions">
        <button id="doLogout" class="btn-blue px-4 py-2">Logout</button>
        <button class="btn btn-secondary px-4 py-2" data-close-logout>Batal</button>
      </div>
    </div>
  </div>
  <footer class="main-footer">
    <strong>© <?= date('Y'); ?>, made with ♥ by Pinjamkami.com</strong> for a business.
  </footer>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
  <script>
    $(function () {

      /* ================= SIDEBAR ================= */
      try {
        $('[data-widget="treeview"]').Treeview('init');
      } catch (e) {}

      $('.nav-sidebar a').on('click', function (e) {
        const href = (this.getAttribute('href') || '').trim();
        if (!href || href === '#' || href === 'javascript:void(0)') return;
        e.preventDefault();
        window.location.href = href;
      });


      /* ================= NAVBAR MODAL ================= */
      $('#btnNotif').on('click', e => {
        e.preventDefault();
        $('#notifModal').modal('show');
      });
      $('#btnMsg').on('click', e => {
        e.preventDefault();
        $('#msgModal').modal('show');
      });
      $('#btnDown').on('click', e => {
        e.preventDefault();
        $('#dlModal').modal('show');
      });


      /* ================= LOGOUT ================= */
      $('#btnLogout').on('click', function (e) {
        e.preventDefault();
        $('#logoutModalSweet').addClass('open');
      });

      $('#doLogout').on('click', function () {
        window.location.replace('login_multipage.php?act=logout');
      });

      $('[data-close-logout]').on('click', function () {
        $('#logoutModalSweet').removeClass('open');
      });

      $('#logoutModalSweet').on('click', function (e) {
        if (e.target === this) {
          $(this).removeClass('open');
        }
      });


      /* ================= GEAR PANEL ================= */
      $('#openUIPanel').on('click', function (e) {
        e.preventDefault();
        $('#uiPanel').addClass('open');
      });

      $('[data-ui-close]').on('click', function () {
        $('#uiPanel').removeClass('open');
      });

    });
  </script>
  <script>
    $(function () {

      const PREF_KEY = 'uiPrefs';
      let prefs = {};

      try {
        prefs = JSON.parse(localStorage.getItem(PREF_KEY)) || {};
      } catch (e) {
        prefs = {};
      }

      function savePrefs() {
        localStorage.setItem(PREF_KEY, JSON.stringify(prefs));
      }

      /* ================= WARNA SIDEBAR ================= */
      const gradients = {
        black: 'linear-gradient(180deg,#2b2f33 0%, #212427 100%)',
        blue: 'linear-gradient(180deg,#23324a 0%, #1a2230 100%)',
        green: 'linear-gradient(180deg,#214033 0%, #162b24 100%)',
        yellow: 'linear-gradient(180deg,#403a21 0%, #2b2716 100%)',
        red: 'linear-gradient(180deg,#402121 0%, #2b1616 100%)'
      };

      $('#colorRow [data-color]').on('click', function () {
        const color = $(this).data('color');
        document.documentElement.style.setProperty('--sidebar-bg', gradients[color]);
        prefs.sidebarColor = color;
        savePrefs();
      });

      /* ================= TIPE SIDEBAR ================= */
      $('#typeRow [data-type]').on('click', function () {
        const type = $(this).data('type');

        $('#typeRow .btn').removeClass('active');
        $(this).addClass('active');

        $('body')
          .removeClass('sidebar-type-dark sidebar-type-transparent sidebar-type-white')
          .addClass('sidebar-type-' + type);

        prefs.sidebarType = type;
        savePrefs();
      });

      /* ================= SWITCH ================= */
      $('#swNavFixed').on('change', function () {
        $('body').toggleClass('layout-navbar-fixed', this.checked);
        prefs.navFixed = this.checked;
        savePrefs();
      });

      $('#swMini').on('change', function () {
        $('body').toggleClass('sidebar-collapse', this.checked);
        prefs.sidebarMini = this.checked;
        savePrefs();
      });

      $('#swDark').on('change', function () {
        $('body').toggleClass('dark-mode', this.checked);
        prefs.dark = this.checked;
        savePrefs();
      });

      /* ================= APPLY SAAT LOAD ================= */
      if (prefs.sidebarColor && gradients[prefs.sidebarColor]) {
        document.documentElement.style.setProperty('--sidebar-bg', gradients[prefs.sidebarColor]);
      }

      if (prefs.sidebarType) {
        $('body').addClass('sidebar-type-' + prefs.sidebarType);
        $('#typeRow [data-type="' + prefs.sidebarType + '"]').addClass('active');
      }

      if (prefs.navFixed) {
        $('#swNavFixed').prop('checked', true);
        $('body').addClass('layout-navbar-fixed');
      }

      if (prefs.sidebarMini) {
        $('#swMini').prop('checked', true);
        $('body').addClass('sidebar-collapse');
      }

      if (prefs.dark) {
        $('#swDark').prop('checked', true);
        $('body').addClass('dark-mode');
      }

    });
  </script>

  </script>
</body>

</html>