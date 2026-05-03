<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require '../config/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM tools WHERE tool_id = ?");
    
    if ($stmt->execute([$id])) {
        header("Location: ../index.php?msg=deleted");
        exit();
    } else {
        echo "Error: Could not delete the record.";
    }
} else {
    header("Location: ../index.php");
    exit();
}