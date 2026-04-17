<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;

$jwtConfig = require __DIR__ . '/../config/jwt.php';

requireMethod('POST');

$data = readJsonBody();

if (empty($data['email']) || empty($data['password'])) {
    sendJson([
        "status" => "error",
        "message" => "Email and password are required"
    ], 400);
}

$email = strtolower(trim($data['email']));
$password = $data['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    sendJson([
        "status" => "error",
        "message" => "Invalid email or password"
    ], 401);
}

$issuedAt = time();

$payload = [
    "iss" => $jwtConfig['issuer'],
    "aud" => $jwtConfig['audience'],
    "iat" => $issuedAt,
    "exp" => $issuedAt + $jwtConfig['ttl'],
    "data" => [
        "id" => $user['id'],
        "fullname" => $user['fullname'],
        "email" => $user['email']
    ]
];

$jwt = JWT::encode($payload, $jwtConfig['secret'], 'HS256');

sendJson([
    "status" => "success",
    "message" => "Login successful",
    "token" => $jwt
]);
?>
