<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SipWarga! - Beranda</title>
  <link rel="stylesheet" href="assets/Css/ketua_rt.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo">SipWarga!</h2>
      <div class="menu">
        <h3>RT/RW</h3>
        <ul>
          <li class="active"><i class="fa-solid fa-house"></i> <a href="dashboard_rt.php">Beranda </a></li>
          <li><i class="fa-solid fa-user"></i><a href="dp_rt.php"> Profile </a></li>
          <li><i class="fa-solid fa-users"></i><a href="data_warga.php"> Data Warga </a></li>
          <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan_Warga.php">Riwayat pengajuan Warga</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq </a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="verifikasi_akun.php"> Pengaturan </a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i> <a href="landingpage.php">Keluar </a></li>
        </ul>
      </div>
    </aside>

    <!-- Main content -->
    <main class="content">
      <h1>Beranda</h1>

      <!-- Kartu ringkasan -->
      <div class="summary-cards">
        <div class="card">
          <i class="fa-solid fa-user-check icon"></i>
          <p>Total keluarga</p>
        </div>
        <div class="card">
          <i class="fa-solid fa-users icon"></i>
          <p>Total Warga</p>
          <span class="count">4</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-clock icon"></i>
          <p>Riwayat Pengajuan Warga</p>
          <span class="count">2</span>
        </div>
      </div>

      <!-- Kartu sambutan -->
      <div class="welcome-card">
        <div class="progress-circle">
          <svg viewBox="0 0 36 36" class="circular-chart blue">
          </svg>
        </div>
        <div class="welcome-text">
          <h2>Halo, selamat datang!</h2>
          <p>Kelola data anda dan keluarga<br>dengan mudah di <strong>SipWarga!</strong></p>
        </div>
      </div>

    </main>
  </div>

</body>
</html>
