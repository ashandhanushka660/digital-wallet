<?php
// Security.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Security {
    
    // 1. Generate CSRF Token (The "ID Card" for forms)
    public static function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // 2. Check CSRF Token
    public static function checkCsrfToken($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            die("❌ Security Error: Invalid or missing CSRF Token.");
        }
        return true;
    }

    // 3. Clean Output (Prevents XSS/Scripts)
    public static function clean($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}