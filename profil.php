<?php
// =============================================
//  profil.php — Profil akun (Full AdminLTE)
//  Syarat: config.php membuat $conn = new mysqli(...)
// =============================================
session_start();
require __DIR__ . '/config.php';
if (empty($_SESSION['auth'])) { header('Location: login_multipage.php'); exit; }
if ($conn instanceof mysqli) { @$conn->set_charset('utf8mb4'); }

// ---------- AUTH SNAPSHOT ----------
$AUTH = $_SESSION['auth'];
$UNAME = (string)($AUTH['uname'] ?? '');
$KODE_KELOMPOK = (string)($AUTH['kelompok_kode'] ?? '');
$DISPLAYNAME = (string)($AUTH['displayname'] ?? '');
$AVATAR = (string)($AUTH['avatar'] ?? 'https://via.placeholder.com/60');

// ---------- HELPER DB ----------
function table_exists(mysqli $c, string $t){
  $st=$c->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?");
  $st->bind_param('s',$t); $st->execute(); $ok=(bool)$st->get_result()->fetch_row(); $st->close(); return $ok;
}
function col_exists(mysqli $c, string $t, string $col){
  $st=$c->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?");
  $st->bind_param('ss',$t,$col); $st->execute(); $ok=(bool)$st->get_result()->fetch_row(); $st->close(); return $ok;
}
function pick(array $row, array $cands, $def=''){
  foreach($cands as $c){ if(array_key_exists($c,$row) && $row[$c]!==null && $row[$c]!=='') return (string)$row[$c]; }
  return (string)$def;
}

// ---------- TABEL & PENCARIAN PROFIL (fleksibel) ----------
$tblCandidates = [
  // urutan prioritas
  'profil','profile','users','user','akun','account',
  'anggota_1','anggota','penduduk','data_penduduk','tb_penduduk',
  'ketua_kelompok','kelompok_user','person','people'
];
$TABLE = ''; foreach($tblCandidates as $t){ if(table_exists($conn,$t)){ $TABLE=$t; break; } }

// Kolom kandidat untuk mapping
$K_NIK      = ['nik','no_nik','id_number'];
$K_NAMA_DEP = ['namadepan','nama_depan','first_name','namalengkap','nama'];
$K_NAMA_BEL = ['namabelakang','nama_belakang','last_name','gelar','suffix'];
$K_INISIAL  = ['inisial','initial','alias'];
$K_TMP_LAHIR= ['tempat_lahir','tmpt_lahir','birth_place'];
$K_TGL_LAHIR= ['tgl_lahir','tanggal_lahir','birth_date','dob'];
$K_JABATAN  = ['jabatan','role','posisi'];
$K_MENJABAT = ['menjabat_sejak','mulai_jabat','start_at'];
$K_ALAMAT   = ['alamat','alamat_domisili','address'];
$K_TELP     = ['telp','telepon','no_telp','no_hp','hp','phone'];
$K_PENDIDIK = ['pendidikan','education'];
$K_AVATAR   = ['avatar','foto','photo','img','gambar'];
$K_NAMA_KELOMPOK=['nama_kelompok','kelompok','nm_kelompok','group_name'];

// Kunci pencarian baris profil (beragam kemungkinan)
$WHERE_KEYS = ['uname','username','email','nik','no_hp','id','kode','kode_kelompok','kd_kelompok','kelompok'];

// Ambil row profil
$row = [];
if ($TABLE) {
  // susun WHERE dinamis dari session auth
  $bindVals = []; $parts=[]; $types='';
  // coba pakai UNAME dulu
  if($UNAME!==''){
    foreach($WHERE_KEYS as $k){ if(col_exists($conn,$TABLE,$k)){ $parts[]="`$k`=?"; $types.='s'; $bindVals[]=$UNAME; } }
  }
  // juga coba filter kode kelompok bila ada
  if($KODE_KELOMPOK!==''){
    foreach(['kode_kelompok','kd_kelompok','kelompok','kode'] as $k){ if(col_exists($conn,$TABLE,$k)){ $parts[]="`$k`=?"; $types.='s'; $bindVals[]=$KODE_KELOMPOK; } }
  }

  if($parts){
    $sql="SELECT * FROM `$TABLE` WHERE ".implode(' OR ',$parts)." LIMIT 1";
    if($st=$conn->prepare($sql)){
      $st->bind_param($types, ...$bindVals); $st->execute();
      $res=$st->get_result(); if($tmp=$res->fetch_assoc()){ $row=$tmp; } $st->close();
    }
  }

  // fallback: ambil 1 baris pertama (biar UI tetap tampil)
  if(!$row){
    if($res=$conn->query("SELECT * FROM `$TABLE` LIMIT 1")){
      $row=$res->fetch_assoc()?:[]; $res->free();
    }
  }
}

// Bangun objek PROF dari row
$PROF = [
  'nik'            => pick($row,$K_NIK),
  'nama_depan'     => pick($row,$K_NAMA_DEP),
  'nama_belakang'  => pick($row,$K_NAMA_BEL),
  'inisial'        => pick($row,$K_INISIAL),
  'tempat_lahir'   => pick($row,$K_TMP_LAHIR),
  'tanggal_lahir'  => pick($row,$K_TGL_LAHIR),
  'jabatan'        => pick($row,$K_JABATAN,'Kepala'),
  'menjabat_sejak' => pick($row,$K_MENJABAT),
  'alamat'         => pick($row,$K_ALAMAT),
  'telpon'         => pick($row,$K_TELP),
  'pendidikan'     => pick($row,$K_PENDIDIK,'Sarjana (S1)'),
  'avatar'         => pick($row,$K_AVATAR,$AVATAR),
  'nama_kelompok'  => pick($row,$K_NAMA_KELOMPOK, $DISPLAYNAME ?: ($KODE_KELOMPOK ?: '')),
];

// Display name (prioritas: auth → nama_depan → nama_kelompok)
$DISPLAY = $DISPLAYNAME ?: ($PROF['nama_depan'] ? $PROF['nama_depan'].($PROF['nama_belakang']?' '.$PROF['nama_belakang']:'') : ($PROF['nama_kelompok'] ?: 'User'));

// ---------- HANDLE SAVE (AJAX POST) ----------
if (($_POST['act'] ?? '') === 'save') {
  header('Content-Type: application/json');
  $ok=false; $msg='Tabel tidak ditemukan.'; $updatedCols=[];
  if($TABLE){
    // peta field -> kandidat kolom DB
    $map = [
      'nik'            => $K_NIK,
      'nama_depan'     => $K_NAMA_DEP,
      'nama_belakang'  => $K_NAMA_BEL,
      'inisial'        => $K_INISIAL,
      'tempat_lahir'   => $K_TMP_LAHIR,
      'tanggal_lahir'  => $K_TGL_LAHIR,
      'jabatan'        => $K_JABATAN,
      'menjabat_sejak' => $K_MENJABAT,
      'alamat'         => $K_ALAMAT,
      'telpon'         => $K_TELP,
      'pendidikan'     => $K_PENDIDIK,
    ];
    // cari kolom yang ada di tabel
    $sets=[]; $types=''; $vals=[];
    foreach($map as $field=>$cands){
      $val = (string)($_POST[$field] ?? '');
      if($val==='') continue;
      foreach($cands as $col){
        if(col_exists($conn,$TABLE,$col)){ $sets[]="`$col`=?"; $types.='s'; $vals[]=$val; $updatedCols[]=$col; break; }
      }
    }
    if($sets){
      // tentukan key WHERE untuk baris ini (pakai NIK/UNAME/ID/KODE)
      $whrParts=[]; $wtypes=''; $wvals=[];
      foreach(['nik','uname','username','email','id','kode','kode_kelompok','kd_kelompok'] as $k){
        if(col_exists($conn,$TABLE,$k)){
          $val = $row[$k] ?? '';
          if($k==='nik' && isset($_POST['nik']) && $_POST['nik']!==''){ $val=$_POST['nik']; }
          if($val!==''){ $whrParts[]="`$k`=?"; $wtypes.='s'; $wvals[]=(string)$val; break; }
        }
      }
      if(!$whrParts && $sets){
        // fallback unsafe: batasi 1 baris pertama
        $sql="UPDATE `$TABLE` SET ".implode(',',$sets)." LIMIT 1";
        if($st=$conn->prepare($sql)){ $st->bind_param($types, ...$vals); $ok=$st->execute(); $st->close(); $msg=$ok?'OK':'Gagal simpan.'; }
      } else if($sets){
        $sql="UPDATE `$TABLE` SET ".implode(',',$sets)." WHERE ".implode(' AND ',$whrParts)." LIMIT 1";
        if($st=$conn->prepare($sql)){ $st->bind_param($types.$wtypes, ...array_merge($vals,$wvals)); $ok=$st->execute(); $st->close(); $msg=$ok?'OK':'Gagal simpan.'; }
      }
    } else { $msg='Tidak ada kolom yang bisa diupdate.'; }
  }
  echo json_encode(['ok'=>$ok,'msg'=>$msg,'updated'=>$updatedCols]); exit;
}

// ---------- ACTIVE MENU HELPERS ----------
$CURRENT = basename($_SERVER['PHP_SELF']);
function active($file){ global $CURRENT; return $CURRENT === $file ? 'active' : ''; }
function open_if(array $files){ global $CURRENT; return in_array($CURRENT,$files) ? ' menu-open' : ''; }

?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>UPK DAPM — Profil</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css"/>

  <style>
    :root{
      --sidebar-bg: linear-gradient(180deg,#2b2f33 0%, #212427 100%);
      --green:#22c55e; --page:#eef2f7; --card:#fff; --brd:#e6ebf2; --title:#213244;
    }
    html,body{background:var(--page)!important;color:var(--title)}
    .main-header.navbar{background:transparent!important;border:0!important;box-shadow:none!important}
    .main-footer{background:transparent!important;border:0!important;box-shadow:none!important;color:#667085!important}
    .content-header{display:none}

    .main-sidebar{background:transparent}
    .main-sidebar .brand-link{background:var(--sidebar-bg); color:#e5e7eb}
    .main-sidebar .sidebar{background:var(--sidebar-bg)}
    .nav-sidebar .nav-link{border-radius:10px}
    .nav-sidebar .nav-link.active{background:var(--green)!important;color:#fff!important;font-weight:700}
    .nav-sidebar .nav-header{color:#94a3b8}
    .user-panel .image img{background:#0b1015}
    .user-panel .info a{color:#e5e7eb}

    .card.white{background:var(--card);border:1px solid var(--brd);border-radius:16px;box-shadow:0 12px 26px rgba(2,6,23,.08),0 2px 8px rgba(2,6,23,.05)}
    .card.white .card-header{border-bottom:1px solid var(--brd)}

    .fab{position:fixed;right:18px;bottom:18px;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#fff;border:1px solid var(--brd);box-shadow:0 10px 24px rgba(2,6,23,.12);z-index:1050}

    /* Profil */
    .profile-hero{display:flex;align-items:center;gap:14px;background:var(--card);border:1px solid var(--brd);border-radius:12px;padding:14px 16px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
    .ph-avatar{width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid #e5e7eb}
    .ph-name{font-weight:800;font-size:20px}
    .ph-role{color:#6b7280;font-size:12px}

    .u-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .u-field{display:flex;flex-direction:column;gap:6px}
    .u-field label{font-size:12px;color:#6b7280}
    .u-input{width:100%;border:none;border-bottom:1px solid #d1d5db;background:transparent;padding:6px 2px;font-size:14px;color:#111827;outline:none}
    .u-input:focus{border-bottom-color:#111827}
    .u-input[disabled]{color:#374151;border-bottom-color:#e5e7eb}
    .u-full{grid-column:1 / -1}

    .pf-actions{position:fixed;right:18px;bottom:88px;display:flex;gap:8px;z-index:1060}
    .btn-mini{font-size:12px;padding:8px 12px;border-radius:10px;border:1px solid #e5e7eb;background:#fff;color:#111827;box-shadow:0 2px 6px rgba(0,0,0,.12);cursor:pointer}
    .btn-mini.primary{background:#111827;border-color:#111827;color:#fff}
    @media (max-width:768px){ .u-grid{grid-template-columns:1fr} .pf-actions{bottom:74px;} }

    /* Offcanvas pengaturan */
    .ui-panel{position:fixed;inset:0;z-index:1060;visibility:hidden;opacity:0;pointer-events:none;transition:opacity .2s ease}
    .ui-panel.open{visibility:visible;opacity:1;pointer-events:auto}
    .ui-panel .shade{position:absolute;inset:0;background:rgba(15,23,42,.42);backdrop-filter:saturate(160%) blur(2px)}
    .ui-panel .sheet{position:absolute;right:0;top:0;height:100%;width:380px;max-width:92vw;background:#fff;color:#111827;border-left:1px solid var(--brd);box-shadow:-16px 0 32px rgba(2,6,23,.15);padding:18px 18px 22px;overflow:auto}
    .ui-h{font-weight:800;margin:2px 0 10px}
    .ui-muted{color:#6b7280;margin:0 0 14px}
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- NAVBAR -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="#" id="btnNotif" title="Notifikasi"><i class="fa-regular fa-bell"></i></a></li>
      <li class="nav-item"><a class="nav-link" href="#" id="btnMsg" title="Pesan"><i class="fa-regular fa-message"></i></a></li>
      <li class="nav-item"><a class="nav-link" href="#" id="btnDn" title="Download"><i class="fa-solid fa-download"></i></a></li>
      <li class="nav-item"><a class="nav-link" href="login_multipage.php?act=logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a></li>
    </ul>
  </nav>

  <!-- SIDEBAR -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard_adminlte.php" class="brand-link"><span class="brand-text font-weight-light">UPK DAPM Mandiri Sejahtera</span></a>
    <div class="sidebar">
      <!-- LINK PROFIL (atas Dashboard) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image"><img src="<?= htmlspecialchars($PROF['avatar'] ?: $AVATAR) ?>" class="img-circle elevation-2" alt="User" onerror="this.src='https://via.placeholder.com/60'"></div>
        <div class="info"><a href="profil.php" class="d-block"><?= htmlspecialchars($DISPLAY ?: 'User') ?></a></div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item"><a class="nav-link" href="dashboard_adminlte.php"><i class="nav-icon fa-solid fa-grid-2"></i><p>Dashboard</p></a></li>

          <li class="nav-item has-treeview">
            <a href="#" class="nav-link"><i class="nav-icon fa-solid fa-gear"></i><p>Pengaturan<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="pengaturan-personalisasi.php" class="nav-link"><p>P - Personalisasi SOP</p></a></li>
              <li class="nav-item"><a href="pengaturan-coa.php" class="nav-link"><p>C - Chart Of Account</p></a></li>
              <li class="nav-item"><a href="pengaturan-ttd-pelaporan.php" class="nav-link"><p>✎ - Ttd Pelaporan</p></a></li>
              <li class="nav-item"><a href="pengaturan-ttd-spk.php" class="nav-link"><p>✎ - Ttd SPK</p></a></li>
              <li class="nav-item"><a href="pengaturan-ttd-individu.php" class="nav-link"><p>✎ - Ttd SPK Individu</p></a></li>
              <li class="nav-item"><a href="pengaturan-invoice.php" class="nav-link"><p>IN - Invoice</p></a></li>
            </ul>
          </li>

          <li class="nav-header">MASTER DATA</li>
          <li class="nav-item has-treeview<?= open_if(['basis-data.php']) ?>">
            <a href="#" class="nav-link"><i class="nav-icon fa-regular fa-folder-open"></i><p>Basis Data<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="<?= in_array($CURRENT,['basis-data.php'])?'display:block':'' ?>">
              <li class="nav-item"><a href="basis-data.php" class="nav-link <?= active('basis-data.php') ?>"><p>DD - Data Desa</p></a></li>
            </ul>
          </li>

          <li class="nav-item has-treeview<?= open_if(['registrasi-kelompok.php','data-kelompok.php']) ?>">
            <a href="#" class="nav-link"><p>K - Kelompok<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="<?= in_array($CURRENT,['registrasi-kelompok.php','data-kelompok.php'])?'display:block':'' ?>">
              <li class="nav-item"><a href="registrasi-kelompok.php" class="nav-link <?= active('registrasi-kelompok.php') ?>"><p>RK - Registrasi Kelompok</p></a></li>
              <li class="nav-item"><a href="data-kelompok.php" class="nav-link <?= active('data-kelompok.php') ?>"><p>DK - Data Kelompok</p></a></li>
            </ul>
          </li>

          <li class="nav-item has-treeview<?= open_if(['registrasi-penduduk.php','data-penduduk.php']) ?>">
            <a href="#" class="nav-link"><p>P - Penduduk<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="<?= in_array($CURRENT,['registrasi-penduduk.php','data-penduduk.php'])?'display:block':'' ?>">
              <li class="nav-item"><a href="registrasi-penduduk.php" class="nav-link <?= active('registrasi-penduduk.php') ?>"><p>RP - Registrasi Penduduk</p></a></li>
              <li class="nav-item"><a href="data-penduduk.php" class="nav-link <?= active('data-penduduk.php') ?>"><p>DP - Data Penduduk</p></a></li>
            </ul>
          </li>

          <li class="nav-item has-treeview<?= open_if(['tahapan-kelompok.php','tahapan-individu.php','reg-kelompok.php','reg-individu.php']) ?>">
            <a href="#" class="nav-link"><i class="nav-icon fa-solid fa-hourglass-half"></i><p>Tahapan Perguliran<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="<?= in_array($CURRENT,['tahapan-kelompok.php','tahapan-individu.php','reg-kelompok.php','reg-individu.php'])?'display:block':'' ?>">
              <li class="nav-item"><a href="reg-kelompok.php" class="nav-link <?= active('reg-kelompok.php') ?>"><p>RK - Reg Kelompok</p></a></li>
              <li class="nav-item"><a href="reg-individu.php" class="nav-link <?= active('reg-individu.php') ?>"><p>RI - Reg Individu</p></a></li>
              <li class="nav-item"><a href="tahapan-kelompok.php" class="nav-link <?= active('tahapan-kelompok.php') ?>"><p>TK - Tahapan Kelompok</p></a></li>
              <li class="nav-item"><a href="tahapan-individu.php" class="nav-link <?= active('tahapan-individu.php') ?>"><p>TI - Tahapan Individu</p></a></li>
            </ul>
          </li>

          <li class="nav-item has-treeview<?= open_if(['reg-simpanan.php','data-simpanan.php']) ?>">
            <a href="#" class="nav-link"><i class="nav-icon fa-solid fa-piggy-bank"></i><p>Simpanan<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="<?= in_array($CURRENT,['reg-simpanan.php','data-simpanan.php'])?'display:block':'' ?>">
              <li class="nav-item"><a href="reg-simpanan.php" class="nav-link <?= active('reg-simpanan.php') ?>"><p>RS - Registrasi Simpanan</p></a></li>
              <li class="nav-item"><a href="data-simpanan.php" class="nav-link <?= active('data-simpanan.php') ?>"><p>DS - Data Simpanan</p></a></li>
            </ul>
          </li>

          <li class="nav-item has-treeview<?= open_if(['jurnal-umum.php','angsuran-kelompok.php','angsuran-individu.php','e-budgeting.php','tutup-buku.php']) ?>">
            <a href="#" class="nav-link"><i class="nav-icon fa-solid fa-money-bill-wave"></i><p>Transaksi<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="<?= in_array($CURRENT,['jurnal-umum.php','angsuran-kelompok.php','angsuran-individu.php','e-budgeting.php','tutup-buku.php'])?'display:block':'' ?>">
              <li class="nav-item"><a href="jurnal-umum.php" class="nav-link <?= active('jurnal-umum.php') ?>"><p>JU - Jurnal Umum</p></a></li>
              <li class="nav-item"><a href="angsuran-kelompok.php" class="nav-link <?= active('angsuran-kelompok.php') ?>"><p>AK - Ang. Kelompok</p></a></li>
              <li class="nav-item"><a href="angsuran-individu.php" class="nav-link <?= active('angsuran-individu.php') ?>"><p>AI - Ang. Individu</p></a></li>
              <li class="nav-item"><a href="e-budgeting.php" class="nav-link <?= active('e-budgeting.php') ?>"><p>EB - E-Budgeting</p></a></li>
              <li class="nav-item"><a href="tutup-buku.php" class="nav-link <?= active('tutup-buku.php') ?>"><p>TB - Tutup Buku</p></a></li>
            </ul>
          </li>

          <li class="nav-header">LAPORAN</li>
          <li class="nav-item"><a href="laporan.php" class="nav-link <?= active('laporan.php') ?>"><i class="nav-icon fa-regular fa-file-lines"></i><p>Laporan</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- CONTENT -->
  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">
        <div class="card white">
          <div class="card-body">
            <div class="profile-hero mb-3">
              <img src="<?= htmlspecialchars($PROF['avatar'] ?: $AVATAR) ?>" class="ph-avatar" alt="Foto" onerror="this.src='https://via.placeholder.com/72'">
              <div>
                <div class="ph-name"><?= htmlspecialchars($DISPLAY) ?></div>
                <div class="ph-role"><?= htmlspecialchars($PROF['jabatan'] ?: 'Kepala') ?></div>
              </div>
            </div>

            <h5 class="mb-3">Data Diri</h5>

            <form id="pfForm" onsubmit="return false;">
              <div class="u-grid">
                <div class="u-field">
                  <label>NIK</label>
                  <input class="u-input" name="nik" type="text" value="<?= htmlspecialchars($PROF['nik']) ?>" disabled>
                </div>
                <div></div>

                <div class="u-field">
                  <label>Nama Depan</label>
                  <input class="u-input" name="nama_depan" type="text" value="<?= htmlspecialchars($PROF['nama_depan']) ?>" disabled>
                </div>
                <div class="u-field">
                  <label>Nama Belakang</label>
                  <input class="u-input" name="nama_belakang" type="text" value="<?= htmlspecialchars($PROF['nama_belakang']) ?>" disabled>
                </div>

                <div class="u-field">
                  <label>Inisial</label>
                  <input class="u-input" name="inisial" type="text" value="<?= htmlspecialchars($PROF['inisial']) ?>" disabled>
                </div>
                <div class="u-field">
                  <label>Tempat Lahir</label>
                  <input class="u-input" name="tempat_lahir" type="text" value="<?= htmlspecialchars($PROF['tempat_lahir']) ?>" disabled>
                </div>

                <div class="u-field">
                  <label>Tanggal Lahir</label>
                  <input class="u-input" name="tanggal_lahir" type="date" value="<?= htmlspecialchars(substr($PROF['tanggal_lahir'],0,10)) ?>" disabled>
                </div>
                <div class="u-field">
                  <label>Menjabat Sejak</label>
                  <input class="u-input" name="menjabat_sejak" type="date" value="<?= htmlspecialchars(substr($PROF['menjabat_sejak'],0,10)) ?>" disabled>
                </div>

                <div class="u-field u-full">
                  <label>Alamat</label>
                  <textarea class="u-input" name="alamat" rows="2" disabled><?= htmlspecialchars($PROF['alamat']) ?></textarea>
                </div>

                <div class="u-field">
                  <label>Telpon</label>
                  <input class="u-input" name="telpon" type="text" value="<?= htmlspecialchars($PROF['telpon']) ?>" disabled>
                </div>
                <div class="u-field">
                  <label>Pendidikan</label>
                  <select class="u-input" name="pendidikan" disabled>
                    <?php
                      $opt = ['SD','SMP','SMA/SMK','Diploma (D3)','Sarjana (S1)','Magister (S2)','Doktor (S3)'];
                      $cur = $PROF['pendidikan'];
                      foreach($opt as $o){ $sel = ($o===$cur)?'selected':''; echo "<option $sel>".htmlspecialchars($o)."</option>"; }
                    ?>
                  </select>
                </div>
              </div>
            </form>

            <div class="pf-actions">
              <button id="pfEdit" class="btn-mini">Edit User</button>
              <button id="pfSave" class="btn-mini primary" disabled>Simpan Perubahan</button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>© <?= date('Y'); ?>, made with ♥ by PT. Asta Brata Teknologi</strong> for a business.
  </footer>

  <!-- Floating Gear -->
  <a href="#" class="fab" id="openUIPanel" title="Pengaturan"><i class="fa-solid fa-gear"></i></a>
</div>

<!-- OFFCANVAS: Tampilan SIUPK -->
<div id="uiPanel" class="ui-panel" aria-hidden="true">
  <div class="shade"></div>
  <div class="sheet">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div><div class="ui-h">Tampilan SIUPK</div><div class="ui-muted">Sesuaikan tampilan aplikasi anda.</div></div>
      <button id="uiClose" class="btn btn-sm btn-light border" title="Tutup"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="mb-3">
      <div class="font-weight-bold mb-2">Warna Sidebar</div>
      <div class="d-flex align-items-center">
        <span class="color-dot c-black"  data-color="black"  title="Hitam"  style="width:28px;height:28px;border-radius:50%;background:#111827;border:2px solid #fff;margin-right:10px"></span>
        <span class="color-dot c-blue"   data-color="blue"   title="Biru"   style="width:28px;height:28px;border-radius:50%;background:#2563eb;border:2px solid #fff;margin-right:10px"></span>
        <span class="color-dot c-green"  data-color="green"  title="Hijau"  style="width:28px;height:28px;border-radius:50%;background:#16a34a;border:2px solid #fff;margin-right:10px"></span>
        <span class="color-dot c-yellow" data-color="yellow" title="Kuning" style="width:28px;height:28px;border-radius:50%;background:#f59e0b;border:2px solid #fff;margin-right:10px"></span>
        <span class="color-dot c-red"    data-color="red"    title="Merah"  style="width:28px;height:28px;border-radius:50%;background:#ef4444;border:2px solid #fff;margin-right:10px"></span>
      </div>
    </div>
    <div class="mb-3">
      <div class="font-weight-bold mb-2">Tipe Sidebar</div>
      <div class="btn-choice btn-group d-flex">
        <button class="btn btn-sm btn-outline-secondary active flex-fill" data-type-btn="dark">DARK</button>
        <button class="btn btn-sm btn-outline-secondary flex-fill" data-type-btn="transparent">TRANSPARENT</button>
        <button class="btn btn-sm btn-outline-secondary flex-fill" data-type-btn="white">WHITE</button>
      </div>
    </div>
    <div class="custom-control custom-switch mb-2">
      <input type="checkbox" class="custom-control-input" id="swNavFixed"><label class="custom-control-label" for="swNavFixed">Navbar Fixed</label>
    </div>
    <div class="custom-control custom-switch mb-2">
      <input type="checkbox" class="custom-control-input" id="swMini"><label class="custom-control-label" for="swMini">Sidebar Mini</label>
    </div>
    <div class="custom-control custom-switch mb-4">
      <input type="checkbox" class="custom-control-input" id="swDark"><label class="custom-control-label" for="swDark">Mode Malam</label>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>

<script>
// ===== Safety: hentikan handler lama & paksa full navigation (hindari "muter2")
$(function(){
  try{
    $(document).off('click', '.nav-sidebar a'); $(document).off('click', '.nav-link');
    $('body').removeClass('modal-open').css('padding-right','');
    $('.modal-backdrop, #uiPanel').removeClass('open').hide();
    $('[data-widget="treeview"]').Treeview && $('[data-widget="treeview"]').Treeview('init');
    $('.nav-sidebar a').on('click', function(e){
      const href=(this.getAttribute('href')||'').trim();
      if(!href || href==='#' || href.toLowerCase().startsWith('javascript:')) return;
      window.location.href=href; e.preventDefault(); e.stopPropagation(); return false;
    });
  }catch(err){}
});

// ===== Ikon kanan atas (demo aman)
$('#btnNotif').on('click', ()=> alert('Notifikasi: belum ada item.'));
$('#btnMsg').on('click',   ()=> alert('Pesan: belum ada pesan.'));
$('#btnDn').on('click',    ()=> {
  const a=document.createElement('a');
  a.href='data:text/plain;charset=utf-8,'+encodeURIComponent('Export profil '+location.pathname);
  a.download='export-profil.txt'; a.click();
});

// ===== Floating gear panel
const $panel = $('#uiPanel');
$('#openUIPanel').on('click', e => { e.preventDefault(); $panel.addClass('open'); });
$('#uiClose, #uiPanel .shade').on('click', ()=> $panel.removeClass('open'));
const PREF_KEY = 'uiPrefs'; let prefs = {}; try { prefs = JSON.parse(localStorage.getItem(PREF_KEY) || '{}'); } catch(e){ prefs = {}; }
function savePrefs(){ localStorage.setItem(PREF_KEY, JSON.stringify(prefs)); }
function setSidebarColor(name){
  const gradients = {
    black : 'linear-gradient(180deg,#2b2f33 0%, #212427 100%)',
    blue  : 'linear-gradient(180deg,#23324a 0%, #1a2230 100%)',
    green : 'linear-gradient(180deg,#214033 0%, #162b24 100%)',
    yellow: 'linear-gradient(180deg,#403a21 0%, #2b2716 100%)',
    red   : 'linear-gradient(180deg,#402121 0%, #2b1616 100%)'
  };
  const g = gradients[name] || gradients.black;
  document.documentElement.style.setProperty('--sidebar-bg', g);
  prefs.sidebarColor = name; prefs.sidebarGradient = g; savePrefs();
}
function setSidebarType(type){
  $('body').removeClass('sidebar-type-dark sidebar-type-transparent sidebar-type-white')
           .addClass('sidebar-type-'+(type||'dark'));
  $('[data-type-btn]').removeClass('active'); $('[data-type-btn="'+type+'"]').addClass('active');
  prefs.sidebarType = type; savePrefs();
}
function applyPrefs(p){
  if (p.navFixed) { $('body').addClass('layout-navbar-fixed'); $('#swNavFixed').prop('checked',true); }
  else { $('body').removeClass('layout-navbar-fixed'); $('#swNavFixed').prop('checked',false); }
  if (p.sidebarMini) { $('body').addClass('sidebar-collapse'); $('#swMini').prop('checked',true); }
  else { $('body').removeClass('sidebar-collapse'); $('#swMini').prop('checked',false); }
  if (p.dark) { $('body').addClass('dark-mode'); $('#swDark').prop('checked',true); }
  else { $('body').removeClass('dark-mode'); $('#swDark').prop('checked',false); }
  setSidebarType(p.sidebarType || 'dark'); setSidebarColor(p.sidebarColor || 'black');
}
$('#swNavFixed').on('change', function(){ prefs.navFixed=this.checked; savePrefs(); applyPrefs(prefs); });
$('#swMini').on('change', function(){ prefs.sidebarMini=this.checked; savePrefs(); applyPrefs(prefs); });
$('#swDark').on('change', function(){ prefs.dark=this.checked; savePrefs(); applyPrefs(prefs); });
$('[data-type-btn]').on('click', function(e){ e.preventDefault(); setSidebarType($(this).data('type-btn')); });
$('[data-color]').on('click', function(){ setSidebarColor($(this).data('color')); });
applyPrefs(prefs);

// ===== Edit / Save profil (AJAX ke file ini)
(function(){
  const form   = document.getElementById('pfForm');
  const btnE   = document.getElementById('pfEdit');
  const btnS   = document.getElementById('pfSave');
  const fields = Array.from(form.querySelectorAll('.u-input'));
  function setEditable(on){ fields.forEach(el => el.disabled=!on); btnS.disabled=!on; btnE.disabled=on; }
  setEditable(false);

  btnE.addEventListener('click', (ev)=>{ ev.preventDefault(); setEditable(true); fields[0]?.focus(); });

  btnS.addEventListener('click', async (ev)=>{
    ev.preventDefault();
    const fd = new FormData(form); fd.append('act','save');
    const res = await fetch(location.href, { method:'POST', body:fd });
    const js  = await res.json().catch(()=>({ok:false,msg:'Gagal'}));
    setEditable(false);
    const ok = document.createElement('div');
    ok.textContent = js.ok ? 'Data disimpan.' : ('Gagal: '+(js.msg||''));
    ok.style.cssText = 'position:fixed;right:18px;bottom:70px;background:#111827;color:#fff;padding:8px 10px;border-radius:8px;z-index:2147483647;font-size:12px;box-shadow:0 2px 8px rgba(0,0,0,.2)';
    document.body.appendChild(ok); setTimeout(()=> ok.remove(), 1800);
    if(js.ok){ /* optionally reload */ }
  });
})();
</script>
</body>
</html>
