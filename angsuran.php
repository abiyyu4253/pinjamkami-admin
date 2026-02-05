<?php
require 'config.php';



$USER = [
  'displayname' => 'Pinjamkami.com',
  'avatar'      => '/assets/img/avatar-default.svg'
];

$q = mysqli_query($conn,"
  SELECT
    ag.id_angsuran,
    ag.id_pinjaman,
    ag.tanggal_bayar,
    ag.jumlah_bayar,
    a.nama
  FROM angsuran ag
  JOIN pinjaman p ON ag.id_pinjaman = p.id_pinjaman
  JOIN anggota a ON p.id_anggota = a.id_anggota
  ORDER BY ag.tanggal_bayar DESC
");


?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Data Angsuran</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

  <style>
    :root {
      --sidebar-bg: linear-gradient(180deg, #2b2f33 0%, #212427 100%);
      --green: #22c55e;
      --page: #eef2f7;
      --card: #fff;
      --brd: #e6ebf2;
    }

    html,
    body {
      background: var(--page) !important
    }

    .content-header {
      display: none
    }

    .main-footer {
      background: transparent;
      border: 0;
      color: #667085
    }

    .main-sidebar .brand-link,
    .main-sidebar .sidebar {
      background: var(--sidebar-bg)
    }

    .nav-sidebar .nav-link.active {
      background: var(--green) !important;
      color: #fff !important;
      font-weight: 700;
      border-radius: 10px
    }

    .card.white {
      background: var(--card);
      border: 1px solid var(--brd);
      border-radius: 10px;
      box-shadow: 0 12px 26px rgba(2, 6, 23, .08)
    }

    /* FLOATING GEAR */
    .fab {
      position: fixed;
      right: 18px;
      bottom: 18px;
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: #fff;
      border: 1px solid #e6ebf2;
      box-shadow: 0 10px 24px rgba(2, 6, 23, .18);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 99999;
      cursor: pointer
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

    .fab {
      position: fixed;
      right: 18px;
      bottom: 18px;
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: #fff;
      border: 1px solid #e6ebf2;
      box-shadow: 0 10px 24px rgba(2, 6, 23, .18);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 99999;
      cursor: pointer;
    }

    .ui-panel {
      position: fixed;
      inset: 0;
      display: none;
      z-index: 99998;
    }

    .ui-panel.open {
      display: block
    }

    .ui-panel .shade {
      position: absolute;
      inset: 0;
      background: rgba(15, 23, 42, .35);
    }

    .ui-panel .sheet {
      position: absolute;
      right: 18px;
      top: 18px;
      bottom: 18px;
      width: 360px;
      background: #fff;
      border-radius: 12px;
      padding: 16px;
      box-shadow: 0 24px 60px rgba(2, 6, 23, .25);
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- ================= NAVBAR ================= -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" id="btnNotif"><i class="fa-regular fa-bell"></i></a></li>
        <li class="nav-item"><a class="nav-link" id="btnMsg"><i class="fa-regular fa-message"></i></a></li>
        <li class="nav-item"><a class="nav-link" id="btnDown"><i class="fa-solid fa-download"></i></a></li>
        <li class="nav-item"><a class="nav-link" id="btnLogout"><i class="fas fa-sign-out-alt"></i></a></li>
      </ul>
    </nav>

    <!-- ================= SIDEBAR ================= -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="#" class="brand-link">
        <span class="brand-text font-weight-light"><?= $USER['displayname'] ?></span>
      </a>
      <div class="sidebar">
        <nav>
          <ul class="nav nav-pills nav-sidebar flex-column">
            <li class="nav-item">
              <a href="dashboard_adminlte.php" class="nav-link">
                <i class="fas fa-chart-line nav-icon"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pinjaman.php" class="nav-link">
                <i class="fas fa-hand-holding-usd nav-icon"></i>
                <p>Pinjaman</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="angsuran.php" class="nav-link active">
                <i class="fas fa-coins nav-icon"></i>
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

    <!-- ================= CONTENT ================= -->
    <div class="content-wrapper">
      <section class="content">
        <div class="container-fluid">

          <div class="card white">
            <div class="card-header">
              <b>Data Angsuran</b><br>
              <small class="text-muted">
                Daftar seluruh transaksi pembayaran angsuran
              </small>
            </div>

            <div class="card-body p-0">
              <table class="table table-hover mb-0">
                <thead>
                  <tr>
                    <th>Nama Anggota</th>
                    <th>Tanggal Bayar</th>
                    <th class="text-right">Jumlah Angsuran</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>

                  <?php if(mysqli_num_rows($q)==0): ?>
                  <tr>
                    <td colspan="4" class="text-center text-muted p-3">
                      Belum ada data angsuran
                    </td>
                  </tr>
                  <?php endif; ?>

                  <?php while($a=mysqli_fetch_assoc($q)): ?>
                  <tr>
                    <td><?= htmlspecialchars($a['nama']) ?></td>
                    <td><?= date('d-m-Y', strtotime($a['tanggal_bayar'])) ?></td>
                    <td class="text-right">
                      Rp <?= number_format($a['jumlah_bayar'],0,',','.') ?>
                    </td>
                    <td class="text-center">
                      <a href="angsuran_detail.php?id_pinjaman=<?= $a['id_pinjaman'] ?>" class="btn btn-success btn-sm">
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

    <!-- ================= FOOTER ================= -->
    <footer class="main-footer">
      <strong>© <?= date('Y'); ?>, made with ♥ by Pinjamkami.com</strong> for a business.
    </footer>

    <!-- FLOATING GEAR -->
    <a class="fab" id="openUIPanel"><i class="fa-solid fa-gear"></i></a>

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

        // KLIK ICON LOGOUT
        $('#btnLogout').on('click', function (e) {
          e.preventDefault();
          $('#logoutModalSweet').addClass('open');
        });

        // BATAL
        $('#cancelLogout').on('click', function () {
          $('#logoutModalSweet').removeClass('open');
        });

        // KLIK AREA GELAP
        $('#logoutModalSweet').on('click', function (e) {
          if (e.target === this) {
            $(this).removeClass('open');
          }
        });

        // LOGOUT
        $('#doLogout').on('click', function () {
          window.location.href = 'login_multipage.php?act=logout';
        });

      });
    </script>


</body>

</html>