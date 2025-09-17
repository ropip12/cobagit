<?php include 'header.php'; ?>
<h2>Registrasi</h2>
<form method="POST" action="proses_register.php">
  <div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Daftar</button>
</form>
<p>Sudah punya akun? <a href="login.php">Login</a></p>
<?php include 'footer.php'; ?>
