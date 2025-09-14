<?php
require_once 'includes/config.php';

echo "<h2>Authentication Flow Test</h2>";

// Test 1: Check if test user exists
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
$stmt->execute(['test@example.com']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "<p style='color: green;'>✅ Test user exists: " . htmlspecialchars($user['name']) . " (" . htmlspecialchars($user['email']) . ")</p>";
} else {
    echo "<p style='color: red;'>❌ Test user not found. Creating test user...</p>";
    
    $name = 'Test User';
    $email = 'test@example.com';
    $password = 'password123';
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, is_active, email_verified) VALUES (?, ?, ?, 'user', 1, 1)");
    
    if ($stmt->execute([$name, $email, $password_hash])) {
        echo "<p style='color: green;'>✅ Test user created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create test user.</p>";
    }
}

// Test 2: Check session functionality
echo "<h3>Session Test</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p style='color: green;'>✅ Sessions are working</p>";
} else {
    echo "<p style='color: red;'>❌ Sessions are not working</p>";
}

// Test 3: Check helper functions
echo "<h3>Helper Functions Test</h3>";
if (function_exists('isUserLoggedIn')) {
    echo "<p style='color: green;'>✅ isUserLoggedIn() function exists</p>";
} else {
    echo "<p style='color: red;'>❌ isUserLoggedIn() function missing</p>";
}

if (function_exists('redirect')) {
    echo "<p style='color: green;'>✅ redirect() function exists</p>";
} else {
    echo "<p style='color: red;'>❌ redirect() function missing</p>";
}

// Test 4: Check current login status
echo "<h3>Current Login Status</h3>";
if (isUserLoggedIn()) {
    echo "<p style='color: green;'>✅ User is currently logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . "</p>";
} else {
    echo "<p style='color: orange;'>ℹ️ User is not logged in (this is expected for this test)</p>";
}

echo "<h3>Test Credentials</h3>";
echo "<p><strong>Email:</strong> test@example.com</p>";
echo "<p><strong>Password:</strong> password123</p>";

echo "<h3>Next Steps</h3>";
echo "<ol>";
echo "<li>Visit <a href='login.php'>login.php</a> to test the login page</li>";
echo "<li>Try logging in with the test credentials above</li>";
echo "<li>You should be redirected to dashboard.php after successful login</li>";
echo "<li>Try accessing protected pages like <a href='exams.php'>exams.php</a> without login</li>";
echo "<li>You should be redirected to login.php</li>";
echo "</ol>";

echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a></p>";
?>
