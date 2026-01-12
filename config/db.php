<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "shortener";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  http_response_code(500);
  die("DB connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

