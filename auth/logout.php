<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$jwtConfig = require __DIR__ . '/../config/jwt.php';

requireMethod('POST');

$jwt = getBearerToken();

try {
    JWT::decode($jwt, new Key($jwtConfig['secret'], 'HS256'));
} catch (Exception $e) {
    sendJson([
        "status" => "error",
        "message" => "Invalid or expired token"
    ], 401);
}

$checkToken = $conn->prepare("SELECT id FROM blacklist_tokens WHERE token = ?");
$checkToken->execute([$jwt]);

if ($checkToken->rowCount() > 0) {
    sendJson([
        "status" => "success",
        "message" => "Token is already logged out."
    ]);
}

$stmt = $conn->prepare("INSERT INTO blacklist_tokens (token) VALUES (?)");

if ($stmt->execute([$jwt])) {
    sendJson([
        "status" => "success",
        "message" => "Logout successful. Token has been invalidated."
    ]);
}

sendJson([
    "status" => "error",
    "message" => "Logout failed"
], 500);
?>
