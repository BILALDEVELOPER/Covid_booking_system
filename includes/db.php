<?php
// includes/db.php
// Centralized DB connection using mysqli with error handling.

$config = require __DIR__ . '/../config/config.php';

// Create connection
$mysqli = @new mysqli(
    $config['db_host'],
    $config['db_user'],
    $config['db_pass'],
    $config['db_name']
);

// Check connection
if ($mysqli->connect_errno) {
    die("❌ Database connection failed (" . $mysqli->connect_errno . "): " . $mysqli->connect_error);
}

// Set charset
if (!$mysqli->set_charset("utf8mb4")) {
    die("❌ Error loading character set utf8mb4: " . $mysqli->error);
}
?>
