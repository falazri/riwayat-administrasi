<?php
/**
 * ============================================
 * API: Verifikasi Akun
 * File: api/verifikasi_akun.php
 * ============================================
 */

require_once '../includes/config.php';

header('Content-Type: application/json');

// Check authentication and admin role
Middleware::requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGet($db, $koneksi);
            break;
            
        case 'PUT':
            handlePut($db);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get pending verifications
 */
function handleGet($db, $koneksi) {
    // Get single pending user
    if (isset($_GET['nik'])) {
        $nik = $_GET['nik'];
        
        $sql = "SELECT w.*, dp.nama_lengkap, dp.jenis_kelamin, dp.pekerjaan
                FROM warga w
                LEFT JOIN data_pribadi dp ON w.nik = dp.nik
                WHERE w.nik = ? AND w.status = 'pending'";
        
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $nik);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($result && $row = mysqli_fetch_assoc($result)) {
            // Hide password
            unset($row['password']);
            jsonResponse(['success' => true, 'data' => $row]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        
        mysqli_stmt_close($stmt);
        return;
    }
    
    // Get all pending users
    $sql = "SELECT w.*, dp.nama_lengkap, dp.jenis_kelamin, dp.pekerjaan
            FROM warga w
            LEFT JOIN data_pribadi dp ON w.nik = dp.nik
            WHERE w.status = 'pending'
            ORDER BY w.created_at ASC";
    
    $result = mysqli_query($koneksi, $sql);
    $users = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Hide password
            unset($row['password']);
            $users[] = $row;
        }
    }
    
    jsonResponse(['success' => true, 'data' => $users, 'total' => count($users)]);
}

/**
 * Update verification status
 */
function handlePut($db) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['nik'])) {
        jsonResponse(['success' => false, 'message' => 'NIK diperlukan'], 400);
    }
    
    if (empty($data['status'])) {
        jsonResponse(['success' => false, 'message' => 'Status diperlukan'], 400);
    }
    
    $nik = $data['nik'];
    $status = $data['status'];
    
    // Validate status
    if (!in_array($status, ['active', 'inactive'])) {
        jsonResponse(['success' => false, 'message' => 'Status tidak valid (harus active atau inactive)'], 400);
    }
    
    // Check if user exists and is pending
    $user = $db->getOne('warga', 'nik, status', ['nik' => $nik]);
    
    if (!$user) {
        jsonResponse(['success' => false, 'message' => 'User tidak ditemukan'], 404);
    }
    
    if ($user['status'] !== 'pending') {
        jsonResponse(['success' => false, 'message' => 'User sudah diverifikasi sebelumnya'], 400);
    }
    
    // Update status
    $updateData = ['status' => $status];
    $result = $db->update('warga', $updateData, ['nik' => $nik]);
    
    if ($result) {
        // Log activity
        $keterangan = $status === 'active' ? 'Akun diaktifkan oleh admin' : 'Akun ditolak oleh admin';
        if (!empty($data['catatan'])) {
            $keterangan .= ' - ' . Middleware::sanitize($data['catatan']);
        }
        
        $db->insert('riwayat_administrasi', [
            'nik' => $nik,
            'jenis_kegiatan' => 'Verifikasi Akun',
            'keterangan' => $keterangan
        ]);
        
        $message = $status === 'active' ? 'Akun berhasil diaktifkan' : 'Akun berhasil ditolak';
        jsonResponse(['success' => true, 'message' => $message]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate status'], 500);
    }
}
