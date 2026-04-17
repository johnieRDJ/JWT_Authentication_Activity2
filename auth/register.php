<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/database.php';

requireMethod('POST');

$data = readJsonBody();

if (empty($data['fullname']) || empty($data['email']) || empty($data['password'])) {
    sendJson([
        "status" => "error",
        "message" => "Fullname, email, and password are required"
    ], 400);
}

$fullname = trim($data['fullname']);
$email = strtolower(trim($data['email']));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJson([
        "status" => "error",
        "message" => "Invalid email address"
    ], 400);
}

$password = password_hash($data['password'], PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);

if ($check->rowCount() > 0) {
    sendJson([
        "status" => "error",
        "message" => "Email already exists"
    ], 409);
}

$stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");

if ($stmt->execute([$fullname, $email, $password])) {
    sendJson([
        "status" => "success",
        "message" => "User registered successfully"
    ], 201);
}

sendJson([
    "status" => "error",
    "message" => "Registration failed"
], 500);
?>
