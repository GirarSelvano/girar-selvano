<?php
session_start();
include "koneksi/koneksi.php";

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        $_SESSION['login'] = true;
        $_SESSION['id_admin'] = $admin['id_admin'];
        $_SESSION['nama'] = $admin['nama'];

        header("Location: admin/dashboard.php");
        exit;

    } else {
        $pesan = "Email atau Password tidak sesuai!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:linear-gradient(135deg,#5c6bc0,#3949ab);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:360px;
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.3);
}

.container h2{
    text-align:center;
    color:#3949ab;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:15px;
}

.input-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
}

.input-group input:focus{
    border-color:#3949ab;
}

button{
    width:100%;
    padding:12px;
    background:#3949ab;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#283593;
}

.error{
    background:#ffebee;
    color:#d32f2f;
    padding:10px;
    border-radius:5px;
    margin-bottom:15px;
    text-align:center;
}

</style>

</head>
<body>

<div class="container">

<h2>LOGIN ADMIN</h2>

<?php
if($pesan!=""){
    echo "<div class='error'>$pesan</div>";
}
?>

<form method="POST">

<div class="input-group">
<input
type="email"
name="email"
placeholder="Masukkan Email"
required>
</div>

<div class="input-group">
<input
type="password"
name="password"
placeholder="Masukkan Password"
required>
</div>

<button type="submit">Masuk</button>

</form>

</div>

</body>
</html>