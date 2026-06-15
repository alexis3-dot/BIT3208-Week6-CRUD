<?php
require_once 'config.php';

// Handle clearing the shopping cart items
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    unset($_SESSION['cart']);
    header("Location: multipleorder.php");
    exit;
}

$cart_items = [];
$total_price = 0;

// Fetch current cart items from the session
if (!empty($_SESSION['cart'])) { 
    foreach ($_SESSION['cart'] as $id => $qty) {
        $stmt = $pdo->prepare("SELECT * FROM `products` WHERE id = ?");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();
        if ($prod) {
            $subtotal = $prod['price'] * $qty;
            $grand_total += $subtotal;
            $cart_details[] = [
                'id' => $prod['id'],
                'name' => $prod['name'],
                'price' => $prod['price'],
                'quantity' => $qty,
                'subtotal' => $subtotal
            ];
        }
    }
}

// Handle Order Processing Submission Form Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart_items)) {
    $user_id = $_SESSION['user_id'] ?? 1; 
    $order_date = date('Y-m-d H:i:s');

    try {
        $pdo->beginTransaction();

        // Ensure your table name here matches your exact naming inside phpMyAdmin
        $sql = "INSERT INTO `multiple orders` (user_id, product_id, quantity, order_date) VALUES (:user_id, :product_id, :quantity, :order_date)";
        $stmt = $pdo->prepare($sql);

        foreach ($cart_items as $item) {
            $stmt->execute([
                ':user_id'    => $user_id,
                ':product_id' => $item['id'],
                ':quantity'   => $item['quantity'],
                ':order_date' => $order_date
            ]);
        }

        $pdo->commit();
        unset($_SESSION['cart']); // Clear cart upon absolute confirmation success
        echo "<script>alert('Bulk order successfully saved to database!'); window.location.href='products.php';</script>";
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Order transaction failed structural process: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f8f9fa; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; background: #fff; }
        th, td { padding: 12px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        .total { text-align: right; font-size: 1.3rem; font-weight: bold; margin-bottom: 20px; }
        .btn-checkout { background: #2ecc71; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration:none;}
        .btn-clear { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9rem;}
    </style>
</head>
<body>

    <h1>Review Your Cart Orders</h1>
    <a href="products.php">← Continue Shopping</a> | 
    <a href="multipleorder.php?action=clear" class="btn-clear">Empty Cart</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($cart_items)): ?>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>$<?php echo htmlspecialchars($item['price']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td>$<?php echo htmlspecialchars($item['subtotal']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Your cart is completely empty.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (!empty($cart_items)): ?>
        <div class="total">Grand Total: $<?php echo $total_price; ?></div>
        <form method="POST">
            <button type="submit" class="btn-checkout">Confirm and Place Bulk Order</button>
        </form>
    <?php endif; ?>

</body>
</html>