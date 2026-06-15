<?php
require_once 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        try {
            // Check email against database columns
            $stmt = $pdo->prepare("SELECT * FROM `user` WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Check if user exists and verify password hash
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name']; // Using 'name' column for the welcome display
                
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } catch (\PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Login</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fcf8f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 340px; }
        h2 { margin-top: 0; color: #1a1a1a; text-align: center; }
        label { font-weight: bold; font-size: 14px; color: #555; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 6px 0 16px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-auth { background: #1a1a1a; color: white; width: 100%; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px; }
        .btn-auth:hover { background: #333; }
        .msg { margin-bottom: 15px; color: #e74c3c; font-size: 14px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>User Login</h2>
    <?php if(!empty($error)): ?>
        <div class="msg"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Email Address</label>
        <input type="email" name="email" required>
        
        <label>Password</label>
        <input type="password" name="password" required>
        
        <button type="submit" class="btn-auth">Log In</button>
    </form>
    <p style="margin-top:20px; font-size:14px; text-align:center;">New to the store? <a href="register.php" style="color:#d4af37; font-weight:bold;">Register here</a></p>
</div>

</body>
</html>