<?php
$koneksi = mysqli_connect("localhost","root","","stokakun");
mysqli_query($koneksi,"DELETE FROM akun WHERE id='$_GET[id]'");
header("Location: dashboard.php");
?>
