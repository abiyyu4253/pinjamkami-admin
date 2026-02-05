<?php
require 'config.php';

if (isset($_POST['simpanAnggota'])) {

  // 1. SIMPAN KE TABEL ANGGOTA
  mysqli_query($conn, "
    INSERT INTO anggota (nama, alamat, no_hp, pekerjaan, status)
    VALUES (
      '$_POST[nama]',
      '$_POST[alamat]',
      '$_POST[no_hp]',
      '$_POST[pekerjaan]',
      'aktif'
    )
  ");

  // ambil id_anggota terakhir
  $idAnggota = mysqli_insert_id($conn);

  // 2. SIMPAN KE TABEL USERS (LOGIN)
  $password = $_POST['password'];

  mysqli_query($conn, "
    INSERT INTO users (username, password, role)
    VALUES (
      '$_POST[username]',
      '$password',
      'user'
    )
  ");

  header("Location: pinjaman.php");
  exit;
}



/* ===== SIMPAN PINJAMAN ===== */
if(isset($_POST['simpanPinjaman'])){
  mysqli_query($conn,"
    INSERT INTO pinjaman
    (id_anggota, tanggal_pinjam, jumlah_pinjaman, tenor, status)
    VALUES (
      '$_POST[id_anggota]',
      CURDATE(),
      '$_POST[jumlah]',
      '$_POST[tenor]',
      'aktif'
    )
  ");
  header("Location: pinjaman.php");
  exit;
}

$USER = [
  'displayname' => 'Pinjamkami.com',
  'avatar'      => '/assets/img/avatar-default.svg'
];
$qAnggota = mysqli_query($conn,"
  SELECT id_anggota, nama
  FROM anggota
  WHERE status='aktif'
  ORDER BY nama ASC
");


/* ================= DATA ANGSURAN ================= */

$q = mysqli_query($conn, "
  SELECT 
    p.id_pinjaman,
    p.jumlah_pinjaman,
    p.tenor,
    p.status,
    a.nama,
    COUNT(ag.id_angsuran) AS total_angsuran,
    IFNULL(SUM(ag.jumlah_bayar),0) AS total_dibayar
  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  LEFT JOIN angsuran ag ON ag.id_pinjaman = p.id_pinjaman
  GROUP BY p.id_pinjaman
  ORDER BY p.id_pinjaman DESC
");

?>
<!DOCTYPE html>
<html lang="id">

<head>$q
  <meta charset="utf-8">
  <title>Data Pinjaman</title>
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

    /* ===== FLOATING GEAR ===== */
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

    /* ===== PANEL GEAR ===== */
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

    /* ===== LOGOUT MODAL ===== */
    .swal-modal {
      position: fixed;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(15, 23, 42, .35);
      backdrop-filter: blur(2px);
      z-index: 99999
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
      box-shadow: 0 20px 60px rgba(2, 6, 23, .18)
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
      border: 4px solid #bfe8fb
    }

    .swal-title {
      font-size: 32px;
      font-weight: 900;
      margin: 8px 0
    }

    .swal-text {
      font-size: 18px;
      color: #6b7280;
      margin-bottom: 22px
    }

    .swal-actions {
      display: flex;
      justify-content: center;
      gap: 12px
    }

    .btn-blue {
      background: linear-gradient(180deg, #4f8ef7 0%, #2563eb 100%);
      color: #fff;
      border: 0;
      border-radius: 10px;
      padding: 10px 26px;
      font-weight: 800
    }

    .btn-grey {
      background: #6b7280;
      color: #fff;
      border: 0;
      border-radius: 10px;
      padding: 10px 26px;
      font-weight: 700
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
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" id="btnNotif"><i class="fa-regular fa-bell"></i></a></li>
        <li class="nav-item"><a class="nav-link" id="btnMsg"><i class="fa-regular fa-message"></i></a></li>
        <li class="nav-item"><a class="nav-link" id="btnDown"><i class="fa-solid fa-download"></i></a></li>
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
            <li class="nav-item"><a href="dashboard_adminlte.php" class="nav-link"><i
                  class="fas fa-chart-line nav-icon"></i>
                <p>Dashboard</p>
              </a></li>
            <li class="nav-item"><a href="pinjaman.php" class="nav-link active"><i
                  class="fas fa-hand-holding-usd nav-icon"></i>
                <p>Pinjaman</p>
              </a></li>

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

        </nav>
      </div>
    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper">
      <section class="content">
        <div class="container-fluid">
          <div class="card white">
            <div class="card-header d-flex justify-content-between align-items-center">
              <b>Data Pinjaman</b>
              <div>
                <button class="btn btn-primary btn-sm" id="btnTambahAnggota">
                  <i class="fas fa-user-plus"></i> Tambah Anggota
                </button>
                <button class="btn btn-success btn-sm" id="btnTambahPinjaman">
                  <i class="fas fa-plus"></i> Tambah Pinjaman
                </button>
              </div>
            </div>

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
                    <td class="text-center"><span
                        class="badge <?= $p['status']=='aktif'?'badge-success':'badge-secondary' ?>"><?= ucfirst($p['status']) ?></span>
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
      <strong>© <?= date('Y'); ?>, made with ♥ by Pinjamkami.com</strong> for a business.
    </footer>

    <!-- LOGOUT MODAL -->
    <div id="logoutModalSweet" class="swal-modal">
      <div class="swal-card">
        <div class="swal-icon">i</div>
        <div class="swal-title">Logout</div>
        <div class="swal-text">Dengan klik tombol logout maka anda tidak bisa membuka halaman ini lagi sebelum login
          ulang, Logout?</div>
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
        $('#cancelLogout').click(() => $('#logoutModalSweet').removeClass('open'));
        $('#doLogout').click(() => location.href = 'login_multipage.php?act=logout');

        // GEAR
        $('#openUIPanel').click(e => {
          e.preventDefault();
          $('#uiPanel').addClass('open');
        });
        $('#closeUIPanel, .ui-panel .shade').click(() => {
          $('#uiPanel').removeClass('open');
        });

      });
      $('#btnTambahAnggota').click(() => {
        $('#tambahAnggotaModal').modal('show');
      });

      $('#btnTambahPinjaman').click(() => {
        $('#tambahPinjamanModal').modal('show');
      });
    </script>

    <div class="modal fade" id="tambahAnggotaModal" tabindex="-1">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <form method="post">

            <div class="modal-header">
              <h5 class="modal-title">Tambah Anggota</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

              <div class="form-group">
                <label>Nama Anggota</label>
                <input type="text" name="nama" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"></textarea>
              </div>

              <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control">
              </div>

              <hr>

              <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>

            </div>


            <div class="modal-footer">
              <button type="submit" name="simpanAnggota" class="btn btn-primary">
                Simpan Anggota
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
    <div class="modal fade" id="tambahPinjamanModal" tabindex="-1">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <form method="post">

            <div class="modal-header">
              <h5 class="modal-title">Tambah Pinjaman</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

              <div class="form-group">
                <label>Anggota</label>
                <select name="id_anggota" class="form-control" required>
                  <option value="">-- Pilih Anggota --</option>
                  <?php while($a=mysqli_fetch_assoc($qAnggota)): ?>
                  <option value="<?= $a['id_anggota'] ?>">
                    <?= htmlspecialchars($a['nama']) ?>
                  </option>
                  <?php endwhile ?>
                </select>
              </div>

              <div class="form-group">
                <label>Jumlah Pinjaman</label>
                <input type="number" name="jumlah" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Tenor (bulan)</label>
                <input type="number" name="tenor" class="form-control" required>
              </div>

            </div>

            <div class="modal-footer">
              <button type="submit" name="simpanPinjaman" class="btn btn-success">
                Simpan Pinjaman
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>

</body>

</html>