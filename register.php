<?php
require_once 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        
        // --- BACKEND PHP PASSWORD STRENGTH VALIDATION ---
        $uppercase = preg_match('@[A-Z]@', $password);
        $lowercase = preg_match('@[a-z]@', $password);
        $number    = preg_match('@[0-9]@', $password);
        $special   = preg_match('@[^\w]@', $password);

        if (!$uppercase || !$lowercase || !$number || !$special || strlen($password) < 8) {
            $message = "Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.";
        } else {
            // Securely hash the password if validation passes
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            try {
                // Check if email already exists
                $stmt = $pdo->prepare("SELECT * FROM `user` WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->fetch()) {
                    $message = "This email is already registered!";
                } else {
                    // Insert matching your database columns exactly
                    $stmt = $pdo->prepare("INSERT INTO `user` (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $email, $hashed_password, $phone, $address]);
                    $message = "<span style='color: #27ae60;'>Registration successful! <a href='login.php'>Click here to login</a></span>";
                }
            } catch (\PDOException $e) {
                $message = "Error: " . $e->getMessage();
            }
        }
    } else {
        $message = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Register</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fcf8f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .auth-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        h2 { margin-top: 0; color: #1a1a1a; text-align: center; }
        label { font-weight: bold; font-size: 14px; color: #555; }
        input[type="text"], input[type="email"], input[type="password"], textarea { width: 100%; padding: 10px; margin: 6px 0 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        textarea { resize: vertical; height: 60px; }
        
        /* Password Strength Checker Styles */
        .strength-meter { height: 6px; width: 100%; background-color: #ddd; border-radius: 3px; margin-bottom: 5px; transition: all 0.3s ease; }
        .strength-text { font-size: 12px; font-weight: bold; margin-bottom: 16px; display: block; color: #777; }
        
        .btn-auth { background: #d4af37; color: white; width: 100%; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px; transition: background 0.3s; margin-top: 10px; }
        .btn-auth:hover { background: #bfa030; }
        .msg { margin-bottom: 15px; color: #e74c3c; font-size: 14px; text-align: center; font-weight: bold; line-height: 1.4; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Create Account</h2>
    <?php if(!empty($message)): ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST" id="registerForm">
        <label>Full Name *</label>
        <input type="text" name="name" required>
        
        <label>Email Address *</label>
        <input type="email" name="email" required>
        
        <label>Password *</label>
        <input type="password" name="password" id="passwordInput" required>
        
        <div class="strength-meter" id="strengthMeter"></div>
        <span class="strength-text" id="strengthLabel">Password Strength: Empty</span>
        
        <label>Phone Number</label>
        <input type="text" name="phone">
        
        <label>Delivery Address</label>
        <textarea name="address"></textarea>
        
        <button type="submit" class="btn-auth">Register Profile</button>
    </form>
    <p style="margin-top:20px; font-size:14px; text-align:center;">Already have an account? <a href="login.php" style="color:#d4af37; font-weight:bold;">Login here</a></p>
</div>

<script>
const passwordInput = document.getElementById('passwordInput');
const strengthMeter = document.getElementById('strengthMeter');
const strengthLabel = document.getElementById('strengthLabel');

passwordInput.addEventListener('input', () => {
    const val = passwordInput.value;
    let score = 0;

    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[a-z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    // Update the layout look dynamically based on criteria scores
    if (val.length === 0) {
        strengthMeter.style.backgroundColor = '#ddd';
        strengthLabel.textContent = 'Password Strength: Empty';
        strengthLabel.style.color = '#777';
    } else if (score <= 2) {
        strengthMeter.style.backgroundColor = '#e74c3c'; // Red
        strengthMeter.style.width = '33%';
        strengthLabel.textContent = 'Password Strength: Weak ❌';
        strengthLabel.style.color = '#e74c3c';
    } else if (score <= 4) {
        strengthMeter.style.backgroundColor = '#f1c40f'; // Yellow
        strengthMeter.style.width = '66%';
        strengthLabel.textContent = 'Password Strength: Medium ⚠️';
        strengthLabel.style.color = '#f1c40f';
    } else if (score === 5) {
        strengthMeter.style.backgroundColor = '#2ecc71'; // Green
        strengthMeter.style.width = '100%';
        strengthLabel.textContent = 'Password Strength: Strong Perfect! 🎉';
        strengthLabel.style.color = '#2ecc71';
    }
});
</script>

</body>
</html>