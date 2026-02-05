<?php
require 'config.php';

/* ================= FILTER ================= */
$where  = "";
$judul  = "Semua Data";

/* FILTER BULAN */
if(!empty($_GET['bulan']) && !empty($_GET['tahun'])){
  $bulan = (int)$_GET['bulan'];
  $tahun = (int)$_GET['tahun'];

  $where = "
    WHERE MONTH(p.tanggal_pinjam) = $bulan
    AND YEAR(p.tanggal_pinjam) = $tahun
  ";

  $judul = "Laporan Bulan ".date('F', mktime(0,0,0,$bulan,1))." $tahun";
}

/* FILTER PERIODE */
elseif(@$_GET['periode']=='hari'){
  $where = "WHERE DATE(p.tanggal_pinjam) = CURDATE()";
  $judul = "Laporan Hari Ini";
}
elseif(@$_GET['periode']=='minggu'){
  $where = "WHERE p.tanggal_pinjam >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
  $judul = "Laporan 7 Hari Terakhir";
}
elseif(@$_GET['periode']=='custom' && !empty($_GET['tgl1']) && !empty($_GET['tgl2'])){
  $tgl1 = $_GET['tgl1'];
  $tgl2 = $_GET['tgl2'];
  $where = "WHERE DATE(p.tanggal_pinjam) BETWEEN '$tgl1' AND '$tgl2'";
  $judul = "Laporan $tgl1 s/d $tgl2";
}

/* ================= QUERY ================= */
$qLaporan = mysqli_query($conn,"
  SELECT
    a.nama,
    p.tanggal_pinjam,
    p.jumlah_pinjaman,
    p.tenor,

    LEAST(COALESCE(SUM(ag.jumlah_bayar),0), p.jumlah_pinjaman) AS total_bayar,
    GREATEST(p.jumlah_pinjaman - COALESCE(SUM(ag.jumlah_bayar),0), 0) AS sisa,

    CASE
      WHEN COALESCE(SUM(ag.jumlah_bayar),0) >= p.jumlah_pinjaman
      THEN 'lunas'
      ELSE 'aktif'
    END AS status_laporan

  FROM pinjaman p
  JOIN anggota a ON a.id_anggota = p.id_anggota
  LEFT JOIN angsuran ag ON ag.id_pinjaman = p.id_pinjaman
  $where
  GROUP BY p.id_pinjaman
  ORDER BY p.tanggal_pinjam DESC
");

/* ================= EXPORT CSV ================= */
if(isset($_GET['export']) && $_GET['export']=='csv'){
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=laporan_pinjaman.csv');

  $out = fopen('php://output', 'w');

  fputcsv($out, [
    'Nama','Tanggal','Jumlah Pinjaman','Tenor','Terbayar','Sisa','Status'
  ]);

  while($r = mysqli_fetch_assoc($qLaporan)){
    fputcsv($out, [
      $r['nama'],
      $r['tanggal_pinjam'],
      $r['jumlah_pinjaman'],
      $r['tenor'],
      $r['total_bayar'],
      $r['sisa'],
      strtoupper($r['status_laporan'])
    ]);
  }

  fclose($out);
  exit;
}

/* ================= TOTAL ================= */
$total_pinjaman = 0;
$total_bayar    = 0;
$total_sisa     = 0;

mysqli_data_seek($qLaporan,0);
while($x = mysqli_fetch_assoc($qLaporan)){
  $total_pinjaman += $x['jumlah_pinjaman'];
  $total_bayar    += $x['total_bayar'];
  $total_sisa     += $x['sisa'];
}
mysqli_data_seek($qLaporan,0);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Laporan Pinjaman</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

  <style>
    body {
      background: #f4f6f9
    }

    .card {
      border-radius: 10px
    }

    .main-footer {
      background: transparent;
      border: 0
    }

    .text-green {
      color: #28a745
    }

    .swal-modal {
      position: fixed;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(15, 23, 42, .35);
      backdrop-filter: blur(2px);
      z-index: 99999;
    }

    .swal-modal.open {
      display: flex
    }

    .swal-card {
      width: 560px;
      max-width: 92vw;
      background: #fff;
      border-radius: 16px;
      padding: 28px;
      text-align: center;
      box-shadow: 0 20px 60px rgba(2, 6, 23, .18);
    }

    .swal-icon {
      width: 84px;
      height: 84px;
      margin: 0 auto 12px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      font-weight: 900;
      color: #06b6d4;
      border: 4px solid #bfe8fb;
    }

    .swal-title {
      font-size: 32px;
      font-weight: 900;
      margin: 8px 0;
    }

    .swal-text {
      font-size: 18px;
      color: #6b7280;
      margin-bottom: 22px;
    }

    .swal-actions {
      display: flex;
      justify-content: center;
      gap: 12px;
    }

    .btn-blue {
      background: linear-gradient(180deg, #4f8ef7 0%, #2563eb 100%);
      color: #fff;
      border: 0;
      border-radius: 10px;
      padding: 10px 26px;
      font-weight: 800;
    }

    .btn-grey {
      background: #6b7280;
      color: #fff;
      border: 0;
      border-radius: 10px;
      padding: 10px 26px;
      font-weight: 700;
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

      <!-- MENU KANAN (4 ICON) -->
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" id="btnNotif" title="Notifikasi">
            <i class="fa-regular fa-bell"></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="btnMsg" title="Pesan">
            <i class="fa-regular fa-message"></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="btnDown" title="Unduh">
            <i class="fa-solid fa-download"></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="btnLogout" title="Logout">
            <i class="fas fa-sign-out-alt"></i>
          </a>
        </li>
      </ul>
    </nav>


    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="#" class="brand-link">
        <span class="brand-text font-weight-light">Pinjamkami.com</span>
      </a>

      <div class="sidebar">
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column">
            <li class="nav-item">
              <a href="dashboard_adminlte.php" class="nav-link">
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
                <i class="nav-icon fas fa-coins"></i>
                <p>Angsuran</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="laporan.php" class="nav-link active bg-success">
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
      <section class="content pt-3">
        <div class="container-fluid">

          <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <b>Laporan Pinjaman & Angsuran</b>
            <form method="get" class="form-inline mt-2 mt-md-0">
              <select name="periode" class="form-control form-control-sm mr-2">
                <option value="">Semua</option>
                <option value="hari" <?= @$_GET['periode']=='hari'?'selected':'' ?>>Hari Terakhir</option>
                <option value="minggu" <?= @$_GET['periode']=='minggu'?'selected':'' ?>>7 Hari Terakhir</option>
                <option value="custom" <?= @$_GET['periode']=='custom'?'selected':'' ?>>Rentang Tanggal</option>
              </select>

              <input type="date" name="tgl1" class="form-control form-control-sm mr-2" value="<?= @$_GET['tgl1'] ?>">
              <input type="date" name="tgl2" class="form-control form-control-sm mr-2" value="<?= @$_GET['tgl2'] ?>">

              <button class="btn btn-sm btn-primary">
                <i class="fas fa-filter"></i>
              </button>
            </form>

            <!-- TOMBOL UNDUH -->
            <a href="?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-success btn-sm ml-2">
              <i class="fas fa-file-excel"></i> Unduh Data
            </a>


          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <div class="small-box bg-info">
                <div class="inner">
                  <h5>Rp <?= number_format($total_pinjaman,0,',','.') ?></h5>
                  <p>Total Pinjaman</p>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="small-box bg-success">
                <div class="inner">
                  <h5>Rp <?= number_format($total_bayar,0,',','.') ?></h5>
                  <p>Total Terbayar</p>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="small-box bg-danger">
                <div class="inner">
                  <h5>Rp <?= number_format($total_sisa,0,',','.') ?></h5>
                  <p>Total Sisa</p>
                </div>
              </div>
            </div>
          </div>

          <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Tanggal</th>
                  <th>Jumlah</th>
                  <th>Tenor</th>
                  <th class="text-green">Terbayar</th>
                  <th>Sisa</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; while($r=mysqli_fetch_assoc($qLaporan)): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $r['nama'] ?></td>
                  <td><?= date('d-m-Y',strtotime($r['tanggal_pinjam'])) ?></td>
                  <td>Rp <?= number_format($r['jumlah_pinjaman'],0,',','.') ?></td>
                  <td><?= $r['tenor'] ?> bulan</td>
                  <td class="text-green">Rp <?= number_format($r['total_bayar'],0,',','.') ?></td>
                  <td class="text-danger">Rp <?= number_format($r['sisa'],0,',','.') ?></td>
                  <td>
                    <span class="badge <?= $r['status_laporan']=='lunas' ? 'badge-secondary' : 'badge-success' ?>">
                      <?= strtoupper($r['status_laporan']) ?>
                    </span>

                  </td>
                </tr>
                <?php endwhile ?>
              </tbody>
            </table>
          </div>
        </div>

    </div>
    </section>

    <footer class="main-footer">
      <strong>© <?= date('Y'); ?>, made with ♥ by Pinjamkami.com</strong> for a business.
    </footer>

  </div>

  </div>
  <!-- LOGOUT MODAL -->
  <div id="logoutModalSweet" class="swal-modal">
    <div class="swal-card">
      <div class="swal-icon">i</div>
      <div class="swal-title">Logout</div>
      <div class="swal-text">
        Dengan klik tombol logout maka anda tidak bisa membuka halaman ini lagi
        sebelum melakukan login ulang, Logout?
      </div>
      <div class="swal-actions">
        <button id="doLogout" class="btn-blue">Logout</button>
        <button id="cancelLogout" class="btn-grey">Batal</button>
      </div>
    </div>
  </div>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
  <script>
    $(function () {

      // NAVBAR
      $('#btnNotif').click(() => alert('Tidak ada notifikasi'));
      $('#btnMsg').click(() => alert('Belum ada pesan'));
      $('#btnDown').click(() => alert('Export belum aktif'));

      // LOGOUT
      $('#btnLogout').click(e => {
        e.preventDefault();
        $('#logoutModalSweet').addClass('open');
      });
      $('#cancelLogout').click(() => {
        $('#logoutModalSweet').removeClass('open');
      });
      $('#doLogout').click(() => {
        location.href = 'login_multipage.php?act=logout';
      });

      // GEAR
      $('#openUIPanel').click(e => {
        e.preventDefault();
        $('#uiPanel').addClass('open');
      });
      $('#closeUIPanel, .ui-panel .shade').click(() => {
        $('#uiPanel').removeClass('open');
      });

    });
  </script>


</body>

</html>