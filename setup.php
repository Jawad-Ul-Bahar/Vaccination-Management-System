<?php
/**
 * VaxiCare one-time setup (command line only).
 *
 *   php setup.php           Create the database and demo data if missing.
 *   php setup.php --reset   Drop and recreate everything (demo data reset).
 *
 * Connection settings come from DB_HOST / DB_PORT / DB_USER / DB_PASS /
 * DB_NAME environment variables, defaulting to a standard XAMPP install
 * (localhost, root, no password, vaccination_system).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Setup runs from the command line only: php setup.php');
}

mysqli_report(MYSQLI_REPORT_OFF);
$host = getenv('DB_HOST') ?: 'localhost';
$port = (int) (getenv('DB_PORT') ?: 3306);
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$name = getenv('DB_NAME') ?: 'vaccination_system';
$reset = in_array('--reset', $argv ?? [], true);

$conn = @new mysqli($host, $user, $pass, '', $port);
if ($conn->connect_errno) {
    fwrite(STDERR, "Could not connect to MySQL at $host:$port as $user.\n");
    fwrite(STDERR, "Start MySQL first (XAMPP Control Panel -> MySQL -> Start), then run this again.\n");
    exit(1);
}

$exists = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . $conn->real_escape_string($name) . "'")->num_rows > 0;
$hasTables = false;
if ($exists) {
    $hasTables = (int) $conn->query("SELECT COUNT(*) AS c FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '" . $conn->real_escape_string($name) . "'")->fetch_assoc()['c'] > 0;
}

if ($hasTables && !$reset) {
    echo "Database '$name' already exists with tables — nothing to do.\n";
    echo "Run 'php setup.php --reset' only if you want fresh demo data (this deletes current data).\n";
    exit(0);
}

$sqlFile = __DIR__ . '/vaccination_system.sql';
$sql = file_get_contents($sqlFile);
if ($sql === false) {
    fwrite(STDERR, "vaccination_system.sql not found next to setup.php\n");
    exit(1);
}
// The dump creates/uses the default database name; honour DB_NAME overrides.
if ($name !== 'vaccination_system') {
    $sql = str_replace('vaccination_system', $name, $sql);
}

if (!$conn->multi_query($sql)) {
    fwrite(STDERR, 'Import failed: ' . $conn->error . "\n");
    exit(1);
}
do {
    if ($result = $conn->store_result()) {
        $result->free();
    }
} while ($conn->more_results() && $conn->next_result());

if ($conn->errno) {
    fwrite(STDERR, 'Import failed: ' . $conn->error . "\n");
    exit(1);
}

echo "VaxiCare database '$name' is ready with demo data.\n";
echo "Demo logins (password Demo1234!): parent@demo.local, hospital@demo.local, admin@demo.local\n";
