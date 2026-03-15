<!DOCTYPE html>
<html lang="id">
    <?php require 'header.php'; ?>

<head>
    <meta charset="UTF-8">
    <title>Kontak | PPM Al Ismaili</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .hero {
            background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),
                        url("assets/img/mentahan.webp") center/cover no-repeat;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero h1 {
            color: #fff;
            font-size: 3rem;
            font-weight: bold;
        }

        .contact-box {
            background: #c9f3f1;
            padding: 30px;
            border-radius: 10px;
        }

        footer {
            border-top: 1px solid #ddd;
            padding: 40px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<!-- HERO -->
<section class="hero">
    <h1>Kontak</h1>
</section>

<!-- KONTAK -->
<section class="container my-5">
    <div class="row g-4 align-items-center">

        <!-- KIRI -->
        <div class="col-md-4">
            <div class="contact-box">
                <div class="mb-4">
                    <i class="bi bi-envelope fs-2"></i>
                    <h5 class="mt-2">Email</h5>
                    <p>alismaili@gmail.com</p>
                </div>

                <div class="mb-4">
                    <i class="bi bi-whatsapp fs-2"></i>
                    <h5 class="mt-2">Whatsapp</h5>
                    <p>085748023671</p>
                </div>

                <div>
                    <i class="bi bi-geo-alt fs-2"></i>
                    <h5 class="mt-2">Alamat Pondok</h5>
                    <p>
                        Ds. Bulubrangsi Kec. Laren Kab. Lamongan <br>
                        Jawa Timur 62262
                    </p>
                </div>
            </div>
        </div>

        <!-- KANAN -->
        <div class="col-md-8">
            <img src="assets/img/brosurpendaftaran.webp" class="img-fluid rounded shadow">
        </div>

    </div>
</section>

<?php require 'footer.php';?>
</body>
</html>