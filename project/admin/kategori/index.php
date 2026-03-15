<?php
$pageTitle = "Kategori";
require '../koneksi.php';
include '../header.php';



$query = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY id_cat DESC");
?>

<!-- CONTENT -->
<div class="card shadow-sm border-0">
    <div class="card-body">


        <!-- HEADER HALAMAN -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-semibold">📂 Data Kategori</h5>
            <a href="tambah.php" class="btn btn-primary btn-sm">
                + Tambah Kategori
            </a>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-medium">
                            <?= htmlspecialchars($row['name_category']); ?>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id_cat']; ?>" 
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_cat']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus kategori ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Belum ada data kategori
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require '../footer.php'; ?>
