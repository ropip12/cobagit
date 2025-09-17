<?php
session_start();
include 'koneksi.php';
include 'header.php';
if (!isset($_SESSION['id'])) {
  header("Location:login.php");
  exit;
}
$id = $_SESSION['id'];
$level = $_SESSION['level'];
echo "<h2>Selamat Datang, {$_SESSION['nama']}</h2>";

if ($level == 'admin') {
  echo '<a href="admin_kereta.php" class="btn btn-primary">Manajemen Kereta</a> ';
  echo '<a href="admin_jadwal.php" class="btn btn-primary">Manajemen Jadwal</a> ';
  echo '<a href="admin_laporan.php" class="btn btn-primary">Laporan Pemesanan</a> ';
  echo '<a href="admin_users.php" class="btn btn-primary">Manajemen Pengguna</a> ';
} else {
  echo '<a href="pemesanan.php" class="btn btn-success">Pesan Tiket</a> ';
  echo '<a href="riwayat.php" class="btn btn-info">Riwayat Pemesanan</a> ';
}
include 'footer.php';
?>