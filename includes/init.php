<?php
session_start();

require __DIR__ . '/../../config/connection.inc.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

require __DIR__ . '/../classes/Category.php';
require __DIR__ . '/../classes/Priority.php';
require __DIR__ . '/../classes/Status.php';
require __DIR__ . '/../classes/Tag.php';
require __DIR__ . '/../classes/Task.php';
require __DIR__ . '/../classes/Stats.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
