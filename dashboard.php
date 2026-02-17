<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}

$koneksi = mysqli_connect("localhost","root","","stokakun");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Stok</title>
<style>
body{font-family:Arial;padding:20px;}
table{border-collapse:collapse;width:100%;}
td,th{border:1px solid #ddd;padding:8px;}
button{padding:5px 10px;}
</style>
</head>
<body>

<h2>Stok Akun</h2>

<form method="POST">
<input type="text" name="email" placeholder="Email akun" required>
<input type="text" name="password" placeholder="Password akun" required>
<button type="submit" name="tambah">Tambah</button>
</form>

<br>

<table>
<tr>
<th>ID</th>
<th>Email</th>
<th>Password</th>
<th>Aksi</th>
</tr>

<?php
if(isset($_POST['tambah'])){
    mysqli_query($koneksi,"INSERT INTO akun VALUES(NULL,'$_POST[email]','$_POST[password]')");
}

$data = mysqli_query($koneksi,"SELECT * FROM akun");
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?= $d['id']; ?></td>
<td><?= $d['email']; ?></td>
<td><?= $d['password']; ?></td>
<td>
<a href="hapus.php?id=<?= $d['id']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>
