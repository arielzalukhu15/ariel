<?php
$conn = mysqli_connect("localhost","root","root","presensi_db");
if(!$conn){
    die("Koneksi gagal");
}
session_start();
