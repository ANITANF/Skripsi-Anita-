<?php
$statusMessage = "";

if (isset($_GET['status'])) {
  if ($_GET['status'] === 'sukses') {
    $statusMessage = "<div class='alert alert-success'>Pembayaran berhasil dikirim!</div>";
  } elseif ($_GET['status'] === 'gagal') {
    $statusMessage = "<div class='alert alert-danger'>Pembayaran gagal. Silakan coba lagi.</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran Syariah - Miftahul Huda</title>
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

  <!-- Hero -->
  <div class="hero bg-light">
    <img src="asset/img/mahad.png" alt="Hero Image" />
  </div>

  <!-- Form Pembayaran -->
  <section class="bg-light py-5">
    <div class="container">
      <h2 class="text-center mb-4">Form Pembayaran Syariah</h2>

      <?php echo $statusMessage; ?>

      <form action="prosesPembayaran.php" method="POST" enctype="multipart/form-data" class="p-4 shadow bg-white rounded">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="nama_santri" class="form-label">Nama Santri</label>
            <input type="text" name="nama_santri" id="nama_santri" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input type="text" name="kelas" id="kelas" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="bulan_pembayaran" class="form-label">Bulan Pembayaran</label>
            <select name="bulan_pembayaran" id="bulan_pembayaran" class="form-select" required>
              <option value="">Pilih Bulan</option>
              <?php
              $bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
                        "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
              foreach ($bulan as $b) {
                echo "<option value=\"$b\">$b</option>";
              }
              ?>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label for="jumlah_pembayaran" class="form-label">Jumlah Pembayaran (Rp)</label>
            <input type="number" name="jumlah_pembayaran" id="jumlah_pembayaran" class="form-control" required />
          </div>
          <div class="col-md-6 mb-3">
            <label for="metode" class="form-label">Metode Pembayaran</label>
            <select name="metode" id="metode" class="form-select" required>
              <option value="">Pilih Metode</option>
              <option value="QRIS">QRIS</option>
              <option value="Transfer Bank">Transfer Bank</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label for="tanggal_bayar" class="form-label">Tanggal Pembayaran</label>
            <input type="date" name="tanggal_bayar" id="tanggal_bayar" class="form-control" required />
          </div>

          <div class="col-md-6 mb-3">
            <label for="bukti_pembayaran" class="form-label">Upload Bukti Pembayaran (.jpg/.png)</label>
            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" accept=".jpg,.jpeg,.png" required />
          </div>

          <!-- QRIS image (only shows if method selected is QRIS) -->
          <div class="col-md-6 mb-3" id="qris-image" style="display: none;">
            <label class="form-label">Scan QRIS:</label><br />
            <img src="asset/img/qris.png" alt="QRIS Payment" class="img-fluid" style="max-width: 250px;" />
          </div>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-success mt-3">Kirim Pembayaran</button>
        </div>
      </form>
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
  <script>
    document.getElementById("metode").addEventListener("change", function () {
      var metode = this.value;
      var qrisImg = document.getElementById("qris-image");
      if (metode === "QRIS") {
        qrisImg.style.display = "block";
      } else {
        qrisImg.style.display = "none";
      }
    });
  </script>
</body>

</html>
