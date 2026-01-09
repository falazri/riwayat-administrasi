<?php
/**
 * ============================================
 * API: Riwayat Administrasi
 * File: api/riwayat.php
 * ============================================
 */

require_once '../includes/config.php';

header('Content-Type: application/json');

// Check authentication
Middleware::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$nik = $_SESSION['nik'];
$role = $_SESSION['role'];

try {
    if ($method === 'GET') {
        handleGet($db, $nik, $role, $koneksi);
    } else {
        jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get riwayat administrasi
 */
function handleGet($db, $nik, $role, $koneksi) {
    // Admin can view any NIK, user only their own
    $targetNik = ($role === 'admin' && isset($_GET['nik'])) ? $_GET['nik'] : $nik;
    
    // Get single record by ID
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $riwayat = $db->getOne('riwayat_administrasi', '*', ['id_riwayat' => $id, 'nik' => $targetNik]);
        
        if ($riwayat) {
            jsonResponse(['success' => true, 'data' => $riwayat]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
    }
    
    // Get list with filters
    $sql = "SELECT r.*, w.username 
            FROM riwayat_administrasi r
            LEFT JOIN warga w ON r.nik = w.nik
            WHERE r.nik = ?";
    
    $params = [$targetNik];
    $types = 's';
    
    // Date range filter
    if (isset($_GET['dari']) && isset($_GET['sampai'])) {
        $sql .= " AND DATE(r.tanggal_kegiatan) BETWEEN ? AND ?";
        $params[] = $_GET['dari'];
        $params[] = $_GET['sampai'];
        $types .= 'ss';
    }
    
    // Jenis kegiatan filter
    if (isset($_GET['jenis'])) {
        $sql .= " AND r.jenis_kegiatan LIKE ?";
        $params[] = '%' . $_GET['jenis'] . '%';
        $types .= 's';
    }
    
    $sql .= " ORDER BY r.tanggal_kegiatan DESC";
    
    if (isset($_GET['limit'])) {
        $sql .= " LIMIT " . (int)$_GET['limit'];
    }
    
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $riwayat = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $riwayat[] = $row;
        }
    }
    
    mysqli_stmt_close($stmt);
    
    jsonResponse(['success' => true, 'data' => $riwayat, 'total' => count($riwayat)]);
}
