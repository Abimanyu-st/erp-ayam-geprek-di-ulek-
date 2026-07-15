<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: ../dashboard/");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login ERP Ayam Geprek Di Ulek</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{

    background:linear-gradient(135deg,#1E3A8A,#2563EB);

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

}

.login-card{

    width:420px;

    background:white;

    border-radius:20px;

    padding:35px;

    box-shadow:0 20px 40px rgba(0,0,0,.25);

}

.logo{

    text-align:center;

    margin-bottom:30px;

}

.logo i{

    font-size:60px;

    color:#1E3A8A;

}

.logo h2{

    font-weight:bold;

    margin-top:10px;

}

.logo p{

    color:#777;

}

.btn-login{

    width:100%;

    background:#2563EB;

    color:white;

    font-weight:bold;

    border-radius:10px;

    padding:12px;

}

.btn-login:hover{

    background:#1E40AF;

    color:white;

}

.input-group-text{

    cursor:pointer;

}

</style>

</head>

<body>

<div class="login-card">

<div class="logo">

<i class="bi bi-shop"></i>

<h2>ERP</h2>

<p>Ayam Geprek Di Ulek</p>

</div>

<form action="proses_login.php" method="POST">

<div class="mb-3">

<label class="form-label">Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<div class="input-group">

<input
type="password"
name="password"
id="password"
class="form-control"
required>

<span class="input-group-text" onclick="lihatPassword()">

<i class="bi bi-eye" id="icon"></i>

</span>

</div>

</div>

<button class="btn btn-login">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

</div>

<script>

function lihatPassword(){

let password=document.getElementById("password");

let icon=document.getElementById("icon");

if(password.type==="password"){

password.type="text";

icon.className="bi bi-eye-slash";

}else{

password.type="password";

icon.className="bi bi-eye";

}

}

</script>

</body>

</html>