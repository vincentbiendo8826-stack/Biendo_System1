<?php require 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <h1>Inventory Management System <span>&mdash; SYSTEM 1 / Main App</span>
            <span class="nav-links"><a href="index.html">Home</a></span>
        </h1>
    </div>

    <div class="container">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h2 style="margin:0;">Products</h2>
                <a class="btn btn-primary" href="create.php">+ Add Product</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Product</th><th>SKU</th><th>Price</th>
                        <th>Qty</th><th>Supplier</th><th></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['sku']) ?></td>
                        <td>₱<?= number_format($row['price'], 2) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td><span class="badge"><?= htmlspecialchars($row['supplier_name'] ?: 'N/A') ?></span></td>
                        <td>
                            <a class="btn btn-edit" href="update.php?id=<?= $row['id'] ?>">Edit</a>
                            <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete this product?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
