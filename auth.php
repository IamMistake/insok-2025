?php
// auth.php - authentication helpers using SQLite3 (non-PDO)
require_once __DIR__ . '/db.php';

// Compatibility helper for random token generation
function random_token_bytes($length = 16) {
    if (function_exists('random_bytes')) {
        return random_bytes($length);
    }
    if (function_exists('openssl_random_pseudo_bytes')) {
        return openssl_random_pseudo_bytes($length);
    }
    // fallback - not cryptographically secure but keeps code working
    return substr(str_shuffle(str_repeat('0123456789abcdef', 8)), 0, $length);
}

// CSRF helpers
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_token_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    $token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return "<input type=\"hidden\" name=\"_csrf\" value=\"$token\">";
}

function verify_csrf($token) {
    if (!isset($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], (string)$token);
}

// auth functions
function user_register($username, $password) {
    global $db;
    $stmt = $db->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->bindValue(':password', password_hash($password, PASSWORD_DEFAULT), SQLITE3_TEXT);
    $res = $stmt->execute();
    $err = $db->lastErrorCode();
    if ($err === 0) return db_last_insert_id($db);
    if ($err == 19) throw new Exception('username_exists');
    throw new Exception($db->lastErrorMsg());
}

function user_login($username, $password) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $res = $stmt->execute();
    if ($res) {
        $user = $res->fetchArray(SQLITE3_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            // set session
            $_SESSION['user'] = array('id' => $user['id'], 'username' => $user['username']);
            return true;
        }
    }
    return false;
}

function require_login() {
    if (empty($_SESSION['user'])) {
        redirect('login.php');
    }
}

function current_user() {
    if (!empty($_SESSION['user'])) return $_SESSION['user'];
    return null;
}

function user_logout() {
    unset($_SESSION['user']);
}

?>
