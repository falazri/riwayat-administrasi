<?php
/**
 * ============================================
 * API: Pengajuan Surat
 * File: api/pengajuan_surat.php
 * ============================================
 */

require_once '../includes/config.php';

header('Content-Type: application/json');

// Check authentication
Middleware::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$nik = $_SESSION['nik'];
$role = $_SESSION['role'];
$id_user = $_SESSION['id_user'];

try {
    switch ($method) {
        case 'GET':
            handleGet($db, $nik, $role);
            break;
            
        case 'POST':
            handlePost($db, $nik);
            break;
            
        case 'PUT':
            handlePut($db, $nik, $role, $id_user);
            break;
            
        case 'DELETE':
            handleDelete($db, $nik, $role);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get pengajuan surat
 */
function handleGet($db, $nik, $role) {
    // Get single pengajuan by ID
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        
        $where = ['id_pengajuan' => $id];
        if ($role !== 'admin') {
            $where['nik'] = $nik; // User only see their own
        }
        
        $pengajuan = $db->getOne('pengajuan_surat', '*', $where);
        
        if ($pengajuan) {
            jsonResponse(['success' => true, 'data' => $pengajuan]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
    }
    
    // Get list with filters
    $where = [];
    $orderBy = 'tanggal_pengajuan DESC';
    
    if ($role === 'admin') {
        // Admin can filter by status
        if (isset($_GET['status'])) {
            $where['status'] = $_GET['status'];
        }
        if (isset($_GET['nik'])) {
            $where['nik'] = $_GET['nik'];
        }
    } else {
        // User only see their own
        $where['nik'] = $nik;
        if (isset($_GET['status'])) {
            $where['status'] = $_GET['status'];
        }
    }
    
    $sql = "SELECT p.*, w.username, w.alamat, w.no_hp 
            FROM pengajuan_surat p
            LEFT JOIN warga w ON p.nik = w.nik";
    
    if (!empty($where)) {
        $conditions = [];
        foreach ($where as $key => $value) {
            $conditions[] = "p.$key = '$value'";
        }
        $sql .= " WHERE " . implode(' AND ', $conditions);
    }
    
    $sql .= " ORDER BY $orderBy";
    
    if (isset($_GET['limit'])) {
        $sql .= " LIMIT " . (int)$_GET['limit'];
    }
    
    $result = mysqli_query($GLOBALS['koneksi'], $sql);
    $pengajuan = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $pengajuan[] = $row;
        }
    }
    
    // Get statistics
    $stats = [
        'total' => count($pengajuan),
        'pending' => $db->count('pengajuan_surat', array_merge($where, ['status' => 'pending'])),
        'diproses' => $db->count('pengajuan_surat', array_merge($where, ['status' => 'diproses'])),
        'disetujui' => $db->count('pengajuan_surat', array_merge($where, ['status' => 'disetujui'])),
        'ditolak' => $db->count('pengajuan_surat', array_merge($where, ['status' => 'ditolak']))
    ];
    
    jsonResponse(['success' => true, 'data' => $pengajuan, 'stats' => $stats]);
}

/**
 * Create pengajuan surat
 */
function handlePost($db, $nik) {
    // Check if using multipart/form-data (with file)
    if (!empty($_FILES['file_pendukung'])) {
        $data = $_POST;
        $fileUpload = handleFileUpload($_FILES['file_pendukung'], ['pdf', 'jpg', 'jpeg', 'png']);
        
        if (!$fileUpload['success']) {
            jsonResponse(['success' => false, 'message' => $fileUpload['message']], 400);
        }
        
        $data['file_pendukung'] = $fileUpload['filename'];
    } else {
        $data = json_decode(file_get_contents('php://input'), true);
    }
    
    // Validasi input
    $required = ['jenis_surat', 'keperluan'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            jsonResponse(['success' => false, 'message' => "Field $field wajib diisi"], 400);
        }
    }
    
    // Prepare data
    $insertData = [
        'nik' => $nik,
        'jenis_surat' => $data['jenis_surat'],
        'keperluan' => Middleware::sanitize($data['keperluan']),
        'keterangan' => Middleware::sanitize($data['keterangan'] ?? ''),
        'file_pendukung' => $data['file_pendukung'] ?? null,
        'status' => 'pending'
    ];
    
    $result = $db->insert('pengajuan_surat', $insertData);
    
    if ($result) {
        // Log activity
        $db->insert('riwayat_administrasi', [
            'nik' => $nik,
            'jenis_kegiatan' => 'Pengajuan ' . $data['jenis_surat'],
            'keterangan' => 'Status: Pending'
        ]);
        
        jsonResponse(['success' => true, 'message' => 'Pengajuan surat berhasil dikirim', 'id' => $result]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengirim pengajuan surat'], 500);
    }
}

/**
 * Update pengajuan surat (untuk proses admin)
 */
function handlePut($db, $nik, $role, $id_user) {
    if ($role !== 'admin') {
        jsonResponse(['success' => false, 'message' => 'Hanya admin yang dapat memproses pengajuan'], 403);
    }
    
    // Check if using multipart/form-data (with file hasil)
    if (!empty($_FILES['file_hasil'])) {
        $data = $_POST;
        $fileUpload = handleFileUpload($_FILES['file_hasil'], ['pdf']);
        
        if (!$fileUpload['success']) {
            jsonResponse(['success' => false, 'message' => $fileUpload['message']], 400);
        }
        
        $data['file_hasil'] = $fileUpload['filename'];
    } else {
        $data = json_decode(file_get_contents('php://input'), true);
    }
    
    if (!isset($data['id_pengajuan'])) {
        jsonResponse(['success' => false, 'message' => 'ID pengajuan diperlukan'], 400);
    }
    
    $id = (int) $data['id_pengajuan'];
    
    // Check if pengajuan exists
    $pengajuan = $db->getOne('pengajuan_surat', '*', ['id_pengajuan' => $id]);
    if (!$pengajuan) {
        jsonResponse(['success' => false, 'message' => 'Pengajuan tidak ditemukan'], 404);
    }
    
    // Prepare update data
    $updateData = [];
    
    if (isset($data['status'])) {
        $updateData['status'] = $data['status'];
        
        if ($data['status'] === 'diproses') {
            $updateData['tanggal_proses'] = date('Y-m-d H:i:s');
        } elseif (in_array($data['status'], ['disetujui', 'ditolak'])) {
            $updateData['tanggal_selesai'] = date('Y-m-d H:i:s');
        }
    }
    
    if (isset($data['catatan_admin'])) {
        $updateData['catatan_admin'] = Middleware::sanitize($data['catatan_admin']);
    }
    
    if (isset($data['file_hasil'])) {
        $updateData['file_hasil'] = $data['file_hasil'];
    }
    
    $updateData['diproses_oleh'] = $id_user;
    
    if (empty($updateData)) {
        jsonResponse(['success' => false, 'message' => 'Tidak ada data yang diupdate'], 400);
    }
    
    $result = $db->update('pengajuan_surat', $updateData, ['id_pengajuan' => $id]);
    
    if ($result) {
        // Log activity
        $db->insert('riwayat_administrasi', [
            'nik' => $pengajuan['nik'],
            'jenis_kegiatan' => 'Update Status ' . $pengajuan['jenis_surat'],
            'keterangan' => 'Status: ' . ($data['status'] ?? 'Diproses')
        ]);
        
        jsonResponse(['success' => true, 'message' => 'Pengajuan berhasil diupdate']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate pengajuan'], 500);
    }
}

/**
 * Delete pengajuan surat
 */
function handleDelete($db, $nik, $role) {
    if (!isset($_GET['id'])) {
        jsonResponse(['success' => false, 'message' => 'ID pengajuan diperlukan'], 400);
    }
    
    $id = (int) $_GET['id'];
    
    // Check if pengajuan exists
    $where = ['id_pengajuan' => $id];
    if ($role !== 'admin') {
        $where['nik'] = $nik; // User can only delete their own
    }
    
    if (!$db->exists('pengajuan_surat', $where)) {
        jsonResponse(['success' => false, 'message' => 'Pengajuan tidak ditemukan'], 404);
    }
    
    // Only allow delete if status is pending or ditolak
    $pengajuan = $db->getOne('pengajuan_surat', 'status', $where);
    if (!in_array($pengajuan['status'], ['pending', 'ditolak'])) {
        jsonResponse(['success' => false, 'message' => 'Hanya pengajuan dengan status pending/ditolak yang dapat dihapus'], 400);
    }
    
    $result = $db->delete('pengajuan_surat', $where);
    
    if ($result) {
        jsonResponse(['success' => true, 'message' => 'Pengajuan berhasil dihapus']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal menghapus pengajuan'], 500);
    }
}
