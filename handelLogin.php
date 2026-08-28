<?php

require_once __DIR__ . '/../helper/helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../inc/login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

foreach (getUsers() as $user) {

    if (
        strtolower($user['email']) === strtolower($email) &&
        password_verify($password, $user['password'])
    ) {
        $_SESSION['user'] = $user;

        header('Location: ../inc/index.php');
        exit;
    }
}

header('Location: ../inc/login.php?error=Invalid email or password');
exit;