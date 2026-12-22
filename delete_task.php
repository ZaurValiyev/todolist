<?php
require 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    Task::delete($pdo, (int) ($_POST['id'] ?? 0));
    $_SESSION['flash'] = 'Task deleted.';
}

header('Location: tasks.php');
exit;
