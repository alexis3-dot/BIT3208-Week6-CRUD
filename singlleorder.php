<?php
session_start();
require_once 'config.php';

// 1. Get the product ID from the URL string securely
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    // 2. Fetch only this specific product's information
    $stmt = $pdo->prepare("SELECT * FROM `products` WHERE id = :id");
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        die("Product not found!");
    }
} catch (\PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['name']); ?> - Details</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 40px; }
        .container { background: #fff; padding: 30px; max-width: 600px; margin: 0 auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .price { color: #2ecc71; font-weight: bold; font-size: 1.5em; margin: 15px 0; }
        .btn-buy { display: inline-block; background: #e74c3c; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .back-link { display: block; margin-top: 20px; color: #777; }
    </style>
</head>
<body>

<div class="container">
    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
    <p><?php echo htmlspecialchars($product['description']); ?></p>
    <div class="price">$<?php echo htmlspecialchars($product['price']); ?></div>

    <form action="payment.php" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
        
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" value="1" min="1" max="10" style="width: 50px; padding: 5px; margin-right: 10px;">
        
        <button type="submit" class="btn-buy">Proceed to Payment</button>
    </form>

    <a href="products.php" class="back-link">← Back to Gallery</a>
</div>

</body>
</html>