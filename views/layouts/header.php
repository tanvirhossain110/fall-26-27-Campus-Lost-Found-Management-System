<?php
$method = $_SERVER["REQUEST_METHOD"];
$displayName = $_SESSION["display_name"] ?? ($_SESSION["user"] ?? "Guest");
$roleName = $_SESSION["role"] ?? "Visitor";
$avatarLetter = strtoupper(substr(trim($displayName), 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#243447">
    <title><?= htmlspecialchars(($title ?? "Campus Lost & Found") . " | Campus Lost & Found") ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="<?= $roleName === "Admin" ? "admin-portal" : "" ?>">
<header class="site-header">
    <a class="brand" href="index.php<?= isset($_SESSION["user_id"]) ? '?page=home' : '?page=login' ?>" aria-label="Campus Lost and Found home">
        <span class="brand-mark">C</span>
        <span class="brand-copy">
            <strong>Campus <em>Lost &amp; Found</em></strong>
            <small>Management System</small>
        </span>
    </a>
    <?php if (isset($_SESSION["user_id"])): ?>
        <div class="user-summary">
            <span class="user-avatar"><?= htmlspecialchars($avatarLetter) ?></span>
            <span class="user-summary-copy">
                <strong><?= htmlspecialchars($displayName) ?></strong>
                <small><?= htmlspecialchars($roleName) ?></small>
            </span>
            <a class="header-profile-link" href="index.php?page=profile">My Profile</a>
        </div>
    <?php else: ?>
        <span class="header-tagline">Find it. Claim it. Return it.</span>
    <?php endif; ?>
</header>
<main class="app-main">
