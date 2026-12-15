<?php
// VaxiCare database connection (admin / hospital panel).
// Defaults match a standard XAMPP install. Override with environment
// variables (DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME) anywhere else.
mysqli_report(MYSQLI_REPORT_OFF);
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'vaccination_system';
$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if ($conn->connect_errno) {
    http_response_code(503);
    die('VaxiCare could not connect to its database. Start MySQL, import vaccination_system.sql, then reload this page.');
}
$conn->set_charset('utf8mb4');
