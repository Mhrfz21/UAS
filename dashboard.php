<?php
include "auth.php";
include "koneksi.php";

/* =====================
   STATISTIK
===================== */

$totalRumah = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM rumah")
);

$totalLokasi = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(DISTINCT lokasi) AS total FROM rumah")
);

$hargaMurah = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT MIN(harga) AS murah FROM rumah")
);

$dataRumah = mysqli_query($conn,"
SELECT *
FROM rumah
ORDER BY id DESC
LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">

HousingWeb

</div>

<nav>

<a href="dashboard.php">

Dashboard

</a>

<a href="data.php">

Data Rumah

</a>

<a href="logout.php">

Logout

</a>

</nav>

</header>

<div class="container">

<h1>

Dashboard

</h1>

<p>

Selamat Datang

<b>

<?= $_SESSION['nama']; ?>

</b>

</p>

<!-- =====================
CARD
===================== -->

<div class="cards">

<div class="card">

<h3>

🏠 Total Rumah

</h3>

<p>

<?= $totalRumah['total']; ?>

</p>

</div>

<div class="card">

<h3>

📍 Total Lokasi

</h3>

<p>

<?= $totalLokasi['total']; ?>

</p>

</div>

<div class="card">

<h3>

💰 Harga Termurah

</h3>

<p>

Rp <?= number_format($hargaMurah['murah'],0,",","."); ?>

</p>

</div>

</div>

<!-- =====================
TABEL
===================== -->

<h2>

Data Rumah Terbaru

</h2>

<table>

<tr>

<th>ID</th>

<th>Nama Rumah</th>

<th>Harga</th>

<th>Lokasi</th>

<th>Tipe</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($dataRumah)){

?>

<tr>

<td>

<?= $row['id']; ?>

</td>

<td>

<?= $row['nama_rumah']; ?>

</td>

<td>

Rp <?= number_format($row['harga'],0,",","."); ?>

</td>

<td>

<?= $row['lokasi']; ?>

</td>

<td>

<?= $row['tipe']; ?>

</td>

</tr>

<?php

}

?>

</table>

<br>

<a
href="data.php"
class="cta-btn">

Kelola Data Rumah

</a>

</div>

<footer>

<p>

© 2026 HousingWeb

</p>

</footer>

</body>

</html>