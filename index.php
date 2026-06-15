<?php
// Include your database setup file to keep sessions or database calls active
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wigs Store - Premium Luxury Hair</title>
    <style>
        /* Base Styling Reset */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fcf8f5; color: #333; display: flex; flex-direction: column; min-height: 100vh; }

        /* Navigation Bar Layout */
        nav { background-color: #1a1a1a; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        nav .logo { color: #fff; font-size: 24px; font-weight: bold; letter-spacing: 1px; }
        nav .logo span { color: #d4af37; } /* Gold accent color */
        nav ul { list-style: none; display: flex; gap: 30px; align-items: center; }
        nav ul li a { color: #ddd; text-decoration: none; font-size: 16px; transition: color 0.3s; }
        nav ul li a:hover { color: #d4af37; }

        /* Week 6 CRUD Link Highlight Style */
        nav ul li a.staff-btn { color: #d4af37; font-weight: bold; }
        nav ul li a.staff-btn:hover { color: #fff; }

        /* Hero Showcase Banner */
        .hero { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/hero-bg.jpg') center/cover no-repeat; height: 60vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: #fff; padding: 20px; }
        .hero h1 { font-size: 48px; margin-bottom: 15px; letter-spacing: 2px; }
        .hero p { font-size: 18px; margin-bottom: 30px; color: #f0f0f0; }
        .hero .btn-shop { background-color: #d4af37; color: #1a1a1a; padding: 12px 30px; text-decoration: none; font-weight: bold; border-radius: 4px; text-transform: uppercase; transition: background 0.3s; }
        .hero .btn-shop:hover { background-color: #bfa030; }

        /* Category Section Content Layout */
        .section-title { text-align: center; margin: 60px 0 30px; font-size: 32px; position: relative; }
        .section-title::after { content: ''; display: block; width: 60px; height: 3px; background-color: #d4af37; margin: 10px auto 0; }
        
        .categories-container { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; padding: 0 50px 80px; }
        .category-card { background: #fff; border: 1px solid #eaeaea; border-radius: 8px; overflow: hidden; width: 300px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.3s; }
        .category-card:hover { transform: translateY(-5px); }
        .category-info { padding: 25px; }
        .category-info h3 { font-size: 22px; margin-bottom: 10px; color: #222; }
        .category-info p { color: #777; font-size: 14px; margin-bottom: 20px; line-height: 1.5; }
        .category-info .btn-view { display: inline-block; padding: 8px 20px; border: 2px solid #d4af37; color: #d4af37; text-decoration: none; font-weight: bold; border-radius: 4px; transition: all 0.3s; }
        .category-info .btn-view:hover { background-color: #d4af37; color: #fff; }

        /* Footer Layout elements */
        footer { background-color: #1a1a1a; color: #888; text-align: center; padding: 40px 20px; margin-top: auto; font-size: 14px; }
        footer p span { color: #d4af37; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">WIGS<span>STORE</span></div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Shop Collection</a></li>
            <li><a href="multipleorder.php">View Cart</a></li>
            
            <li><a href="staff.php" class="staff-btn">Manage Staff</a></li>
            
            <?php if (isset($_SESSION['name'])): ?>
                <li style="color: #d4af37; font-size:16px; font-weight:bold;">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>!</li>
                <li><a href="logout.php" style="color: #e74c3c;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" style="color: #2ecc71; font-weight:bold;">Login / Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="hero">
        <h1>Discover Your Perfect Look</h1>
        <p>Premium Quality 100% Human Hair & Synthetic Wigs</p>
        <a href="products.php" class="btn-shop">Explore Collection</a>
    </div>

    <h2 class="section-title">Shop By Category</h2>
    
    <div class="categories-container">
        <div class="category-card">
            <div class="category-info">
                <h3>Human Hair Wigs</h3>
                <p>Natural shine, durable bounce, and completely heat-styleable custom lace options.</p>
                <a href="products.php" class="btn-view">Browse Hair</a>
            </div>
        </div>

        <div class="category-card">
            <div class="category-info">
                <h3>Bobs</h3>
                <p>Sleek, sharp, classic frame-cutting lace wigs perfect for everyday look changes.</p>
                <a href="products.php" class="btn-view">Browse Bobs</a>
            </div>
        </div>

        <div class="category-card">
            <div class="category-info">
                <h3>Waves wigs</h3>
                <p>Ready-to-wear pre-styled wigs featuring color gradients and low-maintenance care.</p>
                <a href="products.php" class="btn-view">Browse Synthetic</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 <span>WigsStore</span>. All Rights Reserved. Built with HTML, PHP & MySQL.</p>
    </footer>

</body>
</html>
