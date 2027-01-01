<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
    exit;
}

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Login required."]);
    exit;
}

require_once __DIR__ . "/../config/database.php";
$term = trim((string)($_GET["q"] ?? ""));
if (strlen($term) > 100) {
    http_response_code(400);
    echo json_encode(["error" => "Search text is too long."]);
    exit;
}
$like = "%" . $term . "%";
$stmt = mysqli_prepare($conn, "SELECT id, item, category, location FROM found_items WHERE status='In Storage' AND (item LIKE ? OR category LIKE ? OR location LIKE ?) ORDER BY id DESC LIMIT 50");
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$items = mysqli_fetch_all($result, MYSQLI_ASSOC);
echo json_encode(["items" => $items], JSON_UNESCAPED_UNICODE);
