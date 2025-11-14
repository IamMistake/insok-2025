<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../events.php';
require_login();
$id = isset($_GET['id']) ? $_GET['id'] : null;
$event = events_get($id);
if (!$event) {
    flash('error', 'Event not found');
    redirect('/views/list.php');
}
require __DIR__ . '/header.php';
?>
<h1>Ажурирај настан</h1>
<form action="/edit_handler.php" method="post">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($event['id']); ?>">
    <div>
        <label>Име: <input type="text" name="name" value="<?php echo htmlspecialchars($event['name']); ?>" required></label>
    </div>
    <div>
        <label>Локација: <input type="text" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required></label>
    </div>
    <div>
        <label>Датум: <input type="date" name="date" value="<?php echo htmlspecialchars($event['date']); ?>" required></label>
    </div>
    <div>
        <label>Тип:
            <select name="type">
                <option value="public" <?php echo $event['type']==='public'?'selected':''; ?>>јавен</option>
                <option value="private" <?php echo $event['type']==='private'?'selected':''; ?>>приватен</option>
            </select>
        </label>
    </div>
    <div>
        <button type="submit">Update</button>
    </div>
</form>

<?php require __DIR__ . '/footer.php'; ?>
