<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO products (product_name, sku, price, quantity, supplier_id, supplier_name)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['product_name'],
        $_POST['sku'],
        $_POST['price'],
        $_POST['quantity'],
        $_POST['supplier_id'] ?: null,
        $_POST['supplier_name'] ?: null,
    ]);
    header("Location: read.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <h1>Add Product <span>&mdash; SYSTEM 1 / Main App</span></h1>
    </div>

    <div class="container">
        <div class="card">
            <form method="POST">
                <label>Product Name</label>
                <input type="text" name="product_name" required>

                <label>SKU</label>
                <input type="text" name="sku">

                <label>Price</label>
                <input type="number" step="0.01" name="price" required>

                <label>Quantity</label>
                <input type="number" name="quantity" required>

                <!-- ================================================== -->
                <!-- This dropdown is populated LIVE from the           -->
                <!-- Microservice System's API (port 81) via script.js  -->
                <!-- ================================================== -->
                <label>Supplier</label>
                <select id="supplier_id" name="supplier_id">
                    <option value="">Loading suppliers...</option>
                </select>
                <input type="hidden" id="supplier_name" name="supplier_name">

                <div style="margin-top:20px;">
                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <a href="read.php" class="btn" style="background:#e5e7eb;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => populateSupplierDropdown());
    </script>
</body>
</html>
