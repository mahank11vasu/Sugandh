<?php
// Database settings live in config.php, which is NOT committed to git.
// Copy config.example.php to config.php and fill in your own values.
$config = require __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name']);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Database connection failed.");
}
$conn->set_charset('utf8mb4');

/**
 * Runs a query with bound parameters, so user input is never pasted into SQL.
 * Returns a mysqli_result for SELECT, true for other successful queries, false on error.
 *
 * Example: db_query($conn, "SELECT id FROM users WHERE email = ?", "s", [$email]);
 */
function db_query(mysqli $conn, string $sql, string $types = '', array $params = [])
{
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        error_log("Query failed: " . $stmt->error);
        return false;
    }
    $result = $stmt->get_result();
    return $result === false ? true : $result;
}
?>
