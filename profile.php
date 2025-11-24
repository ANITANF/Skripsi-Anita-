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
  <nav class="navbar">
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
  </nav>

  <section>
    <div class="hero bg-light">
      <img src="asset/img/mahad.png" alt="Hero Image">
    </div>
    <div id="profil" class="bg-light">
      <div class="container">
        <h2 class="text-center mb-4">Profil Pesantren</h2>
        <div class="row pb-5">
          <div class="col-md-6">
            <img src="asset/img/profile.jpg" class="img-fluid rounded shadow mb-3" alt="Profil Pesantren">
          </div>
          <div class="col-md-6">
            <p>
              Pesantren Miftahul-Huda merupakan lembaga pendidikan Islam yang dengan segala kekurangan dan kelebihannya
              senantiasa mengupayakan agar para Santri mampu berakhlaqul-karimah dan mendapatkan ilmu yang bermanfa'at
              serta dapat hidup mandiri.
            </p>
            <p>
              Pondok Pesantren Miftahul Huda Pangatikan didirikan atas perintah Murobby (Guru Besar) dari Pondok
              Pesantren
              Miftahul Huda Manonjaya, Tasikmalaya (Pusat), yaitu Ceu Hj. Daliyah Mutiara Affandy. Perintah tersebut
              ditujukan kepada putri pertamanya, Ustadzah Eka kamilatul huda, untuk mendirikan pesantren sebagai wadah
              pendidikan
              bagi tiga anaknya: satu laki-laki dan dua perempuan.
            </p>
          
            <!-- <p>
              Pada tahun 2024, Pondok Pesantren Miftahul Huda Pangatikan telah memasuki usia ke-8. Meskipun masih
              tergolong muda, pesantren ini terus berinovasi untuk mempertahankan pola pendidikan yang berkualitas,
              meningkatkan kompetensi para santri, serta mencetak generasi yang bermanfaat bagi agama, bangsa, dan
              negara.
            </p> -->
          </div>
        </div>
        <div class="row">
            
          <div class="col-md-6">
          
            <p>
              Pembangunan pesantren ini dimulai oleh KH. Maman Abdurahman di atas tanah wakaf yang diberikan oleh
              almarhumah Eyang Ita. Peletakan batu pertama dilakukan pada tanggal 12 Oktober 2016, dihadiri oleh salah
              satu Murobby Pondok Pesantren Miftahul Huda Manonjaya, yaitu Almarhum KH. Jaja Abdul Jabbar. Pendirian
              pesantren ini menjadi tonggak awal berdirinya lembaga pendidikan berbasis Islam di Desa Sukarasa,
              Kecamatan
              Pangatikan, dengan perjalanan dimulai dari Kampung Sirnarasa, tanah kelahiran Pendiri pondok pesantren nyaitu Kh Maman Abdurrahman, Nyai Aam
              Marhamah.
            </p>
            <!-- <p>
              Pada tahun 2024, Pondok Pesantren Miftahul Huda Pangatikan telah memasuki usia ke-8. Meskipun masih
              tergolong muda, pesantren ini terus berinovasi untuk mempertahankan pola pendidikan yang berkualitas,
              meningkatkan kompetensi para santri, serta mencetak generasi yang bermanfaat bagi agama, bangsa, dan
              negara.
            </p> -->
          </div>
          <div class="col-md-6">
            <img src="asset/img/profile2.jpg" class="img-fluid rounded shadow mb-3" alt="Profil Pesantren">
          </div>
        </div>
      </div>
    </div>

    <!-- Visi dan Misi -->
    <section id="motto" class="py-5">
      <div class="container">
        <h2 class="text-center mb-4">Moto: Tri Program Pesantren</h2>
        <div class="row">
          <div class="col-md-4 text-center">
            <i class='bx bx-book-open display-4 mb-3'></i>
            <h4>Ulama ul Amilin</h4>
            <p>Menjadi ulama dan amil yang berakhlak mulia serta berkompeten dalam bidang keagamaan.</p>
          </div>
          <div class="col-md-4 text-center">
            <i class='bx bx-user-check display-4 mb-3'></i>
            <h4>Imamal Muttaqin</h4>
            <p>Membina pemimpin yang bertakwa dan memiliki integritas tinggi dalam menjalankan tugas.</p>
          </div>
          <div class="col-md-4 text-center">
            <i class='bx bx-meteor display-4 mb-3'></i>
            <h4>Muttaqin</h4>
            <p>Menumbuhkan santri yang memiliki ketaqwaan tinggi dan mampu berkontribusi positif bagi masyarakat.</p>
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