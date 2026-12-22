<?php $page = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - todo.</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="topbar">
    <a href="dashboard.php" class="logo">todo<span>.</span></a>
    <nav>
      <a href="dashboard.php" <?= $page == 'dashboard.php' ? 'class="active"' : '' ?>>Overview</a>
      <a href="tasks.php" <?= $page == 'tasks.php' ? 'class="active"' : '' ?>>Tasks</a>
      <a href="index.html" <?= $page == 'add_task.php' ? 'class="active"' : '' ?>>New task</a>
      <a href="stats.php" <?= $page == 'stats.php' ? 'class="active"' : '' ?>>Stats</a>
    </nav>
  </header>

  <main>
    <?php if (!empty($_SESSION['flash'])): ?>
      <p class="flash" role="status"><?= e($_SESSION['flash']) ?></p>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
