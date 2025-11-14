<?php
// dp.php
// This file used to create a PDO connection. The project now uses the SQLite3 extension
// via `db.php`. Keep this file as a shim to avoid broken requires if any remain.

require_once __DIR__ . '/db.php'; // defines $db
// For compatibility, provide a $pdo variable (null) so legacy code referring to $pdo doesn't fatal.
$pdo = null;

// Note: Use $db (SQLite3 object) instead of $pdo throughout the codebase.

