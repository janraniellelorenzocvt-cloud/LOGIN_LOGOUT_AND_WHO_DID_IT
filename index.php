<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config/db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hardware Inventory | Admin: <?= htmlspecialchars($_SESSION['username']) ?></title>
    <style>
        body { 
            background-color: #121212; 
            color: #e0e0e0; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            padding: 40px;
        }

        .header-bar { 
            width: 100%; 
            max-width: 1200px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
        }
        
        .user-info { font-size: 14px; }
        .user-info strong { color: #433bff; }
        
        .btn-logout { 
            color: #e74c3c; 
            text-decoration: none; 
            font-weight: bold; 
            border: 1px solid #e74c3c; 
            padding: 8px 18px; 
            border-radius: 6px; 
            transition: 0.3s;
        }
        .btn-logout:hover { background: #e74c3c; color: #fff; }

        .registration-header { 
            background: #1a1a1a; 
            padding: 30px; 
            border-radius: 12px; 
            border: 1px solid #333; 
            margin-bottom: 40px; 
            width: 100%; 
            max-width: 1200px; 
            box-sizing: border-box;
        }
        .registration-header h3 { margin-top: 0; color: #fff; margin-bottom: 20px; font-size: 18px; }
        
        .form-inline { display: flex; gap: 15px; flex-wrap: wrap; }
        
        input, select { 
            background: #262626; 
            border: 1px solid #333; 
            color: #fff; 
            padding: 12px; 
            border-radius: 6px; 
            flex: 1; 
            min-width: 150px;
            font-size: 14px;
        }

        .btn-add { 
            background-color: #433bff; 
            color: white; 
            padding: 12px 25px; 
            border-radius: 6px; 
            border: none; 
            cursor: pointer; 
            font-weight: 600; 
            transition: 0.2s;
        }
        .btn-add:hover { background-color: #352ed9; }

        /* Table Styling[cite: 1] */
        .table-container { width: 100%; max-width: 1200px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background-color: #1a1a1a; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        th { text-align: left; padding: 18px; color: #888; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #333; letter-spacing: 1px; }
        td { padding: 18px; border-bottom: 1px solid #262626; font-size: 14px; }
        tr:hover { background-color: #222; }

        /* Tracking Column Visuals[cite: 1] */
        .user-tag { color: #433bff; font-weight: 600; }
        .timestamp { color: #666; font-size: 12px; font-family: monospace; }
        .action-link { text-decoration: none; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header-bar">
        <h1 style="margin: 0; font-size: 24px;">Hardware Store Inventory</h1>
        <div class="user-info">
            Logged in as: <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>
            <a href="logout.php" class="btn-logout" style="margin-left: 20px;">Logout</a>
        </div>
    </div>

    <!-- Add Item Form Section[cite: 1] -->
    <div class="registration-header">
        <h3>Register New Product</h3>
        <form action="actions/insert_tool.php" method="POST" class="form-inline">
            <input type="text" name="tool_name" placeholder="Tool Name" required>
            <input type="text" name="brand" placeholder="Brand Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price (₱)" required>
            
            <select name="category_id" required>
                <option value="" disabled selected>Category</option>
                <?php
                // Dynamically fetch categories for the dropdown[cite: 1]
                $cat_stmt = $pdo->query("SELECT * FROM categories");
                while ($cat = $cat_stmt->fetch()) {
                    echo "<option value='{$cat['category_id']}'>{$cat['category_name']}</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn-add">Add to Inventory</button>
        </form>
    </div>

    <!-- Inventory Table Section[cite: 1] -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product Details</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Added By</th>
                    <th>Last Update By</th>
                    <th>Timestamp</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Complex SQL to join categories and identify users[cite: 1]
                $sql = "SELECT tools.*, 
                               categories.category_name, 
                               u1.username AS creator, 
                               u2.username AS updater 
                        FROM tools 
                        JOIN categories ON tools.category_id = categories.category_id
                        LEFT JOIN users u1 ON tools.added_by = u1.user_id
                        LEFT JOIN users u2 ON tools.last_updated_by = u2.user_id
                        ORDER BY tools.last_updated DESC";
                
                $stmt = $pdo->query($sql);
                while ($row = $stmt->fetch()): 
                ?>
                <tr>
                    <td>
                        <div style="color: #fff; font-weight: 600;"><?= htmlspecialchars($row['tool_name']) ?></div>
                        <div style="font-size: 12px; color: #666;"><?= htmlspecialchars($row['brand']) ?></div>
                    </td>
                    <td style="color: #fff;">₱<?= number_format($row['price'], 2) ?></td>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td class="user-tag"><?= htmlspecialchars($row['creator'] ?? 'System') ?></td>
                    <td class="user-tag"><?= htmlspecialchars($row['updater'] ?? 'None') ?></td>
                    <td class="timestamp"><?= $row['last_updated'] ?></td>
                    <td style="text-align: center;">
                        <a href="edit_tool.php?id=<?= $row['tool_id'] ?>" class="action-link" style="color: #433bff; margin-right: 10px;">Edit</a>
                        <a href="actions/delete_tool.php?id=<?= $row['tool_id'] ?>" class="action-link" style="color: #e74c3c;" onclick="return confirm('Delete this tool?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>