<?php
$statusMessage = "";
$isSuccess = false;

if (isset($_GET['status'])) {
  if ($_GET['status'] === 'sukses') {
    $isSuccess = true; // Untuk trigger SweetAlert
  } elseif ($_GET['status'] === 'gagal') {
    $statusMessage = "<div class='alert alert-danger'>Pendaftaran gagal. Silakan coba lagi.</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Pendaftaran Santri Baru</title>
  <link rel="stylesheet" href="asset/css/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

  <!-- Hero Section -->
  <div class="hero bg-light">
    <img src="asset/img/mahad.png" alt="Hero Image" />
  </div>

  <!-- Form Pendaftaran -->
  <section class="bg-light py-5">
    <div class="container">
      <h2 class="text-center mb-4">Formulir Pendaftaran Santri Baru</h2>

      <?php echo $statusMessage; ?>

      <form action="prosesPendaftaran.php" method="POST" class="p-4 shadow bg-white rounded">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
              <option value="">Pilih</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div class="col-12 mb-3">
            <label for="alamat" class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="3" required></textarea>
          </div>
          <div class="col-md-6 mb-3">
            <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
            <input type="text" name="pendidikan" id="pendidikan" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="wali" class="form-label">Nama Wali Santri</label>
            <input type="text" name="wali" id="wali" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="no_hp" class="form-label">Nomor HP Aktif</label>
            <input type="tel" name="no_hp" id="no_hp" class="form-control" required />
          </div>
        </div>
        <div class="text-end">
          <button type="submit" class="btn btn-success mt-3">Kirim Pendaftaran</button>
        </div>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer-bg text-light">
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="asset/js/app.js"></script>

  <?php if ($isSuccess): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Pendaftaran Berhasil!',
        confirmButtonText: 'OK',
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = 'index.php';
        }
      });
    </script>
  <?php endif; ?>

</body>
</html>
