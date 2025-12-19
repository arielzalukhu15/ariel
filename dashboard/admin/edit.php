<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
include __DIR__ . "/../../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];

// ambil data lama
$q = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if(!$data){
    echo "Data tidak ditemukan";
    exit;
}

// proses update
if(isset($_POST['nim'])){
    $nim  = $_POST['nim'];
    $nama = $_POST['nama'];

    mysqli_query($conn, "UPDATE mahasiswa SET
        nim='$nim',
        nama='$nama'
        WHERE id='$id'
    ");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Mahasiswa</title>
<style>
body{font-family:Arial;background:#f4f4f4;}
.box{
    width:300px;
    margin:80px auto;
    background:white;
    padding:20px;
    border-radius:8px;
}
input,button{
    width:100%;
    padding:8px;
    margin:6px 0;
}
</style>
</head>
<body>

<div class="box">
<h3>Edit Mahasiswa</h3>

<form method="post">
    <input type="text" name="nim" value="<?= $data['nim'] ?>" required>
    <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
    <button type="submit">Update</button>
</form>

<a href="index.php">← Kembali</a>
</div>

</body>
</html>
