<?php
// Configure environment variables in the local PHP/web server environment.
$dbhost = getenv("TOMS_DB_HOST") ?: "127.0.0.1";
$dbuser = getenv("TOMS_DB_USER") ?: "root";
$dbpassword = getenv("TOMS_DB_PASSWORD") ?: "";
$dbname = getenv("TOMS_DB_NAME") ?: "toms_db";
$conn = mysqli_connect($dbhost, $dbuser, $dbpassword, $dbname);
if (!$conn) {
    http_response_code(503);
    exit("Database connection failed. Check local configuration.");
}
?>
