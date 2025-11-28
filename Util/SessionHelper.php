<?php
// Session helper to ensure consistent session management
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to securely set session values
function setSecureSession($key, $value) {
    $_SESSION[$key] = $value;
}

// Function to get session values with default fallback
function getSecureSession($key, $default = null) {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

// Function to clear all session data securely
function clearSession() {
    $_SESSION = array();
    
    // Delete session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}

// Function to validate session
function validateSession() {
    // Check if user is logged in
    return isset($_SESSION['id']) && isset($_SESSION['username']);
}

// Regenerate session ID to prevent session fixation
function regenerateSessionId() {
    if (session_status() == PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}
?>