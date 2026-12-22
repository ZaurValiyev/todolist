<?php
require 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $archive = ($_POST['archive'] ?? '') == '1';
    Task::setArchived($pdo, (int) ($_POST['id'] ?? 0), $archive);
    $_SESSION['flash'] = $archive ? 'Task archived.' : 'Task restored.';
}

header('Location: tasks.php');
exit;
