<?php
function sendJson(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_PRETTY_PRINT);
    exit;
}

function requireMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        sendJson([
            "status" => "error",
            "message" => "Only {$method} method allowed"
        ], 405);
    }
}

function readJsonBody(): array
{
    $rawBody = file_get_contents("php://input");

    if ($rawBody === false || trim($rawBody) === '') {
        return [];
    }

    $data = json_decode($rawBody, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        sendJson([
            "status" => "error",
            "message" => "Invalid JSON request body"
        ], 400);
    }

    return $data;
}

function getAuthorizationHeader(): ?string
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];

    foreach ($headers as $name => $value) {
        if (strtolower($name) === 'authorization') {
            return $value;
        }
    }

    return $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? null;
}

function getBearerToken(): string
{
    $authHeader = getAuthorizationHeader();

    if (!$authHeader) {
        sendJson([
            "status" => "error",
            "message" => "Authorization header missing"
        ], 401);
    }

    if (!preg_match('/^Bearer\s+(.+)$/i', trim($authHeader), $matches)) {
        sendJson([
            "status" => "error",
            "message" => "Invalid token format. Use: Bearer <token>"
        ], 401);
    }

    return trim($matches[1]);
}
?>
