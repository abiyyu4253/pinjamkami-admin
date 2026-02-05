<?php
require 'config.php';

/* VALIDASI ID */
if (!isset($_GET['id'])) {
  header('Location: pinjaman.php');
  exit;
}

$id_pinjaman = (int)$_GET['id'];

/* DATA PINJAMAN + ANGGOTA */
$q = mysqli_query($conn,"
  SELECT p.*, a.nama
  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  WHERE p.id_pinjaman='$id_pinjaman'
");
$p = mysqli_fetch_assoc($q);
if(!$p){ die('Data pinjaman tidak ditemukan'); }

/* HITUNG ANGSURAN */
$q2 = mysqli_query($conn,"
  SELECT COUNT(*) as total, COALESCE(SUM(jumlah_bayar),0) as sudah
  FROM angsuran
  WHERE id_pinjaman='$id_pinjaman'
");
$a = mysqli_fetch_assoc($q2);

$angsuran_ke     = $a['total'] + 1;
$total_pinjaman = $p['jumlah_pinjaman'];
$tenor           = $p['tenor'];
$angsuran_bulan  = round($total_pinjaman / $tenor);
$sisa            = $total_pinjaman - $a['sudah'];

/* SIMPAN */
if(isset($_POST['simpan'])){
  $tgl  = $_POST['tanggal'];
  $jml  = $_POST['jumlah'];

  mysqli_query($conn,"
    INSERT INTO angsuran (id_pinjaman, tanggal_bayar, jumlah_bayar)
    VALUES ('$id_pinjaman','$tgl','$jml')
  ");

  header("Location: angsuran.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Bayar Angsuran</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

  <style>
    body {
      background: #f1f5f9;
    }

    .container-center {
      max-width: 520px;
      margin: 60px auto;
    }

    .info {
      font-size: 15px;
      margin-bottom: 6px;
    }

    .card {
      border-radius: 14px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, .12);
    }
  </style>
</head>

<body>

  <div class="container-center">
    <div class="card">
      <div class="card-header text-center">
        <h5 class="mb-0"><b>Bayar Angsuran</b></h5>
      </div>

      <form method="post">
        <div class="card-body">

          <!-- INFO PINJAMAN -->
          <p class="info"><b>Nama Anggota:</b> <?= htmlspecialchars($p['nama']) ?></p>
          <p class="info"><b>ID Pinjaman:</b> #<?= $id_pinjaman ?></p>
          <p class="info"><b>Angsuran Ke:</b> <?= $angsuran_ke ?> dari <?= $tenor ?></p>
          <p class="info"><b>Sisa Pinjaman:</b> Rp <?= number_format($sisa,0,',','.') ?></p>

          <hr>

          <!-- FORM -->
          <div class="form-group">
            <label>Tanggal Bayar</label>
            <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
          </div>

          <div class="form-group">
            <label>Jumlah Angsuran</label>
            <input type="number" name="jumlah" class="form-control" required value="<?= $angsuran_bulan ?>">
            <small class="text-muted">
              Angsuran normal: Rp <?= number_format($angsuran_bulan,0,',','.') ?>
            </small>
          </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a href="pinjaman_detail.php?id=<?= $id_pinjaman ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
          <button type="submit" name="simpan" class="btn btn-success">
            <i class="fas fa-save"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>