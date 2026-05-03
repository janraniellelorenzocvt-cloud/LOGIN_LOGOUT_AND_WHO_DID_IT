<?php
session_start(); 
require '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['tool_name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $cat_id = $_POST['category_id']; 
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO tools (tool_name, brand, price, category_id, added_by, last_updated_by) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $brand, $price, $cat_id, $user_id, $user_id])) {
        header("Location: ../index.php?msg=success");
    } else {
        echo "Error: Could not save the tool.";
    }
}
