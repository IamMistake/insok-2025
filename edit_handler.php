<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/events.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/views/list.php');
$csrf = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
if (!verify_csrf($csrf)) {
    flash('error', 'Invalid CSRF token');
    redirect('/views/list.php');
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : 'public';

if ($id <= 0 || $name === '' || $location === '' || $date === '') {
    flash('error', 'Missing fields');
    redirect('/views/edit.php?id=' . $id);
}

$ok = events_update($id, $name, $location, $date, $type);
if ($ok) {
    flash('success', 'Event updated');
} else {
    flash('error', 'Unable to update event');
}
redirect('/views/list.php');

?>
