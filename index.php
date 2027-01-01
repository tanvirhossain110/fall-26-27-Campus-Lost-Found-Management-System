<?php
session_start();

// Opening the project root (http://localhost/campus_lost_found/) always
// starts at the login page. A previously saved login session is cleared here.
if (!isset($_GET["page"])) {
    $_SESSION = [];
    session_regenerate_id(true);
}

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$method = $_SERVER["REQUEST_METHOD"];
if ($method === "POST") {
    $token = $_POST["csrf_token"] ?? "";
    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token)) {
        http_response_code(419);
        exit("Invalid form token. Please reload the page and try again.");
    }
}
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/ModuleController.php";
require_once __DIR__ . "/controllers/AdminController.php";
require_once __DIR__ . "/controllers/OfficerController.php";
require_once __DIR__ . "/controllers/VerifierController.php";
require_once __DIR__ . "/controllers/StudentController.php";

$page = $_GET["page"] ?? "login";
if ($page === "login" || $page === "register" || $page === "logout") {
    $controller = new AuthController($conn);
    if ($page === "login") { $controller->login(); }
    elseif ($page === "register") { $controller->register(); }
    else { $controller->logout(); }
} else {
    $role = $_SESSION["role"] ?? "";
    if ($role === "Admin") {
        $controller = new AdminController($conn);
    } elseif ($role === "Officer") {
        $controller = new OfficerController($conn);
    } elseif ($role === "Verifier") {
        $controller = new VerifierController($conn);
    } elseif ($role === "Student" || $role === "Faculty") {
        $controller = new StudentController($conn);
    } else {
        header("Location: index.php?page=login");
        exit;
    }
    $controller->show($page);
}
