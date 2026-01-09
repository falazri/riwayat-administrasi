<?php
/**
 * ============================================
 * API: Pengaturan Profil
 * File: api/pengaturan.php
 * ============================================
 */

require_once '../includes/config.php';

header('Content-Type: application/json');

// Check authentication
Middleware::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$nik = $_SESSION['nik'];
$id_user = $_SESSION['id_user'];

try {
    switch ($method) {
        case 'GET':
            handleGet($db, $nik);
            break;
            
        case 'PUT':
            handlePut($db, $nik, $id_user);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get user profile
 */
function handleGet($db, $nik) {
    $user = $db->getOne('warga', 'id_user, nik, username, email, no_hp, alamat, rt, rw, kelurahan, kecamatan, umur, foto_profil', ['nik' => $nik]);
    
    if ($user) {
        jsonResponse(['success' => true, 'data' => $user]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Data user tidak ditemukan'], 404);
    }
}

/**
 * Update user profile
 */
function handlePut($db, $nik, $id_user) {
    // Handle file upload for profile photo
    if (!empty($_FILES['foto_profil'])) {
        $data = $_POST;
        $fileUpload = handleFileUpload($_FILES['foto_profil'], ['jpg', 'jpeg', 'png']);
        
        if (!$fileUpload['success']) {
            jsonResponse(['success' => false, 'message' => $fileUpload['message']], 400);
        }
        
        $data['foto_profil'] = $fileUpload['filename'];
    } else {
        $data = json_decode(file_get_contents('php://input'), true);
    }
    
    // Prepare update data
    $updateData = [];
    
    $allowedFields = [
        'username', 'email', 'no_hp', 'alamat', 'rt', 'rw',
        'kelurahan', 'kecamatan', 'umur', 'foto_profil'
    ];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field]) && $data[$field] !== '') {
            $updateData[$field] = is_string($data[$field]) ? 
                Middleware::sanitize($data[$field]) : $data[$field];
        }
    }
    
    // Handle password change
    if (!empty($data['password_lama']) && !empty($data['password_baru'])) {
        // Verify old password
        $user = $db->getOne('warga', 'password', ['nik' => $nik]);
        
        if (!password_verify($data['password_lama'], $user['password'])) {
            jsonResponse(['success' => false, 'message' => 'Password lama tidak sesuai'], 400);
        }
        
        // Validate new password
        if (strlen($data['password_baru']) < 6) {
            jsonResponse(['success' => false, 'message' => 'Password baru minimal 6 karakter'], 400);
        }
        
        if (isset($data['password_konfirmasi']) && $data['password_baru'] !== $data['password_konfirmasi']) {
            jsonResponse(['success' => false, 'message' => 'Konfirmasi password tidak sesuai'], 400);
        }
        
        $updateData['password'] = password_hash($data['password_baru'], PASSWORD_BCRYPT);
    }
    
    if (empty($updateData)) {
        jsonResponse(['success' => false, 'message' => 'Tidak ada data yang diupdate'], 400);
    }
    
    $result = $db->update('warga', $updateData, ['nik' => $nik]);
    
    if ($result) {
        // Update session if username changed
        if (isset($updateData['username'])) {
            $_SESSION['username'] = $updateData['username'];
        }
        
        // Log activity
        $db->insert('riwayat_administrasi', [
            'nik' => $nik,
            'jenis_kegiatan' => 'Update Profil',
            'keterangan' => 'Pengguna mengupdate data profil'
        ]);
        
        jsonResponse(['success' => true, 'message' => 'Profil berhasil diupdate']);
    } else {
        jsonResponse(['success' => false, 'message' => 'Gagal mengupdate profil'], 500);
    }
}
