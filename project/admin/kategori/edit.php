<?php
require '../koneksi.php';

// ambil id
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// ambil data kategori
$data = mysqli_query($conn, "SELECT * FROM tb_category WHERE id_cat='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header("Location: index.php");
    exit;
}

// proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    mysqli_query($conn, "UPDATE tb_category SET name_category='$nama' WHERE id_cat='$id'");
    header("Location: index.php");
    exit;
}

$pageTitle = "Edit Kategori";
require '../header.php';
?>


<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        Edit Kategori
                    </h5>
                </div>

                <div class="card-body p-4">
                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Kategori
                            </label>
                            <input 
                                type="text" 
                                name="nama" 
                                class="form-control form-control-lg"
                                value="<?= htmlspecialchars($row['name_category']); ?>"
                                required
                            >
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="index.php" class="btn btn-light">
                                Batal
                            </a>
                            <button 
                                type="submit" 
                                name="update" 
                                class="btn btn-warning px-4"
                            >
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
