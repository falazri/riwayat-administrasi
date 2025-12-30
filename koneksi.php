<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "asiap_warga"; // Nama Database

// melakukan koneksi ke db
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Gagal konek: " . mysqli_connect_error());
}

// set charset
mysqli_set_charset($koneksi, "utf8mb4");
?>
<?php