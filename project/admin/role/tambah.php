<?php
include '../../koneksi.php';
if(isset($_POST['simpan'])){
    $role = $_POST['nama_role'];
    mysqli_query($conn,"INSERT INTO tb_role VALUES(NULL,'$role')");
    header("Location: index.php");
}
?>

<form method="post">
    <input type="text" name="nama_role" placeholder="Nama Role" required>
    <button name="simpan">Simpan</button>
</form>
