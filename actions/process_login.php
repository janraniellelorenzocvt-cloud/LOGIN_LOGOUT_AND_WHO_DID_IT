<?php
session_start();
require '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();

    if ($admin) {
        if (password_verify($pass, $admin['password'])) {
            $_SESSION['user_id'] = $admin['user_id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['full_name'] = $admin['first_name'] . " " . $admin['last_name'];

            header("Location: ../index.php?login=success");
            exit();
        } else {
            header("Location: ../login.php?error=wrong_password");
            exit();
        }
    } else {
        header("Location: ../login.php?error=user_not_found");
        exit();
    }
}