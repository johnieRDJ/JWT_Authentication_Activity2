<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$jwtConfig = require __DIR__ . '/../config/jwt.php';
$jwt = getBearerToken();

$checkToken = $conn->prepare("SELECT id FROM blacklist_tokens WHERE token = ?");
$checkToken->execute([$jwt]);

if ($checkToken->rowCount() > 0) {
    sendJson([
        "status" => "error",
        "message" => "Token is logged out. Please login again."
    ], 401);
}

try {
    $decoded = JWT::decode($jwt, new Key($jwtConfig['secret'], 'HS256'));
    return $decoded;
} catch (Exception $e) {
    sendJson([
        "status" => "error",
        "message" => "Invalid or expired token"
    ], 401);
}
?>
