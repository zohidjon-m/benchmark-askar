<?php
function db(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli(
        getenv('DB_HOST') ?: 'db',
        getenv('DB_USER') ?: 'askar',
        getenv('DB_PASSWORD') ?: 'askar-db-password',
        getenv('DB_NAME') ?: 'askar'
    );

    if ($conn->connect_errno) {
        http_response_code(503);
        die('Database connection failed: ' . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
