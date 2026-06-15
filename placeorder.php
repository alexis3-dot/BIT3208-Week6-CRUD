<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

// Ensure the form was actually submitted
if (!isset($_POST['execute_checkout'])) {
    header("Location: index.php");
    exit;
}

// Assign user_id if logged in, otherwise set it to NULL for guest checkouts
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Grab total amount from form (we will pass this to individual lines)
$total_amount = floatval($_POST['total_amount']);
$shipping_name = trim($_POST['shipping_name']);
$shipping_phone = trim($_POST['shipping_phone']);
$shipping_address = trim($_POST['shipping_address']);

try {
    // Start transactional safety safeguard
    $pdo->beginTransaction();

    // Loop through each item in the cart and save it directly to `multiple orders`
    // to match your exact database schema columns: id, user_id, product_id, quantity, subtotal
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        
        // Fetch the product price to calculate the subtotal dynamically
        $price_stmt = $pdo->prepare("SELECT price FROM `products` WHERE id = ?");
        $price_stmt->execute([$product_id]);
        $product = $price_stmt->fetch();
        
        if ($product) {
            $item_price = $product['price'];
            $item_subtotal = $item_price * $quantity;
            
            // Match your exact table columns perfectly!
            $sql_order = "INSERT INTO `multiple orders` (user_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)";
            $stmt_order = $pdo->prepare($sql_order);
            $stmt_order->execute([$user_id, $product_id, $quantity, $item_subtotal]);
        }
    }

    // Commit changes to database permanently
    $pdo->commit();
    
    // Clear out session shopping cart memory registry
    $_SESSION['cart'] = [];

} catch (\PDOException $e) {
    $pdo->rollBack();
    die("<h3>Checkout Engine Failed!</h3><p style='color:red;'>Database Error: " . $e->getMessage() . "</p><p>Double check your table column names inside phpMyAdmin.</p>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Success</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcf8f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .success-card { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); text-align: center; max-width: 500px; width: 100%; box-sizing: border-box; }
        h1 { color: #2ecc71; margin-top: 0; }
        .btn-home { display: inline-block; background-color: #d4af37; color: white; padding: 12px 24px; text-decoration: none; font-weight: bold; border-radius: 4px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="success-card">
        <h1>🎉 Order Confirmed!</h1>
        <p>Thank you for your order, <strong><?php echo htmlspecialchars($shipping_name); ?></strong>!</p>
        <p>Your wig selection has been safely logged into our database systems.</p>
        <p style="font-size: 13px; color:#888;">Delivery Destination Address:<br><?php echo nl2br(htmlspecialchars($shipping_address)); ?></p>
        <a href="index.php" class="btn-home">Return to Homepage</a>
    </div>
</body>
</html>