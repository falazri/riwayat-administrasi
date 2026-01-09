<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
requireAdmin();

$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SipWarga! - Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/Css/ketua_rt.css">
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
          <li><i class="fa-solid fa-right-from-bracket"></i> <a href="../../logout.php">Keluar </a></li>
        </ul>
      </div>
    </aside>

    <!-- Main content -->
    <main class="content">
      <h1>Dashboard Admin RT/RW</h1>

      <!-- Kartu ringkasan -->
      <div class="summary-cards">
        <div class="card">
          <i class="fa-solid fa-users icon"></i>
          <p>Total Warga</p>
          <span class="count" id="totalWarga">0</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-home icon"></i>
          <p>Total Keluarga</p>
          <span class="count" id="totalKeluarga">0</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-clock icon"></i>
          <p>Pengajuan Pending</p>
          <span class="count" id="pengajuanPending">0</span>
        </div>
        <div class="card">
          <i class="fa-solid fa-check-circle icon"></i>
          <p>Pengajuan Selesai</p>
          <span class="count" id="pengajuanSelesai">0</span>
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
          <p>Kelola data warga dan administrasi<br>dengan mudah di <strong>SipWarga!</strong></p>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="quick-stats">
        <h3>Statistik Cepat</h3>
        <div class="stats-grid">
          <div class="stat-item">
            <i class="fa-solid fa-spinner icon-blue"></i>
            <div>
              <h4 id="pengajuanDiproses">0</h4>
              <p>Sedang Diproses</p>
            </div>
          </div>
          <div class="stat-item">
            <i class="fa-solid fa-male icon-green"></i>
            <div>
              <h4 id="jumlahPria">0</h4>
              <p>Pria</p>
            </div>
          </div>
          <div class="stat-item">
            <i class="fa-solid fa-female icon-pink"></i>
            <div>
              <h4 id="jumlahWanita">0</h4>
              <p>Wanita</p>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <script src="../../assets/JavaScript/helper.js"></script>
  <script>
    // Load statistik saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      loadAdminStats();
    });

    function loadAdminStats() {
      fetch('../../api/dashboard.php?action=stats_admin')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const stats = data.data;

            // Update statistik utama
            document.getElementById('totalWarga').textContent = stats.total_warga || 0;
            document.getElementById('totalKeluarga').textContent = stats.total_keluarga || 0;
            document.getElementById('pengajuanPending').textContent = stats.pengajuan_pending || 0;
            document.getElementById('pengajuanSelesai').textContent = stats.pengajuan_selesai || 0;
            document.getElementById('pengajuanDiproses').textContent = stats.pengajuan_diproses || 0;

            // Update demografi
            const demografi = stats.demografi || {};
            document.getElementById('jumlahPria').textContent = demografi['Laki-Laki'] || 0;
            document.getElementById('jumlahWanita').textContent = demografi['Perempuan'] || 0;
          }
        })
        .catch(err => {
          console.error('Error loading stats:', err);
          showAlert('Gagal memuat statistik', 'danger');
        });
    }
  </script>

  <style>
    .quick-stats {
      margin-top: 20px;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .quick-stats h3 {
      margin-bottom: 15px;
      color: #333;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
    }

    .stat-item {
      display: flex;
      align-items: center;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 8px;
    }

    .stat-item i {
      font-size: 2rem;
      margin-right: 15px;
    }

    .icon-blue {
      color: #007bff;
    }

    .icon-green {
      color: #28a745;
    }

    .icon-pink {
      color: #e83e8c;
    }

    .stat-item h4 {
      font-size: 1.5rem;
      margin: 0;
      color: #333;
    }

    .stat-item p {
      margin: 0;
      color: #666;
      font-size: 0.9rem;
    }
  </style>

</body>

</html>