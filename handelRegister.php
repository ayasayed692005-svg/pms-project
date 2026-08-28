<?php

require_once __DIR__ . '/../helper/helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../inc/register.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    header('Location: ../inc/register.php?error=Please fill all fields');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../inc/register.php?error=Invalid email');
    exit;
}

if ($password !== $confirmPassword) {
    header('Location: ../inc/register.php?error=Passwords do not match');
    exit;
}

foreach (getUsers() as $user) {
    if (strtolower($user['email']) === strtolower($email)) {
        header('Location: ../inc/register.php?error=Email already exists');
        exit;
    }
}

saveUser($name, $email, $password);

header('Location: ../inc/login.php?success=Account created successfully');
exit;