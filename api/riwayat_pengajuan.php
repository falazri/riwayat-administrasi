<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireLogin();

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$nik = $_SESSION['nik'];
$role = $_SESSION['role'];

switch ($action) {
    case 'get':
        getRiwayatPengajuan($koneksi, $nik, $role);
        break;
    
    case 'add':
        addPengajuan($koneksi, $nik);
        break;
    
    case 'update_status':
        updateStatusPengajuan($koneksi);
        break;
    
    case 'delete':
        deletePengajuan($koneksi, $nik);
        break;
    
    case 'get_all':
        getAllPengajuan($koneksi);
        break;
    
    default:
        jsonResponse(false, 'Action tidak valid');
}

// Get riwayat pengajuan
function getRiwayatPengajuan($koneksi, $nik, $role) {
    if ($role === 'admin') {
        $query = "SELECT ra.*, w.username, w.alamat 
                  FROM riwayat_administrasi ra
                  JOIN warga w ON ra.nik = w.nik
                  ORDER BY ra.id_riwayat DESC";
        $stmt = mysqli_prepare($koneksi, $query);
    } else {
        $query = "SELECT ra.*, w.username, w.alamat 
                  FROM riwayat_administrasi ra
                  JOIN warga w ON ra.nik = w.nik
                  WHERE ra.nik = ?
                  ORDER BY ra.id_riwayat DESC";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $nik);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    jsonResponse(true, 'Data riwayat pengajuan ditemukan', $data);
}

// Get all pengajuan (untuk admin)
function getAllPengajuan($koneksi) {
    $query = "SELECT ra.*, w.username, w.alamat, w.umur
              FROM riwayat_administrasi ra
              JOIN warga w ON ra.nik = w.nik
              ORDER BY ra.tanggal_pengajuan DESC";
    
    $result = mysqli_query($koneksi, $query);
    $data = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    jsonResponse(true, 'Data pengajuan ditemukan', $data);
}

// Add pengajuan
function addPengajuan($koneksi, $nik) {
    $jenis_surat = clean($_POST['jenis_surat'] ?? '');
    $keperluan = clean($_POST['keperluan'] ?? '');
    $keterangan = clean($_POST['keterangan'] ?? '');
    
    if (empty($jenis_surat)) {
        jsonResponse(false, 'Jenis surat harus diisi');
    }
    
    // Insert pengajuan
    $query = "INSERT INTO riwayat_administrasi (nik, jenis_surat, keperluan, keterangan, status, tanggal_pengajuan) 
              VALUES (?, ?, ?, ?, 'pending', NOW())";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $nik, $jenis_surat, $keperluan, $keterangan);
    
    if (mysqli_stmt_execute($stmt)) {
        jsonResponse(true, 'Pengajuan berhasil diajukan');
    } else {
        jsonResponse(false, 'Gagal mengajukan surat: ' . mysqli_error($koneksi));
    }
}

// Update status pengajuan (untuk admin)
function updateStatusPengajuan($koneksi) {
    $id_riwayat = intval($_POST['id_riwayat'] ?? 0);
    $status = clean($_POST['status'] ?? '');
    $catatan_admin = clean($_POST['catatan_admin'] ?? '');
    
    $valid_status = ['pending', 'diproses', 'selesai', 'ditolak'];
    if (!in_array($status, $valid_status)) {
        jsonResponse(false, 'Status tidak valid');
    }
    
    $query = "UPDATE riwayat_administrasi SET status = ?, catatan_admin = ?, tanggal_selesai = NOW() WHERE id_riwayat = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $catatan_admin, $id_riwayat);
    
    if (mysqli_stmt_execute($stmt)) {
        jsonResponse(true, 'Status pengajuan berhasil diperbarui');
    } else {
        jsonResponse(false, 'Gagal memperbarui status');
    }
}

// Delete pengajuan
function deletePengajuan($koneksi, $nik) {
    $id_riwayat = intval($_POST['id_riwayat'] ?? 0);
    
    // Hanya bisa hapus pengajuan sendiri jika masih pending
    $query = "DELETE FROM riwayat_administrasi WHERE id_riwayat = ? AND nik = ? AND status = 'pending'";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "is", $id_riwayat, $nik);
    
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            jsonResponse(true, 'Pengajuan berhasil dihapus');
        } else {
            jsonResponse(false, 'Pengajuan tidak dapat dihapus atau tidak ditemukan');
        }
    } else {
        jsonResponse(false, 'Gagal menghapus pengajuan');
    }
}
?>
