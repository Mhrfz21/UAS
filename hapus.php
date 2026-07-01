<?php

include "auth.php";
include "koneksi.php";

if(!isset($_GET['id'])){
    header("Location: data.php");
    exit;
}

$id = (int)$_GET['id'];

/* ==========================
   CEK DATA
========================== */

$cek = mysqli_query($conn,"SELECT * FROM rumah WHERE id='$id'");

if(mysqli_num_rows($cek)==0){

    echo "
    <script>
        alert('Data tidak ditemukan');
        window.location='data.php';
    </script>
    ";

    exit;
}

/* ==========================
   HAPUS DATA
========================== */

$hapus = mysqli_query($conn,"DELETE FROM rumah WHERE id='$id'");

if($hapus){

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location='data.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data gagal dihapus');
        window.location='data.php';
    </script>
    ";

}

?>