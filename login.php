<?php
session_start();
include 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik  = trim($_POST['nik'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($nik === '' || $pass === '') {
        $error = 'Masukkan NIK dan password.';
    } elseif (!ctype_digit($nik)) {
        $error = 'NIK harus berupa angka.';
    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_user, nik, password, role 
             FROM warga 
             WHERE nik = ? 
             LIMIT 1"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $nik);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id_user, $db_nik, $db_pass_hash, $db_role);

            if (mysqli_stmt_fetch($stmt)) {
                if (password_verify($pass, $db_pass_hash)) {

                    // Regenerasi session
                    session_regenerate_id(true);

                    $_SESSION['id_user'] = $id_user;
                    $_SESSION['nik']     = $db_nik;
                    $_SESSION['role']    = $db_role;

                    mysqli_stmt_close($stmt);

                    // Redirect berdasarkan role
                    if ($db_role === 'admin') {
                        header("Location: dashboard_rt.php");
                    } else {
                        header("Location: dashboard_warga.php");
                    }
                    exit;

                } else {
                    $error = "NIK atau password salah.";
                }
            } else {
                $error = "NIK atau password salah.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Akun</title>
  <link rel="stylesheet" href="assets/Css/Login.css">
</head>
<body>
  <div class="container">
    <div class="image-box">
      <img src="pana.png" alt="Ilustrasi Login">
    </div>

    <div class="form-box">
      <h2>Masuk</h2>
      <?php if($error): ?><p style="color:red;"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label for="nik">NIK</label>
          <input type="text" id="nik" name="nik" placeholder="Masukkan NIK" required>
        </div>

        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" placeholder="Masukkan Kata Sandi" required>
        </div>

        <div>
          <button type="submit">Masuk</button>
        </div>

        <p>Belum punya akun? <a href="registrasi.php">Daftar Sekarang</a></p>
      </form>
    </div>
  </div>
</body>
</html>