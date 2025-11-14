<?php
// config.php - basic configuration and session bootstrap
session_start();

// Path to SQLite database file
define('DB_FILE', __DIR__ . '/database.sqlite');

// Simple helper for redirects
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Simple flash messaging
function flash($key, $message = null) {
    if ($message === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $message;
    return true; // explicit return to satisfy static analyzer
}

?>
