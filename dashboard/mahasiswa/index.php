<?php
include __DIR__ . "/../../config/koneksi.php";

if(!isset($_SESSION['mahasiswa'])){
    header("Location: ../../index.php");
    exit;
}

$nim = $_SESSION['mahasiswa'];

$q = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($q);

if(!$data){
    echo "Data mahasiswa tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Mahasiswa</title>
<style>
body{
    font-family:Arial;
    background:#4b6cb7;
    margin:0;
    padding:0;
}
.container{
    width:400px;
    margin:100px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.3);
}
h3{
    text-align:center;
    color:#182848;
}
.data{
    margin:15px 0;
}
.data label{
    font-weight:bold;
}
a{
    display:block;
    text-align:center;
    margin-top:20px;
    background:#182848;
    color:white;
    padding:10px;
    border-radius:5px;
    text-decoration:none;
}
a:hover{
    background:#0f1b3d;
}
</style>
</head>
<body>

<div class="container">
    <h3>Dashboard Mahasiswa</h3>

    <div class="data">
        <label>NIM</label>
        <p><?= htmlspecialchars($data['nim']) ?></p>
    </div>

    <div class="data">
        <label>Nama</label>
        <p><?= htmlspecialchars($data['nama']) ?></p>
    </div>

    <a href="../../config/logout.php">Logout</a>
</div>

</body>
</html>
