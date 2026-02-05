<?php
require 'config.php';

if(isset($_POST['simpan'])){
  mysqli_query($conn,"INSERT INTO anggota VALUES('','$_POST[nama]','$_POST[alamat]','$_POST[no_hp]')");
}

header("Location: anggota.php");
