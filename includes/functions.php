<?php
// Functions untuk keamanan dan utility

// Cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['id_user']) && isset($_SESSION['nik']);
}

// Cek role user
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirect jika tidak login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit;
    }
}

// Redirect jika bukan admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: ../views/warga/dashboard_warga.php");
        exit;
    }
}

// Sanitize input
function clean($data) {
    global $koneksi;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($koneksi, $data);
    return $data;
}

// Format tanggal Indonesia
function formatTanggal($tanggal) {
    if (!$tanggal) return '-';
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $split = explode('-', $tanggal);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// // Response JSON ini digunakan untuk API responses tidak perlu dipakai sekarang biar kan di command line
// function jsonResponse($success, $message, $data = null) {
//     header('Content-Type: application/json');
//     echo json_encode([
//         'success' => $success,
//         'message' => $message,
//         'data' => $data
//     ]);
//     exit;
// }

// Validasi NIK (16 digit)
function validateNIK($nik) {
    return preg_match('/^[0-9]{16}$/', $nik);
}

// Generate response alert
function setAlert($type, $message) {
    $_SESSION['alert'] = [
        'type' => $type, // success, error, warning, info
        'message' => $message
    ];
}

// Tampilkan alert
function showAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        $alertClass = '';
        switch($alert['type']) {
            case 'success': $alertClass = 'alert-success'; break;
            case 'error': $alertClass = 'alert-danger'; break;
            case 'warning': $alertClass = 'alert-warning'; break;
            default: $alertClass = 'alert-info';
        }
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($alert['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
        unset($_SESSION['alert']);
    }
}

// Upload file
function uploadFile($file, $uploadDir = '../uploads/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $uploadDir . $filename;
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }
    
    return false;
}
?>
