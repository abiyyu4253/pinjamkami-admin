<?php
require 'config.php';
mysqli_query($conn,"INSERT INTO pinjaman VALUES('','$_POST[id_anggota]',CURDATE(),'$_POST[jumlah]')");
header("Location: pinjaman.php");
