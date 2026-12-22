<?php
require 'includes/init.php';

$task = Task::find($pdo, (int) ($_GET['id'] ?? 0));
if (!$task) {
    $_SESSION['flash'] = 'Task not found.';
    header('Location: tasks.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task->setFromForm($_POST);
    if ($task->validate($pdo)) {
        $task->save($pdo);
        $_SESSION['flash'] = 'Task updated.';
        header('Location: tasks.php');
        exit;
    }
}

$title = 'Edit task';
$heading = 'Change this task';
$button = 'Save changes';
require 'includes/header.php';
require 'includes/task_form.php';
require 'includes/footer.php';
