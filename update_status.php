<?php
require 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $statusId = (int) ($_POST['status_id'] ?? 0);

    if (Task::updateStatus($pdo, $id, $statusId)) {
        $_SESSION['flash'] = 'Status updated.';
    }
}

header('Location: tasks.php');
exit;
