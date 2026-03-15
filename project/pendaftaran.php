<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran - Al Ismaili</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; }
        
                <?php require 'header.php'; ?>

<main class="container my-5">
  <div class="row g-4">

    <!-- CARD 1 -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden">

        <img src="assets/img/pendaftarankmi.png" class="w-100" style="height:320px; object-fit:cover;">

        <div class="position-absolute bottom-0 start-0 w-100 p-4" 
             style="background:linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0)); color:white;">

          <h5 class="fw-bold">PENDAFTARAN KMI</h5>
          <p class="small mb-1">(Kulliyatu Mu'alimin Al Islamiyah)</p>
          <p class="small">Informasi pendaftaran santri baru 2026/2027</p>

          <a href="brosurkmi.php" class="btn btn-sm btn-outline-light">Baca Selengkapnya</a>
        </div>

      </div>
    </div>


    <!-- CARD 2 -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden">

        <img src="assets/img/pendaftaranmit.png" class="w-100" style="height:320px; object-fit:cover;">

        <div class="position-absolute bottom-0 start-0 w-100 p-4" 
             style="background:linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0)); color:white;">

          <h5 class="fw-bold">PENDAFTARAN MIT</h5>
          <p class="small mb-1">MI Terpadu Al Ismaili</p>
          <p class="small">Informasi pendaftaran santri baru 2026/2027</p>

          <a href="brosurmit.php" class="btn btn-sm btn-outline-light">Baca Selengkapnya</a>
        </div>
      
      </div>
    </div>

     
    <!-- CARD 3 -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden">

        <img src="assets/img/pendaftarankmi.png" class="w-100" style="height:320px; object-fit:cover;">

        <div class="position-absolute bottom-0 start-0 w-100 p-4" 
             style="background:linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0)); color:white;">

          <h5 class="fw-bold">ALAMAT & KONTAK</h5>
          <p class="small mb-1">Hubungi Kami</p>
          <p class="small">Informasi lengkap pendaftaran santri baru</p>

          <a href="kontak.php" class="btn btn-sm btn-outline-light">Baca Selengkapnya</a>
        </div>

      </div>
    </div>

  </div>
</main>
        

<?php require 'footer.php';?>
</body>
</html>