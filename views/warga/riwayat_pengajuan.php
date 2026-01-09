<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SipWarga! - Riwayat Pengajuan</title>
  <link rel="stylesheet" href="../../assets/Css/riwayat.css">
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
          <li><i class="fa-solid fa-house"></i><a href="dashboard_warga.php"> Beranda</a></li>
          <li><i class="fa-solid fa-user"></i> <a href="data_pribadi.php">Profile</a></li>
          <li><i class="fa-solid fa-users"></i><a href="data_keluarga.php">Data Keluarga</a></li>
          <li class="active"><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan.php">Riwayat pengajuan</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq</a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="pengaturan_warga.php">Pengaturan</a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i><a href="../../logout.php">Keluar</a></li>
        </ul>
      </div>
    </aside>

    <!-- Main content -->
    <main class="content">
      <h1>Riwayat Pengajuan</h1>
      <p class="desc">Lihat riwayat pengajuan dokument Anda!</p>

      <div class="card-list">
        <div class="card">
          <div class="card-info">
            <i class="fa-solid fa-file-alt file-icon"></i>
            <div>
              <h3>Surat Domisili</h3>
              <p>Diajukan 06 Jan 2025</p>
            </div>
          </div>
          <button class="status approved">Disetujui</button>
        </div>

        <div class="card">
          <div class="card-info">
            <i class="fa-solid fa-file-alt file-icon"></i>
            <div>
              <h3>Surat Kelahiran</h3>
              <p>Diajukan 23 Sept 2025</p>
            </div>
          </div>
          <button class="status process">Diproses</button>
        </div>

        <div class="card">
          <div class="card-info">
            <i class="fa-solid fa-file-alt file-icon"></i>
            <div>
              <h3>Surat Pernikahan</h3>
              <p>Diajukan 17 Feb 2025</p>
            </div>
          </div>
          <button class="status approved">Disetujui</button>
        </div>

        <div class="card">
          <div class="card-info">
            <i class="fa-solid fa-file-alt file-icon"></i>
            <div>
              <h3>Surat Kematian</h3>
              <p>Diajukan 11 Des 2025</p>
            </div>
          </div>
          <button class="status submitted">Diajukan</button>
        </div>
      </div>
    </main>
  </div>

</body>
</html>