<?php
require 'db_config.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: read.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "UPDATE products SET product_name=?, sku=?, price=?, quantity=?, supplier_id=?, supplier_name=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['product_name'],
        $_POST['sku'],
        $_POST['price'],
        $_POST['quantity'],
        $_POST['supplier_id'] ?: null,
        $_POST['supplier_name'] ?: null,
        $id,
    ]);
    header("Location: read.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) { header("Location: read.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <h1>Edit Product <span>&mdash; SYSTEM 1 / Main App</span></h1>
    </div>

    <div class="container">
        <div class="card">
            <form method="POST">
                <label>Product Name</label>
                <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

                <label>SKU</label>
                <input type="text" name="sku" value="<?= htmlspecialchars($product['sku']) ?>">

                <label>Price</label>
                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

                <label>Quantity</label>
                <input type="number" name="quantity" value="<?= htmlspecialchars($product['quantity']) ?>" required>

                <!-- Same live dropdown, pre-selected with this product's current supplier -->
                <label>Supplier</label>
                <select id="supplier_id" name="supplier_id">
                    <option value="">Loading suppliers...</option>
                </select>
                <input type="hidden" id="supplier_name" name="supplier_name" value="<?= htmlspecialchars($product['supplier_name']) ?>">

                <div style="margin-top:20px;">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="read.php" class="btn" style="background:#e5e7eb;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            populateSupplierDropdown(<?= json_encode((int)$product['supplier_id']) ?>);
        });
    </script>
</body>
</html>
