<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../events.php';
require_login();
$user = current_user();
require __DIR__ . '/header.php';
?>
<h1>Додај настан</h1>
<form action="/create_handler.php" method="post">
    <?php echo csrf_field(); ?>
    <div>
        <label>Име: <input type="text" name="name" required></label>
    </div>
    <div>
        <label>Локација: <input type="text" name="location" required></label>
    </div>
    <div>
        <label>Датум: <input type="date" name="date" required></label>
    </div>
    <div>
        <label>Тип:
            <select name="type">
                <option value="public">јавен</option>
                <option value="private">приватен</option>
            </select>
        </label>
    </div>
    <div>
        <button type="submit">Create</button>
    </div>
</form>

<?php require __DIR__ . '/footer.php'; ?>
