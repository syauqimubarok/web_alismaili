<?php
$pageTitle = "Berita";
require '../koneksi.php';
require '../header.php';

$data = mysqli_query($conn, "
    SELECT p.*, u.username, c.name_category
FROM tb_post p
LEFT JOIN tb_user u ON p.id_user = u.id_user
LEFT JOIN tb_category c ON p.id_catpost = c.id_cat
ORDER BY p.created_at DESC

");
?>

<?php
// Ambil semua kategori dulu
$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY name_category ASC");
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Berita</h4>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Berita</a>
    </div>

<?php while($kat = mysqli_fetch_assoc($kategori)) : ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light fw-bold">
            Kategori: <?= $kat['name_category']; ?>
        </div>

        <div class="card-body">

        <?php
        $data = mysqli_query($conn, "
            SELECT p.*, u.username 
            FROM tb_post p
            LEFT JOIN tb_user u ON p.id_user = u.id_user
            WHERE p.id_catpost = '{$kat['id_cat']}'
            ORDER BY p.created_at DESC
        ");
        ?>

        <?php if(mysqli_num_rows($data) > 0): ?>

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Gambar</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['title_post']); ?></td>

                        <td>
                            <span class="badge bg-<?= $row['status']=='publish'?'success':'secondary'; ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>

                        <td>
                            <?php if($row['thumb_post']): ?>
                                <img src="../../uploads/<?= $row['thumb_post']; ?>" width="70">
                            <?php else: ?>
                                <small>No Image</small>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="edit.php?id=<?= $row['id_post']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_post']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Hapus berita ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

                </tbody>
            </table>

        <?php else: ?>
            <p class="text-muted mb-0">Belum ada berita di kategori ini.</p>
        <?php endif; ?>

        </div>
    </div>

<?php endwhile; ?>

</div>


<?php require '../footer.php'; ?>
