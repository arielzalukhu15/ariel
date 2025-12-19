<?php
include "../../config/koneksi.php";
if(!isset($_SESSION['admin'])) header("Location: ../../index.php");

$data = mysqli_query($conn,"SELECT * FROM mahasiswa");
?>

<h3>Dashboard Admin</h3>
<a href="tambah.php">Tambah Mahasiswa</a> |
<a href="../../config/logout.php">Logout</a>

<table border="1" cellpadding="8">
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php while($m=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $m['nim'] ?></td>
<td><?= $m['nama'] ?></td>
<td>
    <a href="edit.php?id=<?= $m['id'] ?>">Edit</a> |
    <a href="hapus.php?id=<?= $m['id'] ?>">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
