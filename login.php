<?php
/**
 * ============================================
 * Login Page
 * File: login.php
 * ============================================
 */

require_once 'includes/config.php';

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
            "SELECT id_user, nik, password, role, status, username 
             FROM warga 
             WHERE nik = ? 
             LIMIT 1"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $nik);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id_user, $db_nik, $db_pass_hash, $db_role, $db_status, $db_username);

            if (mysqli_stmt_fetch($stmt)) {
                if (password_verify($pass, $db_pass_hash)) {
                    
                    // Check account status
                    if ($db_status === 'inactive') {
                        $error = "Akun Anda telah dinonaktifkan. Hubungi admin.";
                    } elseif ($db_status === 'pending') {
                        $error = "Akun Anda masih menunggu verifikasi admin.";
                    } else {
                        // Regenerate session ID for security
                        session_regenerate_id(true);

                        // Set session variables
                        $_SESSION['id_user'] = $id_user;
                        $_SESSION['nik']     = $db_nik;
                        $_SESSION['role']    = $db_role;
                        $_SESSION['status']  = $db_status;
                        $_SESSION['username'] = $db_username ?? 'User';

                        mysqli_stmt_close($stmt);

                        // Redirect based on role
                        if ($db_role === 'admin') {
                            header("Location: views/admin/dashboard_rt.php");
                        } else {
                            header("Location: views/warga/dashboard_warga.php");
                        }
                        exit;
                    }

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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Akun - SipWarga!</title>
  <link rel="stylesheet" href="assets/Css/Login.css">
</head>
<body>
  <div class="container">
    <div class="image-box">
      <img src="assets/images/pana.png" alt="Ilustrasi Login">
    </div>

    <div class="form-box">
      <h2>Masuk</h2>
      <?php if($error): ?>
        <div class="alert alert-error">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label for="nik">NIK</label>
          <input type="text" id="nik" name="nik" placeholder="Masukkan NIK" value="<?php echo isset($_POST['nik']) ? htmlspecialchars($_POST['nik']) : ''; ?>" required>
        </div>

        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" placeholder="Masukkan Kata Sandi" required>
        </div>

        <div>
          <button type="submit">Masuk</button>
        </div>

        <p>Belum punya akun? <a href="registrasi.php" style="color:#357abd; text-decoration:none;">Daftar Sekarang</a></p>
      </form>
    </div>
  </div>
</body>
</html>
