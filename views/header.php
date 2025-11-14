<?php
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="mk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Events System</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 10px; }
        .flash { background:#dfd; padding:10px; margin-bottom:10px; }
        .error { background:#fdd; padding:10px; margin-bottom:10px; }
    </style>
</head>
<body>
<div class="nav">
    <a href="/index.php">Home</a>
    <a href="/views/list.php">Events</a>
    <a href="/views/create.php">Create event</a>
    <?php if (!empty($_SESSION['user'])): ?>
        <span>Logged as <?php echo htmlspecialchars($_SESSION['user']['username']); ?></span>
        <a href="/logout_handler.php">Logout</a>
    <?php else: ?>
        <a href="/login.php">Login</a>
        <a href="/register.php">Register</a>
    <?php endif; ?>
</div>
<?php if ($m = flash('success')): ?><div class="flash"><?php echo htmlspecialchars($m); ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="error"><?php echo htmlspecialchars($m); ?></div><?php endif; ?>

