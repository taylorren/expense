<?php
// src/lib/database.php
// Returns a PDO connection to the SQLite database

function getDatabaseConnection(): PDO {
    $config = require __DIR__ . '/../../config/database.php';
    $db = new PDO('sqlite:' . $config['database']);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}
