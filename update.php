<?php

include "auth.php";
include "koneksi.php";

if(!isset($_POST['id'])){
    header("Location: data.php");
    exit;
}

$id = (int)$_POST['id'];

$nama = mysqli_real_escape_string($conn,$_POST['nama_rumah']);
$harga = (int)$_POST['harga'];
$lokasi = mysqli_real_escape_string($conn,$_POST['lokasi']);
$tipe = mysqli_real_escape_string($conn,$_POST['tipe']);
$luas = (int)$_POST['luas_tanah'];

$query = mysqli_query($conn,"
UPDATE rumah
SET
nama_rumah='$nama',
harga='$harga',
lokasi='$lokasi',
tipe='$tipe',
luas_tanah='$luas'
WHERE id='$id'
");

if($query){

    echo "
    <script>
        alert('Data rumah berhasil diperbarui');
        window.location='data.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data gagal diperbarui');
        history.back();
    </script>
    ";

}

?>