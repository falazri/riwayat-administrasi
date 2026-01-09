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
  <title>Verifikasi Akun Warga</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="stylesheet" href="../../assets/Css/verifikasi.css">
</head>
<body>

<div class="wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <h2 class="logo">SipWarga!</h2>
    <h3>RT/RW</h3>

    <ul>
        <li><i class="fa-solid fa-house"></i> <a href="dashboard_rt.php">Beranda </a></li>
        <li><i class="fa-solid fa-user"></i><a href="dp_rt.php"> Profile </a></li>
        <li><i class="fa-solid fa-users"></i><a href="data_warga.php"> Data Warga </a></li>
        <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan_Warga.php">Riwayat pengajuan Warga</a></li>
        <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq </a></li>
        <li class="active"><i class="fa-solid fa-gear"></i> <a href="verifikasi_akun.php"> Pengaturan </a></li>
        <li><i class="fa-solid fa-right-from-bracket"></i> <a href="../../logout.php">Keluar</a></li>
        </ul>
  </aside>

  <!-- MAIN -->
  <main class="content">
    <h1>Verifikasi Akun Warga</h1>

    <!-- STAT BOX -->
    <div class="stat-box">
      <div class="card">
        <i class="fa-solid fa-users"></i>
        <div>
          <h3>200</h3>
          <p>Total Warga</p>
        </div>
      </div>

      <div class="card">
        <i class="fa-solid fa-check"></i>
        <div>
          <h3>25</h3>
          <p>Disetujui</p>
        </div>
      </div>

      <div class="card">
        <i class="fa-solid fa-xmark"></i>
        <div>
          <h3>4</h3>
          <p>Ditolak</p>
        </div>
      </div>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>NIK</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td>Nama Lengkap</td>
            <td>NIK</td>
            <td>Alamat</td>
            <td><span class="badge approved">Disetujui</span></td>
            <td class="action">
              <span><i class="fa-solid fa-eye"></i> Lihat</span>
              <span class="approve"><i class="fa-solid fa-check"></i> Setujui</span>
              <span class="reject"><i class="fa-solid fa-xmark"></i> Tolak</span>
            </td>
          </tr>

          <tr>
            <td>Nama Lengkap</td>
            <td>NIK</td>
            <td>Alamat</td>
            <td><span class="badge pending">Diajukan</span></td>
            <td class="action">
              <span><i class="fa-solid fa-eye"></i> Lihat</span>
              <span class="approve"><i class="fa-solid fa-check"></i> Setujui</span>
              <span class="reject"><i class="fa-solid fa-xmark"></i> Tolak</span>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- PAGINATION -->
      <div class="pagination">
        <button>Previous</button>
        <button class="active">1</button>
        <button>2</button>
        <button>Next</button>
      </div>
    </div>

  </main>
</div>

</body>
</html>
