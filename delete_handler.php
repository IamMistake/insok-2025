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
try {
    $ok = events_delete($id);
    if ($ok) flash('success', 'Event deleted');
    else flash('error', 'Unable to delete event');
} catch (Exception $e) {
    if ($e->getMessage() === 'private_event_cannot_be_deleted') {
        flash('error', 'Приватен настан не може да се избрише.');
    } else {
        flash('error', 'Error: ' . $e->getMessage());
    }
}
redirect('/views/list.php');

?>
