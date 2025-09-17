<?php
session_start();
include 'koneksi.php';
include 'header.php';
if (!isset($_SESSION['id'])) {
  header("Location: login.php");
  exit;
}
?>
<h2>Form Pemesanan Tiket</h2>
<form method="POST" action="simpan_pemesanan.php">
  <div class="mb-3">
    <label class="form-label">Pilih Jadwal</label>
    <select name="jadwal_id" class="form-control" required>
      <option value="">-- Pilih --</option>
      <?php
      $result = $conn->query("SELECT jadwal.id, nama_kereta, asal, tujuan, tanggal, jam_berangkat FROM jadwal JOIN kereta ON kereta.id=jadwal.kereta_id ORDER BY tanggal ASC");
      while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['nama_kereta']} - {$row['asal']} ke {$row['tujuan']} ({$row['tanggal']} {$row['jam_berangkat']})</option>";
      }
      ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Nama Penumpang</label>
    <input type="text" name="nama_penumpang" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Nomor HP</label>
    <input type="text" name="nomor_hp" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Pesan</button>
</form>
<?php include 'footer.php'; ?>
