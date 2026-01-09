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
  <title>SipWarga! - Profil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../../assets/Css/data_pribadi.css ">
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
          <li class="active"><i class="fa-solid fa-user"></i> <a href="data_pribadi.php">Profile</a></li>
          <li><i class="fa-solid fa-users"></i><a href="data_keluarga.php">Data Keluarga</a></li>
          <li><i class="fa-solid fa-clock-rotate-left"></i> <a href="riwayat_pengajuan.php">Riwayat pengajuan</a></li>
          <li><i class="fa-solid fa-question-circle"></i> <a href="faq-warga.php">Bantuan/Faq</a></li>
          <li><i class="fa-solid fa-gear"></i> <a href="pengaturan_warga.php">Pengaturan</a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i><a href="../../logout.php">Keluar</a></li>
        </ul>
      </div>
    </aside>

  <!-- Content -->
  <main class="content">
    <h1>Profil</h1>

    <!-- Header Profil -->
    <div class="profile-header">
      <div class="profile-info">
        <i class="fa-solid fa-user-circle avatar"></i>
        <div>
          <h3>Muhammad Haekal Sakti</h3>
          <p>NIK: 36376534291095</p>
        </div>
      </div>
      <button class="btn-edit">
        <i class="fa-solid fa-pen"></i> Edit Profil
      </button>
    </div>

    <!-- Form Profil -->
    <div class="profile-card">
      <h3>Informasi Pribadi</h3>
      <p class="subtitle">Data pribadi dan informasi kontak</p>

      <form>
        <div class="form-row">
          <div class="form-group">
            <label>Nama lengkap</label>
            <input type="text" placeholder="Masukan Nama Lengkap">
          </div>
          <div class="form-group">
            <label>NIK</label>
            <input type="text" placeholder="Masukan NIK">
          </div>
        </div>

        <div class="form-group">
          <label>Alamat lengkap</label>
          <input type="text" placeholder="Masukan Alamat Lengkap">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date">
          </div>
          <div class="form-group">
            <label>Jenis Kelamin</label>
            <div class="radio-group">
              <label><input type="radio" name="jk"> Laki-Laki</label>
              <label><input type="radio" name="jk"> Perempuan</label>
            </div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Tempat Lahir</label>
            <input type="text" placeholder="Masukan Tempat Lahir">
          </div>
          <div class="form-group">
            <label>Status dalam keluarga</label>
            <input type="text" placeholder="Masukan Status Keluarga">
          </div>
        </div>

        <div class="form-action">
          <button type="button" class="btn-cancel">Batal</button>
          <button type="submit" class="btn-save">Simpan perubahan</button>
        </div>
      </form>
    </div>

  </main>

</div>

</body>
</html>
