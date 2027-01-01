<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servername = getenv('DB_HOST') ?: 'bakehub.cf60o0icsl4k.ap-south-1.rds.amazonaws.com';
$username = getenv('DB_USER') ?: 'bakeadmin';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'bakehub';
$port = (int)(getenv('DB_PORT') ?: 3306);

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    die('Database connection failed.');
}
?>
