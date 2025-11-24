<?php
$koneksi = new mysqli("localhost", "root", "", "miftahulhuda"); // Pastikan nama database dan usernya benar

if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari form
$nama           = $_POST['nama'];
$tempat_lahir   = $_POST['tempat_lahir'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$alamat         = $_POST['alamat'];
$pendidikan     = $_POST['pendidikan'];
$wali           = $_POST['wali'];
$no_hp          = $_POST['no_hp'];

// Query simpan ke tabel pendaftaran_santri
$sql = "INSERT INTO pendaftaran_santri (nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, pendidikan_terakhir, wali_santri, no_hp)
        VALUES ('$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$pendidikan', '$wali', '$no_hp')";

if ($koneksi->query($sql) === TRUE) {
  header("Location: daftarSantri.php?status=sukses");
  exit();
} else {
  header("Location: daftarSantri.php?status=gagal");
  exit();
}

$koneksi->close();
?>
