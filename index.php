<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$user = current_user();
if (!$user) redirect('/views/login.php');

require __DIR__ . '/views/header.php';
?>
<h1>Контролна табла</h1>
<p>Добредојдовте, <?php echo htmlspecialchars($user['username']); ?>.</p>
<ul>
    <li><a href="/views/list.php">Преглед на настани</a></li>
    <li><a href="/views/create.php">Додај настан</a></li>
</ul>
<?php require __DIR__ . '/views/footer.php'; ?>
