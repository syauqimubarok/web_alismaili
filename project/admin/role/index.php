<?php
include '../../koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM tb_role");
?>

<h2>Data Role</h2>
<a href="tambah.php">+ Tambah Role</a>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Nama Role</th>
    <th>Aksi</th>
</tr>
<?php $no=1; while($r = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $r['nama_role'] ?></td>
    <td>
        <a href="edit.php?id=<?= $r['id_role'] ?>">Edit</a>
        <a href="hapus.php?id=<?= $r['id_role'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
