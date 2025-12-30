<?php
class Auth {
    private static $session_started = false;
    
    private static function startSession() {
        if (!self::$session_started) {
            session_start();
            self::$session_started = true;
        }
    }
    
    public static function login($password) {
        self::startSession();
        $config = getConfig();
        
        if ($password === $config->get('admin_password')) {
            $_SESSION['admin_authenticated'] = true;
            $_SESSION['admin_login_time'] = time();
            return true;
        }
        
        return false;
    }
    
    public static function logout() {
        self::startSession();
        session_destroy();
    }
    
    public static function isAuthenticated() {
        self::startSession();
        return isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true;
    }
    
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            header('Location: admin.php');
            exit;
        }
    }
    
    public static function getCSRFToken() {
        self::startSession();
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateCSRFToken($token) {
        self::startSession();
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

function isAdmin() {
    return Auth::isAuthenticated();
}

function requireAdmin() {
    Auth::requireAuth();
}