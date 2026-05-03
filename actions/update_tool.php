<?php
session_start(); 
require '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tool_id = $_POST['tool_id'];
    $name = $_POST['tool_name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $cat_id = $_POST['category_id'];
    
    $updated_by = $_SESSION['user_id']; 

    $sql = "UPDATE tools 
            SET tool_name = ?, brand = ?, price = ?, category_id = ?, last_updated_by = ?, last_updated = NOW() 
            WHERE tool_id = ?";
    
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $brand, $price, $cat_id, $updated_by, $tool_id])) {
        header("Location: ../index.php?msg=updated");
    } else {
        echo "Error updating record.";
    }
}