<?php
// db.php - SQLite3 connection (non-PDO) for the events system
require_once __DIR__ . '/config.php';

try {
    $db = new SQLite3(DB_FILE);
    $db->exec('PRAGMA foreign_keys = ON;');

    $schema = <<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    location TEXT NOT NULL,
    date TEXT NOT NULL,
    type TEXT NOT NULL CHECK(type IN ('public','private')),
    created_by INTEGER NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE CASCADE
);
SQL;

    $db->exec($schema);
} catch (Exception $e) {
    die('Database error: ' . $e->getMessage());
}

// helper: last insert id
function db_last_insert_id(SQLite3 $db) {
    return $db->lastInsertRowID();
}

?>
