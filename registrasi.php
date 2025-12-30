<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nik      = trim($_POST['nik'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');

    if ($username === '' || $password === '' || $nik === '' || $alamat === '') {
        echo "<script>alert('Semua field wajib diisi.');</script>";
    } else {

        // Escape input
        $username_e = mysqli_real_escape_string($koneksi, $username);
        $nik_e      = mysqli_real_escape_string($koneksi, $nik);
        $alamat_e   = mysqli_real_escape_string($koneksi, $alamat);
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // CEK NIK (PRIMARY KEY)
        $cekNik = mysqli_query($koneksi, "SELECT nik FROM warga WHERE nik='$nik_e'");
        if (mysqli_num_rows($cekNik) > 0) {
            echo "<script>alert('NIK sudah terdaftar!');</script>";
        } else {

            // INSERT DATA 
            $insert = "
                INSERT INTO warga (nik, username, password, alamat, role)
                VALUES ('$nik_e', '$username_e', '$password_hashed', '$alamat_e', 'user')
            ";

            if (mysqli_query($koneksi, $insert)) {
                echo "<script>
                        alert('Registrasi berhasil! Silakan login.');
                        window.location.href = 'login.php';
                      </script>";
            } else {
                echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrasi Akun - SipWarga!</title>
  <link rel="stylesheet" href="assets/Css/Regist.css">
</head>
<body>
  <div class="container">
      <div class="image-box">
        <img src="pana.png" alt="Ilustrasi Registrasi">
      </div>

    <div class="form-box">
      <h2>Registrasi Akun</h2>
      <form method="POST">
        <div class="form-group">
          <label for="username">Nama Lengkap</label>
          <input type="text" name="username" id="username" placeholder="Masukan Nama" required />
        </div>
        <div class="form-group">
          <label for="nik">NIK</label>
          <input type="text"  name="nik" id="nik" placeholder="Masukan NIK" required />
        </div>
        <div class="form-group">
          <label for="alamat">Alamat</label>
          <input type="text"  name="alamat" id="alamat" placeholder="Masukan Alamat" required />
        </div>
        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input type="password"  name="password" id="password" placeholder="Masukan Kata Sandi" required />
        </div>
        <div class="form-group">
          <label for="password">Konfirmasi Kata Sandi</label>
          <input type="password" name="password" id="password" placeholder="Masukan Kata Sandi" require/>
        </div>
        <button type="submit">Daftar</button>
        <p>Sudah punya akun? <a href="login.php">Login Sekarang</a></p>
      </form>

    </div>
  </div>
</body>
</html>