<?php
require_once __DIR__ . '/../config/helpers.php';

requireMethod('GET');

$user = require_once __DIR__ . '/../middleware/auth.php';

sendJson([
    "status" => "success",
    "message" => "Access granted to protected route",
    "user" => $user->data
]);
?>
