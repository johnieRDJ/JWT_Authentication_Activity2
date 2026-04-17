<?php
header("Content-Type: application/json");

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// remove project folder
$basePath = "/jwt_auth_api";
if (strpos($request, $basePath) === 0) {
    $request = substr($request, strlen($basePath));
}

// remove /index.php if present
$request = preg_replace('#^/index\.php#', '', $request);

// if empty, make it /
if ($request === '' || $request === false) {
    $request = '/';
}

switch ($request) {
    case '/register':
        require __DIR__ . '/auth/register.php';
        break;

    case '/login':
        require __DIR__ . '/auth/login.php';
        break;

    case '/protected':
        require __DIR__ . '/auth/protected.php';
        break;

    case '/logout':
        require __DIR__ . '/auth/logout.php';
        break;

    default:
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Route not found",
            "route_received" => $request
        ]);
        break;
}
?>
