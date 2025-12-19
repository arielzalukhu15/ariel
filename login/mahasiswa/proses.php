<?php
include "../../config/koneksi.php";

$nim = $_POST['nim'];

$q = mysqli_query($conn,"SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($q);

if($data){
    $_SESSION['mahasiswa'] = $data['nim'];
    header("Location: ../../dashboard/mahasiswa/index.php");
}else{
    echo "NIM tidak terdaftar";
}
