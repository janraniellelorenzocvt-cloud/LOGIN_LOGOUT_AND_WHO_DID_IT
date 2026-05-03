<?php require 'config/db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration | Hardware CRM</title>
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .auth-card { background: #1a1a1a; padding: 40px; border-radius: 12px; border: 1px solid #333; width: 100%; max-width: 400px; }
        h2 { color: #fff; margin-bottom: 25px; text-align: center; }
        input { width: 100%; background: #262626; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 6px; margin-bottom: 15px; box-sizing: border-box; }
        .btn-auth { background-color: #433bff; color: white; width: 100%; padding: 12px; border-radius: 6px; border: none; cursor: pointer; font-weight: bold; }
        p { text-align: center; font-size: 14px; color: #888; }
        a { color: #433bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Create Admin Account</h2>
        <form action="actions/process_register.php" method="POST">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn-auth">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>