<?php
/**
 * ============================================
 * API: Data Keluarga
 * File: api/data_keluarga.php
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
            
        case 'DELETE':
            handleDelete($db, $nik);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get data keluarga
 */
function handleGet($db, $nik, $role) {
    $targetNik = ($role === 'admin' && isset($_GET['nik'])) ? $_GET['nik'] : $nik;
    
    // Get single record by ID
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $keluarga = $db->getOne('data_keluarga', '*', ['id_keluarga' => $id, 'nik_kepala' => $targetNik]);
        
        if ($keluarga) {
            jsonResponse(['success' => true, 'data' => $keluarga]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
    }
    
    // Get all family members
    $keluarga = $db->getAll('data_keluarga', '*', ['nik_kepala' => $targetNik], 'id_keluarga ASC');
    
    jsonResponse(['success' => true, 'data' => $keluarga, 'total' => count($keluarga)]);
}

/**
 * Create data keluarga
 */
function handlePost($db, $nik) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validasi input
    $required = ['no_kk', 'nik_anggota', 'nama_anggota', 'hubungan_keluarga', 'jenis_kelamin', 'agama'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            jsonResponse(['success' => false, 'message' => "Field $field wajib diisi"], 400);
        }
    }
    
    // Validate NIK format
    if (!preg_match('/^\d{16}$/', $data['nik_anggota'])) {
        jsonResponse(['success' => false, 'message' => 'NIK harus 16 digit angka'], 400);
    }
    
    // Validate KK format
    if (!preg_match('/^\d{16}$/', $data['no_kk'])) {
        jsonResponse(['success' => false, 'message' => 'No KK harus 16 digit angka'], 400);
    }
    
    // Check if NIK already exists in this family
    if ($db->exists('data_keluarga', ['nik_kepala' => $nik, 'nik_anggota' => $data['nik_anggota']])) {
        jsonResponse(['success' => false, 'message' => 'NIK anggota keluarga sudah terdaftar'], 400);
    }
    
    // Prepare data
    $insertData = [
        'nik_kepala' => $nik,
        'no_kk' => $data['no_kk'],
        'nik_anggota' => $data['nik_anggota'],
        'nama_anggota' => Middleware::sanitize($data['nama_anggota']),
        'hubungan_keluarga' => $data['hubungan_keluarga'],
        'tempat_lahir' => Middleware::sanitize($data['tempat_lahir'] ?? ''),
        'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
        'jenis_kelamin' => $data['jenis_kelamin'],
        'agama' => $data['agama'],
        'pekerjaan' => Middleware::sanitize($data['pekerjaan'] ?? ''),
        'pendidikan' => Middleware::sanitize($data['pendidikan'] ?? ''),
        'status_perkawinan' => $data['status_perkawinan'] ?? 'Belum Kawin'
    ];
    
    $result = $db->insert('data_keluarga', $insertData);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data keluarga berhasil ditambahkan', 'id' => $result]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menambahkan data keluarga'], 500);
    }
}

/**
 * Update data keluarga
 */
function handlePut($db, $nik) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_keluarga'])) {
        jsonResponse(['success' => false, 'message' => 'ID keluarga diperlukan'], 400);
    }
    
    $id = (int) $data['id_keluarga'];
    
    // Check if record exists and belongs to user
    if (!$db->exists('data_keluarga', ['id_keluarga' => $id, 'nik_kepala' => $nik])) {
        jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }
    
    // Prepare update data
    $updateData = [];
    
    $allowedFields = [
        'no_kk', 'nik_anggota', 'nama_anggota', 'hubungan_keluarga',
        'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama',
        'pekerjaan', 'pendidikan', 'status_perkawinan'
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
    
    $result = $db->update('data_keluarga', $updateData, ['id_keluarga' => $id]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data keluarga berhasil diupdate']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate data keluarga'], 500);
    }
}

/**
 * Delete data keluarga
 */
function handleDelete($db, $nik) {
    if (!isset($_GET['id'])) {
        jsonResponse(['success' => false, 'message' => 'ID keluarga diperlukan'], 400);
    }
    
    $id = (int) $_GET['id'];
    
    // Check if record exists and belongs to user
    if (!$db->exists('data_keluarga', ['id_keluarga' => $id, 'nik_kepala' => $nik])) {
        jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }
    
    $result = $db->delete('data_keluarga', ['id_keluarga' => $id]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data keluarga berhasil dihapus']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menghapus data keluarga'], 500);
    }
}
