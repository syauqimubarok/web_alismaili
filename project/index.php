<?php require 'header.php';?>
   <div style="position:relative; overflow:hidden;">

  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="assets/img/perfotoan1.webp" class="d-block w-100" style="max-height:450px; object-fit:cover;">
        </div>

        <div class="carousel-item">
            <img src="assets/img/brosurpendaftaranlansdcape.jpg" class="d-block w-100" style="max-height:450px; object-fit:cover;">
        </div>

        <div class="carousel-item">
            <img src="assets/img/perfotoan1.webp" class="d-block w-100" style="max-height:450px; object-fit:cover;">
        </div>

        <div class="carousel-item">
            <img src="assets/img/brosurpendaftaranlansdcape.jpg" class="d-block w-100" style="max-height:450px; object-fit:cover;">
        </div>

    </div>
</div>
<!-- test -->
  <!-- GRADIENT NEMPEL FOTO -->
  <div style="
    position:absolute;
    left:0;
    right:0;
    bottom:0;
    height:40%;
    background:linear-gradient(to top, white, rgba(255,255,255,0));
    pointer-events:none;
  "></div>

</div>

    <section class="container text-center py-5">
    <!-- Arab besar & bold -->
    <h1 class="arabic-ruqaa fw-bold fs-3 fs-md-2 fs-lg-1 lh-sm">
        المعهد الاسماعيلي للتربية الاسلامية الحديثة
    </h1>

    <h6 class="fw-bold fs-lg-2 mb-1" style="font-size:0.9rem;">
    AL-ISMAILI MODERN ISLAMIC BOARDING SCHOOL
</h6>

    <!-- Lokasi kecil & tidak bold -->
    <p class="fw-normal" style="font-size: 0.75rem;">
    Bulubrangsi Laren Lamongan Indonesia</p>
        <p class="text-muted mx-auto" style="max-width: 800px;">
            Kami hadir untuk mencerdaskan akal dengan ilmu pengetahuan, membahagiakan hati dengan pengasuhan yang penuh kasih, dan mencerahkan jiwa dengan pancaran cahaya Al-Qur’an.</p>
    </section>

    <?php
include 'admin/koneksi.php';

$query = mysqli_query($conn, "
    SELECT * FROM tb_post 
    ORDER BY created_at DESC 
    LIMIT 3
");
?>
<section class="py-5">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Berita Terbaru</h4>
            <a href="galeri.php" class="text-decoration-none small">
                Lihat Semua →
            </a>
        </div>

        <div class="row g-4">

            <?php while($row = mysqli_fetch_assoc($query)) : ?>

                <div class="col-md-4">
                    <div class="d-flex gap-3">

                        <img src="uploads/<?= $row['thumb_post']; ?>"
                             style="width:90px; height:90px; object-fit:cover; border-radius:8px;">

                        <div>
                            <h6 class="mb-1 fw-bold" style="font-size:14px;">
                                <?= $row['title_post']; ?>
                            </h6>

                            <small class="text-muted d-block mb-2">
                                <?= date('d F Y', strtotime($row['created_at'])); ?>
                            </small>

                            <a href="detailberita.php?slug=<?= $row['slug_post']; ?>" 
                               class="text-primary small text-decoration-none">
                               Baca →
                            </a>
                        </div>

                    </div>
                </div>

            <?php endwhile; ?>

        </div>

    </div>
</section>

<section class="container-fluid py-5 position-relative"
         style="background: linear-gradient(to top, #1e267f, #ffffff00);">
            <hr>
            <span class="badge bg-dark px-4 py-2 position-absolute top-50 start-50 translate-middle">Falsafah Pondok</span>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="text-primary mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                            <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
                        </svg>
                    </div>
                    <h3>Panca Jiwa</h3>
                    <p class="text-muted small">Seluruh kehidupan di Pondok Modern Al Ismaili didasarkan pada nilai-nilai kehidupan.</p>
                    <a href="pancajiwa.php" class="btn btn-link text-primary mt-auto">Baca Selengkapnya</a>
                
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="text-primary mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                            <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
                        </svg>
                    </div>
                    <h3>Motto</h3>
                    <p class="text-muted small">Pendidikan Pondok Modern Al Ismaili menekankan pada pembentukan pribadi mukmin muslim.</p>
                    <a href="motto.php" class="btn btn-link text-primary mt-auto">Baca Selengkapnya</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="text-primary mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-globe" viewBox="0 0 16 16">
                            <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m7.5-6.923c-.67.204-1.335.82-1.887 1.855A8 8 0 0 0 5.145 4H7.5zM4.09 4a9.3 9.3 0 0 1 .64-1.539 7 7 0 0 1 .597-.933A7.03 7.03 0 0 0 2.255 4zm-.582 3.5c.03-.877.138-1.718.312-2.5H1.674a7 7 0 0 0-.656 2.5zM4.847 5a12.5 12.5 0 0 0-.338 2.5H7.5V5zM8.5 5v2.5h2.99a12.5 12.5 0 0 0-.337-2.5zM4.51 8.5a12.5 12.5 0 0 0 .337 2.5H7.5V8.5zm3.99 0V11h2.653c.187-.765.306-1.608.338-2.5zM5.145 12q.208.58.468 1.068c.552 1.035 1.218 1.65 1.887 1.855V12zm.182 2.472a7 7 0 0 1-.597-.933A9.3 9.3 0 0 1 4.09 12H2.255a7 7 0 0 0 3.072 2.472M3.82 11a13.7 13.7 0 0 1-.312-2.5h-2.49c.062.89.291 1.733.656 2.5zm6.853 3.472A7 7 0 0 0 13.745 12H11.91a9.3 9.3 0 0 1-.64 1.539 7 7 0 0 1-.597.933M8.5 12v2.923c.67-.204 1.335-.82 1.887-1.855q.26-.487.468-1.068zm3.68-1h2.146c.365-.767.594-1.61.656-2.5h-2.49a13.7 13.7 0 0 1-.312 2.5m2.802-3.5a7 7 0 0 0-.656-2.5H12.18c.174.782.282 1.623.312 2.5zM11.27 2.461c.247.464.462.98.64 1.539h1.835a7 7 0 0 0-3.072-2.472c.218.284.418.598.597.933M10.855 4a8 8 0 0 0-.468-1.068C9.835 1.897 9.17 1.282 8.5 1.077V4z"/>
                        </svg>
                    </div>
                    <h3>Panca Jangka</h3>
                    <p class="text-muted small">Panca Jangka merupakan program kerja Pondok untuk mewujudkan upaya pengembangan.</p>
                    <a href="pancajangka.php" class="btn btn-link text-primary mt-auto">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 text-white" style="background:#1e267f;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0 text-center">
                    <img src="assets/img/bapakpimpinan.png" class="img-fluid rounded shadow pimpinan-img" alt="Pimpinan Pondok">
                </div>
                <div class="col-md-7">
                    <h2 class="fw-bold mt-3" style="color:#ffc107; border-4 ps-3">PIMPINAN PONDOK</h2>
                    <p class="pimpinan-quote">
                      "Selamat datang di Pondok Pesantren Modern Al Ismaili. Lembaga kami lebih dari sekadar tempat menuntut ilmu; ini adalah komunitas pembelajaran yang dinamis di mana santri dan guru hidup berdampingan dalam harmoni. Dengan dipandu oleh nilai-nilai utama kami yaitu keikhlasan, kesederhanaan, dan kemandirian, kami berupaya membentuk karakter yang mulia dan keunggulan akademik, menciptakan generasi yang berakar kuat pada tradisi Islami namun siap menghadapi tantangan dunia modern."</p>
                    <h6 class="fw-bold mt-3" style="color:#ffc107;">Dr. KH. Shobahussurur Syamsi,M.A. & H. Hilal Syamsi,M.A</h6>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-5">

  <!-- VISI -->
<div style="margin-bottom:30px;">
    <div style="
      background: #ffd900;
      color: #1e267f;
      font-weight: bold;
      border-radius: 8px 8px 0 0;
      font-size: 18px;

      display: flex;             /* pakai flex supaya mudah center */
      justify-content: center;   /* horizontal center */
      align-items: center;       /* vertical center */
      height: 60px;              /* tinggi kotak kuning */
      width: 100%;               /* lebar sama kotak biru */
      box-sizing: border-box;    /* padding dihitung di lebar */
    ">
      VISI
    </div>

    <div style="
      background: #1e267f; /* biru tua */
      color: white; /* supaya teks terlihat */
      padding: 20px;
      border-radius: 0 8px 8px 8px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      font-size: 16px;
      line-height: 1.8;
    ">
      "Menjadi pusat keunggulan pendidikan Islam modern yang integratif, guna mencetak generasi pemimpin yang bertaqwa, berwawasan global, dan berkarakter luhur."
    </div>
  </div>

  <!-- MISI -->
  <div style="margin-bottom:30px;">
    <div style="
      background: #ffd900;
      color: #1e267f;
      font-weight: bold;
      border-radius: 8px 8px 0 0;
      font-size: 18px;

      display: flex;             /* pakai flex supaya mudah center */
      justify-content: center;   /* horizontal center */
      align-items: center;       /* vertical center */
      height: 60px;              /* tinggi kotak kuning */
      width: 100%;               /* lebar sama kotak biru */
      box-sizing: border-box;    /* padding dihitung di lebar */
    ">
      VISI
    </div>

    <div style="
      background: #1e267f; /* biru tua */
      color: white; /* supaya teks terlihat */
      padding: 20px;
      border-radius: 0 8px 8px 8px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      font-size: 16px;
      line-height: 1.8;
    ">
      <ol>
        <li>Integrasi Ilmu: Memadukan Kitab Kuning dengan sains dan teknologi modern.</li>
        <li>Kemandirian: Membentuk santri kreatif dan inovatif.</li>
        <li>Karakter Panca Jiwa: Ikhlas, sederhana, berdikari, ukhuwah, dan berpikir bebas bertanggung jawab.</li>
        <li>Penguasaan Bahasa: Lingkungan aktif bahasa Arab dan Inggris.</li>
      </ol>
    </div>
  </div>

  <!-- TUJUAN -->
  <div style="margin-bottom:30px;">
    <div style="
      background: #ffd900;
      color: #1e267f;
      font-weight: bold;
      border-radius: 8px 8px 0 0;
      font-size: 18px;

      display: flex;             /* pakai flex supaya mudah center */
      justify-content: center;   /* horizontal center */
      align-items: center;       /* vertical center */
      height: 60px;              /* tinggi kotak kuning */
      width: 100%;               /* lebar sama kotak biru */
      box-sizing: border-box;    /* padding dihitung di lebar */
    ">
      VISI
    </div>

    <div style="
      background: #1e267f; /* biru tua */
      color: white; /* supaya teks terlihat */
      padding: 20px;
      border-radius: 0 8px 8px 8px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      font-size: 16px;
      line-height: 1.8;
    ">
      <ol>
        <li>Kualitas Ulama-Cendekia: Lulusan mutafaqqih fiddin dan unggul akademik.</li>
        <li>Kepemimpinan: Kader pemimpin umat berintegritas.</li>
        <li>Pengabdian Masyarakat: Dakwah sejuk dan manfaat nyata bagi umat.</li>
      </ol>
    </div>
  </div>

</div>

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
