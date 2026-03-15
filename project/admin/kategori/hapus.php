<?php
require '../koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tb_category WHERE id_cat='$id'");

header("Location: index.php");
