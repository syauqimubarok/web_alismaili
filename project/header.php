<?php
$siteUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http')
         . '://' . $_SERVER['HTTP_HOST']
         . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Al-Ismaili Boarding School</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Arab -->
<link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= $siteUrl ?>/assets/css/style.css">

<style>
body {
  <?php echo $siteUrl; ?>
  padding-top: 90px; /* supaya konten tidak ketutup navbar */
}

.arabic-ruqaa {
  font-family: 'Aref Ruqaa', serif;
  font-size: 16px;
  letter-spacing: 0.5px;
}

.navbar-brand small {
  font-size: 12px;
}

.school-name {
  font-size: 15px;
  font-weight: 600;
  letter-spacing: 0.8px;
}

.navbar-nav .nav-link {
  font-size: 14px;
  font-weight: 500;
  margin-left: 10px;
  margin-right: 10px;
}

.navbar {
  padding: 12px 0;
}

</style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center gap-2" href="#">
  
  <img src="<?= $siteUrl ?>/assets/img/logopondok.png" width="45">

<div class="text-start">

  <div class="arabic-ruqaa fw-bold" style="font-size:12px;">
    المعهد الاسماعيلي للتربية الاسلامية الحديثة
  </div>

  <div style="font-size:8px;" class="fw-semibold d-block d-lg-block">
  AL-ISMAILI MODERN ISLAMIC BOARDING SCHOOL
</div>

<style>
@media (min-width:992px){
  .fw-semibold{font-size:16px !important;}
}
</style>

  <small class="text-muted d-none d-lg-block">
    Lamongan, Jawa Timur, Indonesia
  </small>

</div>

</a>
    <!-- TOGGLE MOBILE -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="pendaftaran.php">Pendaftaran</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>

      <!-- SEARCH -->
      <form class="d-flex ms-lg-3 mt-2 mt-lg-0">
        <input class="form-control form-control-sm" type="search" placeholder="Search">
        <button class="btn btn-outline-success btn-sm ms-2">Search</button>
      </form>
    </div>

  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>