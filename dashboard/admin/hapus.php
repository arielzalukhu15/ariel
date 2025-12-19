<?php
include __DIR__ . "/../../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

header("Location: index.php");
