<?php
require_once __DIR__ . "/../config/db.php";

$code = isset($_GET["code"]) ? trim($_GET["code"]) : "";

if ($code === "") {
  http_response_code(404);
  echo "Not found";
  exit;
}

$stmt = $conn->prepare("SELECT original_url FROM urls WHERE code = ? LIMIT 1");
$stmt->bind_param("s", $code);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  http_response_code(404);
  echo "Not found";
  exit;
}

$row = $res->fetch_assoc();
header("Location: " . $row["original_url"], true, 302);
exit;
