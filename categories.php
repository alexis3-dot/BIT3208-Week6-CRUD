<?php
session_start();
require_once 'config.php';

try {
    // Grab all unique categories that currently exist in your products table
    $stmt = $pdo->query("SELECT DISTINCT category_name FROM `products` WHERE category_name IS NOT NULL");
    $categories = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Categories</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 40px; }
        .category-list { list-style: none; padding: 0; }
        .category-item { background: white; margin: 10px 0; padding: 15px; border-radius: 5px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .category-item a { text-decoration: none; color: #2c3e50; font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body>

    <h1>Wig Categories</h1>
    <ul class="category-list">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
                <li class="category-item">
                    🪮 <a href="products.php?category=<?php echo urlencode($cat['category_name']); ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No categories found.</p>
        <?php endif; ?>
    </ul>
    
    <p><a href="products.php">View All Products</a></p>

</body>
</html>