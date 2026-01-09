<?php
/**
 * ============================================
 * API: Ketua RT/RW
 * File: api/ketua_rt.php
 * ============================================
 */

require_once '../includes/config.php';

header('Content-Type: application/json');

// Check authentication
Middleware::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$role = $_SESSION['role'];

try {
    switch ($method) {
        case 'GET':
            handleGet($db);
            break;
            
        case 'POST':
            Middleware::requireAdmin(); // Only admin can create
            handlePost($db);
            break;
            
        case 'PUT':
            Middleware::requireAdmin(); // Only admin can update
            handlePut($db);
            break;
            
        case 'DELETE':
            Middleware::requireAdmin(); // Only admin can delete
            handleDelete($db);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get ketua RT/RW
 */
function handleGet($db) {
    // Get by ID
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $ketua = $db->getOne('ketua_rt_rw', '*', ['id_ketua' => $id]);
        
        if ($ketua) {
            jsonResponse(['success' => true, 'data' => $ketua]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
    }
    
    // Get list with filters
    $where = [];
    
    if (isset($_GET['status'])) {
        $where['status'] = $_GET['status'];
    }
    
    if (isset($_GET['rt'])) {
        $where['rt'] = $_GET['rt'];
    }
    
    if (isset($_GET['rw'])) {
        $where['rw'] = $_GET['rw'];
    }
    
    $ketua = $db->getAll('ketua_rt_rw', '*', $where, 'jabatan ASC, rt ASC');
    
    jsonResponse(['success' => true, 'data' => $ketua, 'total' => count($ketua)]);
}

/**
 * Create ketua RT/RW
 */
function handlePost($db) {
    // Handle file upload for photo
    if (!empty($_FILES['foto'])) {
        $data = $_POST;
        $fileUpload = handleFileUpload($_FILES['foto'], ['jpg', 'jpeg', 'png']);
        
        if (!$fileUpload['success']) {
            jsonResponse(['success' => false, 'message' => $fileUpload['message']], 400);
        }
        
        $data['foto'] = $fileUpload['filename'];
    } else {
        $data = json_decode(file_get_contents('php://input'), true);
    }
    
    // Validasi input
    $required = ['nik', 'nama', 'jabatan', 'alamat'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            jsonResponse(['success' => false, 'message' => "Field $field wajib diisi"], 400);
        }
    }
    
    // Validate NIK
    if (!preg_match('/^\d{16}$/', $data['nik'])) {
        jsonResponse(['success' => false, 'message' => 'NIK harus 16 digit angka'], 400);
    }
    
    // Check if NIK exists in warga table
    if (!$db->exists('warga', ['nik' => $data['nik']])) {
        jsonResponse(['success' => false, 'message' => 'NIK tidak terdaftar sebagai warga'], 400);
    }
    
    // Check if NIK already registered as ketua
    if ($db->exists('ketua_rt_rw', ['nik' => $data['nik']])) {
        jsonResponse(['success' => false, 'message' => 'NIK sudah terdaftar sebagai ketua RT/RW'], 400);
    }
    
    // Prepare data
    $insertData = [
        'nik' => $data['nik'],
        'nama' => Middleware::sanitize($data['nama']),
        'jabatan' => $data['jabatan'],
        'rt' => Middleware::sanitize($data['rt'] ?? ''),
        'rw' => Middleware::sanitize($data['rw'] ?? ''),
        'alamat' => Middleware::sanitize($data['alamat']),
        'no_hp' => Middleware::sanitize($data['no_hp'] ?? ''),
        'periode_mulai' => $data['periode_mulai'] ?? null,
        'periode_selesai' => $data['periode_selesai'] ?? null,
        'status' => $data['status'] ?? 'active',
        'foto' => $data['foto'] ?? null
    ];
    
    $result = $db->insert('ketua_rt_rw', $insertData);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data ketua RT/RW berhasil ditambahkan', 'id' => $result]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menambahkan data ketua RT/RW'], 500);
    }
}

/**
 * Update ketua RT/RW
 */
function handlePut($db) {
    // Handle file upload for photo
    if (!empty($_FILES['foto'])) {
        $data = $_POST;
        $fileUpload = handleFileUpload($_FILES['foto'], ['jpg', 'jpeg', 'png']);
        
        if (!$fileUpload['success']) {
            jsonResponse(['success' => false, 'message' => $fileUpload['message']], 400);
        }
        
        $data['foto'] = $fileUpload['filename'];
    } else {
        $data = json_decode(file_get_contents('php://input'), true);
    }
    
    if (!isset($data['id_ketua'])) {
        jsonResponse(['success' => false, 'message' => 'ID ketua diperlukan'], 400);
    }
    
    $id = (int) $data['id_ketua'];
    
    // Check if exists
    if (!$db->exists('ketua_rt_rw', ['id_ketua' => $id])) {
        jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }
    
    // Prepare update data
    $updateData = [];
    
    $allowedFields = [
        'nama', 'jabatan', 'rt', 'rw', 'alamat', 'no_hp',
        'periode_mulai', 'periode_selesai', 'status', 'foto'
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
    
    $result = $db->update('ketua_rt_rw', $updateData, ['id_ketua' => $id]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data ketua RT/RW berhasil diupdate']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate data ketua RT/RW'], 500);
    }
}

/**
 * Delete ketua RT/RW
 */
function handleDelete($db) {
    if (!isset($_GET['id'])) {
        jsonResponse(['success' => false, 'message' => 'ID ketua diperlukan'], 400);
    }
    
    $id = (int) $_GET['id'];
    
    // Check if exists
    if (!$db->exists('ketua_rt_rw', ['id_ketua' => $id])) {
        jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    }
    
    $result = $db->delete('ketua_rt_rw', ['id_ketua' => $id]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data ketua RT/RW berhasil dihapus']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menghapus data ketua RT/RW'], 500);
    }
}
