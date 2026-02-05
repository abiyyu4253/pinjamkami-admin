<?php
require 'config.php';
$data = mysqli_query($conn,"SELECT * FROM anggota");
?>

<h3>Data Anggota</h3>
<a href="anggota_tambah.php">Tambah</a>

<table border="1">
<tr><th>Nama</th><th>No HP</th></tr>
<?php while($a=mysqli_fetch_assoc($data)){ ?>
<tr>
  <td><?= $a['nama'] ?></td>
  <td><?= $a['no_hp'] ?></td>
</tr>
<?php } ?>
</table>
