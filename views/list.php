<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../events.php';
require_login();
$events = events_all();
require __DIR__ . '/header.php';
?>
<h1>Список на настани</h1>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>Име</th><th>Локација</th><th>Датум</th><th>Тип</th><th>Создадeн од</th><th>Акции</th></tr>
    <?php foreach ($events as $e): ?>
        <tr>
            <td><?php echo htmlspecialchars($e['name']); ?></td>
            <td><?php echo htmlspecialchars($e['location']); ?></td>
            <td><?php echo htmlspecialchars($e['date']); ?></td>
            <td><?php echo htmlspecialchars($e['type']); ?></td>
            <td><?php echo htmlspecialchars($e['creator']); ?></td>
            <td>
                <a href="/views/edit.php?id=<?php echo $e['id']; ?>">Edit</a>
                <form action="/delete_handler.php" method="post" style="display:inline" onsubmit="return confirm('Are you sure?');">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>
