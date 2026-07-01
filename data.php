<?php
include "auth.php";
include "koneksi.php";

/* ===========================
   PENCARIAN
=========================== */

$cari = "";

if(isset($_GET['cari'])){

    $cari = mysqli_real_escape_string($conn,$_GET['cari']);

    $sql = "SELECT * FROM rumah
            WHERE nama_rumah LIKE '%$cari%'
            OR lokasi LIKE '%$cari%'
            ORDER BY id DESC";

}else{

    $sql = "SELECT * FROM rumah ORDER BY id DESC";

}

$query = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Rumah</title>

<link rel="stylesheet" href="style.css">

<script src="script.js"></script>

</head>

<body>

<header>

<div class="logo">

HousingWeb

</div>

<nav>

<a href="dashboard.php">Dashboard</a>

<a href="logout.php">Logout</a>

</nav>

</header>

<div class="container">

<h1>Data Rumah</h1>

<!-- =======================
SEARCH
======================= -->

<form method="GET" class="search-box">

<input
type="text"
name="cari"
placeholder="Cari nama rumah atau lokasi..."
value="<?= $cari ?>">

<button type="submit">

Cari

</button>

</form>

<!-- =======================
TABLE
======================= -->

<table>

<tr>

<th>ID</th>

<th>Nama Rumah</th>

<th>Harga</th>

<th>Lokasi</th>

<th>Tipe</th>

<th>Luas</th>

<th>Aksi</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['nama_rumah']; ?></td>

<td>

Rp <?= number_format($row['harga'],0,",","."); ?>

</td>

<td><?= $row['lokasi']; ?></td>

<td><?= $row['tipe']; ?></td>

<td><?= $row['luas_tanah']; ?> m²</td>

<td>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn-edit">

Edit

</a>

<a
href="hapus.php?id=<?= $row['id']; ?>"
class="btn-hapus"
onclick="return konfirmasiHapus()">

Hapus

</a>

</td>

</tr>

<?php

}

?>

</table>

<!-- =======================
FORM TAMBAH
======================= -->

<h2 style="margin-top:40px;">

Tambah Data Rumah

</h2>

<form

name="formRumah"

action="tambah.php"

method="POST"

onsubmit="return validasiForm()"

>

<label>

Nama Rumah

</label>

<input
type="text"
name="nama_rumah"
required>

<label>

Harga

</label>

<input
type="number"
name="harga"
required>

<label>

Lokasi

</label>

<input
type="text"
name="lokasi"
required>

<label>

Tipe Rumah

</label>

<input
type="text"
name="tipe"
required>

<label>

Luas Tanah

</label>

<input
type="number"
name="luas_tanah"
required>

<button
type="submit">

Tambah Data

</button>

</form>

</div>

<footer>

<p>

© 2026 HousingWeb

</p>

</footer>

</body>

</html>