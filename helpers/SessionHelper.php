<?php
/**
 * Session Helper
 * Handles user authentication and role-based access control
 */
class SessionHelper {
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Get current user ID
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    // Get current user role
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }

    // Require Login
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('location: ' . APP_URL . '/auth/login');
            exit;
        }
    }

    // Require Role
    public static function requireRole($role) {
        self::requireLogin();
        
        $roles = is_array($role) ? $role : [$role];
        
        if (!in_array(self::getUserRole(), $roles)) {
            // Unauthorized access
            header('location: ' . APP_URL . '/pages/unauthorized');
            exit;
        }
    }

    // Flash message helper
    public static function flash($name = '', $message = '', $class = 'alert alert-success') {
        if (!empty($name)) {
            if (!empty($message) && empty($_SESSION[$name])) {
                if (!empty($_SESSION[$name])) {
                    unset($_SESSION[$name]);
                }

                if (!empty($_SESSION[$name . '_class'])) {
                    unset($_SESSION[$name . '_class']);
                }

                $_SESSION[$name] = $message;
                $_SESSION[$name . '_class'] = $class;
            } elseif (empty($message) && !empty($_SESSION[$name])) {
                $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
                echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';
                unset($_SESSION[$name]);
                unset($_SESSION[$name . '_class']);
            }
        }
    }
}
