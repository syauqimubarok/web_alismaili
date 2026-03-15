<?php
include 'admin/koneksi.php';

$slug = $_GET['slug'];

$query = mysqli_query($conn, "
    SELECT tb_post.*, tb_user.username 
    FROM tb_post
    LEFT JOIN tb_user 
    ON tb_post.id_user = tb_user.id_user
    WHERE tb_post.slug_post='$slug' 
    AND tb_post.status='publish'
");

$data = mysqli_fetch_assoc($query);


if (!$data) {
    die("Berita tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $data['title_post']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require 'header.php'; ?>

<section class="py-5">
    <div class="container" style="max-width:800px;">

        <h2 class="fw-bold mb-3">
            <?= $data['title_post']; ?>
        </h2>

        <p class="text-muted mb-4">
            <?= date('d F Y', strtotime($data['created_at'])); ?> 
            | Oleh: <?= $data['username']; ?>
        </p>

        <img src="uploads/<?= $data['thumb_post']; ?>" 
             class="img-fluid rounded mb-4">

        <div style="line-height:1.8;">
            <?= $data['desc_post']; ?>
        </div>

        <a href="galeri.php" class="btn btn-secondary mt-4">
            ← Kembali ke Berita
        </a>

    </div>
</section>

<?php require 'footer.php'; ?>

</body>
</html>
