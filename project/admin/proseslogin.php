<?php
session_start();              // 1. Hidupkan session
include "koneksi.php";        // 2. Panggil koneksi DB

// 3. Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// 4. Ambil data user berdasarkan username
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$username'");
$user  = mysqli_fetch_assoc($query);

// 5. Cek user & password
if ($user && password_verify($password, $user['password'])) {

    // 6. Login berhasil → simpan session
    $_SESSION['login']    = true;
    $_SESSION['id_user']  = $user['id_user'];
    $_SESSION['username'] = $user['username'];

    // 7. Masuk dashboard
    header("Location: dashboard.php");
    exit;

} else {

    // 8. Login gagal
    $_SESSION['error'] = "Username atau Password salah";
    header("Location: login.php");
    exit;
}
