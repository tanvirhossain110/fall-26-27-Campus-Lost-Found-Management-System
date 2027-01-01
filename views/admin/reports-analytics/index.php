<?php
$method = $_SERVER["REQUEST_METHOD"];
// The root front controller has already checked the signed-in role.
require __DIR__ . "/../../layouts/module.php";
