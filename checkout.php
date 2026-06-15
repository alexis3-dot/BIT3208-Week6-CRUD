<?php
session_start();
require_once 'config.php';

$cart_items = [];
$grand_total = 0;

// Initialize blank default values for a Guest
$user_id = null; 
$existing_name = "";
$existing_phone = "";
$existing_address = "";

// IF a user happens to be logged in, we grab their details to save them time
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    try {
        $user_stmt = $pdo->prepare("SELECT * FROM `user` WHERE id = ?");
        $user_stmt->execute([$user_id]);
        $user_info = $user_stmt->fetch();
        if ($user_info) {
            $existing_name = $user_info['name'];
            $existing_phone = $user_info['phone'];
            $existing_address = $user_info['address'];
        }
    } catch (\PDOException $e) {
        // Silent fallback if DB check fails
    }
}

// Fetch shopping cart items details from session memory
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $stmt = $pdo->prepare("SELECT * FROM `products` WHERE id = ?");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();
        if ($prod) {
            $subtotal = $prod['price'] * $qty;
            $grand_total += $subtotal;
            $cart_items[] = [
                'name' => $prod['name'],
                'price' => $prod['price'],
                'quantity' => $qty,
                'subtotal' => $subtotal
            ];
        }
    }
} else {
    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Express Checkout</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcf8f5; margin: 0; padding: 40px; color: #333; }
        .checkout-layout { display: flex; gap: 40px; max-width: 1100px; margin: 0 auto; }
        .checkout-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); flex: 1.5; }
        .summary-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); flex: 1; height: fit-content; }
        h2 { border-bottom: 2px solid #f5ebe0; padding-bottom: 10px; color: #1a1a1a; margin-top: 0; }
        label { font-weight: bold; display: block; margin-top: 15px; color: #555; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; margin-top: 5px; }
        textarea { height: 80px; resize: none; }
        .item-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; font-size: 14px; }
        .total-row { display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; margin-top: 20px; color: #2ecc71; }
        .btn-order { background-color: #d4af37; color: white; border: none; width: 100%; padding: 14px; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-top: 20px; }
        .nav-back { color: #d4af37; text-decoration: none; font-weight: bold; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div style="max-width: 1100px; margin: 0 auto;">
        <a href="products.php" class="nav-back">← Return to Shopping Cart</a>
    </div>
    <div class="checkout-layout">
        <div class="checkout-box">
            <h2>Delivery & Contact Details</h2>
            <form action="placeorder.php" method="POST">
                <label>Full Name</label>
                <input type="text" name="shipping_name" value="<?php echo htmlspecialchars($existing_name); ?>" placeholder="Enter your first and last name" required>
                
                <label>Contact Phone Number</label>
                <input type="text" name="shipping_phone" value="<?php echo htmlspecialchars($existing_phone); ?>" placeholder="e.g. +254700000000" required>
                
                <label>Exact Shipping Address</label>
                <textarea name="shipping_address" placeholder="Street, Apartment number, Town/City" required><?php echo htmlspecialchars($existing_address); ?></textarea>
                
                <input type="hidden" name="total_amount" value="<?php echo $grand_total; ?>">
                <button type="submit" name="execute_checkout" class="btn-order">Confirm & Place Order</button>
            </form>
        </div>

        <div class="summary-box">
            <h2>Order Summary</h2>
            <?php foreach ($cart_items as $item): ?>
                <div class="item-row">
                    <span><?php echo htmlspecialchars($item['name']); ?> <strong>(x<?php echo $item['quantity']; ?>)</strong></span>
                    <span>$<?php echo $item['subtotal']; ?></span>
                </div>
            <?php endforeach; ?>
            <div class="total-row">
                <span>Grand Total:</span><span>$<?php echo $grand_total; ?></span>
            </div>
        </div>
    </div>
</body>
</html>