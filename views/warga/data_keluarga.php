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
  <title>SipWarga - Data Keluarga</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="stylesheet" href="../../assets/Css/warga.css">
  <link rel="stylesheet" href="../../assets/Css/data_keluarga.css">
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
          <li class="active"><i class="fa-solid fa-users"></i><a href="data_keluarga.php">Data Keluarga</a></li>
          <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan.php">Riwayat pengajuan</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq</a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="pengaturan_warga.php">Pengaturan</a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i><a href="../../logout.php">Keluar</a></li>
        </ul>
      </div>
    </aside>
    
  <!-- Content -->
  <main class="content">

    <div class="header">
      <h1>Data Keluarga</h1>
      <div class="header-btn">
        <button class="btn-outline">
          <i class="fa-solid fa-pen"></i> Edit
        </button>
        <button class="btn-primary">
          <i class="fa-solid fa-plus"></i> <a href="tambah_data_keluarga.php"> Tambah Anggota keluarga</a>
        </button>
      </div>
    </div>

    <div class="card">

      <div class="form-row">
        <div class="form-group">
          <label>Kepala Keluarga</label>
          <input type="text">
        </div>

        <div class="form-group">
          <label>No Kartu Keluarga</label>
          <input type="text">
        </div>
      </div>

      <h4 class="section-title">Anggota Keluarga</h4>

      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Status dalam Keluarga</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Laura Sakti</td>
            <td>38</td>
            <td>Perempuan</td>
            <td>Istri</td>
          </tr>
          <tr>
            <td>Aisyah Sakti</td>
            <td>12</td>
            <td>Perempuan</td>
            <td>Anak</td>
          </tr>
          <tr>
            <td>Candra Sakti</td>
            <td>9</td>
            <td>Laki-Laki</td>
            <td>Anak</td>
          </tr>
        </tbody>
      </table>

      <div class="form-action">
        <button class="btn-cancel">Batal</button>
        <button class="btn-primary">Simpan perubahan</button>
      </div>

    </div>

  </main>
</div>

</body>
</html>
