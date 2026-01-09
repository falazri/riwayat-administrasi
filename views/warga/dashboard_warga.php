<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
requireLogin();

$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SipWarga! - Beranda</title>
  <link rel="stylesheet" href="../../assets/Css/warga.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo">SipWarga!</h2>
      <div class="menu">
        <h3>Warga</h3>
        <ul>
          <li class="active"><i class="fa-solid fa-house"></i><a href="dashboard_warga.php"> Beranda</a></li>
          <li><i class="fa-solid fa-user"></i> <a href="data_pribadi.php">Profile</a></li>
          <li><i class="fa-solid fa-users"></i><a href="data_keluarga.php">Data Keluarga</a></li>
          <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan.php">Riwayat pengajuan</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq</a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="pengaturan_warga.php">Pengaturan</a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i><a href="../../logout.php">Keluar</a></li>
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
          <p>Profil lengkap</p>
          <span class="count" id="profileStatus">-</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-users icon"></i>
          <p>Anggota keluarga</p>
          <span class="count" id="totalKeluarga">0</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-clock icon"></i>
          <p>Riwayat Pengajuan</p>
          <span class="count" id="totalPengajuan">0</span>
        </div>
      </div>

      <!-- Kartu sambutan -->
      <div class="welcome-card">
        <div class="progress-circle">
          <svg viewBox="0 0 36 36" class="circular-chart blue">
          </svg>
        </div>
        <div class="welcome-text">
          <h2>Halo, <?php echo htmlspecialchars($username); ?>!</h2>
          <p>Kelola data anda dan keluarga<br>dengan mudah di <strong>SipWarga!</strong></p>
        </div>
      </div>

    </main>
  </div>

  <script src="../../assets/JavaScript/helper.js"></script>
  <script>
    // Load statistik saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      loadStats();
    });

    function loadStats() {
      fetch('../../api/dashboard.php?action=stats_warga')
        .then(res => res.json())
        .then(data => {
          if(data.success) {
            const stats = data.data;
            
            // Update profile status
            document.getElementById('profileStatus').textContent = 
              stats.profile_complete ? '✓ Lengkap' : '⚠ Belum Lengkap';
            
            // Update total keluarga
            document.getElementById('totalKeluarga').textContent = stats.total_keluarga;
            
            // Update total pengajuan
            document.getElementById('totalPengajuan').textContent = stats.total_pengajuan;
          }
        })
        .catch(err => {
          console.error('Error loading stats:', err);
        });
    }
  </script>

</body>
</html>
