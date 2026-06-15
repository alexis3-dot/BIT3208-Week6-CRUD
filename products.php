<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

// 1. Handle ADD to Cart
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $product_id = intval($_GET['id']);
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    session_write_close(); 
    header("Location: products.php");
    exit;
}

// 2. Handle REMOVE from Cart
if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $product_id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]--;
        if ($_SESSION['cart'][$product_id] <= 0) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    
    session_write_close();
    header("Location: products.php");
    exit;
}

// Fetch products
try {
    $stmt = $pdo->query("SELECT * FROM `products`");
    $products = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Database fetch error: " . $e->getMessage());
}

// Calculate Cart Details
$cart_details = [];
$grand_total = 0;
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Our Collection</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcf8f5; margin: 0; padding: 40px; color: #333; }
        h1, h2 { color: #1a1a1a; margin-bottom: 20px; }
        a { text-decoration: none; }
        .cart-wrapper { background: #fff; border: 1px solid #e1dcd6; padding: 20px; border-radius: 8px; margin-bottom: 40px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .cart-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .cart-table th, .cart-table td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; }
        .cart-table th { background: #1a1a1a; color: #fff; }
        .product-grid { display: flex; flex-wrap: wrap; gap: 30px; margin-top: 20px; }
        .product-card { background: #fff; border: 1px solid #eaeaea; padding: 20px; border-radius: 8px; width: 280px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; text-align: center; }
        .product-card img { width: 100%; height: 220px; object-fit: cover; border-radius: 6px; margin-bottom: 15px; background: #f5f5f5; }
        .price { color: #2ecc71; font-weight: bold; font-size: 1.3em; margin-bottom: 15px; }
        .btn { display: inline-block; padding: 10px 15px; border-radius: 4px; font-weight: bold; text-align: center; cursor: pointer; font-size: 14px; }
        .btn-add { background: #d4af37; color: #fff; width: 100%; }
        .btn-remove { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px; }
        .btn-checkout { background: #2ecc71; color: white; display: inline-block; margin-top: 15px; }
        .nav-back { display: inline-block; margin-bottom: 20px; color: #d4af37; font-weight: bold; }
    </style>
</head>
<body>
    <a href="index.php" class="nav-back">← Back to Homepage</a>
    <h1>Premium Wigs Collection</h1>

    <div class="cart-wrapper">
        <h2>Your Shopping Cart Summary</h2>
        <?php if (!empty($cart_details)): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Wig Name</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_details as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo htmlspecialchars($item['price']); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td>$<?php echo htmlspecialchars($item['subtotal']); ?></td>
                            <td><a href="products.php?action=remove&id=<?php echo $item['id']; ?>" class="btn-remove">Remove 1</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 15px; font-size: 18px; font-weight: bold;">
                Grand Total: <span style="color:#2ecc71;">$<?php echo $grand_total; ?></span>
            </div>
            <div style="text-align: right;">
                <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>
            </div>
        <?php else: ?>
            <p style="color: #888; font-style: italic;">Your cart is currently empty. Click "Add to Cart" on a wig below!</p>
        <?php endif; ?>
    </div>

    <h2>Available Varieties</h2>
    <div class="product-grid">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div>
                        <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                    </div>
                    <div>
                        <div class="price">$<?php echo htmlspecialchars($product['price']); ?></div>
                        <a href="products.php?action=add&id=<?php echo $product['id']; ?>" class="btn btn-add">Add to Cart</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>