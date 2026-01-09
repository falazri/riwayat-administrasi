<?php
/**
 * ============================================
 * API: Data Pribadi
 * File: api/data_pribadi.php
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
    switch ($method) {
        case 'GET':
            handleGet($db, $nik, $role);
            break;
            
        case 'POST':
            handlePost($db, $nik);
            break;
            
        case 'PUT':
            handlePut($db, $nik);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get data pribadi
 */
function handleGet($db, $nik, $role) {
    // Admin bisa lihat semua, user hanya milik sendiri
    $targetNik = ($role === 'admin' && isset($_GET['nik'])) ? $_GET['nik'] : $nik;
    
    $dataPribadi = $db->getOne('data_pribadi', '*', ['nik' => $targetNik]);
    
    if ($dataPribadi) {
        jsonResponse(['success' => true, 'data' => $dataPribadi]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Data pribadi belum diisi'], 404);
    }
}

/**
 * Create data pribadi
 */
function handlePost($db, $nik) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validasi input
    $required = ['nama_lengkap', 'jenis_kelamin', 'agama'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            jsonResponse(['success' => false, 'message' => "Field $field wajib diisi"], 400);
        }
    }
    
    // Check if already exists
    if ($db->exists('data_pribadi', ['nik' => $nik])) {
        jsonResponse(['success' => false, 'message' => 'Data pribadi sudah ada, gunakan PUT untuk update'], 400);
    }
    
    // Prepare data
    $insertData = [
        'nik' => $nik,
        'nama_lengkap' => Middleware::sanitize($data['nama_lengkap']),
        'tempat_lahir' => Middleware::sanitize($data['tempat_lahir'] ?? ''),
        'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
        'jenis_kelamin' => $data['jenis_kelamin'],
        'agama' => $data['agama'],
        'status_perkawinan' => $data['status_perkawinan'] ?? 'Belum Kawin',
        'pekerjaan' => Middleware::sanitize($data['pekerjaan'] ?? ''),
        'pendidikan_terakhir' => Middleware::sanitize($data['pendidikan_terakhir'] ?? ''),
        'kewarganegaraan' => $data['kewarganegaraan'] ?? 'WNI',
        'golongan_darah' => $data['golongan_darah'] ?? '-'
    ];
    
    $result = $db->insert('data_pribadi', $insertData);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data pribadi berhasil disimpan', 'id' => $result]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menyimpan data pribadi'], 500);
    }
}

/**
 * Update data pribadi
 */
function handlePut($db, $nik) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Check if exists
    if (!$db->exists('data_pribadi', ['nik' => $nik])) {
        jsonResponse(['success' => false, 'message' => 'Data pribadi belum ada, gunakan POST untuk membuat'], 404);
    }
    
    // Prepare update data
    $updateData = [];
    
    $allowedFields = [
        'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'agama', 'status_perkawinan', 'pekerjaan', 'pendidikan_terakhir',
        'kewarganegaraan', 'golongan_darah'
    ];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updateData[$field] = is_string($data[$field]) ? 
                Middleware::sanitize($data[$field]) : $data[$field];
        }
    }
    
    if (empty($updateData)) {
        jsonResponse(['success' => false, 'message' => 'Tidak ada data yang diupdate'], 400);
    }
    
    $result = $db->update('data_pribadi', $updateData, ['nik' => $nik]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data pribadi berhasil diupdate']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate data pribadi'], 500);
    }
}
