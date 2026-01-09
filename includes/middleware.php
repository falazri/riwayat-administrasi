<?php
/**
 * ============================================
 * Middleware Authentication & Authorization
 * ============================================
 */

class Middleware {
    
    /**
     * Check jika user login
     */
    public static function requireLogin() {
        if (!isset($_SESSION['id_user']) || !isset($_SESSION['nik'])) {
            header("Location: /sipwarga/login.php");
            exit;
        }
    }
    
    /**
     * Check jika user adalah admin
     */
    public static function requireAdmin() {
        self::requireLogin();
        
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /sipwarga/views/warga/dashboard_warga.php");
            exit;
        }
    }
    
    /**
     * Check jika user adalah user biasa (warga)
     */
    public static function requireUser() {
        self::requireLogin();
        
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
            header("Location: /sipwarga/views/admin/dashboard_rt.php");
            exit;
        }
    }
    
    /**
     * Check jika user aktif
     */
    public static function requireActiveUser() {
        self::requireLogin();
        
        if (isset($_SESSION['status']) && $_SESSION['status'] !== 'active') {
            session_destroy();
            header("Location: /sipwarga/login.php?error=inactive");
            exit;
        }
    }
    
    /**
     * Get current user info
     */
    public static function getCurrentUser() {
        if (!isset($_SESSION['id_user'])) {
            return null;
        }
        
        return [
            'id_user' => $_SESSION['id_user'],
            'nik' => $_SESSION['nik'],
            'username' => $_SESSION['username'] ?? 'User',
            'role' => $_SESSION['role'] ?? 'user',
            'status' => $_SESSION['status'] ?? 'active'
        ];
    }
    
    /**
     * Check CSRF Token
     */
    public static function checkCSRF($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            http_response_code(403);
            die(json_encode(['success' => false, 'message' => 'Invalid CSRF token']));
        }
    }
    
    /**
     * Generate CSRF Token
     */
    public static function generateCSRF() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Validasi input
     */
    public static function sanitize($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Check request AJAX
     */
    public static function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
