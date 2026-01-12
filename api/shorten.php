<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$body = file_get_contents("php://input");
$data = json_decode($body, true);

$url = isset($data["url"]) ? trim($data["url"]) : "";

if ($url === "") {
  http_response_code(400);
  echo json_encode(["error" => "URL is required"]);
  exit;
}

if (!filter_var($url, FILTER_VALIDATE_URL)) {
  http_response_code(400);
  echo json_encode(["error" => "Invalid URL"]);
  exit;
}

function genCode($len = 7) {
  $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
  $out = "";
  for ($i = 0; $i < $len; $i++) {
    $out .= $chars[random_int(0, strlen($chars) - 1)];
  }
  return $out;
}

// make sure code is unique
$code = "";
for ($tries = 0; $tries < 10; $tries++) {
  $code = genCode(random_int(6, 8));
  $stmt = $conn->prepare("SELECT id FROM urls WHERE code = ?");
  $stmt->bind_param("s", $code);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res->num_rows === 0) break;
}

$stmt = $conn->prepare("INSERT INTO urls (code, original_url) VALUES (?, ?)");
$stmt->bind_param("ss", $code, $url);
$stmt->execute();

$scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
$host = $_SERVER["HTTP_HOST"];
$base = rtrim(dirname(dirname($_SERVER["SCRIPT_NAME"])), "/\\"); 
// from /short-url-generator/api/shorten.php back to /short-url-generator

$short = $scheme . "://" . $host . $base . "/r/" . $code;

echo json_encode(["short_url" => $short, "code" => $code]);
