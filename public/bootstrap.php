<?php
session_start();

require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/User.php';
require_once __DIR__ . '/../app/PasswordEntry.php';
require_once __DIR__ . '/../app/PasswordGenerator.php';

$db = (new Database())->connect();
$userModel = new User($db);
$entryModel = new PasswordEntry($db);
$generator = new PasswordGenerator();

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
