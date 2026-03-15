<?php
session_start();
require '../koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id_role  = $_POST['id_role'];

    $query = mysqli_query($conn, "
        INSERT INTO tb_user (nama, username, password, id_role)
        VALUES ('$nama', '$username', '$password', '$id_role')
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan user: " . mysqli_error($conn);
    }
}
?>


<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah User</h5>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <h3>Tambah User</h3>

<form method="post">

    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="id_role" class="form-select" required>
            <option value="">-- Pilih Role --</option>
            <option value="1">Admin</option>
            <option value="2">Editor</option>
        </select>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">
        Simpan User
    </button>

    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>


</body>
</html>
