<?php

include "koneksi/koneksi.php";

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#eceff1;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{

    width:350px;

    background:#fff;

    padding:30px;

    border-radius:10px;

    box-shadow:0 5px 15px rgba(0,0,0,.2);

}

.login-box h2{

    text-align:center;

    color:#3f51b5;

    margin-bottom:25px;

}

.input{

    margin-bottom:18px;

}

.input label{

    display:block;

    margin-bottom:6px;

    font-weight:bold;

}

.input input{

    width:100%;

    padding:10px;

    border:1px solid #ccc;

    border-radius:5px;

}

button{

    width:100%;

    padding:12px;

    background:#3f51b5;

    color:white;

    border:none;

    border-radius:5px;

    cursor:pointer;

    font-size:16px;

}

button:hover{

    background:#283593;

}

</style>

</head>

<body>

<div class="login-box">

<h2>Login Admin</h2>

<form action="" method="POST">

<div class="input">

<label>Username</label>

<input
type="text"
name="username"
placeholder="Masukkan Username"
required>

</div>

<div class="input">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Masukkan Password"
required>

</div>

<button type="submit" name="login">
LOGIN
</button>

</form>

</div>

</body>

</html>