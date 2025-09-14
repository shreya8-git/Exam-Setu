<?php
require_once 'includes/config.php';

echo "<h2>Database Setup for Exam Setu</h2>";

try {
    $pdo = getDBConnection();
    
    // Create admin table
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    echo "<p>✅ Admin table created successfully</p>";
    
    // Check if admin user already exists
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute(['admin']);
    $existing_admin = $stmt->fetch();
    
    if (!$existing_admin) {
        // Insert admin user
        $password_hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, email) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $password_hash, 'examsetuu@gmail.com']);
        
        echo "<p>✅ Admin user created successfully</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> Admin@123</p>";
    } else {
        echo "<p>✅ Admin user already exists</p>";
    }
    
    // Create contact_queries table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_queries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        newsletter_subscription BOOLEAN DEFAULT 0,
        status ENUM('pending', 'replied', 'closed') DEFAULT 'pending',
        admin_reply TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        replied_at TIMESTAMP NULL
    )");
    
    echo "<p>✅ Contact queries table created successfully</p>";
    
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 10px; margin: 20px 0; border: 1px solid #c3e6cb;'>";
    echo "<h3>🎉 Database Setup Complete!</h3>";
    echo "<p>You can now access the admin panel with:</p>";
    echo "<p><strong>URL:</strong> <a href='admin/login.php'>http://localhost/exam%20setu/admin/login.php</a></p>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> Admin@123</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 10px; margin: 20px 0; border: 1px solid #f5c6cb;'>";
    echo "<h3>❌ Error Setting Up Database</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP is running (Apache and MySQL)</li>";
    echo "<li>Database 'comprehensive_exam_hub' exists</li>";
    echo "<li>Database credentials in includes/config.php are correct</li>";
    echo "</ul>";
    echo "</div>";
}
?>
