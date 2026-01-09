<?php
/**
 * ============================================
 * API: Dashboard
 * File: api/dashboard.php
 * ============================================
 */

require_once '../includes/config.php';

header('Content-Type: application/json');

// Check authentication
Middleware::requireLogin();

$role = $_SESSION['role'];
$nik = $_SESSION['nik'];

try {
    if ($role === 'admin') {
        $data = getAdminDashboard($db, $koneksi);
    } else {
        $data = getUserDashboard($db, $nik, $koneksi);
    }
    
    jsonResponse(['success' => true, 'data' => $data]);
    
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get dashboard data for admin
 */
function getAdminDashboard($db, $koneksi) {
    // Basic statistics
    $stats = [
        'total_warga' => $db->count('warga'),
        'total_warga_aktif' => $db->count('warga', ['status' => 'active']),
        'total_warga_pending' => $db->count('warga', ['status' => 'pending']),
        'total_keluarga' => 0,
        'total_pengajuan' => $db->count('pengajuan_surat'),
        'pengajuan_pending' => $db->count('pengajuan_surat', ['status' => 'pending']),
        'pengajuan_diproses' => $db->count('pengajuan_surat', ['status' => 'diproses']),
        'pengajuan_disetujui' => $db->count('pengajuan_surat', ['status' => 'disetujui']),
        'pengajuan_ditolak' => $db->count('pengajuan_surat', ['status' => 'ditolak'])
    ];
    
    // Count unique families (by no_kk)
    $result = mysqli_query($koneksi, "SELECT COUNT(DISTINCT no_kk) as total FROM data_keluarga");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $stats['total_keluarga'] = $row['total'];
    }
    
    // Recent registrations (last 7 days)
    $sql = "SELECT COUNT(*) as total FROM warga 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result = mysqli_query($koneksi, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $stats['registrasi_minggu_ini'] = $row['total'];
    }
    
    // Recent pengajuan (last 10)
    $sql = "SELECT p.*, w.username, w.alamat 
            FROM pengajuan_surat p
            LEFT JOIN warga w ON p.nik = w.nik
            ORDER BY p.tanggal_pengajuan DESC
            LIMIT 10";
    $result = mysqli_query($koneksi, $sql);
    $recentPengajuan = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $recentPengajuan[] = $row;
        }
    }
    
    // Pending verifications
    $sql = "SELECT * FROM warga 
            WHERE status = 'pending' 
            ORDER BY created_at DESC
            LIMIT 10";
    $result = mysqli_query($koneksi, $sql);
    $pendingUsers = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Hide password
            unset($row['password']);
            $pendingUsers[] = $row;
        }
    }
    
    // Demographics by gender
    $sql = "SELECT jenis_kelamin, COUNT(*) as total 
            FROM data_pribadi 
            GROUP BY jenis_kelamin";
    $result = mysqli_query($koneksi, $sql);
    $demographics = ['gender' => []];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $demographics['gender'][] = $row;
        }
    }
    
    // Demographics by age group
    $sql = "SELECT 
            CASE 
                WHEN umur < 17 THEN 'Anak (0-16)'
                WHEN umur BETWEEN 17 AND 25 THEN 'Remaja (17-25)'
                WHEN umur BETWEEN 26 AND 45 THEN 'Dewasa (26-45)'
                WHEN umur BETWEEN 46 AND 60 THEN 'Paruh Baya (46-60)'
                ELSE 'Lansia (60+)'
            END as kelompok_umur,
            COUNT(*) as total
            FROM warga
            WHERE umur > 0
            GROUP BY kelompok_umur
            ORDER BY 
                CASE kelompok_umur
                    WHEN 'Anak (0-16)' THEN 1
                    WHEN 'Remaja (17-25)' THEN 2
                    WHEN 'Dewasa (26-45)' THEN 3
                    WHEN 'Paruh Baya (46-60)' THEN 4
                    ELSE 5
                END";
    $result = mysqli_query($koneksi, $sql);
    $demographics['age'] = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $demographics['age'][] = $row;
        }
    }
    
    // Monthly statistics (last 6 months)
    $sql = "SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as bulan,
            COUNT(*) as total
            FROM warga
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY bulan
            ORDER BY bulan ASC";
    $result = mysqli_query($koneksi, $sql);
    $monthlyRegistrations = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $monthlyRegistrations[] = $row;
        }
    }
    
    return [
        'stats' => $stats,
        'recent_pengajuan' => $recentPengajuan,
        'pending_users' => $pendingUsers,
        'demographics' => $demographics,
        'monthly_registrations' => $monthlyRegistrations
    ];
}

/**
 * Get dashboard data for regular user
 */
function getUserDashboard($db, $nik, $koneksi) {
    // User statistics
    $stats = [
        'total_pengajuan' => $db->count('pengajuan_surat', ['nik' => $nik]),
        'pengajuan_pending' => $db->count('pengajuan_surat', ['nik' => $nik, 'status' => 'pending']),
        'pengajuan_diproses' => $db->count('pengajuan_surat', ['nik' => $nik, 'status' => 'diproses']),
        'pengajuan_disetujui' => $db->count('pengajuan_surat', ['nik' => $nik, 'status' => 'disetujui']),
        'pengajuan_ditolak' => $db->count('pengajuan_surat', ['nik' => $nik, 'status' => 'ditolak']),
        'total_anggota_keluarga' => $db->count('data_keluarga', ['nik_kepala' => $nik])
    ];
    
    // Check if user has completed profile
    $dataPribadi = $db->getOne('data_pribadi', '*', ['nik' => $nik]);
    $stats['profile_completed'] = !empty($dataPribadi);
    
    // Recent pengajuan
    $sql = "SELECT * FROM pengajuan_surat 
            WHERE nik = ? 
            ORDER BY tanggal_pengajuan DESC 
            LIMIT 5";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nik);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $recentPengajuan = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $recentPengajuan[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
    
    // Get user profile
    $userProfile = $db->getOne('warga', 'username, alamat, rt, rw, no_hp, email', ['nik' => $nik]);
    
    // Get ketua RT/RW info
    $sql = "SELECT * FROM ketua_rt_rw WHERE status = 'active' ORDER BY jabatan ASC LIMIT 5";
    $result = mysqli_query($koneksi, $sql);
    $ketuaRTRW = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $ketuaRTRW[] = $row;
        }
    }
    
    return [
        'stats' => $stats,
        'recent_pengajuan' => $recentPengajuan,
        'profile' => $userProfile,
        'data_pribadi' => $dataPribadi,
        'ketua_rt_rw' => $ketuaRTRW
    ];
}
