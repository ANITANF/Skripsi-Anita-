<?php
// Jika nanti ingin menggunakan session:
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- CSS -->
  <link rel="stylesheet" href="asset/css/style.css">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <!-- favicon -->
  <link rel="shortcut icon" href="asset/img/logo.png" type="image/x-icon">
  <!-- Box Icons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <title>Miftahul Huda</title>
</head>

<body>
  <div class="navbar">
    <div class="img">
      <img src="asset/img/logo.png" alt="Logo">
      <span class="logo">Miftahul Huda</span>
    </div>
    <span class="menu-toggle" onclick="toggleMenu()">
      <box-icon name='menu'></box-icon>
    </span>
    <ul id="nav-links">
      <li><a href="index.php">Beranda</a></li>
      <li><a href="profile.php">Profil Pesantren</a></li>
      <li><a href="pendidikan.php">Program Pendidikan</a></li>
      <li><a href="kegiatan.php">Kegiatan Santri</a></li>
      <li><a href="daftarSantri.php">Pendaftaran Santri</a></li>
      <li><a href="pembayaran.php">Pembayaran</a></li>
      <li><a href="DetailPembayaran.php">Detail Pembayaran</a></li>
      <li><a href="pusatInfotmasi.php">Pusat Informasi</a></li>
      <li><a href="kontak.php">Kontak</a></li>
    </ul>
  </div>
  <section>
    <div class="hero">
      <img src="asset/img/mahad.png" alt="Hero Image">
      <h2>
        Ponpes Miftahul Huda Pangatikan
      </h2>
    </div>
    <div id=" home" class="container py-5">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div id="berandaCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="asset/img/home.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Beranda Image 1">
              </div>
              <div class="carousel-item">
                <img src="asset/img/home2.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Beranda Image 2">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#berandaCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#berandaCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>

        <div class="col-md-6">
          <p class="lead">
            Selamat datang di <strong>Pondok Pesantren Miftahul Huda</strong>, tempat pendidikan berbasis keislaman
            yang
            memadukan ilmu agama dan duniawi untuk mencetak generasi unggul. Di pesantren ini, kami menjunjung tinggi
            nilai-nilai keimanan, akhlak, dan wawasan global.
          </p>
          <p>
            Bersama kami, Anda akan menemukan lingkungan belajar yang kondusif, kegiatan yang bermanfaat,
            serta komunitas yang mendukung pengembangan karakter setiap santri.
          </p>
        </div>
      </div>
    </div>
  </section>



  <footer class="footer-bg text-light">
    <div class="container py-5">
      <div class="row">
        <div class="col-md-4 footer-logo">
          <img src="asset/img/logo.png" alt="Logo Perusahaan">
          <div class="social-icons">
            <a href="#" class="footer-link me-2" aria-label="Instagram">
              <i class='bx bxl-instagram-alt'></i>
            </a>
            <a href="#" class="footer-link me-2" aria-label="Facebook">
              <i class='bx bxl-facebook-circle'></i>
            </a>
            <a href="#" class="footer-link me-2" aria-label="Twitter">
              <i class='bx bxl-twitter'></i>
            </a>
            <a href="#" class="footer-link" aria-label="YouTube">
              <i class='bx bxl-youtube'></i>
            </a>
          </div>
        </div>

        <div class="col-md-4">
          <h5>Hubungi Kami</h5>
          <table class="contact-table">
            <tr>
            </tr>
          <tr>
                <td><i class='bx bxs-envelope'></i></td>
                <td>Email: <a href="mailto:mentrimudapangatikan@gmail.com" class="footer-link">
                    mentrimudapangatikan@gmail.com
                  </a></td>
              </tr>
              <tr>
                <td><i class='bx bxs-envelope'></i></td>
                <td>Email: <a href="mailto:miftahulhudapangatika@gmail.com" class="footer-link">
                    miftahulhudapangatika@gmail.com
                  </a></td>
              </tr>
            <tr>
              <td><i class='bx bxs-phone'></i></td>
              <td>Telp:
                <a href="https://wa.me/628317925688" class="footer-link">
                  083179252688
                </a>
              </td>
            </tr>
          </table>
        </div>


        <div class="col-md-4">
          <h5 class="mb-2">Tautan Cepat</h5>
          <ul class="list-unstyled">
            <li>
              <a href="index.html" class="footer-link" aria-label="Beranda">
                <i class='bx bx-chevron-right'></i> Beranda
              </a>
            </li>
            <li>
              <a href="profile.html" class="footer-link" aria-label="Profil Pesantren">
                <i class='bx bx-chevron-right'></i> Profil Pesantren
              </a>
            </li>
            <li>
              <a href="pendidikan.html" class="footer-link" aria-label="Promo Menarik">
                <i class='bx bx-chevron-right'></i> Program Pendidikan
            </li>
            <li>
              <a href="kegiatan.html" class="footer-link" aria-label="Kegiatan Santri">
                <i class='bx bx-chevron-right'></i> Kegiatan Santri
              </a>
            </li>
            <li>
              <a href="pusatInfotmasi.html" class="footer-link" aria-label="Kegiatan Santri">
                <i class='bx bx-chevron-right'></i> pusat Informasi
              </a>
            </li>
            <li>
              <a href="kontak.html" class="footer-link" aria-label="Kontak">
                <i class='bx bx-chevron-right'></i> Kontak
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom text-center py-3">
      <p>&copy; 2024 Miftahul Huda All rights reserved </p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
  <!-- Custom JS -->
  <script src="asset/js/app.js"></script>
</body>

</html>