<?php
require '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM tb_post WHERE id_post='$id'");

header("Location: index.php");
exit;
