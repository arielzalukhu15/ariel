<?php
include __DIR__ . "/../../config/koneksi.php";

if(isset($_POST['nim'])){
    mysqli_query($conn,"INSERT INTO mahasiswa (nim, nama) VALUES (
        '$_POST[nim]',
        '$_POST[nama]'
    )");
    header("Location: index.php");
}
?>

<form method="post">
    <input name="nim" placeholder="NIM" required>
    <input name="nama" placeholder="Nama" required>
    <button type="submit">Simpan</button>
</form>
