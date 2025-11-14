<?php
// events.php - event CRUD helpers (SQLite3)
require_once __DIR__ . '/db.php';

function events_all() {
    global $db;
    $res = $db->query('SELECT e.*, u.username as creator FROM events e JOIN users u ON e.created_by = u.id ORDER BY date DESC');
    $items = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $items[] = $row;
    }
    return $items;
}

function events_get($id) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM events WHERE id = :id');
    $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
    $res = $stmt->execute();
    return $res ? $res->fetchArray(SQLITE3_ASSOC) : null;
}

function events_create($name, $location, $date, $type, $created_by) {
    global $db;
    $stmt = $db->prepare('INSERT INTO events (name, location, date, type, created_by) VALUES (:name, :location, :date, :type, :created_by)');
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':location', $location, SQLITE3_TEXT);
    $stmt->bindValue(':date', $date, SQLITE3_TEXT);
    $stmt->bindValue(':type', $type, SQLITE3_TEXT);
    $stmt->bindValue(':created_by', (int)$created_by, SQLITE3_INTEGER);
    $res = $stmt->execute();
    return $res ? db_last_insert_id($db) : false;
}

function events_update($id, $name, $location, $date, $type) {
    global $db;
    $stmt = $db->prepare('UPDATE events SET name = :name, location = :location, date = :date, type = :type WHERE id = :id');
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':location', $location, SQLITE3_TEXT);
    $stmt->bindValue(':date', $date, SQLITE3_TEXT);
    $stmt->bindValue(':type', $type, SQLITE3_TEXT);
    $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
    $res = $stmt->execute();
    return $db->changes() > 0;
}

function events_delete($id) {
    global $db;
    // first check type
    $e = events_get($id);
    if (!$e) return false;
    if ($e['type'] === 'private') {
        throw new Exception('private_event_cannot_be_deleted');
    }
    $stmt = $db->prepare('DELETE FROM events WHERE id = :id');
    $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
    $res = $stmt->execute();
    return $db->changes() > 0;
}

?>
