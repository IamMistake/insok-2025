<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/events.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/views/create.php');
$csrf = isset($_POST['_csrf']) ? $_POST['_csrf'] : '';
if (!verify_csrf($csrf)) {
    flash('error', 'Invalid CSRF token');
    redirect('/views/create.php');
}

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : 'public';

if ($name === '' || $location === '' || $date === '') {
    flash('error', 'All fields are required');
    redirect('/views/create.php');
}

$user = current_user();
$created = events_create($name, $location, $date, $type, $user['id']);
if ($created) {
    flash('success', 'Event created');
    redirect('/views/list.php');
} else {
    flash('error', 'Unable to create event');
    redirect('/views/create.php');
}

?>
