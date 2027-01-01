<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Local XAMPP defaults. For a shared hosted database, set these same values
// on every computer (or replace the defaults with the host's DB credentials).
$dbHost = getenv("CAMPUS_DB_HOST") ?: "localhost";
$dbUser = getenv("CAMPUS_DB_USER") ?: "root";
$dbPass = getenv("CAMPUS_DB_PASS") ?: "";
$dbName = getenv("CAMPUS_DB_NAME") ?: "campus_lost_found";
$dbPort = (int)(getenv("CAMPUS_DB_PORT") ?: 3306);

try {
    $conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed. Check the database settings in config/database.php.");
}
