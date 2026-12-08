<?php
// Update these values according to your local MySQL setup.
$host = "localhost";
$username = "root";
$password = "";
$database = "dress_suggestion";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed. Check db.php settings and import database.sql.");
}
$conn->set_charset("utf8mb4");
