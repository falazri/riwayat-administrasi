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
  <title>Pengaturan - SipWarga</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="stylesheet" href="../../assets/Css/pengaturan_warga.css">
  <link rel="stylesheet" href="../../assets/Css/warga.css">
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
          <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan.php">Riwayat pengajuan</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq</a></li>
          <li class="active"><i class="fa-solid fa-gear"></i> <a href="pengaturan_warga.php">Pengaturan</a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i><a href="../../logout.php">Keluar</a></li>
        </ul>
      </div>
    </aside>

  <!-- CONTENT -->
  <main class="content">

    <h1 class="page-title">Pengaturan</h1>

    <!-- Profile Card -->
    <div class="profile-card">
      <div class="avatar"></div>
      <div>
        <h3>Muhammad Haekal Sakti</h3>
        <p>NIK: 36376534291095</p>
      </div>
    </div>

    <!-- Password Card -->
    <div class="card">
      <h2>Ubah Kata Sandi</h2>
      <p class="desc">
        Pastikan kata sandi baru Anda aman dan mudah diingat.
        Jangan bagikan kata sandi Anda kepada siapa pun
      </p>

      <form class="password-form">
        <div class="input-group">
          <label>Kata Sandi saat ini</label>
          <div class="input-icon">
            <input type="password" placeholder="Masukan Kata Sandi saat ini">
            <i class="fa-solid fa-eye"></i>
          </div>
        </div>

        <div class="input-group">
          <label>Kata Sandi Baru</label>
          <div class="input-icon">
            <input type="password" placeholder="Masukan Kata Sandi Baru">
            <i class="fa-solid fa-eye"></i>
          </div>
        </div>

        <div class="input-group">
          <label>Konfirmasi Kata Sandi Baru</label>
          <div class="input-icon">
            <input type="password" placeholder="Masukan ulang Kata Sandi Baru">
            <i class="fa-solid fa-eye"></i>
          </div>
        </div>

        <div class="form-action">
          <button type="button" class="btn-cancel">Batal</button>
          <button type="submit" class="btn-primary">Simpan perubahan</button>
        </div>
      </form>
    </div>

  </main>

</div>

</body>
</html>
