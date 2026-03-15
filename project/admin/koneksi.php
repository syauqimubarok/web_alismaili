<?php
$servername = "localhost";
$username   = "arinnapr_userdevsyauqi";
$password   = "4v1DfycnRDBI";
$database   = "arinnapr_umladevsyauqi";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
