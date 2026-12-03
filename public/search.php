<?php

declare(strict_types=1);

require_once __DIR__ . "/../db.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");
header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    http_response_code(405);

    echo json_encode([
        "error" => "Method not allowed."
    ]);
    exit;
}

$search = $_GET["q"] ?? "";

if (!is_string($search)) {
    http_response_code(400);

    echo json_encode([
        "error" => "Invalid search input."
    ]);
    exit;
}

$search = trim($search);

if (
    strlen($search) > 100 ||
    !preg_match('/\A[a-zA-Z0-9 -]+\z/', $search)
) {
    http_response_code(400);

    echo json_encode([
        "error" => "Invalid search input."
    ]);
    exit;
}

try {
    $pdo = connectDatabase();

    $stmt = $pdo->prepare(
        "SELECT name, price
         FROM products
         WHERE name LIKE :search
         ORDER BY name
         LIMIT 50"
    );

    $stmt->execute([
        "search" => "%" . $search . "%"
    ]);

    echo json_encode(
        $stmt->fetchAll(),
        JSON_THROW_ON_ERROR
    );

} catch (Throwable $e) {
    error_log("Product search operation failed.");

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to process request."
    ]);
}
