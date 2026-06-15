<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if (!isset($_SESSION['name'])) {
    die("<h3>Access Denied!</h3><p>You must log in first. <a href='login.php'>Login here</a></p>");
}

try {
    $stmt_count = $pdo->query("SELECT COUNT(*) AS total_orders FROM `multiple orders`");
    $total_orders = $stmt_count->fetch()['total_orders'];

    $stmt_rev = $pdo->query("SELECT SUM(total_amount) AS total_revenue FROM `multiple orders`");
    $total_revenue = $stmt_rev->fetch()['total_revenue'] ?? 0;

    $stmt_users = $pdo->query("SELECT COUNT(*) AS total_users FROM `user`");
    $total_users = $stmt_users->fetch()['total_users'];

    $sql_orders = "SELECT mo.*, u.name, u.email, u.phone, u.address 
                   FROM `multiple orders` mo
                   JOIN `user` u ON mo.user_id = u.id
                   ORDER BY mo.id DESC";
    $stmt_list = $pdo->query($sql_orders);
    $orders = $stmt_list->fetchAll();
} catch (\PDOException $e) {
    die("Admin Query Dashboard Failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Management Center</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .admin-header { background-color: #1a1a1a; color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .admin-header h1 span { color: #d4af37; }
        .btn-back { background: #d4af37; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .main-content { padding: 40px; max-width: 1200px; margin: 0 auto; }
        .metrics-grid { display: flex; gap: 20px; margin-bottom: 40px; }
        .metric-card { background: white; padding: 25px; border-radius: 8px; flex: 1; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-left: 5px solid #d4af37; }
        .metric-card h3 { margin: 0 0 10px; color: #777; font-size: 14px; text-transform: uppercase; }
        .metric-card .number { font-size: 28px; font-weight: bold; }
        .orders-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        .orders-table th, .orders-table td { padding: 15px 20px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        .orders-table th { background-color: #f8f9fa; color: #555; }
        .status-badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; background-color: #ffeaa7; color: #d63031; }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>WIGS<span>STORE</span> — Administration Center</h1>
        <a href="index.php" class="btn-back">View Main Storefront</a>
    </div>
    <div class="main-content">
        <div class="metrics-grid">
            <div class="metric-card"><h3>Users Registered</h3><div class="number"><?php echo $total_users; ?></div></div>
            <div class="metric-card"><h3>Orders Logged</h3><div class="number"><?php echo $total_orders; ?></div></div>
            <div class="metric-card" style="border-left-color: #2ecc71;"><h3>Gross Revenue</h3><div class="number" style="color: #2ecc71;">$<?php echo $total_revenue; ?></div></div>
        </div>
        <h2>🛒 Customer Sales Registry</h2>
        <?php if (!empty($orders)): ?>
            <table class="orders-table">
                <thead>
                    <tr><th>Order ID</th><th>Customer Profile</th><th>Destination Address</th><th>Paid</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($order['name']); ?></strong><br><small><?php echo htmlspecialchars($order['email']); ?> | <?php echo htmlspecialchars($order['phone']); ?></small></td>
                            <td><?php echo htmlspecialchars($order['address']); ?></td>
                            <td style="font-weight: bold; color: #2ecc71;">$<?php echo $order['total_amount']; ?></td>
                            <td><span class="status-badge"><?php echo $order['status']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>