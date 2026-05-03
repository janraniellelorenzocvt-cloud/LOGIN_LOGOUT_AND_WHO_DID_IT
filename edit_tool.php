<?php 
require 'config/db_connect.php'; 

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM tools WHERE tool_id = ?");
    $stmt->execute([$id]);
    $tool = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Tool | Hardware Manager</title>
    <style>
        body { 
            background-color: #121212; 
            color: #e0e0e0; 
            font-family: 'Segoe UI', sans-serif; 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
        }

        .edit-card { 
            background: #1a1a1a; 
            padding: 40px; 
            border-radius: 12px; 
            border: 1px solid #333; 
            width: 100%; 
            max-width: 500px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h2 { margin-top: 0; color: #fff; font-size: 22px; margin-bottom: 30px; border-left: 4px solid #433bff; padding-left: 15px; }

        .form-group { margin-bottom: 20px; }
        
        label { display: block; margin-bottom: 8px; color: #888; font-size: 13px; text-transform: uppercase; font-weight: bold; }
        
        input, select { 
            width: 100%; 
            background: #262626; 
            border: 1px solid #333; 
            color: #fff; 
            padding: 12px; 
            border-radius: 6px; 
            font-size: 15px; 
            box-sizing: border-box; /* Ensures padding doesn't affect width */
            transition: border-color 0.3s;
        }

        input:focus, select:focus { border-color: #433bff; outline: none; }

        .btn-group { display: flex; gap: 15px; margin-top: 30px; }

        .btn-save { 
            background-color: #433bff; 
            color: white; 
            flex: 2; 
            padding: 12px; 
            border-radius: 6px; 
            border: none; 
            cursor: pointer; 
            font-weight: bold; 
            transition: 0.2s; 
        }
        
        .btn-save:hover { background-color: #2f27ce; }

        .btn-cancel { 
            background-color: transparent; 
            color: #888; 
            flex: 1; 
            padding: 12px; 
            border-radius: 6px; 
            border: 1px solid #333; 
            text-decoration: none; 
            text-align: center; 
            font-size: 14px; 
            transition: 0.2s;
        }

        .btn-cancel:hover { background: #333; color: #fff; }
    </style>
</head>
<body>

    <div class="edit-card">
        <h2>Update Item Details</h2>
        
        <form action="actions/update_tool.php" method="POST">
            <input type="hidden" name="tool_id" value="<?= $tool['tool_id'] ?>">

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="tool_name" value="<?= htmlspecialchars($tool['tool_name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Manufacturer / Brand</label>
                <input type="text" name="brand" value="<?= htmlspecialchars($tool['brand']) ?>">
            </div>

            <div class="form-group">
                <label>Unit Price (₱)</label>
                <input type="number" step="0.01" name="price" value="<?= $tool['price'] ?>" required>
            </div>

            <div class="form-group">
                <label>Classification</label>
                <select name="category_id">
                    <?php
                    $cat_stmt = $pdo->query("SELECT * FROM categories");
                    while ($cat = $cat_stmt->fetch()) {
                        $selected = ($cat['category_id'] == $tool['category_id']) ? 'selected' : '';
                        echo "<option value='{$cat['category_id']}' $selected>{$cat['category_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="btn-group">
                <a href="index.php" class="btn-cancel">Back</a>
                <button type="submit" class="btn-save">Save Changes</button>
            </div>
        </form>
    </div>

</body>
</html>