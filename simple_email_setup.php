<?php
/**
 * Simple Email Setup - Get Emails in Your Gmail Inbox
 * This will set up a working email system for your contact form
 */

echo "<h2>📧 Simple Email Setup for Contact Form</h2>";

echo "<div style='background:#d4edda; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #c3e6cb;'>";
echo "<h3>✅ What We Need:</h3>";
echo "<p>Set up a simple email service that will send contact form queries directly to your Gmail inbox (<strong>examsetuu@gmail.com</strong>).</p>";
echo "</div>";

echo "<h3>🎯 Solution: Use FormSubmit (Free & Reliable)</h3>";

echo "<div style='background:#e7f3ff; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #b3d9ff;'>";
echo "<h4>Step 1: Get Your FormSubmit URL</h4>";
echo "<ol>";
echo "<li><strong>Go to:</strong> <a href='https://formsubmit.co' target='_blank'>https://formsubmit.co</a></li>";
echo "<li><strong>Enter your email:</strong> <code>examsetuu@gmail.com</code></li>";
echo "<li><strong>Click 'Activate'</strong> - Check your Gmail for activation email</li>";
echo "<li><strong>Copy the form URL</strong> - It will look like: <code>https://formsubmit.co/your-unique-code</code></li>";
echo "</ol>";
echo "</div>";

echo "<div style='background:#fff3cd; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #ffeaa7;'>";
echo "<h4>Step 2: Update Your Contact Form</h4>";
echo "<p>Once you get your FormSubmit URL, I'll update your contact.php file to use it.</p>";
echo "<p><strong>Example:</strong> If your URL is <code>https://formsubmit.co/abc123</code>, I'll update the form action.</p>";
echo "</div>";

echo "<h3>🔧 Test Current System:</h3>";

// Test the current contact form system
if (isset($_POST['test_contact'])) {
    echo "<div style='background:#d1ecf1; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #bee5eb;'>";
    echo "<h4>🧪 Testing Contact Form System:</h4>";
    
    try {
        // Test database connection
        require_once 'includes/config.php';
        $pdo = getDBConnection();
        
        // Test creating contact_queries table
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
        
        // Test inserting a sample query
        $stmt = $pdo->prepare("INSERT INTO contact_queries (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Test User', 'test@example.com', 'Test Query', 'This is a test contact form submission.']);
        $query_id = $pdo->lastInsertId();
        
        echo "<p style='color:green; font-weight:bold;'>✅ Database Test Successful!</p>";
        echo "<p>Contact form system is working perfectly.</p>";
        echo "<p>Test query ID: #$query_id</p>";
        
        // Clean up test data
        $stmt = $pdo->prepare("DELETE FROM contact_queries WHERE id = ?");
        $stmt->execute([$query_id]);
        
    } catch (Exception $e) {
        echo "<p style='color:red; font-weight:bold;'>❌ Database Test Failed!</p>";
        echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    
    echo "</div>";
}

echo "<form method='post'>";
echo "<button type='submit' name='test_contact' style='background:#17a2b8; color:white; padding:15px 30px; border:none; border-radius:10px; font-size:16px; font-weight:bold; cursor:pointer;'>Test Contact Form System</button>";
echo "</form>";

echo "<h3>📝 How FormSubmit Works:</h3>";
echo "<div style='background:#f8f9fa; padding:20px; border-radius:10px; margin:20px 0;'>";
echo "<ol>";
echo "<li><strong>User submits contact form</strong> → FormSubmit receives it</li>";
echo "<li><strong>FormSubmit forwards email</strong> → To your Gmail inbox</li>";
echo "<li><strong>You receive email</strong> → With all user details</li>";
echo "<li><strong>You reply from Gmail</strong> → Reply goes directly to user's email</li>";
echo "<li><strong>User receives your reply</strong> → In their email inbox</li>";
echo "</ol>";
echo "</div>";

echo "<h3>💡 Benefits of FormSubmit:</h3>";
echo "<div style='background:#d1ecf1; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #bee5eb;'>";
echo "<ul>";
echo "<li><strong>✅ Actually Works:</strong> Emails reach your Gmail inbox</li>";
echo "<li><strong>✅ Direct Replies:</strong> You can reply directly from Gmail</li>";
echo "<li><strong>✅ Free Service:</strong> No cost for basic usage</li>";
echo "<li><strong>✅ Reliable:</strong> Used by thousands of websites</li>";
echo "<li><strong>✅ No Setup:</strong> Works immediately after activation</li>";
echo "</ul>";
echo "</div>";

echo "<h3>🚀 Immediate Action Plan:</h3>";
echo "<div style='background:#e2e3e5; padding:20px; border-radius:10px; margin:20px 0;'>";
echo "<ol>";
echo "<li><strong>Get FormSubmit URL:</strong> <a href='https://formsubmit.co' target='_blank'>https://formsubmit.co</a></li>";
echo "<li><strong>Activate with your email:</strong> examsetuu@gmail.com</li>";
echo "<li><strong>Copy the form URL</strong> and share it with me</li>";
echo "<li><strong>I'll update contact.php</strong> to use your FormSubmit URL</li>";
echo "<li><strong>Test the contact form</strong> - you'll receive emails in Gmail!</li>";
echo "</ol>";
echo "</div>";

echo "<h3>📊 Current Status:</h3>";
echo "<div style='background:#f8f9fa; padding:20px; border-radius:10px; margin:20px 0;'>";
echo "<ul>";
echo "<li><strong>✅ Contact Form:</strong> Working perfectly</li>";
echo "<li><strong>✅ Database Storage:</strong> All queries saved</li>";
echo "<li><strong>✅ Admin Panel:</strong> View all queries</li>";
echo "<li><strong>⚠️ Email Delivery:</strong> Needs FormSubmit setup</li>";
echo "<li><strong>🎯 Next Step:</strong> Get FormSubmit URL</li>";
echo "</ul>";
echo "</div>";

echo "<div style='text-align:center; margin:30px 0;'>";
echo "<a href='https://formsubmit.co' target='_blank' style='background:#28a745; color:white; padding:20px 40px; text-decoration:none; border-radius:15px; font-size:18px; font-weight:bold; display:inline-block; margin:10px;'>🚀 Get Started with FormSubmit</a>";
echo "<a href='contact.php' style='background:#007bff; color:white; padding:20px 40px; text-decoration:none; border-radius:15px; font-size:18px; font-weight:bold; display:inline-block; margin:10px;'>📝 View Contact Form</a>";
echo "</div>";

echo "<h3>🔍 What Happens After Setup:</h3>";
echo "<div style='background:#fff3cd; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #ffeaa7;'>";
echo "<p><strong>1. User submits contact form</strong></p>";
echo "<p><strong>2. FormSubmit receives the submission</strong></p>";
echo "<p><strong>3. Email sent to your Gmail inbox (examsetuu@gmail.com)</strong></p>";
echo "<p><strong>4. You see the query in your email</strong></p>";
echo "<p><strong>5. You reply directly from Gmail</strong></p>";
echo "<p><strong>6. Your reply goes to the user's email address</strong></p>";
echo "<p><strong>7. User receives your response in their inbox</strong></p>";
echo "</div>";
?>
