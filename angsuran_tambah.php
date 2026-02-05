<?php
require 'config.php';

if (!isset($_GET['id_pinjaman'])) {
    die('ID pinjaman tidak ditemukan');
}

$id_pinjaman = (int) $_GET['id_pinjaman'];

$q = mysqli_query($conn, "
  SELECT p.*, a.nama
  FROM pinjaman p
  JOIN anggota a ON p.id_anggota = a.id_anggota
  WHERE p.id_pinjaman = $id_pinjaman
");

$p = mysqli_fetch_assoc($q);

if (!$p) {
    die('Pinjaman tidak ada di database');
}
