<?php
require '../koneksi.php';

// LOGIC HARUS DI ATAS
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    mysqli_query($conn, "INSERT INTO tb_category (name_category) VALUES ('$nama')");
    header("Location: index.php"); // BALIK KE LIST KATEGORI
    exit;
}

// BARU PANGGIL LAYOUT
$pageTitle = "Tambah Kategori";
require '../header.php';
?>


<div class="container-fluid">

    <!-- Breadcrumb -->
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        Tambah Kategori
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

                                required
                            >
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="index.php" class="btn btn-light">
                                Kembali
                            </a>
                            <button 
                                type="submit" 
                                name="simpan" 
                                class="btn btn-primary px-4"
                            >
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
