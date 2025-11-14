<?php
require_once __DIR__ . '/../auth.php';
require __DIR__ . '/header.php';
?>
<h1>Регистрација</h1>
<form action="/register_handler.php" method="post">
    <?php echo csrf_field(); ?>
    <div><label>Корисничко име: <input name="username" required></label></div>
    <div><label>Лозинка: <input type="password" name="password" required></label></div>
    <div><button type="submit">Register</button></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>

