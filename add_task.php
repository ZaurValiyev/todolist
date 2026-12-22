<?php
require 'includes/init.php';

// the empty form is index.html, this page only receives it
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.html');
    exit;
}

$task = new Task();
$task->setFromForm($_POST);

if ($task->validate($pdo)) {
    $task->save($pdo);
    $_SESSION['flash'] = 'Task added to your list.';
    header('Location: tasks.php');
    exit;
}

// something is wrong: show the form again with the errors and what was typed
$title = 'New task';
$heading = 'What needs doing?';
$button = 'Add to my list';
require 'includes/header.php';
require 'includes/task_form.php';
require 'includes/footer.php';
