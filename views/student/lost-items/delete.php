<?php
session_start();
require_once __DIR__ . '/../../../controllers/StudentFacultyController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$ctrl = new StudentFacultyController();
$ctrl->deleteLost((int)($_POST['id'] ?? -1));

header('Location: index.php');
exit;
