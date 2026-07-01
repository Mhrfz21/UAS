<?php

session_start();
include "koneksi.php";

if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}

$error="";

if(isset($_POST['login'])){

    $username=mysqli_real_escape_string($conn,$_POST['username']);
    $password=mysqli_real_escape_string($conn,$_POST['password']);

    $query=mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($query)>0){

        $user=mysqli_fetch_assoc($query);

        if($password==$user['password']){

            $_SESSION['login']=true;
            $_SESSION['id']=$user['id'];
            $_SESSION['nama']=$user['nama'];
            $_SESSION['username']=$user['username'];
            $_SESSION['role']=$user['role'];

            header("Location: dashboard.php");
            exit;

        }else{

            $error="Password salah!";

        }

    }else{

        $error="Username tidak ditemukan!";

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login HousingWeb</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="login-container">

<div class="login-box">

<h1>

HousingWeb

</h1>

<p>

Silakan login untuk masuk ke sistem.

</p>

<?php

if($error!=""){

?>

<div class="error">

<?= $error; ?>

</div>

<?php

}

?>

<form method="POST">

<label>

Username

</label>

<input
type="text"
name="username"
placeholder="Masukkan Username"
required>

<label>

Password

</label>

<input
type="password"
name="password"
placeholder="Masukkan Password"
required>

<button
type="submit"
name="login">

LOGIN

</button>

</form>

<a
href="index.php"
class="back-home">

← Kembali ke Landing Page

</a>

</div>

</div>

</body>

</html>