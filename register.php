<?php
require_once __DIR__ . '/auth.php';
if (!empty($_SESSION['user'])) redirect('/index.php');
require __DIR__ . '/views/register.php';
?>
