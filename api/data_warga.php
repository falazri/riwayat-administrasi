<?php
/**
 * ============================================
 * API: Data Warga (Admin)
 * File: api/data_warga.php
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
            
        case 'POST':
            handlePost($db);
            break;
            
        case 'PUT':
            handlePut($db);
            break;
            
        case 'DELETE':
            handleDelete($db);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get data warga
 */
function handleGet($db, $koneksi) {
    // Get single warga by NIK
    if (isset($_GET['nik'])) {
        $nik = $_GET['nik'];
        
        // Get warga with additional info
        $sql = "SELECT w.*, dp.nama_lengkap, dp.jenis_kelamin, dp.agama, dp.pekerjaan
                FROM warga w
                LEFT JOIN data_pribadi dp ON w.nik = dp.nik
                WHERE w.nik = ?";
        
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $nik);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($result && $row = mysqli_fetch_assoc($result)) {
            // Hide password
            unset($row['password']);
            
            // Get family members
            $keluarga = $db->getAll('data_keluarga', '*', ['nik_kepala' => $nik]);
            $row['anggota_keluarga'] = $keluarga;
            
            // Get pengajuan
            $pengajuan = $db->getAll('pengajuan_surat', '*', ['nik' => $nik], 'tanggal_pengajuan DESC', 10);
            $row['pengajuan'] = $pengajuan;
            
            jsonResponse(['success' => true, 'data' => $row]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data warga tidak ditemukan'], 404);
        }
        
        mysqli_stmt_close($stmt);
        return;
    }
    
    // Get list with filters
    $sql = "SELECT w.*, dp.nama_lengkap, dp.jenis_kelamin, dp.agama, dp.pekerjaan
            FROM warga w
            LEFT JOIN data_pribadi dp ON w.nik = dp.nik
            WHERE 1=1";
    
    $params = [];
    $types = '';
    
    // Apply filters
    if (isset($_GET['status'])) {
        $sql .= " AND w.status = ?";
        $params[] = $_GET['status'];
        $types .= 's';
    }
    
    if (isset($_GET['role'])) {
        $sql .= " AND w.role = ?";
        $params[] = $_GET['role'];
        $types .= 's';
    }
    
    if (isset($_GET['rt'])) {
        $sql .= " AND w.rt = ?";
        $params[] = $_GET['rt'];
        $types .= 's';
    }
    
    if (isset($_GET['rw'])) {
        $sql .= " AND w.rw = ?";
        $params[] = $_GET['rw'];
        $types .= 's';
    }
    
    if (isset($_GET['search'])) {
        $search = '%' . $_GET['search'] . '%';
        $sql .= " AND (w.nik LIKE ? OR w.username LIKE ? OR dp.nama_lengkap LIKE ?)";
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $types .= 'sss';
    }
    
    // Order and limit
    $sql .= " ORDER BY w.created_at DESC";
    
    if (isset($_GET['limit'])) {
        $sql .= " LIMIT " . (int)$_GET['limit'];
    }
    
    // Execute query
    if (!empty($params)) {
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        $result = mysqli_query($koneksi, $sql);
    }
    
    $warga = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Hide password
            unset($row['password']);
            $warga[] = $row;
        }
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM warga w WHERE 1=1";
    if (isset($_GET['status'])) {
        $countSql .= " AND w.status = '" . $_GET['status'] . "'";
    }
    $countResult = mysqli_query($koneksi, $countSql);
    $totalCount = 0;
    if ($countResult) {
        $countRow = mysqli_fetch_assoc($countResult);
        $totalCount = $countRow['total'];
    }
    
    jsonResponse(['success' => true, 'data' => $warga, 'total' => $totalCount]);
}

/**
 * Create warga (manual registration by admin)
 */
function handlePost($db) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validasi input
    $required = ['nik', 'username', 'password', 'alamat'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            jsonResponse(['success' => false, 'message' => "Field $field wajib diisi"], 400);
        }
    }
    
    // Validate NIK
    if (!preg_match('/^\d{16}$/', $data['nik'])) {
        jsonResponse(['success' => false, 'message' => 'NIK harus 16 digit angka'], 400);
    }
    
    // Check if NIK already exists
    if ($db->exists('warga', ['nik' => $data['nik']])) {
        jsonResponse(['success' => false, 'message' => 'NIK sudah terdaftar'], 400);
    }
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
    
    // Prepare data
    $insertData = [
        'nik' => $data['nik'],
        'username' => Middleware::sanitize($data['username']),
        'password' => $hashedPassword,
        'email' => Middleware::sanitize($data['email'] ?? ''),
        'no_hp' => Middleware::sanitize($data['no_hp'] ?? ''),
        'alamat' => Middleware::sanitize($data['alamat']),
        'rt' => Middleware::sanitize($data['rt'] ?? ''),
        'rw' => Middleware::sanitize($data['rw'] ?? ''),
        'kelurahan' => Middleware::sanitize($data['kelurahan'] ?? ''),
        'kecamatan' => Middleware::sanitize($data['kecamatan'] ?? ''),
        'umur' => (int)($data['umur'] ?? 0),
        'role' => $data['role'] ?? 'user',
        'status' => $data['status'] ?? 'active'
    ];
    
    $result = $db->insert('warga', $insertData);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data warga berhasil ditambahkan', 'id' => $result]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menambahkan data warga'], 500);
    }
}

/**
 * Update warga
 */
function handlePut($db) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['nik'])) {
        jsonResponse(['success' => false, 'message' => 'NIK diperlukan'], 400);
    }
    
    $nik = $data['nik'];
    
    // Check if warga exists
    if (!$db->exists('warga', ['nik' => $nik])) {
        jsonResponse(['success' => false, 'message' => 'Data warga tidak ditemukan'], 404);
    }
    
    // Prepare update data
    $updateData = [];
    
    $allowedFields = [
        'username', 'email', 'no_hp', 'alamat', 'rt', 'rw',
        'kelurahan', 'kecamatan', 'umur', 'status', 'role'
    ];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updateData[$field] = is_string($data[$field]) ? 
                Middleware::sanitize($data[$field]) : $data[$field];
        }
    }
    
    // Handle password update
    if (!empty($data['password'])) {
        $updateData['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
    }
    
    if (empty($updateData)) {
        jsonResponse(['success' => false, 'message' => 'Tidak ada data yang diupdate'], 400);
    }
    
    $result = $db->update('warga', $updateData, ['nik' => $nik]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data warga berhasil diupdate']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate data warga'], 500);
    }
}

/**
 * Delete warga
 */
function handleDelete($db) {
    if (!isset($_GET['nik'])) {
        jsonResponse(['success' => false, 'message' => 'NIK diperlukan'], 400);
    }
    
    $nik = $_GET['nik'];
    
    // Check if warga exists
    if (!$db->exists('warga', ['nik' => $nik])) {
        jsonResponse(['success' => false, 'message' => 'Data warga tidak ditemukan'], 404);
    }
    
    // Don't allow deleting admin
    $warga = $db->getOne('warga', 'role', ['nik' => $nik]);
    if ($warga['role'] === 'admin') {
        jsonResponse(['success' => false, 'message' => 'Tidak dapat menghapus akun admin'], 400);
    }
    
    $result = $db->delete('warga', ['nik' => $nik]);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Data warga berhasil dihapus']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menghapus data warga'], 500);
    }
}
