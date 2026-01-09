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
  <title>SipWarga! - Data Warga</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../../assets/Css/data_warga.css">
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
          <li class="active"><i class="fa-solid fa-users"></i><a href="data_warga.php"> Data Warga </a></li>
          <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan_Warga.php">Riwayat pengajuan Warga</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq </a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="verifikasi_akun.php"> Pengaturan </a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i> <a href="../../logout.php">Keluar </a></li>
        </ul>
      </div>
    </aside>

  <!-- Content -->
  <main class="content">

    <h1>Data Warga</h1>

    <!-- Filter Card -->
    <div class="filter-card">

      <div class="filter-row">
        <div class="filter-group">
          <label>Berdasarkan Nama/NIK</label>
          <input type="text" placeholder="Masukan Nama/NIK">
        </div>

        <div class="filter-group">
          <label>Berdasarkan RT</label>
          <select>
            <option>Semua RT</option> 
          </select>
        </div>

        <div class="filter-group">
          <label>Berdasarkan RW</label>
          <select>
            <option>Semua RW</option>
          </select>
        </div>
      </div>

      <div class="filter-row">
        <div class="filter-group">
          <label>Berdasarkan Jenis Kelamin</label>
          <select>
            <option>Semua Jenis Kelamin</option>
            <option>Laki-Laki</option>
            <option>Perempuan</option>
          </select>
        </div>

        <div class="filter-group">
          <label>Berdasarkan Agama</label>
          <select>
            <option>Semua Agama</option>
            <option>Islam</option>
            <option>Kriten</option>
            <option>Prosestan</option>
            <option>Katolik</option>
            <option>Hindu</option>
            <option>Buddha</option>
            <option>Konghucu</option>
          </select>
        </div>

        <div class="filter-group age">
          <label>Berdasarkan Umur</label>
          <div class="age-input">
            <input type="number" placeholder="Min">
            <input type="number" placeholder="Max">
          </div>
        </div>
      </div>

      <div class="filter-action">
        <button class="btn-outline">
          <i class="fa-solid fa-filter"></i> Filters
        </button>
        <button class="btn-primary">
          <i class="fa-solid fa-rotate"></i> Reset
        </button>
      </div>

    </div>

    <!-- Table -->
    <div class="table-card">
      <div class="table-header">Data Warga</div>
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>NIK</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Alamat</th>
            <th>RT/RW</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Nama</td><td>NIK</td><td>Umur</td><td>Jenis Kelamin</td><td>Agama</td><td>Alamat</td><td>RT/RW</td>
          </tr>
          <tr>
            <td>Nama</td><td>NIK</td><td>Umur</td><td>Jenis Kelamin</td><td>Agama</td><td>Alamat</td><td>RT/RW</td>
          </tr>
          <tr>
            <td>Nama</td><td>NIK</td><td>Umur</td><td>Jenis Kelamin</td><td>Agama</td><td>Alamat</td><td>RT/RW</td>
          </tr>
          <tr>
            <td>Nama</td><td>NIK</td><td>Umur</td><td>Jenis Kelamin</td><td>Agama</td><td>Alamat</td><td>RT/RW</td>
          </tr>
        </tbody>
      </table>
    </div>

  </main>

</div>

</body>
</html>
