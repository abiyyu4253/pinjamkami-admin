<?php
$host = 'cpanel.siupk.net';
$user = 'user-pinjam-kami';
$pass = 'user-pinjam-kami';
$db   = 'pinjam_kami';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
