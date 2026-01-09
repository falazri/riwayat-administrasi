<?php
/**
 * Script untuk menambahkan admin baru
 * Jalankan file ini di browser: http://localhost/sipwarga/setup_admin.php
 */

include 'includes/config.php';

echo "<h2>Setup Admin Baru</h2>";
echo "<hr>";

// Data admin
$nik = '1234567890123456';
$username = 'Admin';
$password = 'admin123';
$alamat = 'Kantor RT/RW';
$umur = 30;
$role = 'admin';

// Hash password
$password_hash = password_hash($password, PASSWORD_BCRYPT);

echo "<p><strong>Data Admin yang akan ditambahkan:</strong></p>";
echo "<ul>";
echo "<li>NIK: $nik</li>";
echo "<li>Username: $username</li>";
echo "<li>Password: $password</li>";
echo "<li>Password Hash: $password_hash</li>";
echo "<li>Alamat: $alamat</li>";
echo "<li>Umur: $umur</li>";
echo "<li>Role: $role</li>";
echo "</ul>";

// Cek apakah NIK sudah ada
$check = mysqli_query($koneksi, "SELECT nik FROM warga WHERE nik = '$nik'");
if (mysqli_num_rows($check) > 0) {
    echo "<p style='color: orange;'><strong>⚠️ Admin dengan NIK ini sudah ada!</strong></p>";
    
    // Update password saja
    $update = mysqli_query($koneksi, "UPDATE warga SET password = '$password_hash', username = '$username' WHERE nik = '$nik'");
    
    if ($update) {
        echo "<p style='color: green;'><strong>✅ Password admin berhasil diupdate!</strong></p>";
    } else {
        echo "<p style='color: red;'><strong>❌ Gagal update password: " . mysqli_error($koneksi) . "</strong></p>";
    }
} else {
    // Insert admin baru
    $sql = "INSERT INTO warga (nik, username, password, alamat, umur, role) 
            VALUES ('$nik', '$username', '$password_hash', '$alamat', $umur, '$role')";
    
    if (mysqli_query($koneksi, $sql)) {
        echo "<p style='color: green;'><strong>✅ Admin berhasil ditambahkan!</strong></p>";
    } else {
        echo "<p style='color: red;'><strong>❌ Gagal menambahkan admin: " . mysqli_error($koneksi) . "</strong></p>";
    }
}

echo "<hr>";
echo "<h3>Cara Login:</h3>";
echo "<ol>";
echo "<li>Buka halaman login: <a href='login.php'>login.php</a></li>";
echo "<li>Masukkan NIK: <strong>$nik</strong></li>";
echo "<li>Masukkan Password: <strong>$password</strong></li>";
echo "<li>Klik tombol Masuk</li>";
echo "</ol>";

echo "<hr>";
echo "<p style='color: red;'><strong>⚠️ PENTING: Setelah berhasil, hapus file ini untuk keamanan!</strong></p>";
?>
