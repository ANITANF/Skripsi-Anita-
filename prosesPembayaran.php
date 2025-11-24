<?php
include 'koneksi.php'; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama_santri'];
  $kelas = $_POST['kelas'];
  $bulan = $_POST['bulan_pembayaran'];
  $jumlah = $_POST['jumlah_pembayaran'];
  $metode = $_POST['metode'];
  $tanggal = $_POST['tanggal_bayar'];

  // Validasi & Upload bukti pembayaran
  $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
  $uploadDir = 'uploads/';
  $file = $_FILES['bukti_pembayaran'];

  if (in_array($file['type'], $allowed)) {
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('bukti_') . '.' . $ext;
    $path = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $path)) {
      $query = "INSERT INTO pembayaran_syariah 
        (nama_santri, kelas, bulan_pembayaran, jumlah_pembayaran, metode, tanggal_bayar, bukti_pembayaran)
        VALUES 
        ('$nama', '$kelas', '$bulan', '$jumlah', '$metode', '$tanggal', '$filename')";

      if (mysqli_query($conn, $query)) {
        echo "<script>
          alert('Pembayaran berhasil!');
          window.location.href = 'DetailPembayaran.php';
        </script>";
      } else {
        echo "<script>
          alert('Gagal menyimpan ke database.');
          window.history.back();
        </script>";
      }
    } else {
      echo "<script>
        alert('Gagal upload file.');
        window.history.back();
      </script>";
    }
  } else {
    echo "<script>
      alert('File harus berupa JPG atau PNG.');
      window.history.back();
    </script>";
  }
} else {
  echo "<script>
    alert('Permintaan tidak valid.');
    window.location.href = 'index.php';
  </script>";
}
?>
