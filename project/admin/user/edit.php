<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tb_user WHERE id_user='$id'");
$user = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    mysqli_query($conn, "UPDATE tb_user SET username='$username', email='$email' WHERE id_user='$id'");
    header('Location: index.php');
}
?>

<h2>Edit User</h2>

<form method="POST">
    Username: <input type="text" name="username" value="<?= $user['username'] ?>" required><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>" required><br>
    <button type="submit" name="submit">Simpan</button>
</form>
