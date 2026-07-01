<?php

include "auth.php";
include "koneksi.php";

if(!isset($_POST['nama_rumah'])){
    header("Location: data.php");
    exit;
}

$nama = mysqli_real_escape_string($conn,$_POST['nama_rumah']);
$harga = (int)$_POST['harga'];
$lokasi = mysqli_real_escape_string($conn,$_POST['lokasi']);
$tipe = mysqli_real_escape_string($conn,$_POST['tipe']);
$luas = (int)$_POST['luas_tanah'];

$query = mysqli_query($conn,"
INSERT INTO rumah
(
    nama_rumah,
    harga,
    lokasi,
    tipe,
    luas_tanah
)
VALUES
(
    '$nama',
    '$harga',
    '$lokasi',
    '$tipe',
    '$luas'
)
");

if($query){

    echo "
    <script>
        alert('Data rumah berhasil ditambahkan');
        window.location='data.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data gagal ditambahkan');
        history.back();
    </script>
    ";

}

?>