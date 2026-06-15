<?php
require_once 'config.php';
$message = '';
$error = '';

// 1. HANDLE DELETING A STAFF MEMBER (DELETE)
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM store_staff WHERE staff_id = ?");
        $stmt->execute([$_GET['delete_id']]);
        header("Location: staff.php?msg=Staff record deleted successfully.");
        exit;
    } catch (\PDOException $e) {
        $error = "Could not delete: " . $e->getMessage();
    }
}

// 2. HANDLE REGISTERING NEW STAFF (CREATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);

    if (!empty($name) && !empty($email) && !empty($role)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO store_staff (name, email, phone, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $role]);
            $message = "New staff member registered successfully!";
        } catch (\PDOException $e) {
            $error = "Error adding record: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required (*) fields.";
    }
}

// 3. UPDATED: HANDLE SEARCH AND VIEWING (READ) - MULTI-WORD KEYWORD SPLITTING LOGIC
$search = isset($_GET['search_query']) ? trim($_GET['search_query']) : '';
if (!empty($search)) {
    // Split the search string into individual words by spaces
    $words = explode(' ', $search);
    $sql = "SELECT * FROM store_staff WHERE ";
    $conditions = [];
    $params = [];

    foreach ($words as $word) {
        $word = trim($word);
        if (!empty($word)) {
            // Check both name and role for each separate keyword using case-insensitive LOWER()
            $conditions[] = "(LOWER(name) LIKE LOWER(?) OR LOWER(role) LIKE LOWER(?))";
            $params[] = "%$word%";
            $params[] = "%$word%";
        }
    }

    // Combine conditions with AND so all keywords must match somewhere in name or role
    if (count($conditions) > 0) {
        $sql .= implode(" AND ", $conditions) . " ORDER BY staff_id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        $stmt = $pdo->query("SELECT * FROM store_staff ORDER BY staff_id DESC");
    }
} else {
    $stmt = $pdo->query("SELECT * FROM store_staff ORDER BY staff_id DESC");
}
$staff_list = $stmt->fetchAll();

if (isset($_GET['msg'])) { $message = $_GET['msg']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Staff Management Panel</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fcf8f5; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h2, h3 { color: #1a1a1a; margin-top: 0; }
        .alert-success { background: #e8f8f5; color: #27ae60; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        .alert-danger { background: #fce4d6; color: #c0392b; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; font-size: 14px; display: block; margin-bottom: 5px; }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-gold { background: #d4af37; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn-gold:hover { background: #bfa030; }
        .search-box { display: flex; margin-bottom: 20px; gap: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .btn-delete { color: #e74c3c; font-weight: bold; text-decoration: none; }
        .btn-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>Wigs Store - Staff Records Dashboard (Week 6 CRUD)</h2>
    <p><a href="index.php" style="color:#d4af37; font-weight:bold;">← Back to Main Shopfront</a></p>
    
    <?php if(!empty($message)): ?> <div class="alert-success"><?php echo $message; ?></div> <?php endif; ?>
    <?php if(!empty($error)): ?> <div class="alert-danger"><?php echo $error; ?></div> <?php endif; ?>

    <div style="background: #fafafa; padding: 15px; border-radius: 6px; margin-bottom: 30px; border: 1px solid #eee;">
        <h3>Register New Staff Member</h3>
        <form method="POST" action="staff.php">
            <input type="hidden" name="add_staff" value="1">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required placeholder="Jane Doe">
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required placeholder="jane@wigsstore.com">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="0712345678">
                </div>
                <div class="form-group">
                    <label>Store Role *</label>
                    <input type="text" name="role" required placeholder="e.g., Inventory Manager, Hair Consultant">
                </div>
            </div>
            <button type="submit" class="btn-gold">Save Staff Profile</button>
        </form>
    </div>

    <h3>Active Staff Roster</h3>
    <form method="GET" action="staff.php" class="search-box">
        <input type="text" name="search_query" placeholder="Search staff members by name or role..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn-gold">Search</button>
        <?php if(!empty($search)): ?>
            <a href="staff.php" style="padding:10px; background:#ddd; text-decoration:none; color:#333; border-radius:4px; font-weight:bold;">Clear</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role Assignment</th>
                <th>Hired Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($staff_list) > 0): ?>
                <?php foreach($staff_list as $row): ?>
                    <tr>
                        <td><?php echo $row['staff_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><span style="background:#f1e5c2; padding:3px 8px; border-radius:4px; font-size:13px; font-weight:bold;"><?php echo htmlspecialchars($row['role']); ?></span></td>
                        <td><?php echo date('Y-m-d', strtotime($row['date_hired'])); ?></td>
                        <td>
                            <a href="staff.php?delete_id=<?php echo $row['staff_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to remove this staff profile?');">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #777;">No matching staff records found inside database registry.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>