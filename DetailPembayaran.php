<?php
include 'koneksi.php';

// Ambil data pembayaran terakhir
$query = "SELECT * FROM pembayaran_syariah ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Pembayaran - Miftahul Huda</title>
  <link rel="stylesheet" href="asset/css/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="img">
      <img src="asset/img/logo.png" alt="Logo" />
      <span class="logo">Miftahul Huda</span>
    </div>
    <span class="menu-toggle" onclick="toggleMenu()">
      <box-icon name="menu"></box-icon>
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

  <!-- Detail Section -->
<section class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-5">Detail Pembayaran Santri</h2>

    <?php if ($data): ?>
      <div class="row align-items-start shadow rounded bg-white p-4">
        <!-- Kiri: Info Pembayaran -->
        <div class="col-md-7">
          <h4 class="mb-3 text-success"><strong>Nama Santri:</strong> <?= htmlspecialchars($data['nama_santri']) ?></h4>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Kelas:</strong> <?= htmlspecialchars($data['kelas']) ?></li>
            <li class="list-group-item"><strong>Bulan Pembayaran:</strong> <?= htmlspecialchars($data['bulan_pembayaran']) ?></li>
            <li class="list-group-item"><strong>Jumlah:</strong> Rp <?= number_format($data['jumlah_pembayaran'], 0, ',', '.') ?></li>
            <li class="list-group-item"><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($data['metode']) ?></li>
            <li class="list-group-item"><strong>Tanggal Pembayaran:</strong> <?= date('d M Y', strtotime($data['tanggal_bayar'])) ?></li>
          </ul>

          <!-- Tombol Aksi -->
          <div class="mt-4">
            <a href="#" onclick="window.print();" class="btn btn-outline-primary me-2">
              <i class="bx bx-printer"></i> Cetak Struk
            </a>
            <a href="index.php" class="btn btn-secondary">
              <i class="bx bx-arrow-back"></i> Kembali
            </a>
          </div>
        </div>

        <!-- Kanan: Gambar Bukti -->
        <div class="col-md-5 text-center">
          <p class="fw-bold mb-2">Bukti Pembayaran:</p>
          <img src="uploads/<?= htmlspecialchars($data['bukti_pembayaran']) ?>" alt="Bukti Pembayaran"
            class="img-fluid rounded border" style="max-height: 300px;">
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-warning mt-4">Data pembayaran tidak ditemukan.</div>
    <?php endif; ?>
  </div>
</section>


  <!-- Footer -->
  <footer class="footer-bg text-light mt-5">
    <div class="container py-5">
      <div class="row">
        <div class="col-md-4 footer-logo">
          <img src="asset/img/logo.png" alt="Logo Perusahaan" />
          <div class="social-icons">
            <a href="#" class="footer-link me-2"><i class="bx bxl-instagram-alt"></i></a>
            <a href="#" class="footer-link me-2"><i class="bx bxl-facebook-circle"></i></a>
            <a href="#" class="footer-link me-2"><i class="bx bxl-twitter"></i></a>
            <a href="#" class="footer-link"><i class="bx bxl-youtube"></i></a>
          </div>
        </div>
        <div class="col-md-4">
          <h5>Hubungi Kami</h5>
          <p><i class="bx bxs-envelope"></i> mentrimudapangatikan@gmail.com</p>
          <p><i class="bx bxs-envelope"></i> miftahulhudapangatika@gmail.com</p>
          <p><i class="bx bxs-phone"></i> <a href="https://wa.me/628317925688" class="footer-link">083179252688</a></p>
        </div>
        <div class="col-md-4">
          <h5>Tautan Cepat</h5>
          <ul class="list-unstyled">
            <li><a href="index.html" class="footer-link"><i class="bx bx-chevron-right"></i> Beranda</a></li>
            <li><a href="profile.html" class="footer-link"><i class="bx bx-chevron-right"></i> Profil Pesantren</a></li>
            <li><a href="pendidikan.html" class="footer-link"><i class="bx bx-chevron-right"></i> Program Pendidikan</a></li>
            <li><a href="kegiatan.html" class="footer-link"><i class="bx bx-chevron-right"></i> Kegiatan Santri</a></li>
            <li><a href="pusatInfotmasi.html" class="footer-link"><i class="bx bx-chevron-right"></i> Pusat Informasi</a></li>
            <li><a href="kontak.html" class="footer-link"><i class="bx bx-chevron-right"></i> Kontak</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom text-center py-3">
      <p>&copy; 2024 Miftahul Huda. All rights reserved.</p>
    </div>
  </footer>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="asset/js/app.js"></script>
</body>

</html>
