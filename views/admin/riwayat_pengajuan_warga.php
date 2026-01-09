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
  <title>Riwayat Pengajuan Warga</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="stylesheet" href="../../assets/Css/riwayat_pengajuan_warga.css">
</head>
<body>

 <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo">SipWarga!</h2>
      <div class="menu">
        <h3>RT/RW</h3>
        <ul>
          <li><i class="fa-solid fa-house"></i> <a href="dashboard_rt.php">Beranda </a></li>
          <li><i class="fa-solid fa-user"></i><a href="dp_rt.php"> Profile </a></li>
          <li><i class="fa-solid fa-users"></i><a href="data_warga.php"> Data Warga </a></li>
          <li class="active"><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan_Warga.php">Riwayat pengajuan Warga</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq </a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="verifikasi_akun.php"> Pengaturan </a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i> <a href="../../logout.php">Keluar </a></li>
        </ul>
      </div>
    </aside>

  <!-- CONTENT -->
  <main class="content">

    <h1 class="title">Riwayat pengajuan warga</h1>

    <!-- STAT CARD -->
    <div class="stats">
      <div class="stat blue">
        <i class="fa-regular fa-clock"></i>
        <div>
          <h3>15</h3>
          <p>Total Pengajuan</p>
        </div>
      </div>

      <div class="stat green">
        <i class="fa-solid fa-check"></i>
        <div>
          <h3>10</h3>
          <p>Disetujui</p>
        </div>
      </div>

      <div class="stat red">
        <i class="fa-solid fa-xmark"></i>
        <div>
          <h3>4</h3>
          <p>Ditolak</p>
        </div>
      </div>
    </div>

    <!-- TABLE -->
    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>NIK</th>
            <th>Jenis Surat</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td>Nama Lengkap</td>
            <td>NIK</td>
            <td>Jenis Surat</td>
            <td><span class="status approve">Disetujui</span></td>
            <td>
              <i class="fa-solid fa-eye view"></i>
              <i class="fa-solid fa-xmark reject"></i>
            </td>
          </tr>

          <tr>
            <td>Nama Lengkap</td>
            <td>NIK</td>
            <td>Jenis Surat</td>
            <td><span class="status pending">Proses</span></td>
            <td>
              <i class="fa-solid fa-eye view"></i>
              <i class="fa-solid fa-xmark reject"></i>
            </td>
          </tr>

          <tr>
            <td>Nama Lengkap</td>
            <td>NIK</td>
            <td>Jenis Surat</td>
            <td><span class="status reject">Ditolak</span></td>
            <td>
              <i class="fa-solid fa-eye view"></i>
              <i class="fa-solid fa-xmark reject"></i>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- PAGINATION -->
      <div class="pagination">
        <button>Previous</button>
        <button class="active">1</button>
        <button>Next</button>
      </div>
    </div>

  </main>

</div>

</body>
</html>
