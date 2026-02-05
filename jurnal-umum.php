<?php
// ================== JURNAL UMUM — FULL PAGE (AdminLTE match Dashboard) ==================
session_start();
if (empty($_SESSION['auth'])) { header('Location: login_multipage.php'); exit; }
$USER = [
  'displayname' => $_SESSION['auth']['displayname'] ?? 'Bambang Sugeni , AKg',
  'uname'       => $_SESSION['auth']['uname'] ?? '',
  'avatar'      => $_SESSION['auth']['avatar'] ?? 'https://via.placeholder.com/60'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>UPK DAPM — Transaksi: Jurnal Umum</title>

  <!-- AdminLTE/FA (sama seperti dashboard) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css"/>

  <style>
      /* === OVERRIDE: BESAR FONT SIDEBAR (samakan dengan halaman lain) === */
:root{
  --sb-font: 18px;        /* level-1 */
  --sb-sub-font: 18px;    /* submenu */
  --sb-brand-font: 16px;  /* brand text */
  --sb-user-font: 16px;   /* nama user */
}

/* Brand + user */
.main-sidebar .brand-link .brand-text{ font-size: var(--sb-brand-font); }
.main-sidebar .user-panel .info > a{ font-size: var(--sb-user-font); }

/* Level-1 menu */
.nav-sidebar > .nav-item > .nav-link{ font-size: var(--sb-font); }

/* Submenu */
.nav-sidebar .nav-treeview > .nav-item > .nav-link{ font-size: var(--sb-sub-font); }

/* Header section (MASTER DATA, LAPORAN) */
.nav-sidebar .nav-header{ font-size: 12px; letter-spacing: .04em; }

    :root{
      --sidebar-bg: linear-gradient(180deg,#2b2f33 0%, #212427 100%);
      --green:#22c55e; --muted:#6b7280; --soft:#94a3b8; --ok:#16a34a;
      --page:#eef2f7; --card:#fff; --brd:#e6ebf2; --title:#213244;
      --ink:#111827; --brand:#2563eb; --brand-strong:#1e4fd4;
    }

    /* ===== Hilangkan gradasi/bayangan tipis hitam di atas sepenuhnya ===== */
    html,body{background:var(--page)!important;color:var(--title)}
    .main-header.navbar,
    .navbar,
    .content-header,
    .content-wrapper{
      background:transparent!important; background-image:none!important;
      box-shadow:none!important; border:0!important;
    }
    .main-header.navbar::before,
    .content-wrapper::before,
    body::before{content:none!important; display:none!important;}
    .content-header{display:none}
    .main-footer{background:transparent!important;border:0!important;box-shadow:none!important;color:#667085!important}

    /* Sidebar */
    .main-sidebar{background:transparent}
    .main-sidebar .brand-link{background:var(--sidebar-bg); color:#e5e7eb}
    .main-sidebar .sidebar{background:var(--sidebar-bg)}
    .nav-sidebar .nav-link{border-radius:10px}
    .nav-sidebar .nav-link.active{background:var(--green)!important; color:#fff!important; font-weight:700}
    .nav-sidebar .nav-header{color:#94a3b8}
    .user-panel .image img{background:#0b1015}
    .user-panel .info a{color:#e5e7eb}

    /* Kartu umum */
    .card.white{
      background:var(--card);border:1px solid var(--brd);border-radius:16px;
      box-shadow:0 12px 26px rgba(2,6,23,.08),0 2px 8px rgba(2,6,23,.05)
    }
    .card.white .card-header{border-bottom:1px solid var(--brd); padding:12px 16px}
    .card.white .card-body{padding:16px}

    /* Floating gear */
    .fab{position:fixed;right:18px;bottom:18px;width:56px;height:56px;border-radius:50%;
      display:flex;align-items:center;justify-content:center;background:#fff;border:1px solid var(--brd);
      box-shadow:0 10px 24px rgba(2,6,23,.12);z-index:2050}

    /* ====== PANEL GEAR (sama seperti dashboard) ====== */
    .ui-panel{position:fixed; inset:0; z-index:2150; display:none;}
    .ui-panel.open{display:block;}
    .ui-panel .shade{position:absolute; inset:0; background:rgba(15,23,42,.42); backdrop-filter:saturate(160%) blur(2px);}
    .ui-panel .sheet{position:absolute; right:18px; top:18px; bottom:18px; width:360px; max-width:96%;
      background:#fff; border-radius:12px; border:1px solid var(--brd);
      box-shadow:0 24px 60px rgba(2,6,23,.22); display:flex; flex-direction:column; overflow:auto; padding:16px;}
    .ui-h{font-weight:800;margin:2px 0 2px}
    .ui-muted{color:#6b7280;margin:0 0 12px}
    .btn-choice .btn.active{background:#213244;color:#fff}

    /* ====== Sweet Logout Modal ====== */
    .swal-modal{position:fixed; inset:0; display:none; align-items:center; justify-content:center;
      background:rgba(15,23,42,.35); z-index:2300;}
    .swal-modal.open{display:flex;}
    .swal-card{width:560px; max-width:92vw; background:#fff; border:1px solid #e6ebf2; border-radius:16px;
      box-shadow:0 20px 60px rgba(2,6,23,.18); padding:24px; text-align:center; color:#213244;}
    .swal-icon{width:84px; height:84px; border-radius:50%; margin:0 auto 12px; display:flex; align-items:center; justify-content:center;
      border:4px solid #bfe8fb; color:#06b6d4; font-weight:800; font-size:40px;}
    .swal-title{font-size:32px; font-weight:900; margin:4px 0 8px;}
    .swal-text{color:#6b7280; margin:0 0 16px; font-size:18px; line-height:1.4;}
    .swal-actions{ display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
    .btn-blue{background:linear-gradient(180deg,#4f8ef7 0%, #2563eb 100%); color:#fff; border:0; border-radius:10px; padding:10px 24px; font-weight:800;}

    /* ====== FORM JU (konten halaman ini) ====== */
    .form-row{display:flex; gap:12px; flex-wrap:wrap;}
    .form-group{ flex:1; min-width:220px}
    .form-group label{display:block; margin-bottom:6px; color:#374151; font-weight:600;}
    .form-group input, .form-group select{
      width:100%; padding:8px 10px; border-radius:10px; border:1px solid var(--brd); background:#fff; outline:none; font-size:14px;
    }
    .form-group input:focus, .form-group select:focus{ border-color:#9ca3af; }
    .btn-strong{font-weight:800}
    .btn-save{ background:var(--brand); color:#fff; border:1px solid var(--brand); border-radius:10px; padding:10px 14px; font-weight:800; }
    .btn-save:hover{ background:var(--brand-strong); border-color:var(--brand-strong); }

    /* Grid 2 kolom untuk form/info */
    .ju-grid{display:grid; grid-template-columns: 1.4fr .9fr; gap:16px;}
    @media (max-width:980px){ .ju-grid{ grid-template-columns:1fr; } }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- NAVBAR (4 ikon kanan-atas sama) -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="#" id="btnNotif" title="Notifikasi"><i class="fa-regular fa-bell"></i></a></li>
      <li class="nav-item"><a class="nav-link" href="#" id="btnMsg" title="Pesan"><i class="fa-regular fa-message"></i></a></li>
      <li class="nav-item"><a class="nav-link" href="#" id="btnDown" title="Unduh"><i class="fa-solid fa-download"></i></a></li>
      <li class="nav-item"><a class="nav-link" href="#" title="Logout" id="btnLogout"><i class="fas fa-sign-out-alt"></i></a></li>
    </ul>
  </nav>

  <!-- SIDEBAR (IDENTIK DENGAN DASHBOARD) -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard_adminlte.php" class="brand-link">
      <span class="brand-text font-weight-light">UPK DAPM Mandiri Sejahtera</span>
    </a>
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?= htmlspecialchars($USER['avatar']) ?>" class="img-circle elevation-2" alt="User" onerror="this.src='https://via.placeholder.com/60'">
        </div>
        <div class="info"><a href="profil.php" class="d-block"><?= htmlspecialchars($USER['displayname']) ?></a></div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item"><a class="nav-link" href="dashboard_adminlte.php" target="_self"><i class="nav-icon fa-solid fa-grid-2"></i><p>Dashboard</p></a></li>

          <li class="nav-item has-treeview">
            <a href="#" class="nav-link"><i class="nav-icon fa-solid fa-gear"></i><p>Pengaturan<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="pengaturan-personalisasi.php" class="nav-link" target="_self"><p>P - Personalisasi SOP</p></a></li>
              <li class="nav-item"><a href="pengaturan-coa.php" class="nav-link" target="_self"><p>C - Chart Of Account</p></a></li>
              <li class="nav-item"><a href="pengaturan-ttd-pelaporan.php" class="nav-link" target="_self"><p>✎ - Ttd Pelaporan</p></a></li>
              <li class="nav-item"><a href="pengaturan-ttd-spk.php" class="nav-link" target="_self"><p>✎ - Ttd SPK</p></a></li>
              <li class="nav-item"><a href="pengaturan-ttd-individu.php" class="nav-link" target="_self"><p>✎ - Ttd SPK Individu</p></a></li>
              <li class="nav-item"><a href="pengaturan-invoice.php" class="nav-link" target="_self"><p>IN - Invoice</p></a></li>
            </ul>
          </li>

          <li class="nav-header">MASTER DATA</li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link"><i class="nav-icon fa-regular fa-folder-open"></i><p>Basis Data<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="basis-data.php" class="nav-link" target="_self"><p>DD - Data Desa</p></a></li>
              <li class="nav-item has-treeview">
                <a href="#" class="nav-link"><p>K - Kelompok<i class="right fas fa-angle-left"></i></p></a>
                <ul class="nav nav-treeview">
                  <li class="nav-item"><a href="registrasi-kelompok.php" class="nav-link" target="_self"><p>RK - Registrasi Kelompok</p></a></li>
                  <li class="nav-item"><a href="data-kelompok.php" class="nav-link" target="_self"><p>DK - Data Kelompok</p></a></li>
                </ul>
              </li>
              <li class="nav-item has-treeview">
                <a href="#" class="nav-link"><p>P - Penduduk<i class="right fas fa-angle-left"></i></p></a>
                <ul class="nav nav-treeview">
                  <li class="nav-item"><a href="registrasi-penduduk.php" class="nav-link" target="_self"><p>RP - Registrasi Penduduk</p></a></li>
                  <li class="nav-item"><a href="data-penduduk.php" class="nav-link" target="_self"><p>DP - Data Penduduk</p></a></li>
                </ul>
              </li>
            </ul>
          </li>

          <li class="nav-item has-treeview menu-open"><!-- buka cabang Transaksi -->
            <a href="#" class="nav-link active"><i class="nav-icon fa-solid fa-money-bill-wave"></i><p>Transaksi<i class="right fas fa-angle-left"></i></p></a>
            <ul class="nav nav-treeview" style="display:block;">
              <li class="nav-item"><a href="jurnal-umum.php" class="nav-link active" target="_self"><p>JU - Jurnal Umum</p></a></li>
              <li class="nav-item has-treeview">
                <a href="#" class="nav-link"><p>JA - Jurnal Angsuran<i class="right fas fa-angle-left"></i></p></a>
                <ul class="nav nav-treeview">
                  <li class="nav-item"><a href="angsuran-kelompok.php" class="nav-link" target="_self"><p>AK - Ang. Kelompok</p></a></li>
                  <li class="nav-item"><a href="angsuran-individu.php" class="nav-link" target="_self"><p>AI - Ang. Individu</p></a></li>
                </ul>
              </li>
              <li class="nav-item"><a href="e-budgeting.php" class="nav-link" target="_self"><p>EB - E-Budgeting</p></a></li>
              <li class="nav-item"><a href="tutup-buku.php" class="nav-link" target="_self"><p>TB - Tutup Buku</p></a></li>
            </ul>
          </li>

          <li class="nav-header">LAPORAN</li>
          <li class="nav-item"><a href="laporan.php" class="nav-link" target="_self"><i class="nav-icon fa-regular fa-file-lines"></i><p>Laporan</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- CONTENT -->
  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">

        <!-- ======== JURNAL UMUM CONTENT ======== -->
        <div class="row">
          <section class="col-lg-12">
            <div class="card white">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Transaksi — Jurnal Umum</h3>
              </div>
              <div class="card-body">
                <div class="ju-grid">
                  <!-- KIRI: FORM -->
                  <div class="card" style="border-radius:12px;">
                    <div class="form-row">
                      <div class="form-group">
                        <label for="tgl">Tgl Transaksi</label>
                        <input id="tgl" type="date" class="form-control"/>
                      </div>
                      <div class="form-group">
                        <label for="jenis">Jenis Transaksi</label>
                        <select id="jenis" class="form-control">
                          <option value="">-- Pilih Jenis Transaksi --</option>
                          <option value="IN">Pemasukan</option>
                          <option value="OUT">Pengeluaran</option>
                        </select>
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group">
                        <label for="sumber">Sumber Dana</label>
                        <select id="sumber" class="form-control">
                          <option value="">-- Sumber Dana --</option>
                          <option>Kas</option>
                          <option>Bank</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="tujuan">Disimpan Ke</label>
                        <select id="tujuan" class="form-control">
                          <option value="">-- Disimpan Ke --</option>
                          <option>Kas</option>
                          <option>Bank</option>
                        </select>
                      </div>
                    </div>

                    <div class="form-group">
                      <label for="ket">Keterangan</label>
                      <input id="ket" type="text" class="form-control" placeholder="Masukkan keterangan...">
                    </div>

                    <div class="form-group">
                      <label for="nominal">Nominal Rp.</label>
                      <input id="nominal" type="number" class="form-control" placeholder="0">
                    </div>

                    <div class="text-right">
                      <button class="btn-save" id="btnSimpan">SIMPAN TRANSAKSI</button>
                    </div>
                  </div>

                  <!-- KANAN: INFO -->
                  <div class="card" style="border-radius:12px;">
                    <p class="mb-2"><b>Saldo:</b> <span id="saldo" style="float:right;">Rp 0</span></p>
                    <hr/>
                    <p><b>Cetak Buku Bantu</b></p>

                    <div class="form-group">
                      <label for="tahunCetak">Tahunan</label>
                      <select id="tahunCetak" class="form-control">
                        <option>2025</option>
                        <option>2024</option>
                      </select>
                    </div>

                    <div class="form-group">
                      <label for="bulanCetak">Bulanan</label>
                      <select id="bulanCetak" class="form-control">
                        <option value="09">09. SEPTEMBER</option>
                        <option value="08">08. AGUSTUS</option>
                      </select>
                    </div>

                    <div class="form-group">
                      <label for="tglCetak">Tanggal</label>
                      <select id="tglCetak" class="form-control">
                        <option>--</option>
                        <option>01</option>
                        <option>02</option>
                      </select>
                    </div>

                    <div class="mt-2">
                      <button class="btn btn-success btn-strong" id="btnDetail">DETAIL TRANSAKSI</button>
                    </div>
                  </div>
                </div><!-- /ju-grid -->
              </div>
            </div>
          </section>
        </div>
        <!-- ======== /JURNAL UMUM CONTENT ======== -->

      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>© <?= date('Y'); ?>, made with ♥ by PT. Asta Brata Teknologi</strong> for a business.
  </footer>

  <!-- Floating Gear -->
  <a href="#" class="fab" id="openUIPanel" title="Pengaturan"><i class="fa-solid fa-gear"></i></a>
</div>

<!-- ================== MODALS NAVBAR (sama seperti dashboard) ================== -->
<div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><i class="fa-regular fa-bell mr-2"></i>Notifikasi</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button></div>
    <div class="modal-body"><ul class="list-group"><li class="list-group-item d-flex justify-content-between align-items-center">Tidak ada notifikasi baru<span class="badge badge-secondary">0</span></li></ul></div>
    <div class="modal-footer"><button class="btn btn-light border" data-dismiss="modal">Tutup</button></div>
  </div></div>
</div>

<div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><i class="fa-regular fa-message mr-2"></i>Pesan</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button></div>
    <div class="modal-body"><div class="text-muted">Belum ada pesan.</div></div>
    <div class="modal-footer"><button class="btn btn-light border" data-dismiss="modal">Tutup</button></div>
  </div></div>
</div>

<div class="modal fade" id="dlModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><i class="fa-solid fa-download mr-2"></i>Unduhan</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button></div>
    <div class="modal-body">
      <a href="#" class="btn btn-sm btn-success disabled">Export Dashboard (CSV)</a>
      <div class="small text-muted mt-2">Contoh tombol. Integrasikan ke laporan nyata nanti.</div>
    </div>
    <div class="modal-footer"><button class="btn btn-light border" data-dismiss="modal">Tutup</button></div>
  </div></div>
</div>

<!-- ================== PANEL GEAR (sama seperti dashboard) ================== -->
<div id="uiPanel" class="ui-panel" aria-hidden="true">
  <div class="shade" data-ui-close></div>
  <aside class="sheet" role="dialog" aria-modal="true" tabindex="-1">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div><div class="ui-h">Tampilan SIUPK</div><div class="ui-muted">Sesuaikan tampilan aplikasi anda.</div></div>
      <button class="btn btn-sm btn-light border" data-ui-close title="Tutup"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="mb-3">
      <div class="font-weight-bold mb-2">Warna Sidebar</div>
      <div class="d-flex align-items-center flex-wrap" id="colorRow">
        <button type="button" class="btn btn-sm mr-2 mb-2" data-color="black"  style="background:#111827;color:#fff">Hitam</button>
        <button type="button" class="btn btn-sm mr-2 mb-2" data-color="blue"   style="background:#2563eb;color:#fff">Biru</button>
        <button type="button" class="btn btn-sm mr-2 mb-2" data-color="green"  style="background:#22c55e;color:#fff">Hijau</button>
        <button type="button" class="btn btn-sm mr-2 mb-2" data-color="yellow" style="background:#f59e0b;color:#fff">Kuning</button>
        <button type="button" class="btn btn-sm mr-2 mb-2" data-color="red"    style="background:#ef4444;color:#fff">Merah</button>
      </div>
    </div>

    <div class="mb-3">
      <div class="font-weight-bold mb-2">Tipe Sidebar</div>
      <div class="btn-choice btn-group d-flex" id="typeRow">
        <button class="btn btn-sm btn-outline-secondary active flex-fill" data-type="dark">DARK</button>
        <button class="btn btn-sm btn-outline-secondary flex-fill" data-type="transparent">TRANSPARENT</button>
        <button class="btn btn-sm btn-outline-secondary flex-fill" data-type="white">WHITE</button>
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

<!-- ================== LOGOUT MODAL (sweet) ================== -->
<div id="logoutModalSweet" class="swal-modal" aria-hidden="true">
  <div class="swal-card">
    <div class="swal-icon">i</div>
    <div class="swal-title">Logout</div>
    <div class="swal-text">Dengan klik tombol logout maka anda tidak bisa membuka halaman ini lagi sebelum melakukan login ulang, Logout?</div>
    <div class="swal-actions">
      <button id="doLogout" class="btn-blue px-4 py-2">Logout</button>
      <button class="btn btn-secondary px-4 py-2" data-close-logout>Batal</button>
    </div>
  </div>
</div>

<!-- SCRIPTS (identik dgn dashboard; TANPA Chart.js) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
<script>
/* ===== Patch klik & treeview ===== */
$(function(){
  try{
    $(document).off('click','.nav-sidebar a'); $(document).off('click','.nav-link');
    $('[data-widget="treeview"]').Treeview && $('[data-widget="treeview"]').Treeview('init');
    $('.nav-sidebar a').on('click', function(e){
      const href=(this.getAttribute('href')||'').trim();
      if(!href || href==='#' || href.toLowerCase().startsWith('javascript:')) return;
      e.preventDefault(); window.location.href=href;
    });
  }catch(e){}
});

/* ===== Navbar actions ===== */
$('#btnNotif').on('click', e=>{ e.preventDefault(); $('#notifModal').modal('show'); });
$('#btnMsg').on('click',   e=>{ e.preventDefault(); $('#msgModal').modal('show');   });
$('#btnDown').on('click',  e=>{ e.preventDefault(); $('#dlModal').modal('show');    });

/* ===== Panel Gear ===== */
const $UIP = $('#uiPanel');
$('#openUIPanel').on('click', e => { e.preventDefault(); $UIP.addClass('open'); });
$(document).on('click','[data-ui-close]', () => $UIP.removeClass('open'));

/* ===== Preferensi panel gear ===== */
const PREF_KEY='uiPrefs'; let prefs={};
try{ prefs=JSON.parse(localStorage.getItem(PREF_KEY)||'{}'); }catch(e){ prefs={}; }
function savePrefs(){ localStorage.setItem(PREF_KEY, JSON.stringify(prefs)); }
function setSidebarColor(name){
  const gradients={ black:'linear-gradient(180deg,#2b2f33 0%, #212427 100%)', blue:'linear-gradient(180deg,#23324a 0%, #1a2230 100%)', green:'linear-gradient(180deg,#214033 0%, #162b24 100%)', yellow:'linear-gradient(180deg,#403a21 0%, #2b2716 100%)', red:'linear-gradient(180deg,#402121 0%, #2b1616 100%)' };
  document.documentElement.style.setProperty('--sidebar-bg', gradients[name]||gradients.black);
  prefs.sidebarColor=name; savePrefs();
}
function setSidebarType(type){
  document.body.classList.remove('sidebar-type-dark','sidebar-type-transparent','sidebar-type-white');
  document.body.classList.add('sidebar-type-'+(type||'dark'));
  document.querySelectorAll('#typeRow [data-type]').forEach(b=>b.classList.toggle('active', b.getAttribute('data-type')===type));
  prefs.sidebarType=type; savePrefs();
}
function applyPrefs(p){
  document.getElementById('swNavFixed').checked=!!p.navFixed; document.body.classList.toggle('layout-navbar-fixed',!!p.navFixed);
  document.getElementById('swMini').checked=!!p.sidebarMini; document.body.classList.toggle('sidebar-collapse',!!p.sidebarMini);
  document.getElementById('swDark').checked=!!p.dark;        document.body.classList.toggle('dark-mode',!!p.dark);
  setSidebarType(p.sidebarType||'dark'); setSidebarColor(p.sidebarColor||'black');
}
document.getElementById('swNavFixed').addEventListener('change',e=>{ prefs.navFixed=e.target.checked; savePrefs(); applyPrefs(prefs); });
document.getElementById('swMini').addEventListener('change',e=>{ prefs.sidebarMini=e.target.checked; savePrefs(); applyPrefs(prefs); });
document.getElementById('swDark').addEventListener('change',e=>{ prefs.dark=e.target.checked; savePrefs(); applyPrefs(prefs); });
document.querySelectorAll('#colorRow [data-color]').forEach(b=> b.addEventListener('click', ()=> setSidebarColor(b.getAttribute('data-color')) ));
document.querySelectorAll('#typeRow [data-type]').forEach(b=> b.addEventListener('click', ()=> setSidebarType(b.getAttribute('data-type')) ));
applyPrefs(prefs);

/* ===== Logout sweet modal ===== */
const $logout=document.getElementById('logoutModalSweet');
document.getElementById('btnLogout').addEventListener('click', e=>{ e.preventDefault(); $logout.classList.add('open'); });
document.getElementById('doLogout').addEventListener('click', ()=> window.location.replace('login_multipage.php?act=logout') );
document.querySelectorAll('[data-close-logout]').forEach(b=> b.addEventListener('click', ()=> $logout.classList.remove('open')) );
$logout.addEventListener('click', e=>{ if(e.target===$logout) $logout.classList.remove('open'); });

/* ====== Interaksi tombol (placeholder) ====== */
document.getElementById('btnSimpan')?.addEventListener('click', ()=>{
  const tgl=document.getElementById('tgl').value;
  const jenis=document.getElementById('jenis').value;
  const sumber=document.getElementById('sumber').value;
  const tujuan=document.getElementById('tujuan').value;
  const ket=document.getElementById('ket').value;
  const nominal=Number(document.getElementById('nominal').value||0);

  if(!tgl || !jenis || !sumber || !tujuan || !nominal){
    alert('Lengkapi data transaksi.');
    return;
  }
  alert('Transaksi tersimpan (dummy): ' + new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(nominal));
  // TODO: kirim ke backend (AJAX/POST) sesuai kebutuhan project.
});
document.getElementById('btnDetail')?.addEventListener('click', ()=>{
  alert('Cetak / tampilkan detail transaksi (placeholder).');
});
</script>
</body>
</html>
