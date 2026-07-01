<?php
include "auth.php";
include "koneksi.php";

if(!isset($_GET['id'])){
    header("Location: data.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM rumah WHERE id='$id'");

if(mysqli_num_rows($query)==0){
    header("Location: data.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Data Rumah</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">

HousingWeb

</div>

<nav>

<a href="dashboard.php">Dashboard</a>

<a href="data.php">Data Rumah</a>

<a href="logout.php">Logout</a>

</nav>

</header>

<div class="container">

<h1>Edit Data Rumah</h1>

<form action="update.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<label>Nama Rumah</label>

<input
type="text"
name="nama_rumah"
value="<?= htmlspecialchars($data['nama_rumah']); ?>"
required>

<label>Harga</label>

<input
type="number"
name="harga"
value="<?= $data['harga']; ?>"
required>

<label>Lokasi</label>

<input
type="text"
name="lokasi"
value="<?= htmlspecialchars($data['lokasi']); ?>"
required>

<label>Tipe Rumah</label>

<input
type="text"
name="tipe"
value="<?= htmlspecialchars($data['tipe']); ?>"
required>

<label>Luas Tanah</label>

<input
type="number"
name="luas_tanah"
value="<?= $data['luas_tanah']; ?>"
required>

<div style="margin-top:25px;display:flex;gap:10px;">

<button type="submit">

Update Data

</button>

<a
href="data.php"
class="btn-hapus">

Batal

</a>

</div>

</form>

</div>

<footer>

<p>

© 2026 HousingWeb

</p>

</footer>

</body>

</html>