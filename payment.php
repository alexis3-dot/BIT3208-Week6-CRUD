<?php
session_start();
require_once 'config.php';

// Check if the user arrived here by clicking "Proceed to Payment"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $total_cost = $price * $quantity;
    
    try {
        // Fetch product name quickly just to display it on receipt
        $stmt = $pdo->prepare("SELECT name FROM `products` WHERE id = :id");
        $stmt->execute([':id' => $product_id]);
        $product = $stmt->fetch();
    } catch (\PDOException $e) {
        die("Error fetching product data.");
    }
} else {
    // Redirect them back if they try to access payment.php directly without selecting a product
    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; text-align: center; margin-top: 50px; }
        .invoice-box { max-width: 400px; margin: auto; padding: 30px; border: 1px solid #eee; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .btn-confirm { background-color: #2ecc71; color: white; border: none; padding: 12px 20px; font-size: 16px; border-radius: 4px; cursor: pointer; width: 100%; margin-top: 15px;}
    </style>
</head>
<body>

<div class="invoice-box">
    <h2>Order Summary</h2>
    <hr>
    <p><strong>Item:</strong> <?php echo htmlspecialchars($product['name']); ?></p>
    <p><strong>Quantity:</strong> <?php echo $quantity; ?></p>
    <p><strong>Price per unit:</strong> $<?php echo number_format($price, 2); ?></p>
    <h3><strong>Total:</strong> $<?php echo number_format($total_cost, 2); ?></h3>
    <hr>

    <form action="multipleorder.php" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
        
        <input type="hidden" name="user_id" value="1"> 
        
        <button type="submit" class="btn-confirm">Confirm Payment & Place Order</button>
    </form>
</div>

</body>
</html>