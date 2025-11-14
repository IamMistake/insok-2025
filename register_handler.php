<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/views/register.php');
$csrf = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
if (!verify_csrf($csrf)) {
    flash('error', 'Invalid CSRF token');
    redirect('/views/register.php');
}
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
if (strlen($username) < 3 || strlen($password) < 6) {
    flash('error', 'Invalid username or password length');
    redirect('/views/register.php');
}
try {
    $uid = user_register($username, $password);
    flash('success', 'Registration successful. Please login.');
    redirect('/views/login.php');
} catch (Exception $e) {
    if ($e->getMessage() === 'username_exists') {
        flash('error', 'Username already exists');
    } else {
        flash('error', 'Error: ' . $e->getMessage());
    }
    redirect('/views/register.php');
}

?>
