<?php
try {
    // 1. Include your main database configuration file
    require_once 'config.php';
    
    // 2. If the script reaches this line without throwing an error, connection works!
    echo "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 2px solid #2ecc71; background: #e8f8f5; border-radius: 8px;'>";
    echo "<h2 style='color: #27ae60; margin-top: 0;'>🎉 Success! Database Connection Established perfectly.</h2>";
    echo "<p style='color: #2c3e50; font-size: 16px;'>Your PHP backend files are successfully talking to your MySQL database system table structures.</p>";
    echo "</div>";
    
} catch (Exception $e) {
    // 3. Catch structural drops, table layout errors, or credential mismatches
    echo "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 2px solid #e74c3c; background: #fce4d6; border-radius: 8px;'>";
    echo "<h2 style='color: #c0392b; margin-top: 0;'>❌ Database Connection Failed!</h2>";
    echo "<p style='color: #2c3e50; font-size: 16px; font-weight: bold;'>Error Details:</p>";
    echo "<p style='color: #c0392b; background: #fff; padding: 10px; border: 1px solid #ddd; font-family: monospace;'>Original Exception: " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>