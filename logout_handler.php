<?php
require_once __DIR__ . '/auth.php';
user_logout();
flash('success', 'Logged out');
redirect('/views/login.php');
?>

