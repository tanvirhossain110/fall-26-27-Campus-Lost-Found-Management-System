<?php
// $pageTitle and $activeNav are set by the including view
$pageTitle = $pageTitle ?? 'Student Dashboard';
$activeNav = $activeNav ?? 'home';
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | Campus Lost &amp; Found</title>
  <link rel="stylesheet" href="/css/student-faculty.css">
</head>
<body>

  <header class="header">
    <a href="../index.php" class="logo">Campus<span>Lost&amp;Found</span></a>
    <div class="user-info">
      <span class="badge student"><?= htmlspecialchars($_SESSION['user']['role'] ?? 'Student') ?></span>
      <span>Welcome, <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Guest') ?></span>
      <a href="../index.php?action=logout" class="btn btn-small btn-light">Logout</a>
    </div>
  </header>
