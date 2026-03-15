<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Matikan cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>



<?php
$pageTitle = "Dashboard";
include "header.php";

// total berita
$qBerita = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_post");
$totalBerita = mysqli_fetch_assoc($qBerita)['total'];

// total kategori
$qKategori = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_category");
$totalKategori = mysqli_fetch_assoc($qKategori)['total'];

// total user
$qUser = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_user");
$totalUser = mysqli_fetch_assoc($qUser)['total'];
?>


            <!-- STAT CARDS -->
<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Berita</h6>
                <h3><?= $totalBerita ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Kategori</h6>
                <h3><?= $totalKategori ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>User</h6>
                <h3><?= $totalUser ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Status</h6>
                <h3 class="text-success">Online</h3>
            </div>
        </div>
    </div>

</div>


            <!-- WELCOME -->
            <div class="card welcome-card mt-4">
                <div class="card-body">
                    <h5>Selamat datang di Dashboard Admin</h5>
                    <p class="mb-0">
                        Gunakan menu di sebelah kiri untuk mengelola berita, kategori, dan user.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
