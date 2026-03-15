<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../koneksi.php';


if (isset($_POST['simpan'])) {
    $id_user = 1; // nanti bisa dari $_SESSION
    $judul   = $_POST['title_post'];
    $slug    = strtolower(str_replace(' ', '-', $judul));
    $isi     = $_POST['desc_post'];
    $cat     = $_POST['id_catpost'];
    $status  = $_POST['status'];

    // === UPLOAD FOTO BERITA ===
$thumb = null;

if (!empty($_FILES['thumb_post']['name'])) {
    $ext = pathinfo($_FILES['thumb_post']['name'], PATHINFO_EXTENSION);
    $thumb = 'berita_' . time() . '.' . $ext;

    move_uploaded_file(
        $_FILES['thumb_post']['tmp_name'],'../../uploads/' . $thumb
    );
}




    mysqli_query($conn, "
    INSERT INTO tb_post 
    (id_user, title_post, slug_post, desc_post, id_catpost, status, thumb_post)
    VALUES
    ('$id_user', '$judul', '$slug', '$isi', '$cat', '$status', '$thumb')");


   

    header("Location: index.php");
    exit;
}

$pageTitle = "Tambah Berita";
require '../header.php';

$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY name_category ASC");
?>

<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card shadow border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Tambah Berita</h5>
    </div>

    <div class="card-body p-4">
        <form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label fw-semibold">Judul</label>
        <input type="text" name="title_post" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <select name="id_catpost" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while($k=mysqli_fetch_assoc($kategori)): ?>
                <option value="<?= $k['id_cat']; ?>">
                    <?= $k['name_category']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Isi Berita</label>
        <textarea name="desc_post" class="form-control" rows="6" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Foto Berita</label>
        <input type="file" name="thumb_post" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select">
            <option value="publish">Publish</option>
            <option value="draft">Draft</option>
        </select>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">
        Simpan
    </button>

</form>

    </div>
</div>

</div>
</div>
</div>

<?php require '../footer.php'; ?>
