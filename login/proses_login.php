<?php

session_start();

include "../koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM pengguna
        WHERE username='$username'
        AND kata_sandi='$password'";

$data = mysqli_query($conn, $sql);

if(!$data){
    die(mysqli_error($conn));
}

$cek = mysqli_num_rows($data);

if($cek > 0){

    $user = mysqli_fetch_assoc($data);

    $_SESSION['login'] = true;

    $_SESSION['id_pengguna'] = $user['id_pengguna'];

    $_SESSION['nama'] = $user['nama'];

    $_SESSION['username'] = $user['username'];

    $_SESSION['peran'] = $user['peran'];

    header("Location: ../dashboard/");

    exit;

}else{

    echo "Username atau Password salah.";

}