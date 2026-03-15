<?php
require '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tb_post WHERE id_post='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $judul  = $_POST['title_post'];
    $slug   = strtolower(str_replace(' ', '-', $judul));
    $isi    = $_POST['desc_post'];
    $cat    = $_POST['id_catpost'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        UPDATE tb_post SET
        title_post='$judul',
        slug_post='$slug',
        desc_post='$isi',
        id_catpost='$cat',
        status='$status'
        WHERE id_post='$id'
    ");

    header("Location: index.php");
    exit;
}

$pageTitle = "Edit Berita";
require '../header.php';

$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY name_category ASC");
?>

<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card shadow border-0">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Berita</h5>
    </div>

    <div class="card-body p-4">
        <form method="post">

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul</label>
                <input 
                    type="text" 
                    name="title_post" 
                    class="form-control"
                    value="<?= htmlspecialchars($row['title_post']); ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="id_catpost" class="form-select" required>
                    <?php while($k=mysqli_fetch_assoc($kategori)): ?>
                        <option 
                            value="<?= $k['id_cat']; ?>"
                            <?= $row['id_catpost']==$k['id_cat']?'selected':''; ?>
                        >
                            <?= $k['name_category']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Isi Berita</label>
                <textarea 
                    name="desc_post" 
                    class="form-control" 
                    rows="6"
                    required
                ><?= htmlspecialchars($row['desc_post']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="publish" <?= $row['status']=='publish'?'selected':''; ?>>Publish</option>
                    <option value="draft" <?= $row['status']=='draft'?'selected':''; ?>>Draft</option>
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="index.php" class="btn btn-light">Batal</a>
                <button type="submit" name="update" class="btn btn-warning">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>

</div>
</div>
</div>

<?php require '../footer.php'; ?>
