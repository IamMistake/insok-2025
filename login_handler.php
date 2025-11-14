<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/views/login.php');
$csrf = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
if (!verify_csrf($csrf)) {
    flash('error', 'Invalid CSRF token');
    redirect('/views/login.php');
}
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (user_login($username, $password)) {
    flash('success', 'Logged in');
    redirect('/views/list.php');
} else {
    flash('error', 'Invalid credentials');
    redirect('/views/login.php');
}

?>
