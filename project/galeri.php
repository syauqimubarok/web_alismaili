<?php
include 'admin/koneksi.php';

// Ambil berita yang publish
$query = mysqli_query($conn, "
    SELECT * FROM tb_post 
    WHERE status='publish' 
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri - PPM Al Ismaili</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .hero {
        height: 65vh;
        background: url('assets/img/pramuka.webp') center/cover no-repeat;
        position: relative;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.7), rgba(0,0,0,0.5));
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero h1 {
        color: white;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: 0.3s ease;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .card img {
        height: 240px;
        object-fit: cover;
    }

    .card-body h5 {
        font-size: 18px;
        line-height: 1.4;
    }

    .card-body p {
        font-size: 14px;
        color: #555;
    }

    .btn-primary {
        background-color: #1e267f;
        border: none;
        border-radius: 30px;
        padding: 6px 18px;
        font-size: 13px;
    }

    .btn-primary:hover {
        background-color: #141a5c;
    }
</style>
</head>

<body>

<?php require 'header.php'; ?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-overlay">
        <h1>GALERI BERITA</h1>
    </div>
</section>

<!-- ================= BERITA ================= -->
<section class="py-5">
    <div class="container">
        <div class="row">

            <?php if(mysqli_num_rows($query) > 0) : ?>
                
                <?php while($row = mysqli_fetch_assoc($query)) : ?>

                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">

                            <img src="uploads/<?= $row['thumb_post']; ?>" 
                                 class="card-img-top"
                                 alt="<?= $row['title_post']; ?>">

                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold">
                                    <?= $row['title_post']; ?>
                                </h5>

                                <small class="text-muted mb-2">
                                    <?= date('d M Y', strtotime($row['created_at'])); ?>
                                </small>

                                <p class="flex-grow-1">
                                    <?= substr(strip_tags($row['desc_post']), 0, 100); ?>...
                                </p>

                                <a href="detailberita.php?slug=<?= $row['slug_post']; ?>" 
                                   class="btn btn-primary btn-sm mt-auto">
                                   Baca Selengkapnya
                                </a>
                            </div>

                        </div>
                    </div>

                <?php endwhile; ?>

            <?php else : ?>

                <div class="col-12 text-center">
                    <h5>Belum ada berita yang dipublish.</h5>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<?php require 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
