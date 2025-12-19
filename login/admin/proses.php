<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
include "../../config/koneksi.php";

$user = $_POST['user'];
$pass = $_POST['pass'];

$q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$user'");
$data = mysqli_fetch_assoc($q);

if($data && password_verify($pass, $data['password'])){
    $_SESSION['admin'] = $data['username'];
    header("Location: ../../dashboard/admin/index.php");
}else{
    echo "Login gagal";
}
