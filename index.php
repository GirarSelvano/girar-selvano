<?php
include "koneksi/koneksi.php";

// Data Event
$sql = "SELECT event.*, kategori.nama_kategori
        FROM event
        INNER JOIN kategori
        ON event.id_kategori = kategori.id_kategori
        ORDER BY event.tanggal_mulai";

$dataEvent = mysqli_query($conn, $sql);

// Statistik
function jumlahData($conn, $query){
    $hasil = mysqli_query($conn,$query);
    return mysqli_fetch_assoc($hasil)['total'];
}

$totalEvent      = jumlahData($conn,"SELECT COUNT(*) AS total FROM event");
$totalKategori   = jumlahData($conn,"SELECT COUNT(*) AS total FROM kategori");
$totalAkan       = jumlahData($conn,"SELECT COUNT(*) AS total FROM event WHERE status='akan_datang'");
$totalBerjalan   = jumlahData($conn,"SELECT COUNT(*) AS total FROM event WHERE status='berlangsung'");
$totalSelesai    = jumlahData($conn,"SELECT COUNT(*) AS total FROM event WHERE status='selesai'");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Smart Event</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Verdana,sans-serif;
}

body{
    background:#eef2f7;
}

nav{
    background:#3f51b5;
    color:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 60px;
}

nav h2{
    font-size:28px;
}

nav a{
    color:#fff;
    text-decoration:none;
    background:#283593;
    padding:10px 18px;
    border-radius:5px;
}

.banner{

    background:url("gambar/event.png") center/cover;

    height:420px;

    display:flex;

    justify-content:center;

    align-items:center;

    text-align:center;

    position:relative;
}

.banner::before{

    content:"";

    position:absolute;

    inset:0;

    background:rgba(0,0,0,.55);

}

.banner div{

    position:relative;

    color:white;

}

.banner h1{

    font-size:55px;

    margin-bottom:20px;

}

.banner p{

    font-size:20px;

}

.statistik{

    width:90%;

    margin:-45px auto 40px;

    display:grid;

    grid-template-columns:repeat(5,1fr);

    gap:20px;

}

.box{

    background:white;

    text-align:center;

    padding:20px;

    border-radius:10px;

    box-shadow:0 5px 12px rgba(0,0,0,.1);

}

.box h2{

    color:#3f51b5;

    font-size:35px;

}

.container{

    width:90%;

    margin:auto;

    padding-bottom:50px;

}

.container h2{

    margin-bottom:25px;

}

.grid{

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));

    gap:25px;

}

.card{

    background:white;

    border-radius:10px;

    overflow:hidden;

    box-shadow:0 5px 12px rgba(0,0,0,.1);

}

.card img{

    width:100%;

    height:220px;

    object-fit:cover;

}

.card-body{

    padding:18px;

}

.card-body h3{

    color:#3f51b5;

    margin-bottom:10px;

}

.card-body p{

    margin:8px 0;

}

.btn{

    display:inline-block;

    margin-top:15px;

    background:#3f51b5;

    color:white;

    padding:10px 18px;

    text-decoration:none;

    border-radius:5px;

}

footer{

    background:#3f51b5;

    color:white;

    text-align:center;

    padding:20px;

}

</style>

</head>

<body>

<nav>

<h2>Smart Event</h2>

<a href="login.php">Login</a>

</nav>

<section class="banner">

<div>

<h1>SMART EVENT CAMPUS</h1>

<p>Temukan seminar, workshop, dan kegiatan kampus terbaru.</p>

</div>

</section>

<section class="statistik">

<div class="box">
<h2><?= $totalEvent ?></h2>
<p>Total Event</p>
</div>

<div class="box">
<h2><?= $totalKategori ?></h2>
<p>Kategori</p>
</div>

<div class="box">
<h2><?= $totalAkan ?></h2>
<p>Akan Datang</p>
</div>

<div class="box">
<h2><?= $totalBerjalan ?></h2>
<p>Berlangsung</p>
</div>

<div class="box">
<h2><?= $totalSelesai ?></h2>
<p>Selesai</p>
</div>

</section>

<div class="container">

<h2>Daftar Event</h2>

<div class="grid">

<?php while($event = mysqli_fetch_assoc($dataEvent)){ ?>

<div class="card">

<?php
$gambar = (!empty($event['poster']))
        ? "assets/upload/".$event['poster']
        : "gambar/no-image.png";
?>

<img src="<?= $gambar ?>">

<div class="card-body">

<h3><?= $event['nama_event']; ?></h3>

<p><b>Kategori :</b> <?= $event['nama_kategori']; ?></p>

<p><b>Tanggal :</b>
<?= date('d-m-Y',strtotime($event['tanggal_mulai'])); ?>
</p>

<p><b>Lokasi :</b> <?= $event['lokasi']; ?></p>

<p>
<?= substr($event['deskripsi'],0,120); ?>...
</p>

<a class="btn"
href="detail_event.php?id=<?= $event['id_event']; ?>">
Detail Event
</a>

</div>

</div>

<?php } ?>

</div>

</div>

<footer>

Copyright &copy; 2026 Smart Event

</footer>

</body>
</html>