<?php
$pageTitle = "User";

require '../koneksi.php';
include '../header.php';

$data = mysqli_query($conn, "SELECT * FROM tb_user");
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4> Manajemen User</h4>
        <a href="tambah.php" class="btn btn-primary btn-sm">
            + Tambah User
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="text-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($user = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td class="text-center"><?= $user['id_user'] ?></td>
                            <td><?= $user['username'] ?></td>
                            <td><?= $user['email'] ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $user['id_user'] ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <a href="hapus.php?id=<?= $user['id_user'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus user ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>
